<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizResult extends Model
{
    use HasFactory;

    protected $table = 'quiz_results'; 

    // Field yang boleh diisi (mass assignable)
    protected $fillable = [
        'user_id',
        'sub_materi_id',
        'score',
        'total_correct',
        'total_wrong',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke SubMateri
    public function subMateri()
    {
        return $this->belongsTo(SubMateri::class, 'sub_materi_id');
    }
}
