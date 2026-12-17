<x-mail::message>
# {{ __('mail.confirm.title') }}

{{ __('mail.confirm.text') }}

<x-mail::button :url="$url">
{{ __('mail.confirm.button') }}
</x-mail::button>

{{ __('mail.confirm.ignore') }}

GrabsGames
</x-mail::message>
