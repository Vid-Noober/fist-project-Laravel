@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Room Management</h6>
            <h1 class="mb-0">Edit Room</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('rooms.update', $room) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="title" class="form-label">Room title / number</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $room->title) }}" required maxlength="255">
                </div>
                <div class="col-md-4">
                    <label for="floor" class="form-label">Floor</label>
                    <input type="text" class="form-control" id="floor" name="floor" value="{{ old('floor', $room->floor) }}" required maxlength="255">
                </div>
                <div class="col-md-4">
                    <label for="room_type_id" class="form-label">Room type</label>
                    <select class="form-select" id="room_type_id" name="room_type_id" required>
                        @foreach ($roomTypes as $roomType)
                            <option value="{{ $roomType->id }}" @selected(old('room_type_id', $room->room_type_id) == $roomType->id)>{{ $roomType->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Room</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
