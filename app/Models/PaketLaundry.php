<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketLaundry extends Model
{
    use HasFactory;

    protected $table = 'paket_laundry';
    
    // Primary key
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id',
        'nama_paket',
        'harga_perkg',
        'estimasi_hari'
    ];
}