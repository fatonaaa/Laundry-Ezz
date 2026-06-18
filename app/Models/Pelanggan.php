<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    // Primary key
    protected $primaryKey = 'id_pelanggan';

    public $incrementing = false; 
    protected $keyType = 'string'; 

    protected $fillable = [
        'id_pelanggan',
        'id_pengguna',
        'nama_pelanggan',
        'no_hp',
        'alamat',
    ];
}