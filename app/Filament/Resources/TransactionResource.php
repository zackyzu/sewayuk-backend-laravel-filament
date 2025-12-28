<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action; // Penting untuk tombol custom
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'Transaksi Sewa';
    
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Pesanan')
                    ->schema([
                        Forms\Components\TextInput::make('booking_code')
                            ->label('Kode Booking')
                            ->required()
                            ->maxLength(255)
                            ->default(fn () => 'TRX-' . strtoupper(uniqid()))
                            ->readOnly(),

                        // Asumsi Anda sudah punya User Resource/Model
                        Forms\Components\Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('vehicle_id')
                            ->label('Kendaraan')
                            ->relationship('vehicle', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tgl Mulai')
                            ->required(),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tgl Selesai')
                            ->required(),

                        Forms\Components\TextInput::make('total_price')
                            ->label('Total Harga')
                            ->prefix('Rp')
                            ->numeric()
                            ->required(),
                        
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Menunggu Bayar',
                                'active' => 'Sedang Disewa',
                                'completed' => 'Selesai',
                                'cancelled' => 'Batal',
                            ])
                            ->default('pending')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('vehicle.name')
                    ->label('Kendaraan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->label('Mulai'),
                
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->label('Selesai'),

                Tables\Columns\TextColumn::make('total_price')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'active' => 'success',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu Bayar',
                        'active' => 'Sedang Disewa',
                        'completed' => 'Selesai',
                        'cancelled' => 'Batal',
                    ]),
            ])
            ->actions([
                // --- TOMBOL AKSI CUSTOM (Sesuai Alur Cash Anda) ---
                
                // 1. Tombol Terima Bayar (Pending -> Active)
                Action::make('approve_payment')
                    ->label('Terima Tunai')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->button()
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pembayaran Tunai?')
                    ->modalDescription('Pastikan uang sudah diterima dan kunci diserahkan ke penyewa.')
                    ->visible(fn (Transaction $record) => $record->status === 'pending')
                    ->action(fn (Transaction $record) => $record->update(['status' => 'active'])),

                // 2. Tombol Selesai (Active -> Completed)
                Action::make('complete_order')
                    ->label('Kembali / Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->button()
                    ->requiresConfirmation()
                    ->modalHeading('Selesaikan Sewa?')
                    ->modalDescription('Pastikan kendaraan sudah dikembalikan dengan kondisi baik.')
                    ->visible(fn (Transaction $record) => $record->status === 'active')
                    ->action(fn (Transaction $record) => $record->update(['status' => 'completed'])),

                // Tombol Edit & Delete standar
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}