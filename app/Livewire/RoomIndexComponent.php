<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class RoomIndexComponent extends Component
{
    use WithPagination;

    // Properti untuk menampung filter
    public $search = '';
    public $minPrice = 0;
    public $maxPrice = 5000000; // Default batas atas 5 juta
    public $sort = 'latest';

    // Reset halaman pagination jika user mengubah filter pencarian
    public function updatingSearch() { $this->resetPage(); }
    public function updatingMinPrice() { $this->resetPage(); }
    public function updatingMaxPrice() { $this->resetPage(); }

    public function render()
    {
        // Query dasar mengambil kamar yang tidak di-soft delete
        $query = Room::query();

        // Filter 1: Pencarian Nama
        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        // Filter 2: Rentang Harga
        $query->whereBetween('normal_price', [$this->minPrice, $this->maxPrice]);

        // Filter 3: Sorting
        if ($this->sort === 'price_asc') {
            $query->orderBy('normal_price', 'asc');
        } elseif ($this->sort === 'price_desc') {
            $query->orderBy('normal_price', 'desc');
        } else {
            $query->latest();
        }

        // Ambil data dengan pagination (6 kamar per halaman)
        $rooms = $query->paginate(6);

        return view('livewire.room-index-component', [
            'rooms' => $rooms
        ])->layout('layouts.app');
    }
}
