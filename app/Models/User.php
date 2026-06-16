<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';
    protected $fillable = ['username', 'pass', 'role'];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_user');
    }
}
