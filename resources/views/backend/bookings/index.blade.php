@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Owner Review</h6>
            <h1 class="mb-0">Booking Requests</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Dates</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th>Owner action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                {{ $booking->user->name }}<br>
                                <small>{{ $booking->customer_email ?: $booking->user->email }}</small>
                            </td>
                            <td>
                                {{ $booking->room->title }}<br>
                                <small>{{ $booking->room->roomType?->name ?? 'Unknown type' }}</small>
                            </td>
                            <td>{{ $booking->check_in->format('M j, Y') }} – {{ $booking->check_out->format('M j, Y') }}</td>
                            <td>{{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)</td>
                            <td>
                                {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                @if ($booking->decision_note)
                                    <br><small>{{ $booking->decision_note }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($booking->status === 'pending' && $booking->customer_confirmed_at)
                                    <form method="POST" action="{{ route('backend.bookings.decide', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label for="decision_note_{{ $booking->id }}" class="form-label">Note (optional)</label>
                                        <input type="text" name="decision_note" id="decision_note_{{ $booking->id }}"
                                               class="form-control form-control-sm mb-2" maxlength="1000">
                                        <button type="submit" name="status" value="approved" class="btn btn-success btn-sm">Approve</button>
                                        <button type="submit" name="status" value="declined" class="btn btn-danger btn-sm">Decline</button>
                                    </form>
                                @elseif ($booking->status === 'awaiting_customer_confirmation')
                                    Waiting for customer confirmation
                                @else
                                    No action needed
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No booking requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
