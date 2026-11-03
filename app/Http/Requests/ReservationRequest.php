<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'visit_date' => ['required', 'date'],
            'visit_time' => ['required', 'string', 'max:20'],
            'guests' => ['required', 'integer', 'min:1', 'max:100'],
            'message' => ['nullable', 'string', 'max:2000'],
            'status' => ['sometimes', 'string', Rule::in(['baru', 'dikonfirmasi', 'selesai', 'dibatalkan'])],
        ];
    }
}
