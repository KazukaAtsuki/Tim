<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Project Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9fafb; border-radius: 10px;">
        <h2 style="color: #1e3a8a; margin-bottom: 20px;">New Project Inquiry Received</h2>

        <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #374151; margin-top: 0;">Contact Information</h3>
            <p><strong>Name:</strong> {{ $data['name'] }}</p>
            <p><strong>Email:</strong> <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></p>
            @if(isset($data['company']))
                <p><strong>Company:</strong> {{ $data['company'] }}</p>
            @endif
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px;">
            <h3 style="color: #374151; margin-top: 0;">Project Details</h3>
            <p style="white-space: pre-wrap;">{{ $data['project_details'] }}</p>
        </div>

        <p style="margin-top: 20px; color: #6b7280; font-size: 14px; text-align: center;">
            This inquiry was submitted via GenZys Get Started form
        </p>
    </div>
</body>
</html>