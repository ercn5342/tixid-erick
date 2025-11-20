<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mendaftar softdeletes
    use SoftDeletes;
    // mendaftarkan nama colums yg akan diisi,
    // nama-nama column selain id dan timestamps
    protected $fillable = [
        'name',
        'location',
    ];

    // Untuk fungsi relasi, karena one to many jadi jamak
    public function schedules() {

        //
        return $this->hasMany(Schedule::class);

    }

}
