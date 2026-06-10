<?php
namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Manajemen Kamar';
    protected static ?string $pluralLabel = 'Data Booking';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->required(),
                    Forms\Components\Select::make('room_id')
                        ->relationship('room', 'name')
                        ->required(),
                    Forms\Components\DatePicker::make('check_in')
                        ->required(),
                    Forms\Components\DatePicker::make('check_out')
                        ->required(),
                    Forms\Components\TextInput::make('total_price')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),
                    Forms\Components\Select::make('payment_method')
                        ->options([
                            'transfer' => 'Bank Transfer',
                            'cod' => 'Bayar di Tempat',
                        ])->required(),
                    Forms\Components\Select::make('payment_status')
                        ->options([
                            'unpaid' => 'Belum Bayar',
                            'paid' => 'Lunas',
                        ])->required(),
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'Dikonfirmasi',
                            'checked-in' => 'Sudah Check-In',
                            'checked-out' => 'Sudah Check-Out',
                            'cancelled' => 'Dibatalkan',
                        ])->required(),
                    Forms\Components\Textarea::make('notes')
                        ->columnSpanFull(),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->label('Kode')
                    ->searchable()
                    ->fontFamily('mono')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Tamu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('room.name')
                    ->label('Kamar'),
                Tables\Columns\TextColumn::make('check_in')
                    ->label('Check In')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('check_out')
                    ->label('Check Out')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->money('IDR', locale: 'id'),

                // Badge Status Pembayaran Otomatis Berwarna
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'LUNAS',
                        'unpaid' => 'BELUM BAYAR',
                    }),

                // Badge Status Reservasi Otomatis Berwarna
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'checked-in' => 'info',
                        'checked-out' => 'gray',
                        'cancelled' => 'danger',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Dikonfirmasi',
                        'checked-in' => 'Sudah Check-In',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])

            // ==========================================
            // TOMBOL CEPAT (QUICK ACTIONS) DI BARIS TABEL
            // ==========================================
            ->actions([
                // 1. Tombol Cepat Konfirmasi Lunas
                Action::make('konfirmasiLunas')
                    ->label('Lunas')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->payment_status === 'unpaid' && $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran')
                    ->modalDescription('Apakah Anda yakin tamu ini sudah melunasi pembayaran?')
                    ->action(function ($record) {
                        $record->update([
                            'payment_status' => 'paid',
                            'status' => 'confirmed'
                        ]);
                    }),

                // 2. Tombol Cepat Batalkan Pesanan
                Action::make('batalkanBooking')
                    ->label('Batal')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'confirmed']))
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Reservasi')
                    ->modalDescription('Apakah Anda yakin ingin membatalkan pesanan ini? Kamar akan dialokasikan kembali.')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'cancelled'
                        ]);
                    }),

                Tables\Actions\EditAction::make(),
            ])

            // ==========================================
            // FITUR MASSAL (BULK ACTIONS) UNTUK BANYAK DATA
            // ==========================================
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Mengubah banyak data sekaligus menjadi LUNAS dalam sekali klik
                    BulkAction::make('setLunasMassal')
                        ->label('Tandai Lunas Pilihan')
                        ->icon('heroicon-m-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'payment_status' => 'paid',
                                    'status' => 'confirmed'
                                ]);
                            });
                        }),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
