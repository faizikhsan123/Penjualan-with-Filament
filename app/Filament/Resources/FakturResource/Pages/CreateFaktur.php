<?php

namespace App\Filament\Resources\FakturResource\Pages;

use App\Filament\Resources\FakturResource;
use Filament\Actions;
use App\Models\Penjualan;
use Filament\Resources\Pages\CreateRecord;

class CreateFaktur extends CreateRecord
{
    protected static string $resource = FakturResource::class;

    // ini lifecycle hook trigger nya di fakturnya
    protected function afterCreate(): void
    {
        Penjualan::create([
            // untuk data yang disebelah kiri atau berwarna oranye samakan dengan migration penjualan

            //sedangkan untuk data yg direcord sebelah kanan atau berwarna biru itu disamakan dengan migration fakturs karena datanya diambil dari faktur
            'kode'  =>$this->record->kode_faktur,
            'tanggal'  =>$this->record->tanggal_faktur,
            'jumlah'  =>$this->record->total,
            'customer_id'  =>$this->record->customer_id,
            'faktur_id'  =>$this->record->id, //faktur id diambil dari faktur yang sudah di create
            'keterangan'  =>$this->record->ket_faktur,
            'status'  => 0, //anggap 0 karena boolean
        ]);
    }
}
