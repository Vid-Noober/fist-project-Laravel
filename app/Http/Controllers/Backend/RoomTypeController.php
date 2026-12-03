<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::get();
        return view('backend.room_types.index', [
            'roomTypes' => $roomTypes
        ]);
    }

    public function create()
    {
        return view('backend.room_types.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        // CHANGED: validate instead of $request->all()
        $data = $request->validate([
            'thumbnail'     => 'required|image|max:2048', // max 2 MB
            'price'         => 'required|numeric|min:0',
            'name'          => 'required|string|max:255',
            'star'          => 'required|integer|between:1,5',
            'accessories'   => 'nullable|array',
            'accessories.*' => 'string',
            'description'   => 'nullable|string',

        ]);

        // ADDED: upload the image and save its path
        $data['thumbnail'] = $request->file('thumbnail')->store('room-types', 'public');

        // CHANGED: the selector already sends an array, so explode/array_reduce is removed
        $data['accessories'] = $data['accessories'] ?? [];

        RoomType::create($data);

        return redirect(route('room-types.index'));
        
    }
}