<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';
    
    // Primary key
    protected $primaryKey = 'id_pengguna';
    
    protected $fillable = [
        'id_pengguna',
        'nama',
        'email',
        'password',
        'role'
    ];
}