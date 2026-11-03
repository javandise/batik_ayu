<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class CheckoutController extends Controller
{
 public function index(Request $request): View
 {
  $cart = $request->session()->get('cart', []);
  $items = collect(is_array($cart) ? $cart : [])->map(fn ($line, $key): array => [
   'product' => Product::query()->where('is_active', true)->find($key),
   'quantity' => (int) ($line['quantity'] ?? 1),
   'variant' => $line['variant'] ?? null,
  ])->filter(fn (array $line): bool => $line['product'] !== null)->map(function (array $line): array {
   $line['subtotal'] = $line['product']->price * $line['quantity'];
   return $line;
  })->values();
  $couriers = [
   'jne-reg' => ['label' => 'JNE Express Reguler', 'price' => 24000, 'eta' => '2-4 hari'],
   'sicepat-best' => ['label' => 'SiCepat BEST Next Day', 'price' => 32000, 'eta' => '1 hari'],
   'jt-kayu' => ['label' => 'J&T Cargo Khusus Kayu', 'price' => 45000, 'eta' => '3-5 hari'],
   'paxel-wastra' => ['label' => 'Paxel Wastra Handling', 'price' => 38000, 'eta' => '2-3 hari'],
  ];
  return view('storefront.checkout', ['items' => $items, 'subtotal' => $items->sum(fn (array $line): int => $line['subtotal']), 'couriers' => $couriers, 'cartCount' => count($cart)]);
 }
}
