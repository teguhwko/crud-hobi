<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{

    protected $fillable = ['name', 'email'];

    public function hobbies()
    {
        return $this->hasMany(Hobby::class);
    }
}
