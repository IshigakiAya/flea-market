<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatRequest;
use App\Models\Chat;
use App\Models\Purchase;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Purchase $purchase)
    {
        $user = Auth::user();

        $purchase->load(['item.user', 'user']);

        // 当事者チェック（購入者でも出品者でもないなら404）
        if ($purchase->user_id !== $user->id && $purchase->item->user_id !== $user->id) {
            abort(404);
        }

        // 取引相手（出品者or購入者）
        $partner = $purchase->user_id === $user->id
            ? $purchase->item->user // 出品者
            : $purchase->user; // 購入者

        // 評価状況の取得
        $buyerId = $purchase->user_id;
        $sellerId = $purchase->item->user->id;

        $buyerHasRated = Rating::where('purchase_id', $purchase->id)
            ->where('reviewer_id', $buyerId)
            ->exists();

        $sellerHasRated = Rating::where('purchase_id', $purchase->id)
            ->where('reviewer_id', $sellerId)
            ->exists();

        // 購入者用：取引完了ボタンの表示
        $showCompleteButton = ($user->id === $buyerId && ! $buyerHasRated);

        // 出品者用：評価モーダルの表示
        $openRatingModal = ($user->id === $sellerId && $buyerHasRated && ! $sellerHasRated);

        // この取引のチャットメッセージ一覧（古い順）
        $chats = $purchase->chats()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        // 取引中の商品全部
        $trades = Purchase::with(['item', 'latestChat'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id) // 自分が購入者
                    ->orWhereHas('item', function ($q) use ($user) { // 自分が出品者
                        $q->where('user_id', $user->id);
                    });
            })
            // 各取引の未読件数(自分視点)・評価件数をカウント
            ->withCount([
                'chats as unread_count' => function ($q) use ($user) {
                    $q->unreadFor($user->id);
                },
                'ratings',
            ])
            ->get()
            // 評価が2件そろった取引は「取引中」から除外
            ->where('ratings_count', '<', 2)
            // 最新メッセージを日時が新しい順に並べ替え
            ->sortByDesc(function ($trade) {
                return optional($trade->latestChat)->created_at;
            })
            // インデックスを整理
            ->values();

            // この取引の「相手からのメッセージ」を既読にする
            $purchase->chats()
                ->unreadFor($user->id)
                ->update(['is_read' => true]);

        $item = $purchase->item;

        return view('chats.index', compact('user', 'purchase', 'item', 'partner', 'chats', 'trades', 'showCompleteButton', 'openRatingModal'));
    }

    public function store(ChatRequest $request, Purchase $purchase)
    {
        $user = Auth::user();

        // 当事者チェック（購入者でも出品者でもないなら404）
        $purchase->load('item');
        if ($purchase->user_id !== $user->id && $purchase->item->user_id !== $user->id) {
            abort(404);
        }

        $data = [
            'purchase_id' => $purchase->id,
            'sender_id' => $user->id,
            'chat_message' => $request->input('chat_message'),
            'is_read' => false, // 相手にとって未読
        ];

        if ($request->hasFile('chat_image')) {
            // storage/app/public/chat_images に保存
            $path = $request->file('chat_image')->store('chat_images', 'public');
            $data['chat_image'] = $path;
        }

        Chat::create($data);

        // 同じ取引チャット画面にリダイレクト
        return redirect()->route('chats.index', $purchase);
    }

    public function update(ChatRequest $request, Purchase $purchase, Chat $chat)
    {
        $user = Auth::user();

        // チャットが取引に属しているかチェック
        if ($chat->purchase_id !== $purchase->id) {
            abort(404);
        }

        // 自分が送信者でなければ編集不可
        if ($chat->sender_id !== $user->id) {
            abort(403);
        }

        // 更新用データ（配列）
        $data = [
            'chat_message' => $request->input('chat_message'),
        ];

        // 画像が再アップロードされた場合
        if ($request->hasFile('chat_image')) {
            // 旧画像があれば削除
            if ($chat->chat_image) {
                Storage::disk('public')->delete($chat->chat_image);
            }
            $path = $request->file('chat_image')->store('chat_images', 'public');
            $data['chat_image'] = $path;
        }

        // チャット1件を更新
        $chat->update($data);

        // 同じ取引チャット画面にリダイレクト
        return redirect()->route('chats.index', $purchase);
    }

    public function destroy(Purchase $purchase, Chat $chat)
    {
        $user = Auth::user();

        // チャットが取引に属しているかチェック
        if ($chat->purchase_id !== $purchase->id) {
            abort(404);
        }

        // 自分が送信者でなければ削除不可
        if ($chat->sender_id !== $user->id) {
            abort(403);
        }

        // ソフトデリート
        $chat->delete();

        return redirect()->route('chats.index', $purchase);
    }
}
