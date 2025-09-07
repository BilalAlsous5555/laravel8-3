<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Profile;

class Autor extends Model
{
    use HasFactory;

    public function profile() 
    {
        return $this->hasOne(Profile::class);
    }
}
