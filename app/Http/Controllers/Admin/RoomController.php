<?php

namespace App\Http\Controllers\Admin;

use App\Models\Room;
use Illuminate\Database\Eloquent\Model;

class RoomController extends ClinicResourceController
{
    protected function slug(): string
    {
        return 'rooms';
    }

    protected function title(): string
    {
        return 'Room';
    }

    protected function modelClass(): string
    {
        return Room::class;
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'room_number' => ['required', 'string', 'max:255', 'unique:rooms,room_number'.($item ? ','.$item->room_ID.',room_ID' : '')],
            'room_type' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Available,Unavailable'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            ['name' => 'room_number', 'label' => 'Room number', 'type' => 'text'],
            ['name' => 'room_type', 'label' => 'Room type', 'type' => 'text'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Available', 'Unavailable']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Room', 'value' => fn (Room $room) => $room->room_number],
            ['label' => 'Type', 'value' => fn (Room $room) => $room->room_type],
            ['label' => 'Status', 'value' => fn (Room $room) => $room->status],
        ];
    }
}
