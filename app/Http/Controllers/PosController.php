<?php

namespace App\Http\Controllers;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\TransactionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')->get();

        return view('pos.index', compact('categories', 'products'));
    }

    public function payment()
    {
        return view('pos.payment');
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'split_mode' => 'nullable|in:full,by_item,by_amount',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|in:tunai,transfer,qris,midtrans,split',
            'paid_amount' => 'required|numeric',
            'note' => 'nullable|string',
            'split_payments' => 'nullable|array',
            'split_payments.*.payer_name' => 'required_with:split_payments|string',
            'split_payments.*.payment_method' => 'required_with:split_payments|in:tunai,transfer,qris,midtrans',
            'split_payments.*.amount' => 'required_with:split_payments|numeric|min:1',
            'split_payments.*.paid_amount' => 'required_with:split_payments|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['price'] * $item['qty'];
            }

            $splitMode = $request->split_mode ?? 'full';
            $orderNumber = 'TRX-' . date('Ymd') . '-' . rand(1000, 9999);
            $snapToken = null;

            // MODE 1 & 2: BAYAR PENUH ATAU PISAH PER MENU (1 METODE BAYAR)
            if ($splitMode !== 'by_amount') {
                $isMidtrans = $request->payment_method === 'midtrans';
                $status = $isMidtrans ? 'pending' : 'success';
                $changeAmount = ($request->payment_method === 'tunai') ? max(0, $request->paid_amount - $totalAmount) : 0;

                $transaction = Transaction::create([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'status' => $status,
                    'paid_amount' => $isMidtrans ? $totalAmount : $request->paid_amount,
                    'change_amount' => $changeAmount,
                    'note' => $request->note,
                ]);

                $itemDetails = [];
                foreach ($request->items as $item) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['id'],
                        'product_name' => $item['name'],
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'subtotal' => $item['price'] * $item['qty'],
                    ]);

                    $itemDetails[] = [
                        'id' => (string) $item['id'],
                        'price' => (int) $item['price'],
                        'quantity' => (int) $item['qty'],
                        'name' => substr($item['name'], 0, 50),
                    ];
                }

                if ($isMidtrans) {
                    $snapToken = $this->generateSnapToken($orderNumber, $totalAmount, $itemDetails);
                    $transaction->update(['snap_token' => $snapToken]);
                }
            }
            // MODE 3: BAGI RATA / NOMINAL (MULTI-METODE DALAM 1 NOTA)
            else {
                $splitPayments = $request->split_payments ?? [];
                $allocatedSum = collect($splitPayments)->sum('amount');

                if ((int) $allocatedSum !== (int) $totalAmount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Total pembagian tagihan tidak sesuai dengan total belanja.'
                    ], 422);
                }

                $totalPaid = 0;
                $totalChange = 0;
                $hasPendingMidtrans = false;

                foreach ($splitPayments as $sp) {
                    $change = ($sp['payment_method'] === 'tunai') ? max(0, $sp['paid_amount'] - $sp['amount']) : 0;
                    $totalPaid += $sp['paid_amount'];
                    $totalChange += $change;
                    if ($sp['payment_method'] === 'midtrans') {
                        $hasPendingMidtrans = true;
                    }
                }

                $transaction = Transaction::create([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'payment_method' => 'split',
                    'status' => $hasPendingMidtrans ? 'pending' : 'success',
                    'paid_amount' => $totalPaid,
                    'change_amount' => $totalChange,
                    'note' => $request->note,
                ]);

                foreach ($request->items as $item) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['id'],
                        'product_name' => $item['name'],
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'subtotal' => $item['price'] * $item['qty'],
                    ]);
                }

                foreach ($splitPayments as $index => $sp) {
                    $isSpMidtrans = $sp['payment_method'] === 'midtrans';
                    $spOrderNumber = $orderNumber . '-P' . ($index + 1);
                    $spChange = ($sp['payment_method'] === 'tunai') ? max(0, $sp['paid_amount'] - $sp['amount']) : 0;
                    $spSnapToken = null;

                    if ($isSpMidtrans) {
                        $spSnapToken = $this->generateSnapToken($spOrderNumber, $sp['amount'], [[
                            'id' => 'SPLIT-' . ($index + 1),
                            'price' => (int) $sp['amount'],
                            'quantity' => 1,
                            'name' => substr('Split Bill (' . $sp['payer_name'] . ')', 0, 50),
                        ]]);
                        $snapToken = $spSnapToken;
                    }

                    TransactionPayment::create([
                        'transaction_id' => $transaction->id,
                        'order_number' => $spOrderNumber,
                        'payer_name' => $sp['payer_name'],
                        'payment_method' => $sp['payment_method'],
                        'amount' => $sp['amount'],
                        'paid_amount' => $isSpMidtrans ? $sp['amount'] : $sp['paid_amount'],
                        'change_amount' => $spChange,
                        'status' => $isSpMidtrans ? 'pending' : 'success',
                        'snap_token' => $spSnapToken,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'order_number' => $orderNumber,
                'snap_token' => $snapToken,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generateSnapToken($orderId, $grossAmount, $itemDetails)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => Auth::user()->name ?? 'Kasir Warkop',
                'email' => Auth::user()->email ?? 'kasir@warkop.local',
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function midtransCallback(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);

        try {
            $notif = new Notification();
            $transactionStatus = $notif->transaction_status;
            $orderId = $notif->order_id;
            $fraud = $notif->fraud_status;

            $newStatus = 'pending';
            if ($transactionStatus == 'capture') {
                $newStatus = ($fraud == 'accept') ? 'success' : 'pending';
            } elseif ($transactionStatus == 'settlement') {
                $newStatus = 'success';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $newStatus = 'failed';
            }

            if (str_contains($orderId, '-P')) {
                $splitPayment = TransactionPayment::where('order_number', $orderId)->first();
                if ($splitPayment) {
                    $splitPayment->update(['status' => $newStatus]);
                    $parentTrx = $splitPayment->transaction;
                    $stillPending = $parentTrx->payments()->where('status', '!=', 'success')->exists();
                    if (!$stillPending) {
                        $parentTrx->update(['status' => 'success']);
                    }
                }
                return response()->json(['message' => 'Split callback processed']);
            }

            $transaction = Transaction::where('order_number', $orderId)->first();
            if (!$transaction) {
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            $transaction->update(['status' => $newStatus]);
            return response()->json(['message' => 'Callback processed']);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function history(Request $request)
    {
        $query = Transaction::with(['user', 'details', 'payments'])->latest();

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $transactions = $query->paginate(10)->withQueryString();
        return view('transactions.history', compact('transactions'));
    }

    public function show($id)
    {
    $transaction = Transaction::with(['user', 'details', 'payments'])->findOrFail($id);

    return view('transactions.show', compact('transaction'));
    }
}