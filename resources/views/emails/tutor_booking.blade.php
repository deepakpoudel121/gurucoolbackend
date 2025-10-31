<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Notification</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>
        @if($recipientType === 'tutor')
            Hello {{ $booking->tutor->name }},
        @else
            Hello {{ $booking->user->name }},
        @endif
    </h2>

    <p>
        @if($recipientType === 'tutor')
            A new student has booked a inquiry session with you!
        @else
            Your tutoring session has been successfully booked.
        @endif
    </p>

    <p><strong>Date:</strong> {{ $booking->date }}</p>
    <p><strong>Time:</strong> {{ $booking->time }}</p>

    <p>Thank you for using our platform.</p>
</body>
</html>
