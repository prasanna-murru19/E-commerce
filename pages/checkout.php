<?php
session_start();
include '../includes/db.php';

// Fetch total cost from session (set in cart page)
$total_cost = isset($_SESSION['total_cost']) ? $_SESSION['total_cost'] : 0;

// Format amount to 2 decimal places
$amount = number_format($total_cost, 2, '.', '');

// Your UPI details
$upi_id = '7842413359@axl';
$payee_name = 'Prasanna Murru';

// Create the UPI payment URL
$upi_url = "upi://pay?pa={$upi_id}&pn=" . urlencode($payee_name) . "&am={$amount}&cu=INR";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay ₹<?= $amount ?> via UPI</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 30px;
            border:2px solid gray;
            border-radius:10px;
            margin-left:600px;
            margin-right:600px;
            padding-left:10px;
            padding-right:10px;
           
        }
        
        #upi-qr {
            margin-top: 20px;
            margin-left:200px;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #2e7d32;
        }
        .upi-id {
            margin-top: 10px;
            font-size: 16px;
            margin-left:10px;
        }
    </style>
</head>
<body>
    <div class="container">
    <h2 style="font-size:30px;"><b>Scan to Pay</b></h2>
    <div class="amount">₹<?= $amount ?></div>
    <div id="upi-qr"></div>

    <script>
        const upiUrl = <?= json_encode($upi_url); ?>;
        new QRCode(document.getElementById("upi-qr"), {
            text: upiUrl,
            width: 200,
            height: 200
        });
    </script>

    <div class="upi-id">Pay to UPI ID: <strong><?= htmlspecialchars($upi_id); ?></strong></div>
</div>
</body>
</html>
