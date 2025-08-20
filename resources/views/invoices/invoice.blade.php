<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .receipt {
            max-width: 300px;
            margin: 20px auto;
            border: 1px solid #000;
            padding: 10px;
        }
        .receipt h1 {
            text-align: center;
        }
        .receipt p {
            margin: 0;
        }
        .receipt .info {
            text-align: center;
        }
        .receipt .items {
            margin-top: 20px;
        }
        .receipt .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt .items table th,
        .receipt .items table td {
            border: 1px solid #000;
            padding: 8px;
        }
        .receipt .total {
            margin-top: 20px;
            text-align: right;
        }
​
    </style>
</head>
<body>
<div class="receipt">
    <div style="display: flex; justify-content: center; align-items: center;">
        <img src="/assets/media/logos/PayMob.png" alt="PayMob" width="200">
    </div>
    <div class="info">
        <p><strong>Invoice #:</strong> {{$invoiceData->id}}</p>
        <br>
        <p><strong>Date:</strong>{{$invoiceData->created_at->format('Y-m-d') }}</p>
        <br>
        <p><strong>Agent:</strong> {{auth()->user()->name }}</p>
        <hr>
        <p><strong>Amount Send:</strong> {{$invoiceData->transfer_amount+$invoiceData->transfer_fee ." ".$invoiceData->sending_currency_ios}}</p>
        <p><strong>Amount Receive:</strong> {{$invoiceData->receive_value." ".$invoiceData->receiving_currency_ios}}</p>
        <br>
        <p>include bonus if applicable T&C's<br> apply to bonus credit </p>
        <br>
        <p><strong>Amount Paid:</strong> {{$invoiceData->transfer_amount+$invoiceData->transfer_fee ." ".$invoiceData->sending_currency_ios}}</p>
        <hr>
        <h3>{{$invoiceData->network_name}}</h3>
        <h4>Details</h4>
        <p>{{$invoiceData->product_name}}</p>
        <hr>
        <h3>Phone Number</h3>
        <h4>{{$invoiceData->phone_number}}</h4>
        <hr>
        <h4>Contact Us : <a href="https://paymob.co/">www.paymob.co</a></h4>
    </div>
    <div class="invoice-buttons" style="display: flex; justify-content: center;">
        <button class="print_btn">
           Print
        </button>
    </div>
</div>
</body>
<script src="/assets/js/vendor/jquery-3.6.0.min.js"></script>
<!-- Bootstrap -->
<script src="/assets/js/bootstrap.min.js"></script>
<!-- PDF Generator -->
<script src="/assets/js/jspdf.min.js"></script>
<script src="/assets/js/html2canvas.min.js"></script>
<!-- Main Js File -->
<script src="/assets/js/main.js"></script>
</html>