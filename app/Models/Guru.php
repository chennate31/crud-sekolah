<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'gurus';

    protected $fillable = [
        'nama_guru',
        'nip',
        'jenis_kelamin',
        'alamat',
        'no_hp'
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function mapel()
    {
        return $this->hasMany(Mapel::class);
    }
}