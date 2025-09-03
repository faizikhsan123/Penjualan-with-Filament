<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Penjualan;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PenjualanResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PenjualanResource\RelationManagers;

class PenjualanResource extends Resource
{
    protected static ?string $model = Penjualan::class;

    // ganti icon
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    //    sekarang masuk ke gorup  kelola custoemr
    protected static ?string $navigationGroup = 'kelola';

    // ganti label resource  di navbar 
    protected static ?string $navigationLabel = 'Laporan Penjualan';

    // mengganti judul dari halaman itu
    public static ?string $label = 'Laporan Penjualan';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->label('tanggal')
                    ->sortable()
                    ->searchable()
                    ->date(),

                TextColumn::make('kode')
                    ->label('kode faktur')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('customer.nama_customer')
                    ->label('Nama Customer')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->sortable()
                    ->badge()
                    ->searchable()
                    ->color(fn(string $state): string => match ($state) {
                        '0' => 'danger', // jika statusnya 0 maka warna merah
                        '1' => 'info',  // jika statusnya 1 maka warna biru 
                    })
                    ->formatStateUsing(
                        fn(Penjualan $record): string =>
                        $record->status == 0 ? 'Belum Lunas' : 'Lunas' //jika statusnya 0 maka tampilkan belum lunas berwarna merah.jika statusnya tidak 0 maka tampilkan lunas berwarna biru
                    ),

                TextColumn::make('keterangan')
                    ->label('Keterangan'),


            ])
            ->emptyStateHeading('tidak ada data laporan') //ini untuk judul empty state

            ->emptyStateDescription('data laporan belum ditambahkan dari faktur .')  //ini untuk deskripsi  empty state

            ->emptyStateIcon('heroicon-o-presentation-chart-bar') // ini utnuk icon empty state 


            ->emptyStateActions([ //lalu ini kita tambahkan action empty state dimana url routenya mengarah ke faktur create
                Action::make('create')
                    ->label('Tambahkan Faktur ')
                    ->url(route('filament.admin.resources.fakturs.create'))
                    ->icon('heroicon-m-plus')
                    ->button(),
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
            'index' => Pages\ListPenjualans::route('/'),
            'create' => Pages\CreatePenjualan::route('/create'),
            'edit' => Pages\EditPenjualan::route('/{record}/edit'),
        ];
    }
}
