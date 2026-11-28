<?php

use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to login', function () {
    $response = $this->get(route('rooms.index'));

    $response->assertRedirect(route('login'));
});

it('shows rooms and their room types to authenticated users', function () {
    $roomType = RoomType::create([
        'thumbnail' => 'deluxe.jpg',
        'price' => 120,
        'name' => 'Deluxe',
        'star' => 4,
        'accessories' => [],
        'description' => 'A deluxe room',
    ]);

    Room::create([
        'room_type_id' => $roomType->id,
        'title' => 'Room 101',
        'floor' => 'First Floor',
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->get(route('rooms.index'));

    $response->assertOk()
        ->assertViewIs('backend.rooms.index')
        ->assertSee('Room 101')
        ->assertSee('First Floor')
        ->assertSee('Deluxe');
});
