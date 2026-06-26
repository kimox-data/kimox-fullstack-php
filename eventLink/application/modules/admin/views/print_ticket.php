<!DOCTYPE html>
<html>
<head>
    <title>Ticket Receipt</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .receipt-box { border: 1px solid #eee; padding: 20px; width: 600px; margin: auto; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 10px; }
        .info { margin-bottom: 10px; }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt-box">
        <div class="title">EventLink - Ticket Receipt</div>
        <div class="info">Name: <?= $ticket['username'] ?></div>
        <div class="info">Email: <?= $ticket['user_email'] ?></div>
        <!-- <div class="info">Event: <?= $ticket['event_title'] ?></div> -->
        <div class="info">Booking Date: <?= date('F j, Y', strtotime($ticket['booked_at'])) ?></div>
        <div class="info">Booking Time: <?= date('g:i a', strtotime($ticket['time_booked'])) ?></div>
        <div class="info">Ticket Code: <?= $ticket['ticket_code'] ?></div>
        <div class="info">Ticket Type: <?= $ticket['ticket_type'] ?></div>
        <div class="info">Ticket Quantity: <?= $ticket['ticket_quantity'] ?></div>
        <div class="info">Total Amount: <?= number_format($ticket['total_amount'], 2) ?></div>
        <div class="info">Ticket Status: <?= ucfirst($ticket['status']) ?></div>
        <hr>
        <p>Thank you for your purchase!</p>
    </div>
</body>
</html>