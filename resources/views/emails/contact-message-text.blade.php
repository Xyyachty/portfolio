New message from your portfolio

From:    {!! $senderName !!}
Email:   {!! $senderEmail !!}
Subject: {!! $messageSubject !!}

{!! $body !!}

--
Sent {{ now()->format('M j, Y g:i A') }}@if ($ip) · IP {{ $ip }}@endif

Reply to this email to answer {!! $senderName !!} directly.
