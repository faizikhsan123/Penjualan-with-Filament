<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faktur extends Model
{
    //
    protected $guarded = [];

    // ini wajib ketika menggunakan softdeletes
    use SoftDeletes;

    // jadi satu faktur bisa satu  customer
    public function customer(){
        return $this->belongsTo(Customer::class);
    }

    // satu faktur memiliki banyak detail barang
    public function detail(){
        return $this->hasMany(Detail::class, 'faktur_id');
    }
    
    public function penjualan(){
        return $this->hasMany(Penjualan::class, 'faktur_id');
    }
}
