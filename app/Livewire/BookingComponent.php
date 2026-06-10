<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\Customer;
use App\Models\Booking;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BookingComponent extends Component
{
    public $room;
    public $checkIn;
    public $checkOut;
    public $totalDays = 0;
    public $totalPrice = 0;

    // Properti Form Customer
    public $name;
    public $email;
    public $phone;
    public $notes;
    public $paymentMethod = 'transfer';

    // Alur Langkah Form (1 = Isi Data, 2 = Sukses)
    public $currentStep = 1;
    public $successBookingCode;

    public function mount($slug)
    {
        $this->room = Room::where('slug', $slug)->firstOrFail();

        // Ambil tanggal dari parameter URL
        $this->checkIn = request()->query('check_in');
        $this->checkOut = request()->query('check_out');

        if (!$this->checkIn || !$this->checkOut) {
            return redirect()->to('/rooms/' . $slug);
        }

        // Hitung ulang harga untuk keamanan server (mencegah manipulasi URL)
        $start = Carbon::parse($this->checkIn);
        $end = Carbon::parse($this->checkOut);
        $this->totalDays = $start->diffInDays($end);
        $this->totalPrice = $this->totalDays * $this->room->normal_price;
    }

    public function submitBooking()
    {
        // 1. Validasi Input Customer
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'paymentMethod' => 'required|in:transfer,cod',
        ]);

        // 2. LOGIKA KRUSIAL: Validasi Overlapping Dates (Cek Ketersediaan Stok)
        $bookedCount = Booking::where('room_id', $this->room->id)
            ->whereIn('status', ['pending', 'confirmed', 'checked-in'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('check_in', '>=', $this->checkIn)
                      ->where('check_in', '<', $this->checkOut);
                })->orWhere(function ($q) {
                    $q->where('check_out', '>', $this->checkIn)
                      ->where('check_out', '<=', $this->checkOut);
                })->orWhere(function ($q) {
                    $q->where('check_in', '<=', $this->checkIn)
                      ->where('check_out', '>=', $this->checkOut);
                });
            })->count();

        if ($bookedCount >= $this->room->stock) {
            session()->flash('error', 'Maaf, kuota kamar ini sudah penuh pada tanggal yang Anda pilih.');
            return;
        }

        // 3. Simpan atau Cari Data Customer berdasarkan Email
        $customer = Customer::firstOrCreate(
            ['email' => $this->email],
            ['name' => $this->name, 'phone' => $this->phone]
        );

        // Jika customer ternyata diblokir oleh admin
        if ($customer->is_banned) {
            session()->flash('error', 'Akun Anda tidak dapat melakukan reservasi. Silakan hubungi resepsionis.');
            return;
        }

        // 4. Buat Reservasi Baru
        $bookingCode = 'RESRV-' . strtoupper(Str::random(6));

        Booking::create([
            'booking_code' => $bookingCode,
            'customer_id' => $customer->id,
            'room_id' => $this->room->id,
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'total_price' => $this->totalPrice,
            'status' => 'pending',
            'payment_method' => $this->paymentMethod,
            'payment_status' => 'unpaid',
            'notes' => $this->notes,
        ]);

        // 5. Pindah ke Halaman Sukses
        $this->successBookingCode = $bookingCode;
        $this->currentStep = 2;
    }

    public function render()
    {
        return view('livewire.booking-component')->layout('layouts.app');
    }
}
