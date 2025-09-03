<?php

namespace App\Filament\Resources;

use Filament\Forms;

use Filament\Forms\Get;
use Filament\Forms\Set;

use Filament\Tables;
use App\Models\Barang;
use App\Models\Faktur;
use App\Models\Customer;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TrashedFilter;
use App\Filament\Resources\FakturResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FakturResource\RelationManagers;

class FakturResource extends Resource
{
    protected static ?string $model = Faktur::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('kode_faktur')
                    ->columnSpan(2),

                //    ini untuk inputan khusus tanggal
                DatePicker::make('tanggal_faktur')
                    ->columnSpan([
                        'default' => 2,
                        'md' => 1,
                        'lg' => 1,
                        'xl' => 1,
                    ]),

                //    ini untuk memanggil method yang dibuat di models faktur
                //  yang naamnya methodnya customer terus isi fieldnya nama_customer
                Select::make('customer_id')
                    ->reactive()
                    ->relationship('customer', 'nama_customer')->columnSpan([
                        'default' => 2,
                        'md' => 1,
                        'lg' => 1,
                        'xl' => 1,
                    ])

                    // get mengambil nilainya  dari form lain 
                    // kalo set memberikan nialinya ke formnya yg mana
                    // state disini yaitu mengambil dari isi apa yg kita ketikkan
                    ->afterStateUpdated(function ($state, callable $set) {
                        $customer = Customer::find($state);

                        // jika custoemrnya ada maka isi otomatis 
                        // form kode customer yang dimana datanya diambil
                        // dari table customer  terus fieldnya kode_customer
                        if ($customer) {
                            $set('kode_customer', $customer->kode_customer);
                        }
                    }),

                TextInput::make('kode_customer')
                    ->readOnly()
                    ->columnSpan(2),


                // detail didapat dari models faktur yang mempunyai function detail
                Repeater::make('detail')
                    ->relationship()
                    ->columnSpan(2)
                    ->schema([
                        Select::make('barang_id')
                            ->relationship('barang', 'nama_barang')
                            ->reactive()
                            ->columnSpan([
                                'default' => 2,
                                'md' => 1,
                                'lg' => 1,
                                'xl' => 1,
                            ])
                            // get mengambil nilainya  dari form lain 
                            // kalo set memberikan nialinya ke formnya yg mana
                            // state disini yaitu mengambil dari isi apa yg kita ketikkan
                            ->afterStateUpdated(function ($state, callable $set) {
                                $barang = Barang::find($state);
                                // jika barangnya ada ada maka isi otomatis 
                                // form harga yang dimana datanya diambil dari table barang yg fieldnya harga_barang
                                // dan isi otomatis form nama_barang yang dimana datanya diambil dari table barang  yg fieldnya nama_barang

                                if ($barang) {
                                    $set('harga', $barang->harga_barang);
                                    $set('nama_barang', $barang->nama_barang);
                                }
                            }),


                        TextInput::make('nama_barang')->columnSpan([
                            'default' => 2,
                            'md' => 1,
                            'lg' => 1,
                            'xl' => 1,
                        ])
                            ->readOnly(),
                        TextInput::make('harga')->columnSpan([
                            'default' => 2,
                            'md' => 1,
                            'lg' => 1,
                            'xl' => 1,
                        ])
                            // prefix ini digunakan untuk tampilan harga
                            ->prefix('Rp')
                            ->readOnly(),
                        TextInput::make('qty')
                            ->reactive()
                            ->columnSpan([
                                'default' => 2,
                                'md' => 1,
                                'lg' => 1,
                                'xl' => 1,
                            ])
                            // get mengambil nilainya  dari form lain 
                            // kalo set memberikan nialinya ke formnya yg mana
                            // state disini yaitu mengambil dari isi apa yg kita ketikkan
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $tampungHarga = $get('harga'); //diambil dari form harga yang dimana form harganya uda otomatis terisi karena kita uda membuat formnya berinteraksi tadi(baca penjelasan diatas )


                                $set('hasil_qty', intVal($state * $tampungHarga)); //kita set nilai form hasil_qty  dimana state(qty) dikali dengan variabel yang baru kita buat tampungHarga yang datanya sudah  diambil dari  form harga yang sudah terisi otomatis 
                            }),
                        TextInput::make('hasil_qty')->columnSpan([
                            'default' => 2,
                            'md' => 1,
                            'lg' => 1,
                            'xl' => 1,
                        ])
                            ->readOnly(),

