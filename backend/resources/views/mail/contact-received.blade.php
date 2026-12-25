<x-letter theme="studio" :preheader="Str::limit($contact->message, 120)" :kicker="__('mail.contact.kicker')" :title="$contact->name" :games="false">
<x-letter.text>{{ __('mail.contact.topic') }}: <b style="color:#ffcf4d;">{{ __('mail.contact.topics.'.$contact->topic) }}</b><br>{{ __('mail.contact.email') }}: <a href="mailto:{{ $contact->email }}" style="color:#f6f2e8;">{{ $contact->email }}</a><br>{{ __('mail.contact.language') }}: {{ strtoupper($contact->locale) }}</x-letter.text>
<x-letter.panel>{!! nl2br(e($contact->message)) !!}</x-letter.panel>
<x-letter.button :url="'mailto:'.$contact->email">{{ __('mail.contact.button') }}</x-letter.button>
<x-letter.text small>{{ __('mail.contact.hint') }}</x-letter.text>
</x-letter>
