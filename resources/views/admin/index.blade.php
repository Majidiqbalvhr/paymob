@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Dashboard</h4>

                        <div class="page-title-right">
                            <select class="form-control form-control-solid" id="monthFilter">
                                <option value="">Select Time Period</option>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="current_month">Current Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="last_3_month">Last 3 month</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->
        {{----}}

        <div class="row">
            <div class="col-xl-2 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">Total Balance</p>
                            @if($user->hasRole("SuperAdmin"))
                            <h4 class="mb-2">{{ round($data['Balance'], 2) }}</h4>
                            @else
                            <h4 class="mb-2">{{ round($data->balance, 2) }}</h4>
                            @endif
                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-success rounded-3">
                                        <i class="mdi mdi-currency-usd font-size-24"></i>
                                    </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
            <div class="col-xl-2 col-md-6">
                <div class="card d-flex justify-content-center align-items-center" style="position: relative;">
                    <div class="spinner-border spinner" role="status" id=""
                         style="position: absolute; z-index: 2; display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">Total Transactions</p>
                                <h4 class="mb-2" id="totalTransaction">{{round($totalTransaction ?? '0',2) }}</h4>

                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-primary rounded-3">
                                        <i class="ri-shopping-cart-2-line font-size-24"></i>
                                    </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
            <div class="col-xl-2 col-md-6">
                <div class="card d-flex justify-content-center align-items-center" style="position: relative;">
                    <div class="spinner-border spinner" role="status"
                         style="position: absolute; z-index: 2; display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">Total Amount of Transactions</p>

                                <h4 class="mb-2"
                                    id="totalTransactionAmount">{{ round($totalTransactionAmount,2) }}</h4>
                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-primary rounded-3">
                                        <i class="ri-user-3-line font-size-24"></i>
                                        </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
            <div class="col-xl-2 col-md-6">
                <div class="card d-flex justify-content-center align-items-center" style="position: relative;">
                    <div class="spinner-border spinner" role="status" id=""
                         style="position: absolute; z-index: 2; display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">Total Users</p>
                                <h4 class="mb-2" id="totalUsers">{{count($users)}}</h4>
                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-success rounded-3">
                                        <i class="mdi mdi-currency-btc font-size-24"></i>
                                    </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
            <div class="col-xl-2 col-md-6">
                <div class="card d-flex justify-content-center align-items-center" style="position: relative;">
                    <div class="spinner-border spinner" role="status" id=""
                         style="position: absolute; z-index: 2; display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">OutStanding Balance</p>
                                <h4 class="mb-2" id="outstandingBalance">{{round($outstandingBalance,2)}}</h4>
                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-success rounded-3">
                                        <i class="mdi mdi-currency-btc font-size-24"></i>
                                    </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
             @if($user->hasRole("SuperAdmin"))
            <div class="col-xl-2 col-md-6">
                <div class="card d-flex justify-content-center align-items-center" style="position: relative;">
                    <div class="spinner-border spinner" role="status" id=""
                         style="position: absolute; z-index: 2; display: none;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="text-truncate font-size-14 mb-2">Total Profit</p>
                                <h4 class="mb-2" id="totalProfit">{{round($profit,2)}}</h4>
                            </div>
                            <div class="avatar-sm">
                                    <span class="avatar-title bg-light text-success rounded-3">
                                       <i class="mdi mdi-currency-usd font-size-24"></i>
                                    </span>
                            </div>
                        </div>
                    </div><!-- end cardbody -->
                </div><!-- end card -->
            </div><!-- end col -->
            @endif

        </div><!-- end row -->
        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4">Top Recent 5 Transactions</h3>
                            <!-- Button trigger modal -->
                        </div>
                        <div class="table-responsive">
                            <table id="myTable"
                                   class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                <thead class="table-light">
                                <tr>
                                    <th>Product Catagory</th>
                                    <th>Country Name</th>
                                    <th>Phone Number</th>
                                    <th>Product SKU</th>
                                    <th>Transfer Amount</th>
                                    <th>Transfer Fee</th>
                                    <th>Date</th>
                                </tr>
                                </thead><!-- end thead -->
                                <tbody id="filterTransactions">
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td>
                                            <h6>{{$transaction->invoice->product_category ?? "" }}</h6>
                                        </td>
                                        <td>
                                            <div class="font-size-13">
                                                <h5>{{$transaction->country_name}}</h5>
                                            </div>
                                        </td>
                                        <td>
                                            <h6>{{ $transaction->phone_number }}</h6>
                                        </td>
                                        <td>
                                            <h6>{{$transaction->product_sku }}</h6>
                                        </td>
                                        <td>
                                            <div class="font-size-13">
                                                <h5>{{$transaction->transfer_amount}} EUR</h5>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($transaction->transfer_fee === null)
                                                <h6>0</h6>
                                            @else
                                                <h6>{{$transaction->transfer_fee}}</h6>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="font-size-13">
                                                <h5>{{$transaction->created_at}}</h5>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <!-- end -->
                                </tbody><!-- end tbody -->
                            </table> <!-- end table -->
                        </div>
                    </div><!-- end card -->

                </div>
                <!-- end col -->
            </div>

            <!-- end row -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4">Top 5 Product</h3>
                            <!-- Button trigger modal -->
                        </div>
                        <div class="table-responsive">
                            <table id="myTable"
                                   class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Qty</th>
                                </tr>
                                </thead><!-- end thead -->
                                <tbody id="filterProducts">
                                @foreach ($topNetworks as $invoices)
                                    <tr>
                                        <td class="mb-1"><h5>{{$invoices->network_name }}</h5></td>
                                        <td class="mb-1"><h6>{{$invoices->count }}</h6></td>
                                    </tr>
                                @endforeach
                                <!-- end -->
                                </tbody><!-- end tbody -->
                            </table> <!-- end table -->
                        </div>
                    </div><!-- end card -->

                </div>
                <!-- end col -->
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4">Monthly Utility & TopUp record</h3>
                            <!-- Button trigger modal -->
                        </div>
                        <canvas id="transactionChart" width="400" height="200"></canvas>
                    </div><!-- end card -->

                </div>
                <!-- end col -->
            </div>
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4">Cash fallow</h3>
                            <!-- Button trigger modal -->
                        </div>
                        <canvas id="monthlyChartCashFaloo" width="400" height="200"></canvas>

                    </div><!-- end card -->

                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
    </div>
    <!-- Include Chart.js from a CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Get your monthly data from PHP, e.g., from your Laravel Blade template
        var monthlyTotals = {!! json_encode($monthlyTotals) !!};
        var daySums = {!! json_encode($daySums) !!};
        var dateLabels = [];
        var currentDate = new Date();
        for (var i = 0; i < 30; i++) {
            dateLabels.unshift(currentDate.toISOString().split('T')[0]);
            currentDate.setDate(currentDate.getDate() - 1);
        }
        // Extract data for Mobile TopUp and Electricity Bill for each date
        var mobileTopUpData = dateLabels.map(function (date) {
            return daySums[date] ? daySums[date][date + "MobileTopUp"] || 0 : 0;
        });
        var electricityBillData = dateLabels.map(function (date) {
            return daySums[date] ? daySums[date][date + "ElectricityBill"] || 0 : 0;
        });
        var totalMobileTopUp = mobileTopUpData.reduce((a, b) => a + b, 0);
        var totalElectricityBill = electricityBillData.reduce((a, b) => a + b, 0);
        var totalAmount = totalMobileTopUp + totalElectricityBill;
        var ctx = document.getElementById('transactionChart').getContext('2d');
        var transactionUtilityChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: dateLabels,
                datasets: [
                    {
                        label: 'Electricity Bill',
                        data: electricityBillData,
                        backgroundColor: '#63D2DB',
                        borderColor: '#63D2DB',
                        borderWidth: 2,
                    },
                    {
                        label: 'Mobile TopUp',
                        data: mobileTopUpData,
                        backgroundColor: '#063384',
                        borderColor: '#063384',
                        borderWidth: 2,
                    },
                ],
            },
            options: {
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Date',
                        },
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Amount',
                        },
                    },
                },
            },
        });
        // Define an array of months in the desired order
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var purchaseAmountData = [];
        var receiveAmountData = [];

        // Initialize arrays for purchase and receive data
        months.forEach(function (month) {
            var purchaseKey = month + 'PurchaseAmount' + (months.indexOf(month) + 1);
            var receiveKey = month + 'ReceiveAmount' + (months.indexOf(month) + 1);

            // Check if the keys exist in the data
            if (monthlyTotals.hasOwnProperty(purchaseKey)) {
                purchaseAmountData.push(monthlyTotals[purchaseKey]);
            } else {
                purchaseAmountData.push(0);
            }

            if (monthlyTotals.hasOwnProperty(receiveKey)) {
                receiveAmountData.push(monthlyTotals[receiveKey]);
            } else {
                receiveAmountData.push(0);
            }
        });

        var ctx = document.getElementById('monthlyChartCashFaloo').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Purchase Amount',
                        data: purchaseAmountData,
                        backgroundColor: 'rgb(111,112,252)', // Specify your desired color
                        borderColor: 'blue', // Specify your desired color
                        borderWidth: 2
                    },
                    {
                        label: 'Receive Amount',
                        data: receiveAmountData,
                        backgroundColor: '#63D2DB', // Specify your desired color
                        borderColor: '#63D2DB', // Specify your desired color
                        borderWidth: 2
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script>
        var monthlyChartCashFaloo;
        var transactionUtilityChart;
        document.getElementById('monthFilter').addEventListener('change', function () {
            var selectedValue = document.getElementById('monthFilter').value;
            // Make an AJAX request to the server
            fetch('{{ route('filter-month') }}?months=' + selectedValue)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('outstandingBalance').textContent = data.outstandingBalance;
                    document.getElementById('totalProfit').textContent = data.profit;
                    document.getElementById('totalUsers').textContent = data.users;
                    document.getElementById('totalTransaction').textContent = data.totalTransaction;
                    document.getElementById('totalTransactionAmount').textContent = data.totalTransactionAmount;
                    // Update the table with the filtered transactions
                    var transactions = data.transactions;
                    var tableBody = document.getElementById('filterTransactions');
                    tableBody.innerHTML = '';
                    transactions.forEach(function (transaction) {
                        var row = document.createElement('tr');
                        row.innerHTML = `
                            <td>
                                <h6>${transaction.invoice.product_category || ''}</h6>
                            </td>
                            <td>
                                <div class="font-size-13">
                                    <h5>${transaction.country_name}</h5>
                                </div>
                            </td>
                            <td>
                                <h6>${transaction.phone_number}</h6>
                            </td>
                            <td>
                                <h6>${transaction.product_sku}</h6>
                            </td>
                            <td>
                                <div class="font-size-13">
                                    <h5>${transaction.transfer_amount} EUR</h5>
                                </div>
                            </td>
                            <td>
                                <h6>${transaction.transfer_fee || 0}</h6>
                            </td>
                            <td>
                                <div class="font-size-13">
                                    <h5>${transaction.created_at}</h5>
                                </div>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                    // Update the table with the filtered products
                    var products = data.topNetworks;
                    var productTableBody = document.getElementById('filterProducts');
                    productTableBody.innerHTML = '';
                    products.forEach(function (product) {
                        var row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="mb-1"><h5>${product.network_name}</h5></td>
                            <td class="mb-1"><h6>${product.count}</h6></td>
                        `;
                        productTableBody.appendChild(row);
                    });
                    var monthlyTotals = data.monthlyTotals;
                    var daySums = data.daySums;
                    // Assuming you have startDate and endDate in your data
                    var startDate = new Date(data.startDate);
                    var endDate = new Date(data.endDate);

                    var dateLabels = [];
                    var currentDate = new Date(endDate);

                    while (currentDate >= startDate) {
                        dateLabels.unshift(currentDate.toISOString().split('T')[0]);
                        currentDate.setDate(currentDate.getDate() - 1);
                    }
                    // Extract data for Mobile TopUp and Electricity Bill for each date
                    var mobileTopUpData = dateLabels.map(function (date) {
                        return daySums[date] ? daySums[date][date + "MobileTopUp"] || 0 : 0;
                    });
                    var electricityBillData = dateLabels.map(function (date) {
                        return daySums[date] ? daySums[date][date + "ElectricityBill"] || 0 : 0;
                    });
                    var totalMobileTopUp = mobileTopUpData.reduce((a, b) => a + b, 0);
                    var totalElectricityBill = electricityBillData.reduce((a, b) => a + b, 0);
                    var totalAmount = totalMobileTopUp + totalElectricityBill;
                    var ctx = document.getElementById('transactionChart').getContext('2d');
                    // destroy the previous chart
                    if (transactionUtilityChart) {
                        transactionUtilityChart.destroy();
                    }
                     transactionUtilityChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: dateLabels,
                            datasets: [
                                {
                                    label: 'Electricity Bill',
                                    data: electricityBillData,
                                    backgroundColor: '#63D2DB',
                                    borderColor: '#63D2DB',
                                    borderWidth: 2,
                                },
                                {
                                    label: 'Mobile TopUp',
                                    data: mobileTopUpData,
                                    backgroundColor: '#063384',
                                    borderColor: '#063384',
                                    borderWidth: 2,
                                },
                            ],
                        },
                        options: {
                            scales: {
                                x: {
                                    display: true,
                                    title: {
                                        display: true,
                                        text: 'Date',
                                    },
                                },
                                y: {
                                    display: true,
                                    title: {
                                        display: true,
                                        text: 'Amount',
                                    },
                                },
                            },
                        },
                    });
                    // Define an array of months in the desired order
                    var startMonth = startDate.getMonth();
                    var endMonth = endDate.getMonth();
                    var startYear = startDate.getFullYear();
                    var endYear = endDate.getFullYear();

                    var months = [];
                    for (var year = startYear; year <= endYear; year++) {
                        var month = (year === startYear) ? startMonth : 0;
                        var lastMonth = (year === endYear) ? endMonth : 11;

                        for (; month <= lastMonth; month++) {
                            months.push(new Date(year, month, 1).toLocaleString('default', { month: 'short' }));
                        }
                    }
                    var purchaseAmountData = [];
                    var receiveAmountData = [];

                    // Initialize arrays for purchase and receive data
                    months.forEach(function (month) {
                        var purchaseKey = month + 'PurchaseAmount' + (months.indexOf(month) + 1);
                        var receiveKey = month + 'ReceiveAmount' + (months.indexOf(month) + 1);

                        // Check if the keys exist in the data
                        if (monthlyTotals.hasOwnProperty(purchaseKey)) {
                            purchaseAmountData.push(monthlyTotals[purchaseKey]);
                        } else {
                            purchaseAmountData.push(0);
                        }

                        if (monthlyTotals.hasOwnProperty(receiveKey)) {
                            receiveAmountData.push(monthlyTotals[receiveKey]);
                        } else {
                            receiveAmountData.push(0);
                        }
                    });

                    var ctx = document.getElementById('monthlyChartCashFaloo').getContext('2d');
                    // destroy the previous chart
                    let chartStatus = Chart.getChart("monthlyChartCashFaloo"); // <canvas> id
                    if (chartStatus) {
                        chartStatus.destroy();
                    }
                    monthlyChartCashFaloo = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: months,
                            datasets: [
                                {
                                    label: 'Purchase Amount',
                                    data: purchaseAmountData,
                                    backgroundColor: 'rgb(111,112,252)', // Specify your desired color
                                    borderColor: 'blue', // Specify your desired color
                                    borderWidth: 2
                                },
                                {
                                    label: 'Receive Amount',
                                    data: receiveAmountData,
                                    backgroundColor: '#63D2DB', // Specify your desired color
                                    borderColor: '#63D2DB', // Specify your desired color
                                    borderWidth: 2
                                }
                            ]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });

    </script>
    {{--    <script>--}}
    {{--        document.getElementById('monthFilter').addEventListener('change', function () {--}}
    {{--            var selectedValue = this.value;--}}
    {{--            var fromDateInput = document.getElementById('fromDate');--}}
    {{--            var toDateInput = document.getElementById('toDate');--}}
    {{--            var searchByMonths = document.getElementById('searchByMonths');--}}
    {{--            var clearBySearch = document.getElementById('clearBySearch');--}}
    {{--            var today = new Date();--}}
    {{--            var yesterday = new Date(today);--}}
    {{--            yesterday.setDate(yesterday.getDate() - 1);--}}

    {{--            var firstDayCurrentMonth = new Date(today.getFullYear(), today.getMonth(), 1);--}}
    {{--            var lastDayLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);--}}
    {{--            var firstDayLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);--}}

    {{--            fromDateInput.style.display = 'block';--}}
    {{--            toDateInput.style.display = 'block';--}}
    {{--            searchByMonths.style.display = 'block';--}}
    {{--            clearBySearch.style.display = 'block';--}}

    {{--            if (selectedValue === 'today') {--}}
    {{--                fromDateInput.value = toDateInput.value = today.toISOString().split('T')[0];--}}
    {{--            } else if (selectedValue === 'yesterday') {--}}
    {{--                fromDateInput.value = toDateInput.value = yesterday.toISOString().split('T')[0];--}}
    {{--            } else if (selectedValue === 'current_month') {--}}
    {{--                fromDateInput.value = firstDayCurrentMonth.toISOString().split('T')[0];--}}
    {{--                toDateInput.value = today.toISOString().split('T')[0];--}}
    {{--            } else if (selectedValue === 'last_month') {--}}
    {{--                fromDateInput.value = firstDayLastMonth.toISOString().split('T')[0];--}}
    {{--                toDateInput.value = lastDayLastMonth.toISOString().split('T')[0];--}}
    {{--            }--}}
    {{--        });--}}
    {{--    </script>--}}
@endsection
