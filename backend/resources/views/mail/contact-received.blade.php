<x-mail::message>
# New message from the site

**Topic:** {{ $contact->topic }}
**Name:** {{ $contact->name }}
**Email:** {{ $contact->email }}
**Site language:** {{ $contact->locale }}

<x-mail::panel>
{{ $contact->message }}
</x-mail::panel>

Reply to this email to answer {{ $contact->name }} directly.
</x-mail::message>
