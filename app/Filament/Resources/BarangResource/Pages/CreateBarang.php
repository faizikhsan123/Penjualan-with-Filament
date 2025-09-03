<?php

namespace App\Filament\Resources\BarangResource\Pages;

use Filament\Actions;   
use App\Filament\Resources\BarangResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateBarang extends CreateRecord
{
    protected static string $resource = BarangResource::class;

    // ini hanya judulnya saja yg diganti

    // protected function getCreatedNotificationTitle(): ?string
    // {
    //     return 'Barang ditambah ';
    // }    

    // jika ini ada judulnya dan ada deskripsinya
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->icon('heroicon-o-document-text') // ganti icon notification
            ->iconColor('danger') // ganti warna iconnya
            ->title('Barang Berhasil Ditambah') // ganti judulnya
            ->body('pengguna telah menambahkan barang') // ganti  deskripsinya
            ->color('success') // ganti warna background
            ->duration(2000); // ganti durasinya
    }
}
