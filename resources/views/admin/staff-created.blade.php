<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Denmark Martinez Funeral Homes</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; padding: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #333;">Welcome to Denmark Martinez Funeral Homes, {{ $data['name'] }}!</h2>

        <p>Your staff account has been successfully created.</p>

        <p><strong>Here are your login details:</strong></p>
        <ul style="line-height: 1.6;">
            <li><strong>Email:</strong> {{ $data['email'] }}</li>
            <li><strong>Password:</strong> {{ $data['password'] }}</li>
        </ul>

        <p>Please log in using the button below and change your password after your first login for security purposes.</p>

        <div style="text-align: center; margin-top: 25px;">
            <a href="{{ $data['login_url'] }}"
               style="background-color: #007bff; color: #fff; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                Go to Login
            </a>
        </div>

        <p style="margin-top: 30px; color: #777;">If you did not expect this email, please ignore it.</p>

        <p style="margin-top: 20px;">Best regards,<br><strong>Denmark Martinez Funeral Homes Admin Team</strong></p>
    </div>

</body>
</html>
