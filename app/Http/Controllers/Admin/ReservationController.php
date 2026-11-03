<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class ReservationController extends Controller
{
    public function index(): View { return view('admin.reservations.index', ['reservations' => Reservation::query()->latest()->paginate(20)]); }
    public function create(): View { return view('admin.reservations.create'); }
    public function store(ReservationRequest $request): RedirectResponse
    {
        Reservation::create($request->validated());
        return to_route('admin.reservations.index')->with('success', 'Reservasi berhasil dibuat.');
    }
    public function show(Reservation $reservation): View { return view('admin.reservations.show', ['reservation' => $reservation]); }
    public function edit(Reservation $reservation): View { return view('admin.reservations.edit', ['reservation' => $reservation]); }
    public function update(ReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update($request->validated());
        return to_route('admin.reservations.index')->with('success', 'Reservasi berhasil diperbarui.');
    }
    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();
        return to_route('admin.reservations.index')->with('success', 'Reservasi berhasil dihapus.');
    }
}
