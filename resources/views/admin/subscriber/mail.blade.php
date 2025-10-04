<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> <!-- fixed typo -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Optional: Use inline styles or email-friendly CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .email-container {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <p><strong>Dear {{ $subscriberName }},</strong></p>

        <p><strong>Subject:</strong> {{ $emailSubject }}</p>

        <hr>

        <div>
            {!! $emailBody !!}
        </div>
    </div>
</body>
</html>
