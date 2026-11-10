<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\MidtransGateway;
use App\Services\MidtransPaymentStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Throwable;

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

    public function storeTransaction(Request $request, MidtransGateway $midtrans): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100'],
            'payment_method' => ['required', 'in:tunai,midtrans'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $products = Product::whereIn('id', array_column($validated['items'], 'id'))
            ->get()->keyBy('id');

        $details = [];
        $total = 0;

        foreach ($validated['items'] as $item) {
            $product = $products->get($item['id']);
            if (!$product || $product->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'items' => ['Salah satu menu sudah tidak tersedia. Muat ulang halaman kasir.'],
                ]);
            }

            $price = (int) $product->price; // Tidak percaya harga atau nama yang dikirim browser.
            if ($price <= 0) {
                throw ValidationException::withMessages(['items' => ['Harga menu belum valid.']]);
            }

            $subtotal = $price * (int) $item['qty'];
            $total += $subtotal;
            $details[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $price,
                'qty' => (int) $item['qty'],
                'subtotal' => $subtotal,
            ];
        }

        if ($total <= 0 || $total > 2_000_000_000) {
            throw ValidationException::withMessages(['items' => ['Total transaksi tidak valid.']]);
        }

        $method = $validated['payment_method'];
        $paidAmount = $method === 'tunai'
            ? (int) ($validated['paid_amount'] ?? 0)
            : ($method === 'midtrans' ? 0 : $total);

        if ($method === 'tunai' && $paidAmount < $total) {
            throw ValidationException::withMessages(['paid_amount' => ['Uang diterima kurang dari total tagihan.']]);
        }

        $orderNumber = 'TRX-'.now()->format('YmdHis').'-'.strtoupper(Str::random(8));

        $transaction = DB::transaction(function () use ($request, $orderNumber, $total, $method, $paidAmount, $details, $validated) {
            $transaction = Transaction::create([
                'order_number' => $orderNumber,
                'user_id' => $request->user()->id,
                'total_amount' => $total,
                'payment_method' => $method,
                'status' => $method === 'midtrans' ? 'pending' : 'success',
                'paid_amount' => $paidAmount,
                'change_amount' => $method === 'tunai' ? $paidAmount - $total : 0,
                'note' => $validated['note'] ?? null,
            ]);

            $transaction->details()->createMany($details);

            return $transaction;
        });

        $snapToken = null;
        if ($method === 'midtrans') {
            try {
                $snapToken = $midtrans->createSnapToken([
                    'transaction_details' => [
                        'order_id' => $orderNumber,
                        'gross_amount' => $total,
                    ],
                    'item_details' => array_map(static fn (array $item) => [
                        'id' => (string) $item['product_id'],
                        'price' => $item['price'],
                        'quantity' => $item['qty'],
                        'name' => Str::limit($item['product_name'], 50, ''),
                    ], $details),
                    'customer_details' => [
                        'first_name' => $request->user()->name,
                        'email' => $request->user()->email,
                    ],
                ]);
                $transaction->update(['snap_token' => $snapToken]);
            } catch (Throwable $e) {
                $transaction->update(['status' => 'failed']);
                Log::error('Midtrans gagal membuat token Snap', [
                    'order_number' => $orderNumber, 'error' => $e->getMessage(),
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat membuka Midtrans Sandbox. Periksa API key dan log Laravel.',
                ], 502);
            }
        }

        return response()->json([
            'success' => true,
            'order_number' => $orderNumber,
            'status' => $transaction->status,
            'snap_token' => $snapToken,
            'total_amount' => $total,
            'items' => array_map(static fn (array $item) => [
                'id' => $item['product_id'],
                'name' => $item['product_name'],
                'price' => $item['price'],
                'qty' => $item['qty'],
            ], $details),
        ]);
    }

    public function midtransCallback(Request $request, MidtransPaymentStatus $paymentStatus): JsonResponse
    {
        $payload = $request->all();
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $key) {
            if (!isset($payload[$key]) || !is_scalar($payload[$key])) {
                return response()->json(['message' => 'Notifikasi tidak lengkap.'], 400);
            }
        }

        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey) {
            Log::error('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
            return response()->json(['message' => 'Konfigurasi payment belum tersedia.'], 503);
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$serverKey);
        if (!hash_equals($expected, (string) $payload['signature_key'])) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $transaction = Transaction::where('order_number', $payload['order_id'])->first();
        if (!$transaction) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        try {
            $updated = $paymentStatus->apply($transaction, $payload);
            return response()->json(['message' => 'OK', 'status' => $updated->status]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (Throwable $e) {
            Log::error('Gagal memproses notifikasi Midtrans', [
                'order_number' => $transaction->order_number, 'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Gagal memproses callback.'], 500);
        }
    }

    public function transactionStatus(
        Request $request,
        Transaction $transaction,
        MidtransGateway $midtrans,
        MidtransPaymentStatus $paymentStatus
    ): JsonResponse {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        abort_unless($transaction->payment_method === 'midtrans', 404);

        $synced = false;
        if ($transaction->status === 'pending') {
            try {
                $remote = $midtrans->status($transaction->order_number);
                $transaction = $paymentStatus->apply($transaction, $remote);
                $synced = true;
            } catch (Throwable $e) {
                // Pada fase awal belum tentu Midtrans telah menerbitkan status transaksi.
                // Jangan menebak berhasil hanya dari callback browser.
                Log::notice('Belum dapat sinkronkan status Midtrans', [
                    'order_number' => $transaction->order_number, 'error' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'order_number' => $transaction->order_number,
            'status' => $transaction->fresh()->status,
            'synced' => $synced,
        ]);
    }

    public function history(Request $request)
    {
        $query = Transaction::with(['user', 'details'])->latest();

        if ($request->user()->isKasir()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%'.$request->search.'%');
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
}
