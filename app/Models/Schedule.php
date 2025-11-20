<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours',
    'price'];

    // memanggil relasi cinema, schedule mempunyai FK cinema
    public function cinema() {
        // untuk table yang menggunakan fk pake ini
        return $this->belongsTo(Cinema::class);
    }

    public function movie() {
        // untuk table yang menggunakan fk pake ini
        return $this->belongsTo(Movie::class);
    }

    // cast : memastikan tipe data, agar json menjadi array

    protected function casts(): array {
        return [
            'hours' => 'array',
        ];
    }
}
