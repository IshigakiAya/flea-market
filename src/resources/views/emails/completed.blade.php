@component('mail::message')
# 取引が完了しました

{{ $purchase->item->name }} の取引が完了しました。

購入者：{{ $purchase->user->name }}

@endcomponent
