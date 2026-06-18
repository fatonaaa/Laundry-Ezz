<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    
    // Primary key
    protected $primaryKey = 'id_transaksi';
    
    protected $fillable = [
        'id_transaksi',
        'id_pelanggan',
        'id_pengguna',
        'tanggal_masuk',
        'tanggal_selesai',
        'berat',
        'total_harga',
        'status'
    ];
}