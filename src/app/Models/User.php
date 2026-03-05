<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function address()
    {
        return $this->hasOne(Address::class);
        // ユーザーに紐づく住所
    }

    public function items()
    {
        return $this->hasMany(Item::class);
        // 出品した商品
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
        // 購入した商品
    }

    public function likes()
    {
        return $this->belongsToMany(Item::class, 'likes', 'user_id', 'item_id')->withTimestamps();
        // いいね機能
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'sender_id');
        // 自分が送信したチャット
    }

    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'reviewer_id');
        // 自分が他ユーザーを評価した記録
    }

    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'reviewee_id');
        // 他ユーザーから自分が評価された記録
    }

    public function getAverageRatingAttribute()
    {
        $average = $this->ratingsReceived()->average('score');

        if ($average === null) {
            return null;
            // まだ評価がない場合
        }

        return round($average);
        // 四捨五入
    }
}