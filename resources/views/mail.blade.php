<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100..900&family=Raleway:wght@100..900&display=swap');

        body {
            font-family: "Inter", sans-serif;
        }

        h2 {
            font-family: "Raleway", sans-serif;
        }

        @media only screen and (max-width: 480px) {
            .container {
                width: 90% !important;
                padding: 40px 10px !important;
            }

            .btn {
                padding: 12px 20px !important;
                font-size: 16px !important;
            }

            h2 {
                font-size: 24px !important;
            }

            p {
                font-size: 14px !important;
            }
        }
    </style>
</head>

<body style="background-color: #f3f4f6; margin: 0; padding: 0; text-align: center;">
    <div class="container"
        style="max-width: 455px; width: 100%; margin: 0 auto; padding: 40px 0 200px 0; text-align: center;">
        <img src="{{ asset('/assets/quizwiz.png') }}" alt="quizwiz logo" style="max-width: 73px; margin-bottom: 24px">
        <h2 style="font-size: 40px; font-weight: bold; text-align: center; margin: 0; margin-bottom: 26px">
            Verify your email address to get started
        </h2>
        <p style="max-width: 455px; width: 100%; text-align: left; padding-left: 11px; margin: 0; margin-bottom: 26px">
            Hi {{ $user }},
        </p>
        <p style="margin: 0; text-align: left; margin-bottom: 26px">
            {{ $text }}
        </p>
        <table cellpadding="0" cellspacing="0" border="0" style="margin: 20px auto 0 auto;">
            <tr>
                <td style="background-color: #4B69FD; border-radius: 8px;">
                    <a href="{{ $url }}" class="btn"
                        style="display: inline-block; color: #fff; text-decoration: none; font-weight: bold; padding: 10px 24px;">
                        Verify now
                    </a>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
