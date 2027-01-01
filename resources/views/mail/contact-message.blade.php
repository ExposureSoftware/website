<x-mail::message>
# New message from the website

**From:** {{ $senderName }} &lt;{{ $senderEmail }}&gt;

<x-mail::panel>
{{ $body }}
</x-mail::panel>
</x-mail::message>
