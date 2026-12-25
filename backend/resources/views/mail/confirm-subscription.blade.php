<x-letter theme="studio" :preheader="__('mail.confirm.text')" :kicker="__('mail.confirm.kicker')" :title="__('mail.confirm.title')">
<x-letter.text>{{ __('mail.confirm.text') }}</x-letter.text>
<x-letter.button :url="$url">{{ __('mail.confirm.button') }}</x-letter.button>
<x-letter.text small>{{ __('mail.confirm.ignore') }}</x-letter.text>
</x-letter>
