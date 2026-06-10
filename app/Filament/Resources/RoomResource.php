<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('Informasi Kamar')->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\RichEditor::make('description')
                    ->columnSpanFull()
                    ->toolbarButtons([
                        'bold', 'italic', 'bulletList', 'orderedList', 'h2', 'h3'
                    ]),
            ])->columns(2),

            Forms\Components\Section::make('Harga & Stok')->schema([
                Forms\Components\TextInput::make('normal_price')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                Forms\Components\TextInput::make('high_season_price')
                    ->numeric()
                    ->prefix('Rp'),
                Forms\Components\TextInput::make('stock')
                    ->numeric()
                    ->default(1)
                    ->required(),
            ])->columns(3),

            Forms\Components\Section::make('Fasilitas & Galeri')->schema([
                Forms\Components\TagsInput::make('facilities')
                    ->placeholder('Ketik fasilitas lalu Enter (cth: WiFi, AC, TV)')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('gallery')
                    ->collection('gallery')
                    ->multiple()
                    ->reorderable()
                    ->maxFiles(5)
                    ->columnSpanFull(),
            ]),
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('gallery')
                ->collection('gallery')
                ->circular()
                ->stacked()
                ->limit(3),
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('normal_price')
                ->money('IDR')
                ->sortable(),
            Tables\Columns\TextColumn::make('stock')
                ->numeric()
                ->sortable()
                ->badge(),
        ])
        ->filters([
            Tables\Filters\TrashedFilter::make(), // Fitur filter Soft Delete
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\ReplicateAction::make() // Fitur duplikasi kamar
                ->excludeAttributes(['slug'])
                ->beforeReplicaSaved(function (Room $replica): void {
                    $replica->name = $replica->name . ' (Copy)';
                    $replica->slug = Str::slug($replica->name);
                }),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
                Tables\Actions\ForceDeleteBulkAction::make(),
                Tables\Actions\RestoreBulkAction::make(),
            ]),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}
