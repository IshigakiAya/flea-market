@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/users/show.css') }}">
@endsection

@section('content')
<div class="mypage-container">
    <div class="user-profile">
        <div class="user-profile__image-wrapper">
            @if ($user->profile_image)
                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="プロフィール画像" class="user-profile__image" />
            @else
                <div class="user-profile__placeholder"></div>
            @endif
        </div>
        <div class="user-profile__name-wrapper">
            <h1 class="user-profile__name">{{ $user->name }}</h1>

            {{-- 平均評価の表示 --}}
            @if (!is_null($user->average_rating))
                <div class="user-profile__rating">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $user->average_rating)
                            <span class="user-profile__star user-profile__star--filled">★</span>
                        @else
                            <span class="user-profile__star user-profile__star--empty">★</span>
                        @endif
                    @endfor
                </div>
            @endif

        </div>
        <div class="user-profile__edit">
            <a href="{{ route('users.edit') }}" class="user-profile__edit-link">プロフィールを編集</a>
        </div>
    </div>

    <div class="tabs">
        {{-- 出品タブのリンク --}}
        <a href="{{ route('users.show', ['tab' => 'sell']) }}" class="{{ $tab === 'sell' ? 'active' : '' }}">出品した商品</a>
        {{-- 購入タブのリンク --}}
        <a href="{{ route('users.show', ['tab' => 'buy']) }}" class="{{ $tab === 'buy' ? 'active' : '' }}">購入した商品</a>
        {{-- 取引中の商品タブのリンク --}}
        <a href="{{ route('users.show', ['tab' => 'trade']) }}" class="{{ $tab === 'trade' ? 'active' : '' }}">
            取引中の商品
            @if (!empty($unreadTotal) && $unreadTotal > 0)
                <div class="badge">
                    <p class="badge__unread-count">
                        {{ $unreadTotal }}
                    </p>
                </div>
            @endif
        </a>
    </div>

    <div class="item-list-container">
        {{-- 出品商品一覧 --}}
        @if ($tab === 'sell')
            @if ($items->isEmpty())
                <p>出品した商品はありません</p>
            @else
                @foreach($items as $item)
                    <div class="item-card-wrapper">
                        <a href="{{ route('items.show', ['item' => $item->id]) }}" class="item-card__link">
                            <div class="item-card__content">
                                <div class="item-card__image-wrapper">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="item-card__image" />
                                </div>
                                <div class="item-card__name-wrapper">
                                    <p class="item-card__name">{{ $item->name }}</p>
                                </div>
                            </div>
                        </a>
                        @if ($item->status === 'sold')
                            <div class="item-card__status">
                                <span class="status-text">Sold</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif

        {{-- 購入商品一覧 --}}
        @elseif ($tab === 'buy')
            @if ($purchases->isEmpty())
                <p>購入した商品はありません</p>
            @else
                @foreach($purchases as $purchase)
                    <div class="item-card-wrapper">
                        <a href="{{ route('items.show', ['item' => $purchase->item->id]) }}" class="item-card__link">
                            <div class="item-card__content">
                                <div class="item-card__image-wrapper">
                                    <img src="{{ asset('storage/' . $purchase->item->image) }}" alt="{{ $purchase->item->name }}" class="item-card__image" />
                                </div>
                                <div class="item-card__name-wrapper">
                                    <p class="item-card__name">{{ $purchase->item->name }}</p>
                                </div>
                            </div>
                        </a>
                        @if ($purchase->item->status === 'sold')
                            <div class="item-card__status">
                                <span class="status-text">Sold</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif

        {{-- 取引中の商品一覧 --}}
        @elseif ($tab === 'trade')
            @if ($trades->isEmpty())
                <p>取引中の商品はありません</p>
            @else
                @foreach($trades as $trade)
                    <div class="item-card-wrapper">
                        {{-- 商品画像を押下→取引チャット画面へ遷移 --}}
                        <a href="{{ route('chats.index', $trade) }}" class="item-card__link">
                            <div class="item-card__content">
                                <div class="item-card__image-wrapper">
                                    <img src="{{ asset('storage/' . $trade->item->image) }}" alt="{{ $trade->item->name }}" class="item-card__image" />

                                    {{-- 各取引ごとの未読件数バッジ --}}
                                    @if ($trade->unread_count > 0)
                                        <div class="badge badge--item">
                                            <span class="badge__unread-count">{{ $trade->unread_count }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="item-card__name-wrapper">
                                    <p class="item-card__name">{{ $trade->item->name }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</div>
@endsection
