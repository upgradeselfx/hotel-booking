<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;
use Carbon\Carbon;

class RoomDetailComponent extends Component
{
    public $room;

    // Properti untuk form hitung harga
    public $checkIn;
    public $checkOut;
    public $totalDays = 0;
    public $totalPrice = 0;

    // Method yang otomatis jalan saat komponen dimuat
    public function mount($slug)
    {
        $this->room = Room::where('slug', $slug)->firstOrFail();
    }

    // Lifecycle hook Livewire: otomatis jalan saat properti checkIn atau checkOut berubah
    public function updated($propertyName)
    {
        if ($this->checkIn && $this->checkOut) {
            $start = Carbon::parse($this->checkIn);
            $end = Carbon::parse($this->checkOut);

            if ($end->gt($start)) {
                $this->totalDays = $start->diffInDays($end);

                // Logika dasar: gunakan harga normal (nanti kita kembangkan fitur high season)
                $this->totalPrice = $this->totalDays * $this->room->normal_price;
            } else {
                $this->totalDays = 0;
                $this->totalPrice = 0;
                $this->checkOut = null; // Reset jika check-out mendahului check-in
                session()->flash('error', 'Tanggal check-out harus setelah tanggal check-in.');
            }
        }
    }

    public function render()
    {
        return view('livewire.room-detail-component')->layout('layouts.app');
    }
}
