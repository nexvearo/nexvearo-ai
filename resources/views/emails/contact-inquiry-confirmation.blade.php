<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>We received your inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f5f8; margin: 0; padding: 24px; color: #1a1a1c;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #dfe4eb;">
        <tr>
            <td style="background: #142e6e; padding: 22px 28px; color: #ffffff;">
                <h2 style="margin: 0; font-size: 20px;">Thank you for contacting Nexvearo</h2>
                <p style="margin: 4px 0 0; font-size: 12px; color: #83e7ee;">AI GPU Workload Orchestration &amp; Compute Resource Optimization</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px 28px; font-size: 14px; line-height: 1.65;">
                <p>Hi {{ $inquiry->full_name }},</p>
                <p>We have received your <strong>{{ ucfirst($inquiry->inquiry_type) }}</strong> inquiry on behalf of <strong>{{ $inquiry->company_name }}</strong>. Our engineering and operations team will review your request and respond within one business day.</p>
                <p style="background: #f8f9fc; padding: 14px; border-radius: 8px; border-left: 3px solid #142e6e; margin: 18px 0;">
                    <strong>Summary:</strong><br>
                    {{ $inquiry->message }}
                </p>
                <p style="margin-bottom: 0;">Best regards,<br><strong>Nexvearo Team</strong></p>
            </td>
        </tr>
        <tr>
            <td style="padding: 16px 28px; background: #f8f9fc; font-size: 11px; color: #6b7280; line-height: 1.5;">
                <strong>Nexvearo Technologies, Inc.</strong> · 353 Kearny Street, San Francisco, CA 94108, USA · +1 415-578-4931<br>
                <strong>Nexvearo Technologies (Private) Limited</strong> · 16 Station Road, Colombo 04, Sri Lanka · +94 77 002 5343
            </td>
        </tr>
    </table>
</body>
</html>
