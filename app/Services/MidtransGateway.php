<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;
use RuntimeException;

class MidtransGateway
{
    private function configure(): void
    {
        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        if (!$serverKey || !$clientKey) {
            throw new RuntimeException('Kredensial Midtrans Sandbox belum dikonfigurasi.');
        }

        Config::$serverKey = $serverKey;
        Config::$clientKey = $clientKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(array $parameters): string
    {
        $this->configure();

        return Snap::getSnapToken($parameters);
    }

    public function status(string $orderNumber): array
    {
        $this->configure();

        return (array) MidtransTransaction::status($orderNumber);
    }
}
