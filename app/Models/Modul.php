<?php

namespace App\Models;

use App\Models\Mata_pelajaran as Mapel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $table = "modul";
    protected $guarded = ['id'];

    protected $hidden = ['file'];

    protected $appends = ['file_url'];

    public function mata_pelajaran() {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->file
            ? url("/api/modul/{$this->id}/file")
            : null
        );
    }
}
