<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body style="background-color: #f3f4f6; display: flex; flex-direction:row; justify-content:center;">
    <div
        style="display: flex; flex-direction:column; align-items:center; gap:1.5rem; width:28.438rem; margin-top:2.5rem">
        <img src="{{ asset('/assets/quizwiz.svg') }}" alt="quizwiz logo">
        <h2 style="font-size: 2.5rem; font-weight: 700; text-align:center; margin: 0;">
            Verify your email address to get started</h2>
        <p style="width: 100%; text-align:left; padding-left:0.688rem; margin:0;">Hi {{ $user }},</p>
        <p style="margin: 0;">You're almost there! To complete your sign up, please verify your email address.</p>
        <a href="{{ $url }}"
            style="padding: 0.625rem 1.5rem; background-color: #4B69FD; color: white; border-radius: 0.625rem; text-decoration:none; font-weight:600;">Verify
            now</a>
    </div>
</body>

</html>