                        TextInput::make('diskon')
                            ->reactive()
                            ->columnSpan([
                                'default' => 2,
                                'md' => 1,
                                'lg' => 1,
                                'xl' => 1,
                            ])
                            ->live() //dipakai agar field dalam form bisa langsung memperbarui nilainya secara real - time

                            // get mengambil nilainya  dari form lain 
                            // kalo set memberikan nialinya ke formnya yg mana
                            // state disini yaitu mengambil dari isi apa yg kita ketikkan
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $hasilQty = $get('hasil_qty'); //diambil dari form hasil_qty yang dimana form hasil_qty uda otomatis terisi karena kita uda membuat formnya berinteraksi tadi(baca penjelasan diatas )

                                $diskon = $hasilQty * ($state / 100); // Baris ini membuat variabel $diskon dengan cara mengambil nilai dari $hasilQty lalu mengalikannya dengan  diskon yang diinput. Nilai $state mewakili angka diskon dalam persen (contoh: 10), kemudian dibagi 100 untuk mengubahnya menjadi desimal (0.1). Hasil akhirnya adalah nilai diskon dalam bentuk nominal, yaitu hasil_qty × (diskon ÷ 100).

                                $hasil = $hasilQty - $diskon; //bikin variabel hasil untuk menampung variabel hasil qty - diskon 

                                $set('subtotal', intVal($hasil)); //kita set nilai form subtotal  dimana terisi otomatis oleh variabel hasil diatas 
                            }),

                        TextInput::make('subtotal')
                            ->columnSpan([
                                'default' => 2,
                                'md' => 1,
                                'lg' => 1,
                                'xl' => 1,
                            ]),

                    ]),

                TextInput::make('ket_faktur')
                    ->columnSpan(2),

                TextInput::make('total')
                    ->columnSpan(1)
                    // kenapa memakai place holder karena untuk jembatan antara penambhan detail agar perhitungannya tidak ngaco 
                    ->placeholder(function ($state, callable $set, callable $get) {
                        $detail = collect($get('detail'))->pluck('subtotal')->sum(); //jadi variabel detail ini diambil dari form detail diatas bagian repeater karena didalam form detail ada form lagi maka kita pecah menggunaakan pluck lalu kita ambil datanya dari form subtotal lalu kita jumlahkan setiap subtotal yang ada didalam form detail

                        $set('total', $detail ?? 0);
                        //jika tidak ada variabel detailnya maka subtotal kosong 
                        //jika ada variabel detailnya maka ganti isi dari form total ganti dengan variabel detail
                    }),
                TextInput::make('nominal_charge')
                    ->columnSpan(1)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {


                        $total = $get('total'); // Ambil nilai field 'total' dari form total yang sudah di afterStateUpdated

                        // Hitung biaya tambahan (charge) berdasarkan persentase nominal_charge
                        $Charge = $total * ($state / 100);

                        // Hitung total akhir setelah ditambahkan charge
                        $hasil = $total + $Charge;

                        // Set nilai field 'total_final' dengan total akhir
                        $set('total_final', $hasil);

                        // Set nilai field 'charge' dengan nilai charge yang dihitung
                        $set('charge', $Charge);
                    }),

                TextInput::make('charge')->columnSpan(1)
                    ->readOnly(),
                TextInput::make('total_final')->columnSpan(1)


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_faktur'),
                TextColumn::make('tanggal_faktur'),
                TextColumn::make('kode_customer'),
                // customer didapat dari models faktur yang mempunyai function customer
                TextColumn::make('customer.nama_customer'),
                TextColumn::make('ket_faktur'),
                TextColumn::make('total')
                    ->label('Total')
                    // mengubah format total yg sebelumnya angka 2020202
                    // sekarang menadji Rp . 40294029
                    ->formatStateUsing(fn(Faktur $record): string =>
                    'Rp ' . number_format($record->total, 0, '.', '.'))
                    ->badge(),
                TextColumn::make('nominal_charge'),
                TextColumn::make('charge'),
                TextColumn::make('total_final'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListFakturs::route('/'),
            'create' => Pages\CreateFaktur::route('/create'),
            'edit' => Pages\EditFaktur::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
