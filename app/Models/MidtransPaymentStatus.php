<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Semua perubahan status Midtrans harus berasal dari webhook terverifikasi atau Status API. */
class MidtransPaymentStatus
{
    public function apply(Transaction $transaction, array $payload): Transaction
    {
        $orderId = $payload['order_id'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;

        if (!is_string($orderId) || $orderId !== $transaction->order_number) {
            throw new InvalidArgumentException('Nomor transaksi tidak sesuai.');
        }

        // Midtrans mengembalikan IDR sebagai mis. "15000.00"; tidak boleh ada pecahan rupiah.
        if ((!is_string($grossAmount) && !is_int($grossAmount)) ||
            !preg_match('/^\d+(?:\.0{1,2})?$/', (string) $grossAmount) ||
            (int) explode('.', (string) $grossAmount)[0] !== (int) $transaction->total_amount) {
            throw new InvalidArgumentException('Nominal notifikasi tidak sesuai dengan transaksi.');
        }

        if ($transaction->payment_method !== 'midtrans') {
            throw new InvalidArgumentException('Transaksi ini bukan transaksi Midtrans.');
        }

        $status = (string) ($payload['transaction_status'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $fraud = strtolower((string) ($payload['fraud_status'] ?? 'accept'));

        $next = match ($status) {
            'settlement', 'capture' => $statusCode === '200' && $fraud === 'accept' ? 'success' : 'pending',
            'pending', 'authorize' => 'pending',
            'deny', 'cancel', 'expire', 'failure' => 'failed',
            'refund', 'partial_refund', 'chargeback', 'partial_chargeback' => 'refunded',
            default => null,
        };

        if ($next === null) {
            return $transaction->fresh(); // Abaikan status yang tidak dikenal.
        }

        return DB::transaction(function () use ($transaction, $next) {
            $locked = Transaction::whereKey($transaction->getKey())->lockForUpdate()->firstOrFail();

            // Notifikasi pending/gagal yang terlambat tidak boleh membatalkan pembayaran sukses.
            // Refund/chargeback dari Midtrans masih dapat mengubah transaksi sukses.
            if ($locked->status === 'refunded' ||
                ($locked->status === 'success' && $next !== 'refunded') ||
                ($locked->status === 'failed' && $next === 'pending')) {
                return $locked;
            }

            if ($locked->status !== $next) {
                $locked->status = $next;
                $locked->paid_amount = $next === 'success' ? $locked->total_amount : 0;
                $locked->change_amount = 0;
                $locked->save();
            }

            return $locked;
        });
    }
}
