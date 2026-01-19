<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Order;
use App\Models\Review;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Camps que es poden omplir massivament
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',       
        'is_active',  
    ];

    /**
     * Un usuari pot tenir moltes comandes
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Un usuari pot fer moltes valoracions
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Camps ocults en respostes JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts automàtics
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
