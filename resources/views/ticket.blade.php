<!DOCTYPE html>
<html>
<head>
    <title>Ticket</title>
</head>
<body>

<h2>🎟️ Booking Ticket</h2>

<p><strong>Name:</strong> {{ $booking->full_name }}</p>
<p><strong>Age:</strong> {{ $booking->age }}</p>
<p><strong>Boat:</strong> {{ $booking->boat_id }}</p>
<p><strong>Schedule:</strong> {{ $booking->schedule_id }}</p>
<p><strong>Price:</strong> ₱{{ $booking->price }}</p>

<h3>QR Code:</h3>

{!! $qr !!}

</body>
</html>