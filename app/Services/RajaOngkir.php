<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Throwable;

final class RajaOngkir
{
    public const COURIERS = ['jne', 'sicepat', 'jnt'];

    /**
     * @return list<array{id:int,label:string,province_name:string,city_name:string,district_name:string,subdistrict_name:string,zip_code:string}>
     */
    public function searchDestinations(string $query, int $limit = 10): array
    {
        if (! $this->available() || trim($query) === '') {
            return [];
        }

        try {
            $response = $this->client()->get('destination/domestic-destination', [
                'search' => $query,
                'limit' => $limit,
                'offset' => 0,
            ]);
        } catch (Throwable) {
            return [];
        }

        if (! $response->successful() || ! is_array($response->json('data'))) {
            return [];
        }

        return array_values(array_map(fn (array $row): array => [
            'id' => (int) ($row['id'] ?? 0),
            'label' => (string) ($row['label'] ?? $row['city_name'] ?? ''),
            'province_name' => (string) ($row['province_name'] ?? ''),
            'city_name' => (string) ($row['city_name'] ?? ''),
            'district_name' => (string) ($row['district_name'] ?? ''),
            'subdistrict_name' => (string) ($row['subdistrict_name'] ?? ''),
            'zip_code' => (string) ($row['zip_code'] ?? ''),
        ], array_filter($response->json('data'), 'is_array')));
    }

    /**
     * @return list<array{code:string,name:string,service:string,description:string|null,cost:int,etd:string|null,label:string}>
     */
    public function domesticCost(int $destinationId, int $weightGrams): array
    {
        if (! $this->available() || $destinationId < 1) {
            return [];
        }

        $rates = [];

        foreach (self::COURIERS as $courier) {
            try {
                $response = $this->client()->asForm()->post('calculate/domestic-cost', [
                    'origin' => config('services.rajaongkir.origin'),
                    'destination' => $destinationId,
                    'weight' => max(1, $weightGrams),
                    'courier' => $courier,
                    'price' => 'lowest',
                ]);
            } catch (Throwable) {
                continue;
            }

            if (! $response->successful() || ! is_array($response->json('data'))) {
                continue;
            }

            foreach ($response->json('data') as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $name = (string) ($row['name'] ?? '');
                $service = (string) ($row['service'] ?? '');

                $rates[] = [
                    'code' => $courier.'-'.$service,
                    'name' => $name,
                    'service' => $service,
                    'description' => $row['description'] ?? null,
                    'cost' => (int) ($row['cost'] ?? 0),
                    'etd' => isset($row['etd']) && $row['etd'] !== '' ? (string) $row['etd'] : null,
                    'label' => trim($name.' '.$service),
                ];
            }
        }

        return array_values(array_filter($rates, fn (array $rate): bool => $rate['cost'] > 0 && $rate['service'] !== ''));
    }

    public function available(): bool
    {
        return filled(config('services.rajaongkir.key')) && filled(config('services.rajaongkir.origin'));
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl((string) config('services.rajaongkir.base_url'))
            ->withHeaders(['key' => config('services.rajaongkir.key')])
            ->acceptJson()
            ->timeout(10);
    }
}
