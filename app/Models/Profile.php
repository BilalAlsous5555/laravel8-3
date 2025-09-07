<?php

namespace App\Models;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    public function Autor ()
    {
        return $this->belongsTo(Autor::class);
    }
}
