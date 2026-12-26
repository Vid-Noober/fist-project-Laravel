<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Response;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('bookings.create', [
            'rooms' => Room::with('roomType')->orderBy('title')->get(),
        ]);
    }

    public function mine(Request $request): View
    {
        return view('bookings.mine', [
            'bookings' => $request->user()
                ->bookings()
                ->with('room.roomType')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_email' => ['required', 'email', 'max:255'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:10'],
            'children' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $roomIsBusy = Booking::where('room_id', $data['room_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('check_in', '<', $data['check_out'])
            ->whereDate('check_out', '>', $data['check_in'])
            ->exists();

        if ($roomIsBusy) {
            return back()
                ->withErrors(['room_id' => 'That room is already requested for those dates.'])
                ->withInput();
        }

        $booking = $request->user()->bookings()->create($data);
        $booking->status = 'awaiting_customer_confirmation';
        $booking->save();
        $booking->load(['user', 'room.roomType']);

        $confirmationUrl = URL::temporarySignedRoute(
            'bookings.confirm',
            now()->addHours(24),
            ['booking' => $booking->id]
        );

        $roomName = $booking->room->title;
        $checkIn = $booking->check_in->format('M j, Y');
        $checkOut = $booking->check_out->format('M j, Y');

        Mail::raw(
            "Hello {$booking->user->name},\n\nPlease confirm your booking request using this link within 24 hours:\n{$confirmationUrl}\n\nRoom: {$roomName}\nCheck-in: {$checkIn}\nCheck-out: {$checkOut}\n\nThe owner will receive your request after you confirm it.",
            fn ($message) => $message
                ->to($booking->customer_email)
                ->subject('Confirm your booking request')
        );

        return redirect()
            ->route('bookings.create')
            ->with('success', 'Check your email and confirm the request. The owner will review it after you confirm.');
    }

    public function confirm(Request $request, Booking $booking): Response
    {
        if ($booking->status !== 'awaiting_customer_confirmation') {
            return response('This booking request was already confirmed or processed.');
        }

        $booking->load(['user', 'room.roomType']);

        $roomIsBusy = Booking::query()
            ->where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('check_in', '<', $booking->check_out)
            ->whereDate('check_out', '>', $booking->check_in)
            ->exists();

        if ($roomIsBusy) {
            $booking->status = 'declined';
            $booking->decision_note = 'The room is no longer available for those dates.';
            $booking->save();

            Mail::raw(
                "Hello {$booking->user->name},\n\nWe could not confirm your booking because the room is no longer available for those dates. Please submit a request for different dates or another room.",
                fn ($message) => $message
                    ->to($booking->customer_email ?: $booking->user->email)
                    ->subject('Your booking request could not be confirmed')
            );

            return response('Sorry, this room is no longer available for those dates. We have emailed you.');
        }

        $booking->customer_confirmed_at = now();
        $booking->status = 'pending';
        $booking->save();

        $roomName = $booking->room->title;
        $roomTypeName = $booking->room->roomType?->name ?? 'Unknown';
        $checkIn = $booking->check_in->format('M j, Y');
        $checkOut = $booking->check_out->format('M j, Y');
        $reviewUrl = route('backend.bookings.index');

        foreach (User::query()->where('role', 'owner')->pluck('email') as $ownerEmail) {
            Mail::raw(
                "A customer confirmed a booking request. Please sign in to approve or decline it.\n\nCustomer: {$booking->user->name} ({$booking->customer_email})\nRoom: {$roomName}\nRoom type: {$roomTypeName}\nCheck-in: {$checkIn}\nCheck-out: {$checkOut}\nStatus: Pending\n\nReview booking: {$reviewUrl}",
                fn ($message) => $message
                    ->to($ownerEmail)
                    ->subject('A confirmed booking needs your review')
            );
        }

        return response('Your booking request is confirmed and has been sent to the owner for review.');
    }
}
