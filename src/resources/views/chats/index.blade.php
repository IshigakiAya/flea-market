@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/chats/index.css') }}">
@endsection

@section('content')
<div class="chat-page">

    {{-- サイドバー --}}
    <aside class="chat-page__sidebar">
        <h3 class="chat-sidebar__title">その他の取引</h3>

        @php
            // 現在表示中の取引を除外
            $otherTrades = $trades->where('id', '!=', $purchase->id);
        @endphp

        @if ($otherTrades->isNotEmpty())
            <ul class="chat-sidebar__list">
                @foreach ($otherTrades as $otherTrade)
                    <li>
                        <a href="{{ route('chats.index', $otherTrade) }}" class="chat-sidebar__item">
                            {{ $otherTrade->item->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </aside>

    {{-- メインコンテンツ --}}
    <div class="chat-page__content">
        <section class="chat-page__header">
            <div class="chat-header__partner">
                <div class="chat-header__avatar-wrapper">
                    @if ($partner->profile_image)
                        <img
                            src="{{ asset('storage/' . $partner->profile_image) }}"
                            alt="プロフィール画像"
                            class="chat-header__avatar"
                        >
                    @else
                        <div class="chat-header__avatar-placeholder"></div>
                    @endif
                </div>

                <h1 class="chat-header__title">
                    「<span class="chat-header__user-name">{{ $partner->name }}</span>」さんとの取引画面
                </h1>
            </div>

            {{-- 取引完了ボタン --}}
            @if ($showCompleteButton)
                <div class="chat-header__complete-button-wrapper">
                    <a class="chat-header__complete-button" href="#rating-modal">取引を完了する</a>
                </div>
            @endif
        </section>

        {{-- 商品情報 --}}
        <section class="chat-page__item-info">
            <div class="item-info__image-group">
                <img
                    src="{{ asset('storage/' . $item->image) }}"
                    alt="{{ $item->name }}"
                    class="item-info__image"
                >
            </div>
            <div class="item-info__description">
                <h2 class="item-info__name">{{ $item->name }}</h2>
                <p class="item-info__price">
                    ¥ {{ number_format($item->price) }}
                </p>
            </div>
        </section>

        {{-- メッセージ一覧 --}}
        <section class="chat-page__messages">
            @php
                $editingId = request('edit'); // 編集中のメッセージID（なければ null）
            @endphp

            @foreach ($chats as $chat)
                @php
                    $isMine = $chat->sender_id === $user->id;
                    $messageUser = $isMine ? $user : $partner;
                @endphp

                <div
                    id="chat-{{ $chat->id }}"
                    class="chat-message {{ $isMine ? 'chat-message--mine' : 'chat-message--partner' }}"
                >
                    <div class="chat-message__meta">
                        <div class="chat-message__header {{ $isMine ? 'chat-message__header--mine' : 'chat-message__header--partner' }}">
                            @if ($isMine)
                                {{-- 自分のユーザー名・アイコン --}}
                                <div class="chat-message__avatar-wrapper">
                                    @if ($messageUser->profile_image)
                                        <img
                                            src="{{ asset('storage/' . $messageUser->profile_image) }}"
                                            alt="プロフィール画像"
                                            class="chat-message__avatar"
                                        >
                                    @else
                                        <div class="chat-message__avatar-placeholder"></div>
                                    @endif
                                </div>
                                <span class="chat-message__user-name">{{ $messageUser->name }}</span>
                            @else
                                {{-- 相手のユーザー名・アイコン --}}
                                <span class="chat-message__user-name">{{ $messageUser->name }}</span>
                                <div class="chat-message__avatar-wrapper">
                                    @if ($messageUser->profile_image)
                                        <img
                                            src="{{ asset('storage/' . $messageUser->profile_image) }}"
                                            alt="プロフィール画像"
                                            class="chat-message__avatar"
                                        >
                                    @else
                                        <div class="chat-message__avatar-placeholder"></div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="chat-message__body">
                            @if ($editingId == $chat->id && $isMine)
                                {{-- ＊チャット編集モード＊ --}}
                                <form
                                    action="{{ route('chats.update', ['purchase' => $purchase->id, 'chat' => $chat->id]) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    class="chat-message__edit-form"
                                >
                                    @csrf
                                    @method('patch')

                                    {{-- 編集フォーム --}}
                                    <div class="chat-message__wrapper chat-message__wrapper--edit">
                                        <textarea
                                            name="chat_message"
                                            class="chat-message__edit-textarea"
                                        >{{ old('chat_message', $chat->chat_message) }}</textarea>
                                    </div>

                                    <div class="chat-message__edit-actions">
                                        {{-- 保存ボタン --}}
                                        <button type="submit" class="chat-message__action chat-message__action--save">
                                            保存
                                        </button>
                                        {{-- キャンセルボタン --}}
                                        <a
                                            href="{{ route('chats.index', $purchase) }}"
                                            class="chat-message__action chat-message__action--cancel"
                                        >
                                            キャンセル
                                        </a>
                                        {{-- 画像変更ボタン --}}
                                        <label class="chat-message__action chat-message__action--image">
                                            画像を変更
                                            <input
                                                type="file"
                                                name="chat_image"
                                                class="chat-form__input-image"
                                            >
                                        </label>
                                    </div>
                                </form>
                            @else

                                {{-- ＊通常表示モード＊ --}}
                                @if ($chat->chat_message)
                                    <div class="chat-message__wrapper">
                                        <p class="chat-message__text">{{ $chat->chat_message }}</p>
                                    </div>
                                @endif

                                @if ($chat->chat_image)
                                    <div class="chat-message__image-wrapper">
                                        <img
                                            src="{{ asset('storage/' . $chat->chat_image) }}"
                                            alt="取引メッセージ画像"
                                            class="chat-message__image"
                                        >
                                    </div>
                                @endif

                                {{-- 自分のメッセージのときだけ 編集 削除 を表示 --}}
                                @if ($isMine)
                                    <div class="chat-message__actions">
                                        {{-- 編集 --}}
                                        <a
                                            href="{{ route('chats.index', ['purchase' => $purchase->id, 'edit' => $chat->id]) }}#chat-{{ $chat->id }}"
                                            class="chat-message__action chat-message__action--edit"
                                        >
                                            編集
                                        </a>

                                        {{-- 削除フォーム --}}
                                        <form
                                            action="{{ route('chats.destroy', [$purchase, $chat]) }}"
                                            method="POST"
                                            class="chat-message__delete-form"
                                        >
                                            @csrf
                                            @method('delete')
                                            <button
                                                type="submit"
                                                class="chat-message__action chat-message__action--delete"
                                            >
                                                削除
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- チャット送信フォーム --}}
        <section class="chat-page__create-form">
            <div class="chat-form__wrapper">

                {{-- エラーメッセージ --}}
                {{-- 本文用 --}}
                @if ($errors->has('chat_message'))
                    <div class="chat-form__errors">
                        @foreach ($errors->get('chat_message') as $message)
                            <p class="chat-form__error">{{ $message }}</p>
                        @endforeach
                    </div>
                @endif
                {{-- 画像用 --}}
                @if ($errors->has('chat_image'))
                    <div class="chat-form__errors">
                        @foreach ($errors->get('chat_image') as $message)
                            <p class="chat-form__error">{{ $message }}</p>
                        @endforeach
                    </div>
                @endif

                <form
                    class="chat-form__form"
                    action="{{ route('chats.store', $purchase) }}"
                    method="post"
                    enctype="multipart/form-data"
                    novalidate
                >
                    @csrf
                    <div class="chat-form__inputs">
                        <input
                            class="chat-form__input-text"
                            type="text"
                            name="chat_message"
                            placeholder="取引メッセージを記入してください"
                            value="{{ old('chat_message') }}"
                        >

                        <label class="chat-form__input-image-label">
                            画像を追加
                            <input
                                type="file"
                                name="chat_image"
                                class="chat-form__input-image"
                            >
                        </label>

                        <button class="chat-form__button-submit" type="submit">
                            <img
                                src="{{ asset('img/inputbutton1.png') }}"
                                alt="送信"
                                class="chat-form__button-icon"
                            >
                        </button>
                    </div>
                </form>
            </div>
        </section>

        @php
            $forceOpenByError = $errors->has('score');
        @endphp

        {{-- 取引完了モーダル（評価） --}}
        <section
            id="rating-modal"
            class="rating-modal {{ ($openRatingModal || $forceOpenByError) ? 'rating-modal--open' : '' }}"
        >
            <div class="rating-modal__overlay">
                <div class="rating-modal__content">
                    <div class="rating-modal__header">
                        <h2 class="rating-modal__title">取引が完了しました。</h2>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('ratings.store', $purchase) }}"
                        class="rating-modal__form"
                    >
                        @csrf

                        {{-- 評価選択フォーム --}}
                        <div class="rating-modal__form-group">
                            <p class="rating-modal__text">今回の取引相手はどうでしたか？</p>
                            <div class="rating-modal__stars">
                                @for ($i =5; $i >= 1; $i--)
                                    <input
                                        type="radio"
                                        id="rating-star-{{ $i }}"
                                        name="score"
                                        value="{{ $i }}"
                                        class="rating-modal__star-input"
                                        @checked(old('score') == $i)
                                    >
                                    <label
                                        for="rating-star-{{ $i }}"
                                        class="rating-modal__star-label"
                                    >
                                        ★
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="rating-modal__actions">
                            {{-- 'score'のエラーメッセージ --}}
                            @if ($errors->has('score'))
                                <p class="rating-modal__error">
                                    {{ $errors->first('score') }}
                                </p>
                            @endif
                            {{-- 送信ボタン --}}
                            <button type="submit" class="rating-modal__submit">
                                送信する
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>
</div>

<script>
(function() {
    var input = document.querySelector('.chat-form__input-text');
    if (!input) return;

    var purchaseId = @json($purchase->id);
    var key = 'chat_draft_' + purchaseId;

    // 1. ページ読み込み時：値が空なら localStorage から復元
    var saved = localStorage.getItem(key);
    if (saved && !input.value) {
        input.value = saved;
    }

    // 2. 入力のたびに保存
    input.addEventListener('input', function () {
        localStorage.setItem(key, this.value);
    });

    // 3. フォーム送信時に下書きを削除
    var form = document.querySelector('.chat-form__form');
    if (form) {
        form.addEventListener('submit', function () {
            localStorage.removeItem(key);
        });
    }
})();
</script>
@endsection