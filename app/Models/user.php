<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illiminate\Foundation\Auth\user as Authtenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class user extends Model 
{
    use HasFactory;
    
    protected $table      ='users';
    protected $primarikey = 'user_id';

    protected $fillable   =[
        'name', 'username', 'email', 'password', 'nim', 'gender', 'no_hp',
        'alamat', 'role', 'graduation_year', 'jurusan',
    ];

    protected $hidden     =['password', 'remember_token'];
    protected $casts      =['delete_at' => 'datetime' ];
}