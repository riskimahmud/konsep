<?php

namespace App\Models;

use App\Models\Uuid;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Uuid, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $primaryKey   = "id";
    public    $incrementing = false;

    protected $fillable = [
        'name', 'email', 'email_verified_at', 'password', 'phone_number', 'photo_url', 'otp', 'status'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getRoleId()
    {
        return $this->roles->pluck('id');
    }

    public function getRoleNames()
    {
        return $this->roles->pluck('name')->implode('');
    }

    public function getOtp()
    {
        return $this->hasOne(UserOtp::class, 'user_id', 'id');
    }
}
