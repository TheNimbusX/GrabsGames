<x-letter :theme="$theme" :preheader="$excerpt" :kicker="__('mail.post.kicker')" :title="$title" :unsubscribe="$unsubscribeUrl" :reason="__('mail.post.why')">
@if ($cover)
<a href="{{ $url }}"><img class="fluid" src="{{ $cover }}" width="546" alt="" style="width:546px;max-width:100%;height:auto;margin-bottom:22px;border:3px solid #07070e;"></a>
@endif
<x-letter.text>{{ $excerpt }}</x-letter.text>
<x-letter.button :url="$url" :theme="$theme">{{ __('mail.post.button') }}</x-letter.button>
</x-letter>
