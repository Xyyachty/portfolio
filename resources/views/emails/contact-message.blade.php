<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $messageSubject }}</title>
</head>
<body style="margin:0; padding:0; background:#f4f4f5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Inter, Arial, sans-serif; color:#18181b;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5; padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border:1px solid #e4e4e7;">
          <tr>
            <td style="background:#030303; padding:24px 32px;">
              <p style="margin:0; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#a1a1aa;">New message from your portfolio</p>
              <h1 style="margin:8px 0 0; font-size:22px; font-weight:600; color:#ffffff;">{{ $messageSubject }}</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 32px 8px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                <tr>
                  <td style="padding:6px 0; width:90px; color:#71717a;">From</td>
                  <td style="padding:6px 0; font-weight:600;">{{ $senderName }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0; color:#71717a;">Email</td>
                  <td style="padding:6px 0;"><a href="mailto:{{ $senderEmail }}" style="color:#18181b;">{{ $senderEmail }}</a></td>
                </tr>
                <tr>
                  <td style="padding:6px 0; color:#71717a;">Subject</td>
                  <td style="padding:6px 0;">{{ $messageSubject }}</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 32px 28px;">
              <div style="border-left:3px solid #030303; background:#fafafa; padding:16px 20px; font-size:15px; line-height:1.65; white-space:pre-wrap;">{{ $body }}</div>
            </td>
          </tr>
          <tr>
            <td style="padding:0 32px 28px;">
              <a href="mailto:{{ $senderEmail }}?subject={{ rawurlencode('Re: ' . $messageSubject) }}" style="display:inline-block; background:#030303; color:#ffffff; text-decoration:none; font-size:12px; letter-spacing:1.5px; text-transform:uppercase; padding:12px 22px;">Reply to {{ $senderName }}</a>
            </td>
          </tr>
          <tr>
            <td style="border-top:1px solid #e4e4e7; padding:16px 32px; font-size:12px; color:#a1a1aa;">
              Sent {{ now()->format('M j, Y g:i A') }}@if ($ip) · IP {{ $ip }}@endif
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
