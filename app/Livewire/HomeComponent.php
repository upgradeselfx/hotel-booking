<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\Testimonial;
use Livewire\Component;

class HomeComponent extends Component
{
    public function render()
    {
        // Ambil 3 kamar termahal/unggulan untuk ditampilkan di depan
        $featuredRooms = Room::latest()->take(3)->get();
        $testimonials = Testimonial::where('is_active', true)->latest()->take(3)->get();

        return view('livewire.home-component', [
            'featuredRooms' => $featuredRooms,
            'testimonials' => $testimonials
        ])->layout('layouts.app');
    }
}
