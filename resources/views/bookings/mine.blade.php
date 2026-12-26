@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">My Bookings</h1>
            <p class="text-muted mb-0">View your booking requests and their current status.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">Request a Booking</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($bookings as $booking)
        @php
            [$statusLabel, $statusClass] = match ($booking->status) {
                'awaiting_customer_confirmation' => ['Waiting for your email confirmation', 'bg-warning text-dark'],
                'pending' => ['Waiting for owner approval', 'bg-info text-dark'],
                'approved' => ['Approved', 'bg-success'],
                'declined' => ['Declined', 'bg-danger'],
                default => [ucfirst($booking->status), 'bg-secondary'],
            };
        @endphp

        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h5 class="card-title mb-1">{{ $booking->room->title }}</h5>
                        <p class="text-muted mb-2">{{ $booking->room->roomType?->name ?? 'Unknown room type' }}</p>
                    </div>
                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>

                <p class="mb-1">
                    <strong>Dates:</strong>
                    {{ $booking->check_in->format('M j, Y') }} – {{ $booking->check_out->format('M j, Y') }}
                </p>
                <p class="mb-1">
                    <strong>Guests:</strong> {{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)
                </p>
                <p class="mb-1"><strong>Updates email:</strong> {{ $booking->customer_email ?: auth()->user()->email }}</p>

                @if ($booking->decision_note)
                    <p class="mb-0 mt-2"><strong>Owner note:</strong> {{ $booking->decision_note }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">You don’t have any bookings yet.</div>
    @endforelse

    {{ $bookings->links() }}
</div>
@endsection
