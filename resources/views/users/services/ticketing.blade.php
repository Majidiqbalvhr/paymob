<!DOCTYPE html>
<html>
<head>
    <style>
        .card {
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 20px;
            margin: 20px auto; /* Center align the card horizontally */
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .logo {
            margin-bottom: 20px;
        }

        h1 {
            background-color: blue; /* Set the background color to blue */
            color: white; /* Set the text color to white */
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="card">
    <p>Help us protect your account</p>
    <p>efore you sign in, we need to verify your identity. Enter the following code on the sign-in page.</p>
    <img src="assets/media/logos/PayMob.png" height="80" class="logo" alt="">
    <h1>{{ $otp }}</h1>
    <p>If you have not recently tried to sign into PayMob, we recommend changing your password and setting up Two-Factor Authentication to keep your account safe. Your verification code expires after 60 minutes.</p>
    <p>PayMob</p>
    <p>You're receiving this email because of your account on PayMob.co. <a href="{{ config('app.url') }}/ResetPassword">Click here to reset password</a>
</div>
</body>
</html>
