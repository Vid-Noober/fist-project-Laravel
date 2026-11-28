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
        $data = $request->all();
        $accessoriesResult = array_reduce(
            explode(',', $data['accessories']),
            static function (array $carry, string $pair): array {
                [$key, $value] = array_pad(explode(':', $pair, 2), 2, null);
                $key = trim($key);

                if ($key !== '') {
                    $carry[$key] = $value !== null ? trim($value) : null;
                }
                return $carry;
            },
            []
        );
        $data['accessories'] = $accessoriesResult;
        RoomType::create($data);
        return redirect(route('room-types.index'));
    }
}
