<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // use Notifiable;
    // protected $fillable = [
    //     'name', 'email', 'password', 'role'
    // ];

    // protected $hidden = [
    //     'password', 'remember_token'
    // ];

    protected function casts(): array
    {
        return[
            'email_verified_at' => 'datetime', 
            'password' => 'hashed'
        ];
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id');
    }

    public function mentor()
    {
        return $this->hasOne(Mentor::class, 'user_id');
    
    }

    public function orangtua()
    {
        return $this->hasOne(Orangtua::class, 'user_id');
    }

    public function isSiswa(): bool {return $this->role === 'siswa';}
    public function isMentor(): bool {return $this->role === 'mentor';}
    public function isOrangtua(): bool {return $this->role === 'orangtua';}
}
