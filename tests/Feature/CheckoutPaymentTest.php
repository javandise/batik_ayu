<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class CheckoutPaymentTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.rajaongkir.key' => 'test-key',
            'services.rajaongkir.origin' => '501',
            'services.rajaongkir.base_url' => 'https://rajaongkir.test/api/v1',
            'services.duitku.merchant_code' => 'D0001',
            'services.duitku.api_key' => 'secret-key',
            'services.duitku.base_url' => 'https://duitku.test/api/merchant',
            'services.duitku.payment_method' => 'VC',
            'services.duitku.expiry_minutes' => 1440,
        ]);

        $this->product = Product::create([
            'slug' => 'batik-uji',
            'name' => 'Batik Uji',
            'price' => 500000,
            'stock' => 5,
            'process' => 'tulis_alus',
            'weight_grams' => 450,
            'images' => [],
            'is_active' => true,
        ]);
    }

    private function fakeShipping(): void
    {
        Http::fake([
            'rajaongkir.test/api/v1/destination/domestic-destination*' => Http::response([
                'meta' => ['message' => 'OK', 'code' => 200, 'status' => 'success'],
                'data' => [[
                    'id' => 1234,
                    'label' => 'Kebayoran Baru, Jakarta Selatan, DKI Jakarta',
                    'province_name' => 'DKI Jakarta',
                    'city_name' => 'Jakarta Selatan',
                    'district_name' => 'Kebayoran Baru',
                    'subdistrict_name' => 'Senayan',
                    'zip_code' => '12190',
                ]],
            ]),
            'rajaongkir.test/api/v1/calculate/domestic-cost' => Http::response([
                'meta' => ['message' => 'OK', 'code' => 200, 'status' => 'success'],
                'data' => [[
                    'name' => 'JNE',
                    'code' => 'jne',
                    'service' => 'REG',
                    'description' => 'Layanan Reguler',
                    'cost' => 24000,
                    'etd' => '2-3',
                ]],
            ]),
            'duitku.test/api/merchant/v2/inquiry' => Http::response([
                'merchantCode' => 'D0001',
                'reference' => 'R1',
                'paymentUrl' => 'https://pay.test/1',
                'amount' => 524000,
                'statusCode' => '00',
                'statusMessage' => 'SUCCESS',
            ]),
        ]);
    }

    private function withCart(): self
    {
        return $this->withSession(['cart' => [$this->product->id => ['quantity' => 1, 'variant' => null]]]);
    }

    private function checkoutPayload(string $token, string $courier = 'jne-REG'): array
    {
        return [
            'customer_name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Senayan 1',
            'shipping_destination_id' => 1234,
            'shipping_city' => 'Jakarta Selatan',
            'shipping_postal_code' => '12190',
            'courier' => $courier,
            'checkout_token' => $token,
        ];
    }

    private function obtainToken(): string
    {
        $response = $this->withCart()->get('/checkout?city=Jakarta&destination=1234')->assertOk();

        $cached = cache()->get('checkout-token:'.session()->getId());
        $this->assertIsArray($cached);
        $this->assertSame(40, strlen($cached['token']));

        $this->withCookie(config('session.cookie'), session()->getId());

        return $cached['token'];
    }

    public function test_checkout_uses_server_courier_price_for_total(): void
    {
        $this->fakeShipping();
        $token = $this->obtainToken();

        $this->withCart()
            ->post('/checkout', $this->checkoutPayload($token) + ['shipping_cost' => 1])
            ->assertRedirect(route('payment.pay', ['number' => Order::query()->latest('id')->value('number') ?? 'x']));

        $order = Order::query()->latest('id')->firstOrFail();
        $this->get(route('payment.pay', ['number' => $order->number]));

        $order->refresh();
        $this->assertSame(24000, (int) $order->shipping_cost);
        $this->assertSame(500000 + 24000, (int) $order->total);
        $this->assertSame('jne-REG', $order->courier);
        $this->assertSame('Jakarta Selatan', $order->shipping_city);
        $this->assertSame('12190', $order->shipping_postal_code);
        $this->assertSame('https://pay.test/1', $order->payment_url);
        $this->assertSame('R1', $order->payment_reference);

        Http::assertSent(fn (HttpRequest $request): bool => str_ends_with($request->url(), 'calculate/domestic-cost')
            && (string) $request['weight'] === '450'
            && (string) $request['destination'] === '1234');
    }

    public function test_checkout_rejects_unknown_courier(): void
    {
        $this->fakeShipping();
        $token = $this->obtainToken();

        $this->withCart()
            ->post('/checkout', $this->checkoutPayload($token, 'pos-REG'))
            ->assertSessionHasErrors('courier');

        $this->assertSame(0, Order::query()->count());
    }

    public function test_checkout_rejects_forged_token(): void
    {
        $this->fakeShipping();
        $this->obtainToken();

        $this->withCart()
            ->post('/checkout', $this->checkoutPayload(str_repeat('a', 40)))
            ->assertSessionHasErrors('courier');

        $this->assertSame(0, Order::query()->count());
    }

    public function test_duitku_callback_marks_order_paid(): void
    {
        Http::fake([
            'duitku.test/api/merchant/transactionStatus' => Http::response([
                'merchantCode' => 'D0001',
                'amount' => '524000',
                'merchantOrderId' => 'ORD-TEST-1',
                'reference' => 'R1',
                'statusCode' => '00',
                'statusMessage' => 'SUCCESS',
            ]),
        ]);

        $order = $this->makeOrder();

        $this->post('/pembayaran/callback', [
            'merchantCode' => 'D0001',
            'amount' => (string) $order->total,
            'merchantOrderId' => $order->number,
            'resultCode' => '00',
            'reference' => 'R1',
            'signature' => hash_hmac('sha256', 'D0001'.$order->total.$order->number, 'secret-key'),
        ])->assertOk();

        $order->refresh();
        $this->assertSame('dibayar', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame('R1', $order->payment_reference);
    }

    public function test_duitku_callback_rejects_bad_signature(): void
    {
        Http::fake();

        $order = $this->makeOrder();

        $this->post('/pembayaran/callback', [
            'merchantCode' => 'D0001',
            'amount' => (string) $order->total,
            'merchantOrderId' => $order->number,
            'resultCode' => '00',
            'reference' => 'R1',
            'signature' => 'bad',
        ])->assertForbidden();

        $this->assertSame('menunggu_pembayaran', $order->refresh()->status);
        Http::assertNothingSent();
    }

    public function test_checkout_page_renders_without_api_keys(): void
    {
        config(['services.rajaongkir.key' => null]);
        Http::fake();

        $this->withCart()
            ->get('/checkout')
            ->assertOk()
            ->assertSee('Ongkir belum tersedia', false);

        Http::assertNothingSent();
    }

    private function makeOrder(): Order
    {
        return Order::create([
            'number' => 'ORD-TEST-1',
            'customer_name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Senayan 1',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_postal_code' => '12190',
            'courier' => 'jne-REG',
            'shipping_cost' => 24000,
            'subtotal' => 500000,
            'total' => 524000,
            'status' => 'menunggu_pembayaran',
        ]);
    }
}
