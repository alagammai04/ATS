<!DOCTYPE html>
<html>
<head>
    <title>Interview Scheduled</title>
</head>
<body>
    <h2>Hello {{ $candidate->name }},</h2>

    <p>Your interview has been scheduled successfully 🎉</p>

    <p><strong>Round:</strong> {{ $round }}</p>
    <p><strong>Date & Time:</strong> {{ \Carbon\Carbon::parse($datetime)->format('d M Y, h:i A') }}</p>

    <br>
    <p>Best of luck!</p>
    <p><strong>HR Team</strong></p>
</body>
</html>
