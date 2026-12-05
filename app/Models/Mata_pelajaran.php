<?php

namespace App\Models;

use App\Models\Modul;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Mata_pelajaran extends Model
{
    protected $guarded = ['id'];
    protected $table = "mata_pelajaran";

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function modul(){
        return $this->hasMany(Modul::class, 'mapel_id');
    }
}
