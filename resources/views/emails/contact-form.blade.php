<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f4f4f4;">
        <tr>
            <td align="center">
                <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; margin: 20px 0; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding: 20px 0; background-color: #4a5568; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">New Contact Form Submission</h1>
                        </td>
                    </tr>
                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 40px;">
                            <p style="font-size: 16px; color: #333333; margin-bottom: 20px;">You have received a new message from your website's contact form:</p>
                            
                            <p style="font-size: 16px; color: #555555; margin: 10px 0;"><strong>Name:</strong> {{ $data['name'] }}</p>
                            
                            <p style="font-size: 16px; color: #555555; margin: 10px 0;"><strong>Email:</strong> <a href="mailto:{{ $data['email'] }}" style="color: #3498db; text-decoration: none;">{{ $data['email'] }}</a></p>
                            
                            @if (!empty($data['phone']))
                                <p style="font-size: 16px; color: #555555; margin: 10px 0;"><strong>Phone:</strong> {{ $data['phone'] }}</p>
                            @endif
                            
                            <p style="font-size: 16px; color: #555555; margin: 10px 0;"><strong>Subject:</strong> {{ $data['subject'] }}</p>
                            
                            <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 20px 0;">
                            
                            <p style="font-size: 16px; color: #333333; margin-bottom: 10px;"><strong>Message:</strong></p>
                            <p style="font-size: 16px; color: #555555; line-height: 1.6; margin-top: 0; background-color: #f9f9f9; padding: 15px; border-radius: 5px;">
                                {{ $data['message'] }}
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding: 20px; font-size: 12px; color: #999999; background-color: #f4f4f4; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <p style="margin: 0;">This email was sent from your website's contact form.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>