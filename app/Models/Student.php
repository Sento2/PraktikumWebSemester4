<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    // Relasi balik ke tabel majors: 1 Mahasiswa punya/termasuk dalam 1 Jurusan (BelongsTo)
    public function major(): BelongsTo
    {
        return $this->belongsTo(Majors::class, 'major_id');
    }

    // Kolom-kolom yang boleh diisi datanya sesuai file migrasi
    protected $fillable = [
        'name',
        'student_id_number',
        'email',
        'phone_number',
        'birth_date',
        'gender',
        'status',
        'major_id',
    ];
}