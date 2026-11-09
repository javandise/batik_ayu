<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

final class Duitku
{
    /**
     * @return array{paymentUrl:string,reference:string}
     */
    public function inquiry(Order $order, string $returnUrl, string $callbackUrl): array
    {
        $merchantCode = (string) config('services.duitku.merchant_code');
        $apiKey = (string) config('services.duitku.api_key');

        $items = $order->items()->get()->map(fn ($item): array => [
            'name' => Str::limit($item->product_name, 50, ''),
            'price' => (int) $item->unit_price,
            'quantity' => (int) $item->quantity,
        ])->all();

        if ((int) $order->shipping_cost > 0) {
            $items[] = [
                'name' => Str::limit('Ongkir '.$order->courier, 50, ''),
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
            ];
        }

        $response = Http::baseUrl((string) config('services.duitku.base_url'))
            ->acceptJson()
            ->timeout(15)
            ->post('v2/inquiry', [
                'merchantCode' => $merchantCode,
                'paymentAmount' => (int) $order->total,
                'paymentMethod' => (string) config('services.duitku.payment_method'),
                'merchantOrderId' => $order->number,
                'productDetails' => 'Pesanan '.$order->number,
                'email' => $order->email,
                'phoneNumber' => (string) $order->phone,
                'customerVaName' => Str::limit($order->customer_name, 20, ''),
                'itemDetails' => $items,
                'customerDetail' => [
                    'firstName' => Str::limit($order->customer_name, 50, ''),
                    'lastName' => '-',
                    'email' => $order->email,
                    'phoneNumber' => (string) $order->phone,
                    'billingAddress' => $this->address($order),
                    'shippingAddress' => $this->address($order),
                ],
                'callbackUrl' => $callbackUrl,
                'returnUrl' => $returnUrl,
                'expiryPeriod' => (int) config('services.duitku.expiry_minutes'),
                'signature' => hash_hmac('sha256', $merchantCode.$order->number.$order->total, $apiKey),
            ]);

        $paymentUrl = (string) ($response->json('paymentUrl') ?? '');

        if (! $response->successful() || $response->json('statusCode') !== '00' || $paymentUrl === '') {
            throw new RuntimeException('Duitku inquiry gagal: '.($response->json('statusMessage') ?? $response->body()));
        }

        return [
            'paymentUrl' => $paymentUrl,
            'reference' => (string) ($response->json('reference') ?? ''),
        ];
    }

    public function verifyCallback(array $payload): bool
    {
        $signature = (string) ($payload['signature'] ?? '');
        $merchantCode = (string) ($payload['merchantCode'] ?? '');
        $amount = (string) ($payload['amount'] ?? '');
        $merchantOrderId = (string) ($payload['merchantOrderId'] ?? '');

        if ($signature === '' || $merchantCode === '' || $amount === '' || $merchantOrderId === '') {
            return false;
        }

        if ($merchantCode !== (string) config('services.duitku.merchant_code')) {
            return false;
        }

        return hash_equals(
            hash_hmac('sha256', $merchantCode.$amount.$merchantOrderId, (string) config('services.duitku.api_key')),
            $signature,
        );
    }

    public function transactionStatus(string $merchantOrderId): ?string
    {
        $merchantCode = (string) config('services.duitku.merchant_code');

        $response = Http::baseUrl((string) config('services.duitku.base_url'))
            ->acceptJson()
            ->timeout(15)
            ->post('transactionStatus', [
                'merchantCode' => $merchantCode,
                'merchantOrderId' => $merchantOrderId,
                'signature' => hash_hmac('sha256', $merchantCode.$merchantOrderId, (string) config('services.duitku.api_key')),
            ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json('statusCode');
    }

    public function available(): bool
    {
        return filled(config('services.duitku.merchant_code')) && filled(config('services.duitku.api_key'));
    }

    /**
     * @return array{firstName:string,lastName:string,address:string,city:string,postalCode:string,phone:string,countryCode:string}
     */
    private function address(Order $order): array
    {
        return [
            'firstName' => Str::limit($order->customer_name, 50, ''),
            'lastName' => '-',
            'address' => (string) $order->shipping_address,
            'city' => (string) $order->shipping_city,
            'postalCode' => (string) $order->shipping_postal_code,
            'phone' => (string) $order->phone,
            'countryCode' => 'ID',
        ];
    }
}
