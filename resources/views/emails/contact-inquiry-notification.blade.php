<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Nexvearo Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f5f8; margin: 0; padding: 24px; color: #1a1a1c;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #dfe4eb;">
        <tr>
            <td style="background: #142e6e; padding: 20px 28px; color: #ffffff;">
                <h2 style="margin: 0; font-size: 20px;">New Website Inquiry — Nexvearo</h2>
                <p style="margin: 4px 0 0; font-size: 12px; color: #83e7ee;">Submitted via nexvearo.com/contact</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px 28px; font-size: 14px; line-height: 1.6;">
                <p><strong>Name:</strong> {{ $inquiry->full_name }}</p>
                <p><strong>Email:</strong> {{ $inquiry->work_email }}</p>
                <p><strong>Company:</strong> {{ $inquiry->company_name }}</p>
                <p><strong>Role:</strong> {{ $inquiry->role_title ?: '—' }}</p>
                <p><strong>GPU Fleet:</strong> {{ $inquiry->gpu_fleet_size ?: '—' }}</p>
                <p><strong>Inquiry Type:</strong> {{ ucfirst($inquiry->inquiry_type) }}</p>
                <p><strong>Preferred Office:</strong> {{ strtoupper($inquiry->preferred_office) }}</p>
                <hr style="border: none; border-top: 1px solid #dfe4eb; margin: 18px 0;">
                <p style="margin: 0 0 6px;"><strong>Message:</strong></p>
                <p style="white-space: pre-line; background: #f8f9fc; padding: 14px; border-radius: 8px; margin: 0;">{{ $inquiry->message }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 16px 28px; background: #f8f9fc; font-size: 12px; color: #6b7280;">
                Review and update status inside the Nexvearo Console (/dashboard/inquiries).
            </td>
        </tr>
    </table>
</body>
</html>
