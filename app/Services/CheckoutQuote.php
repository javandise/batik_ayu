<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class CheckoutQuote
{
    public function __construct(private RajaOngkir $rajaongkir, private Cart $cart) {}

    /**
     * @return list<array{id:int,label:string,city_name:string,zip_code:string}>
     */
    public function search(string $city): array
    {
        return array_values(array_values(array_filter(
            $this->rajaongkir->searchDestinations($city),
            fn (array $row): bool => $row['city_name'] !== '' && $row['zip_code'] !== ''
        )));
    }

    /**
     * @return list<array{code:string,label:string,cost:int,etd:?string}>
     */
    public function couriers(int $destinationId): array
    {
        return array_map(fn (array $rate): array => [
            'code' => $rate['code'],
            'label' => $rate['label'],
            'cost' => $rate['cost'],
            'etd' => $rate['etd'],
        ], $this->rajaongkir->domesticCost($destinationId, $this->cart->totalWeightGrams()));
    }

    /**
     * @param  array{id:int,label:string,city_name:string,zip_code:string}  $destination
     */
    public function token(array $destination): string
    {
        $token = Str::random(40);

        Cache::put($this->cacheKey(), ['token' => $token, 'destination' => $destination], now()->addMinutes(30));

        return $token;
    }

    /**
     * @return array{destination: array{id:int,label:string,city_name:string,zip_code:string}, courier: array{code:string,label:string,cost:int,etd:?string}}|null
     */
    public function resolve(string $token, string $courierCode, int $shippingDestinationId): ?array
    {
        $cached = Cache::get($this->cacheKey());

        if (! is_array($cached) || ! isset($cached['token'], $cached['destination']) || ! is_array($cached['destination'])) {
            return null;
        }

        if (! hash_equals((string) $cached['token'], $token)) {
            return null;
        }

        if ((int) ($cached['destination']['id'] ?? 0) !== $shippingDestinationId) {
            return null;
        }

        $courier = collect($this->couriers($shippingDestinationId))->firstWhere('code', $courierCode);

        if ($courier === null) {
            return null;
        }

        return ['destination' => $cached['destination'], 'courier' => $courier];
    }

    private function cacheKey(): string
    {
        return 'checkout-token:'.session()->id();
    }
}
