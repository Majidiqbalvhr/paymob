<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>

    <style>
        table {
            width: 95%;
            border-collapse: collapse;
            margin: 50px auto;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            background: #3498db;
            color: white;
            font-weight: bold;
        }

        td,
        th {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            font-size: 18px;
        }


    </style>

</head>

<body>

<div style="width: 95%; margin: 0 auto;">
    <div style="width: 10%; float:left; margin-right: 20px;">
        <img src="{{ public_path('assets/images/logo.png') }}" width="100%"  alt="">
    </div>
    <div style="width: 50%; float: left;">
        <h1>All User Details</h1>
    </div>
</div>

<table style="position: relative; top: 50px;">
    <thead>
    <tr>
        <th>Product Catagory</th>
        <th>Country Name</th>
        <th>Phone Number</th>
        <th>Product SKU</th>
        <th>Transfer Amount</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    @for ($i = 1; $i <= 900; $i++)
        <tr>
            <td>
                <h6>Product Category {{ $i }}</h6>
            </td>
            <td>
                <div class="font-size-13">
                    <h5>Country Name {{ $i }}</h5>
                </div>
            </td>
            <td>
                <h6>123456789{{ $i }}</h6>
            </td>
            <td>
                <h6>Product SKU {{ $i }}</h6>
            </td>
            <td>
                <div class="font-size-13">
                    <h5>{{ $i }}0.00 EUR</h5>
                </div>
            </td>
            <td>
                <div class="font-size-13">
                    <h5>{{ now()->subDays($i)->format('Y-m-d H:i:s') }}</h5>
                </div>
            </td>
        </tr>
    @endfor


    </tbody>
</table>

</body>

</html>
