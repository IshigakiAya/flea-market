<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'item_id',
        'address_id',
        'payment_method',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
        // 購入者
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
        // 購入商品
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
        // 購入時の配送先住所
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
        // 取引チャット（1取引に複数チャット）
    }

    public function latestChat()
    {
        return $this->hasOne(Chat::class)->latestOfMany();
        // 最新チャットメッセージ（１件）
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
        // この取引に対する評価（購入者→出品者、出品者→購入者の2件まで）
    }
}
