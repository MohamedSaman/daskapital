<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New enquiry | Das Kapital</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafc; color: #0f172a; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <p style="font-size: 14px; font-weight: 600; color: {{ config('daskapital.colors.primary') }}; margin: 0 0 8px;">
            Das Kapital Limited
        </p>
        <h1 style="font-size: 22px; color: {{ config('daskapital.colors.ink') }}; margin: 0 0 20px;">
            New Consultation Inquiry
        </h1>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <tr>
                <td style="padding: 8px 0; font-weight: 600; color: #475569; width: 170px;">Service / Topic:</td>
                <td style="padding: 8px 0;">{{ $inquiry->service_topic }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600; color: #475569;">Contact Name:</td>
                <td style="padding: 8px 0;">{{ $inquiry->full_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600; color: #475569;">Business / Org:</td>
                <td style="padding: 8px 0;">{{ $inquiry->business_name ?: 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600; color: #475569;">Email:</td>
                <td style="padding: 8px 0;">{{ $inquiry->email ?: 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: 600; color: #475569;">Phone:</td>
                <td style="padding: 8px 0;">{{ $inquiry->phone ?: 'Not provided' }}</td>
            </tr>
            @if($inquiry->sector)
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #475569;">Industry:</td>
                    <td style="padding: 8px 0;">{{ $inquiry->sector }}</td>
                </tr>
            @endif
            @if($inquiry->books_method)
                <tr>
                    <td style="padding: 8px 0; font-weight: 600; color: #475569;">Books kept in:</td>
                    <td style="padding: 8px 0;">{{ $inquiry->books_method }}</td>
                </tr>
            @endif
        </table>

        @if($inquiry->message)
            <div style="margin-top: 20px; padding: 14px; background: #f8fafc; border-left: 3px solid {{ config('daskapital.colors.accent') }}; border-radius: 6px;">
                <p style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: {{ config('daskapital.colors.ink') }}; margin: 0 0 6px;">Client Notes</p>
                <p style="font-size: 14px; margin: 0; line-height: 1.6;">{{ $inquiry->message }}</p>
            </div>
        @endif

        @if(!empty($inquiry->blueprint_config))
            <div style="margin-top: 18px; padding: 14px; background: {{ config('daskapital.colors.tint') }}; border: 1px solid #BAE6FD; border-radius: 6px; font-size: 13px;">
                <p style="font-weight: 700; color: {{ config('daskapital.colors.ink') }}; margin: 0 0 6px;">Selected AI &amp; Xero Blueprint</p>
                <ul style="margin: 0; padding-left: 18px; line-height: 1.6;">
                    <li><strong>Tier:</strong> {{ $inquiry->blueprint_config['tierLabel'] ?? 'N/A' }}</li>
                    <li><strong>Cadence:</strong> {{ $inquiry->blueprint_config['cadenceLabel'] ?? 'N/A' }}</li>
                    <li><strong>AI Suite:</strong> {{ $inquiry->blueprint_config['aiName'] ?? 'N/A' }}</li>
                    <li><strong>Monthly Volume:</strong> ~{{ $inquiry->blueprint_config['monthlyTxVolume'] ?? 'N/A' }} transactions</li>
                    <li><strong>Xero Migration:</strong> {{ !empty($inquiry->blueprint_config['needsXeroMigration']) ? 'Yes' : 'No' }}</li>
                </ul>
            </div>
        @endif

        <p style="margin-top: 24px; font-size: 12px; color: #64748b;">
            Submitted from {{ $inquiry->source_page ?: 'Website' }} · {{ $inquiry->created_at?->format('d M Y, H:i') }}
        </p>
    </div>
</body>
</html>
