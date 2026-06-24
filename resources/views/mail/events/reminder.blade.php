@component('mail::message')
# Event reminder ({{ $windowLabel }})

Hi {{ $attendee->name }},

This is a friendly reminder that **{{ $eventTitle }}** is coming up in about **{{ $windowLabel }}**.

**When:** {{ $startsAtLocal }}  
**Where:** {{ $locationName }}

See you there!

Thanks,<br>
{{ config('app.name') }}
@endcomponent
