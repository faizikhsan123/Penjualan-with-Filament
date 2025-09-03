<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    // ganti icon user
    protected static ?string $navigationIcon = 'heroicon-o-user';

    // bikin groupping yang namanya kelola untuk mengelola customer
    protected static ?string $navigationGroup = 'kelola';

    // ganti label resource  di navbar 
    protected static ?string $navigationLabel = 'Kelola Customersss';

    // mengganti judul dari halaman itu
    public static ?string $label = 'Kelola Customer';

    // ganti slug nya ketika halaman dibuka
    protected static ?string $slug = 'Kelola Customer';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_customer')
                    ->label('Nama')
                    ->placeholder('Masukkan Nama Anda')
                    ->required(),
                TextInput::make('kode_customer')
                    ->label('Kode')
                    ->placeholder('KB001')
                    ->required(),
                TextInput::make('alamat_customer')
                    ->label('Alamat')
                    ->placeholder('Keputih gg rasmi')
                    ->required(),
                TextInput::make('telepon_customer')
                    ->placeholder('+62')
                    ->label('Telepon')
                    ->numeric()
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_customer')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('kode_customer')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->sortable()
                    ->copyMessage('data berhasil disalin'),
                TextColumn::make('alamat_customer')
                    ->label('Alamat')
                    ->searchable(),
                TextColumn::make('telepon_customer')
                    ->label('No Hp')
                    ->searchable(),

            ])
            ->filters([
                //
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
