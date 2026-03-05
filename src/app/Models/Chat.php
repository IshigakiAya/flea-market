<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chat extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'purchase_id',
        'sender_id',
        'chat_message',
        'chat_image',
        'is_read',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // 未読件数カウント用スコープ
    public function scopeUnreadFor($query, $userId)
    {
        // 自分が送ったメッセージは含めない
        return $query->where('sender_id', '!=', $userId)->where('is_read', false);
    }
}
