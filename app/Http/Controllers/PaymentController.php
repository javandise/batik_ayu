<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Duitku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use RuntimeException;

final class PaymentController extends Controller
{
    public function pay(string $number, Duitku $duitku): RedirectResponse
    {
        $order = Order::query()->where('number', $number)->firstOrFail();

        if ($order->status !== 'menunggu_pembayaran') {
            return to_route('storefront.order', ['number' => $order->number]);
        }

        $fresh = $order->updated_at !== null
            && $order->updated_at->gt(now()->subMinutes((int) config('services.duitku.expiry_minutes')));

        if (filled($order->payment_url) && $fresh) {
            return redirect()->away($order->payment_url);
        }

        if (! $duitku->available()) {
            return to_route('storefront.order', ['number' => $order->number])
                ->with('status', 'Pembayaran online belum aktif.');
        }

        try {
            $result = $duitku->inquiry($order, route('payment.return'), route('payment.callback'));
        } catch (RuntimeException) {
            return back()->with('status', 'Gagal menyiapkan pembayaran, coba lagi.');
        }

        $order->update([
            'payment_url' => $result['paymentUrl'],
            'payment_reference' => $result['reference'],
            'payment_method' => config('services.duitku.payment_method'),
        ]);

        return redirect()->away($result['paymentUrl']);
    }

    public function return(Request $request): RedirectResponse
    {
        $number = (string) $request->string('merchantOrderId')->toString();

        $order = $number !== '' ? Order::query()->where('number', $number)->first() : null;

        if ($order === null) {
            return to_route('home');
        }

        $message = match ($request->string('resultCode')->toString()) {
            '00' => 'Pembayaran berhasil.',
            '01' => 'Pembayaran dibatalkan.',
            default => 'Menunggu pembayaran.',
        };

        return to_route('storefront.order', ['number' => $order->number])->with('status', $message);
    }

    public function callback(Request $request, Duitku $duitku): Response
    {
        $payload = $request->all();

        if (! $duitku->verifyCallback($payload)) {
            abort(403);
        }

        $order = Order::query()->where('number', (string) $payload['merchantOrderId'])->first();

        if ($order === null) {
            return response('OK', 200);
        }

        if ((int) $payload['amount'] !== (int) $order->total) {
            abort(400);
        }

        if (($payload['resultCode'] ?? '') === '00' && $duitku->transactionStatus($order->number) === '00') {
            $order->update([
                'status' => 'dibayar',
                'paid_at' => now(),
                'payment_reference' => $payload['reference'] ?? $order->payment_reference,
            ]);
        }

        return response('OK', 200);
    }
}
