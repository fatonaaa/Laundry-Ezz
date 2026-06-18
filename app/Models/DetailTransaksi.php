<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';
    
    // Primary key
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id',
        'id_transaksi',
        'id_paket',
        'qty',
        'subtotal'
    ];
}
