<x-mail::message>
# {{ $title }}

{{ $excerpt }}

<x-mail::button :url="$url">
{{ __('mail.post.button') }}
</x-mail::button>

GrabsGames

<small>{{ __('mail.post.why') }} [{{ __('mail.post.unsubscribe') }}]({{ $unsubscribeUrl }})</small>
</x-mail::message>
