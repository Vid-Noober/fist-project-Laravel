<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            ['name' => 'Room loy', 'thumbnail' => 'theme/img/room-1.jpg'],
            ['name' => 'Room cool', 'thumbnail' => 'theme/img/room-2.jpg'],
            ['name' => 'Room emm', 'thumbnail' => 'theme/img/room-3.jpg'],
        ];

        foreach ($roomTypes as $roomTypeData) {
            $roomType = RoomType::withTrashed()->firstOrNew(['name' => $roomTypeData['name']]);
            if (! $roomType->exists) {
                $roomType->fill([
                    ...$roomTypeData,
                    'price' => 0,
                    'star' => 4,
                    'accessories' => [],
                    'description' => null,
                ])->save();
            }

            if ($roomType->trashed()) {
                $roomType->restore();
            }
        }

        RoomType::whereIn('name', ['Roomloy', 'Roomcool', 'Roomemm'])->delete();
    }
}
