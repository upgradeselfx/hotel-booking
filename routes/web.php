<?php

use App\Livewire\HomeComponent;
use App\Livewire\RoomIndexComponent;
use App\Livewire\RoomDetailComponent;
use App\Livewire\BookingComponent;
use App\Livewire\CheckBookingComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeComponent::class);
Route::get('/rooms', RoomIndexComponent::class);
Route::get('/rooms/{slug}', RoomDetailComponent::class);
Route::get('/rooms/{slug}/book', BookingComponent::class);
Route::get('/check-booking', CheckBookingComponent::class);
