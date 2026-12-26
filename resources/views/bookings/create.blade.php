@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1>Request a Booking</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
            <a href="{{ route('bookings.mine') }}" class="alert-link ms-2">View my bookings</a>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf

        <div class="mb-3">
            <label for="customer_email" class="form-label">Email for booking updates</label>
            <input type="email" name="customer_email" id="customer_email"
                   class="form-control" value="{{ old('customer_email', auth()->user()->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="room_id" class="form-label">Room</label>
            <select name="room_id" id="room_id" class="form-select" required>
                <option value="">Choose a room</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                        {{ $room->title }} — {{ $room->roomType?->name ?? 'No room type' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="check_in" class="form-label">Check-in</label>
            <input type="date" name="check_in" id="check_in"
                   class="form-control" value="{{ old('check_in') }}" required>
        </div>

        <div class="mb-3">
            <label for="check_out" class="form-label">Check-out</label>
            <input type="date" name="check_out" id="check_out"
                   class="form-control" value="{{ old('check_out') }}" required>
        </div>

        <div class="mb-3">
            <label for="adults" class="form-label">Adults</label>
            <input type="number" name="adults" id="adults"
                   class="form-control" min="1" max="10"
                   value="{{ old('adults', 1) }}" required>
        </div>

        <div class="mb-3">
            <label for="children" class="form-label">Children</label>
            <input type="number" name="children" id="children"
                   class="form-control" min="0" max="10"
                   value="{{ old('children', 0) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Send Booking Request</button>
    </form>
</div>
@endsection
