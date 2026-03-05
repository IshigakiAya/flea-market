<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Mail\CompletedMail;
use App\Models\Rating;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class RatingController extends Controller
{
    public function store(RatingRequest $request, Purchase $purchase)
    {
        $user = Auth::user();

        $purchase->load('item.user', 'user');

        // 当事者チェック（購入者でも出品者でもないなら404）
        if ($purchase->user_id !== $user->id && $purchase->item->user_id !== $user->id) {
            abort(404);
        }

        // 既に評価済みなら商品一覧へ遷移
        if (Rating::where('purchase_id', $purchase->id)
        ->where('reviewer_id', $user->id)
        ->exists()) {
            return redirect()->route('items.index');
        }

        if ($purchase->user_id === $user->id) {
            // 自分は購入者 → 出品者を評価
            $revieweeId = $purchase->item->user_id;
            $isBuyer = true;
        } else {
            // 自分は出品者 → 購入者を評価
            $revieweeId = $purchase->user_id;
            $isBuyer = false;
        }

        $data = [
            'purchase_id' => $purchase->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $revieweeId,
            'score' => $request->input('score'),
        ];

        Rating::create($data);

        // 購入者が評価したタイミングで、出品者にメール送信
        if ($isBuyer) {
            Mail::to($purchase->item->user->email)->send(new CompletedMail($purchase));
        }

        // 商品一覧へ遷移
        return redirect()->route('items.index');
    }
}
