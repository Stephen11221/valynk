<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterclassBooking;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MasterclassPaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.masterclass-payments', [
            'orders' => MasterclassBooking::query()->whereIn('status', ['pending', 'paid'])->latest()->paginate(20),
            'plans' => config('masterclasses.plans'),
            'methods' => config('masterclasses.methods'),
        ]);
    }

    public function verify(Request $request, MasterclassBooking $booking): RedirectResponse
    {
        if (is_string($request->input('reference'))) {
            $request->merge(['reference' => Str::upper($request->input('reference'))]);
        }
        $validated = $request->validate([
            'method' => ['required', 'string'],
            'reference' => ['required', 'string', 'max:80', 'regex:/^[A-Z0-9][A-Z0-9 ._\/-]*$/'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($booking, $validated): void {
                $booking->refreshForUpdate();
                abort_unless($booking->status === 'pending', 409);
                abort_unless($booking->payment_method === $validated['method'], 409, 'The selected payment method has changed.');

                if ($booking->amount !== (int) $validated['amount']) {
                    throw ValidationException::withMessages(['amount' => 'The received amount must match the booking total.']);
                }

                $booking->forceFill([
                    'status' => 'paid',
                    'payment_reference' => $validated['reference'],
                    'paid_at' => now(),
                    'expires_at' => now()->addYearNoOverflow(),
                    'access_code' => $booking->plan === 'group' ? 'VALYNK-'.Str::upper(Str::random(24)) : null,
                ])->save();
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            if (! MasterclassBooking::query()->where('payment_method', $validated['method'])
                ->where('payment_reference', $validated['reference'])->exists()) {
                throw $exception;
            }

            throw ValidationException::withMessages(['reference' => 'This payment reference has already been used.']);
        }

        return back()->with('status', 'Payment verified and booking activated.');
    }
}
