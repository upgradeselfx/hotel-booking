<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;

class CheckBookingComponent extends Component
{
    public $searchCode = '';
    public $booking = null;
    public $hasSearched = false;

    public function searchBooking()
    {
        $this->validate([
            'searchCode' => 'required|string|min:5',
        ]);

        $this->hasSearched = true;

        // Cari kode booking di database beserta relasi kamar dan customernya
        $this->booking = Booking::with(['room', 'customer'])
            ->where('booking_code', strtoupper(trim($this->searchCode)))
            ->first();
    }

    public function render()
    {
        return view('livewire.check-booking-component')->layout('layouts.app');
    }
}
