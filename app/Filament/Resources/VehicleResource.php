<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Form; // Kembali ke Form (v3 Standar)
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    
    protected static ?string $navigationLabel = 'Data Kendaraan';
    
    protected static ?string $navigationGroup = 'Manajemen Aset';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- Section Informasi Utama ---
                Forms\Components\Section::make('Informasi Utama')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kendaraan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Pajero Sport Dakar'),

                        Forms\Components\Select::make('brand_id')
                            ->label('Merek')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('price_per_day')
                            ->label('Harga Sewa per Hari')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                            
                        Forms\Components\Toggle::make('is_available')
                            ->label('Unit Tersedia?')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                // --- Section Spesifikasi ---
                Forms\Components\Section::make('Spesifikasi & Foto')
                    ->schema([
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Mobil' => 'Mobil',
                                'Motor' => 'Motor',
                            ])
                            ->required(),

                        Forms\Components\Select::make('transmission')
                            ->label('Transmisi')
                            ->options([
                                'Manual' => 'Manual',
                                'Matic' => 'Matic',
                            ])
                            ->required(),

                        Forms\Components\Select::make('fuel')
                            ->label('Bahan Bakar')
                            ->options([
                                'Bensin' => 'Bensin',
                                'Solar' => 'Solar',
                                'Listrik' => 'Listrik',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('seats')
                            ->label('Jumlah Kursi')
                            ->numeric()
                            ->placeholder('Contoh: 4'),

                        Forms\Components\TextInput::make('engine_capacity')
                            ->label('Kapasitas Mesin')
                            ->placeholder('Contoh: 2500cc'),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Kendaraan')
                            ->image()
                            ->directory('vehicles')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto'),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('brand.name')
                    ->label('Merek')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('price_per_day')
                    ->label('Harga/Hari')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_available')
                    ->label('Tersedia')
                    ->boolean(),
                    
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Mobil' => 'info',
                        'Motor' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Mobil' => 'Mobil',
                        'Motor' => 'Motor',
                    ]),
                Tables\Filters\SelectFilter::make('brand_id')
                    ->relationship('brand', 'name')
                    ->label('Brand'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}