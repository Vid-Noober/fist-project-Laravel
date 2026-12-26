<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('backend.bookings.index', [
            'bookings' => Booking::with(['user', 'room.roomType'])->latest()->get(),
        ]);
    }

    public function decide(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,declined'],
            'decision_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($booking->status !== 'pending' || ! $booking->customer_confirmed_at) {
            return back()->withErrors([
                'booking' => 'Only customer-confirmed pending bookings can be reviewed.',
            ]);
        }

        if ($data['status'] === 'approved') {
            $roomIsBusy = Booking::query()
                ->where('room_id', $booking->room_id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('check_in', '<', $booking->check_out)
                ->whereDate('check_out', '>', $booking->check_in)
                ->exists();

            if ($roomIsBusy) {
                return back()->withErrors([
                    'booking' => 'This room has another overlapping booking. Decline the conflicting request first.',
                ]);
            }
        }

        $booking->status = $data['status'];
        $booking->decision_note = $data['decision_note'] ?? null;
        $booking->save();
        $booking->load(['user', 'room.roomType']);

        $decision = $data['status'] === 'approved' ? 'approved' : 'declined';
        $customerEmail = $booking->customer_email ?: $booking->user->email;
        $note = $booking->decision_note ? "\n\nOwner note: {$booking->decision_note}" : '';

        Mail::raw(
            "Hello {$booking->user->name},\n\nYour booking request has been {$decision}.\n\nRoom: {$booking->room->title}\nCheck-in: {$booking->check_in->format('M j, Y')}\nCheck-out: {$booking->check_out->format('M j, Y')}{$note}",
            fn ($message) => $message
                ->to($customerEmail)
                ->subject("Your booking request was {$decision}")
        );

        return redirect()
            ->route('backend.bookings.index')
            ->with('success', "Booking {$decision}; the customer was emailed.");
    }
}
