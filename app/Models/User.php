<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Các field cho phép gán giá trị hàng loạt
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // customer | admin | super_admin
        'email_verified_at',
        
    ];

    /**
     * Các field sẽ ẩn khi trả về JSON/Array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Các field sẽ được cast sang kiểu dữ liệu mong muốn
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Quan hệ: Một User có nhiều đơn hàng
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Kiểm tra role của user
     */
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->role === 'super_admin';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }
    public function reviews()
{
    return $this->hasMany(Review::class);
}

}
