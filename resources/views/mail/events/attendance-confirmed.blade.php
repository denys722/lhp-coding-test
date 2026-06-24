@component('mail::message')
# You're on the list

Hi {{ $attendee->name }},

Thanks for registering for **{{ $eventTitle }}**.

**When:** {{ $startsAtLocal }}  
**Where:** {{ $locationName }}

We'll send reminders as the event approaches.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
