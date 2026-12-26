@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Room Management</h6>
            <h1 class="mb-0">Add Room</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @if ($roomTypes->isEmpty())
            <div class="alert alert-warning" role="alert">
                Create a room type before adding a room.
                <a href="{{ route('room-types.create') }}">Add a room type</a>.
            </div>
        @else
            <form method="POST" action="{{ route('rooms.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="title" class="form-label">Room title / number</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Room 101">
                    </div>
                    <div class="col-md-4">
                        <label for="floor" class="form-label">Floor</label>
                        <input type="text" class="form-control" id="floor" name="floor" value="{{ old('floor', 'Ground Floor') }}" required maxlength="255">
                    </div>
                    <div class="col-md-4">
                        <label for="room_type_id" class="form-label">Room type</label>
                        <select class="form-select" id="room_type_id" name="room_type_id" required>
                            <option value="">Choose a room type</option>
                            @foreach ($roomTypes as $roomType)
                                <option value="{{ $roomType->id }}" @selected(old('room_type_id') == $roomType->id)>{{ $roomType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Room</button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
