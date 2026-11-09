<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Cart;
use App\Services\CheckoutQuote;
use App\Services\RajaOngkir;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class CheckoutController extends Controller
{
    public function index(Request $request): View
    {
        $cart = app(Cart::class);
        $items = $cart->items();

        $quote = app(CheckoutQuote::class);
        $city = $request->string('city')->toString();
        $destinations = $quote->search($city);

        $tokenRow = collect($destinations)->firstWhere('id', $request->integer('destination'));
        $couriers = $tokenRow !== null ? $quote->couriers($tokenRow['id']) : [];

        return view('storefront.checkout', [
            'items' => $items,
            'subtotal' => $cart->subtotal($items),
            'weight' => $cart->totalWeightGrams($items),
            'destinations' => $destinations,
            'city' => $city,
            'tokenRow' => $tokenRow,
            'token' => $tokenRow !== null ? $quote->token($tokenRow) : null,
            'couriers' => $couriers,
            'unavailable' => ! app(RajaOngkir::class)->available(),
            'cartCount' => $cart->count($items),
        ]);
    }
}
