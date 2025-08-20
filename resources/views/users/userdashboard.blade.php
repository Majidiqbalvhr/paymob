@extends('users.body.header');
@section('main')
    <!--begin::Main-->
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
             @if (session('notificationMessage'))
            <div class="alert alert-success" id="notificationMessage">
                {{ session('notificationMessage') }}
            </div>
            <script>
                setTimeout(function () {
                    $('#notificationMessage').fadeOut('slow');
                }, 5000); // 5000 milliseconds = 5 seconds
            </script>
        @endif
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-fluid">
                    <div class="row mb-5">
                        <div class="col-lg-3">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3 class="card-label">Total TopUp Transactions</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-label">  {{$users->TopUptransactionscount}}</h3>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-3">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3 class="card-label">Total Utility Transactions</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-label"> {{$users->Electricitytransactionscount}}</h3>

                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-3">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3 class="card-label">Total Profits</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-label"> {{$users->transactions_sum_transfer_fee}}</h3>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                        <div class="col-lg-3">
                            <!--begin::Card-->
                            <div class="card card-custom card-stretch">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3 class="card-label">Outstanding Balance</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @php
                                        $remaining_amount = 0;
                                    @endphp

                                    @foreach ($users->purchaseBalance as $Balance)
                                        @php
                                            $remaining_amount += $Balance->payment->remaining_amount;
                                        @endphp
                                    @endforeach
                                    <h3 class="card-label">  {{$remaining_amount}}</h3>
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    <!--begin::Row-->
                    <div class="row g-5 g-xl-10 mt-5">
                        <!--begin::Col-->
                        <div class="col-xxl-6 mb-5 mb-xl-5">
                            <!--begin::Maps widget 1-->
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h1 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Bank details for payments</span>
                                    </h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body d-flex flex-center">
                                    <!--begin::Map container-->
                                    <div id="kt" class="w-100 h-250px">
                                        <p> <strong>IBAN: </strong></p>
                                        <p> <strong>LT92 3250 0982 1032 8620</strong></p>
                                        <p> <strong>BIC:</strong></p>
                                        <p> <strong>REVOLT21</strong></p>
                                        <hr>
                                        <p> <strong>Beneficiary : Muhammad Simak Ali</strong></p>
                                        <p> <strong>Beneficiary address : Via Niccolò Aggiunti 3, 52037, <br>Arezzo, Sansepolcro, IT</strong></p>
                                    </div>
                                    <!--end::Map container-->
                                </div>
                                <!--end::Body-->
                            </div>

                            <!--end::Maps widget 1-->
                        </div>
                        <div class="col-xxl-6 mb-5 mb-xl-5">
                            <!--begin::Maps widget 1-->
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h1 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">5 Latest Transaction</span>
                                    </h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body d-flex">
                                    <!--begin::Map container-->
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>Phone Number</th>
                                            <th>Country Name</th>
                                            <th>Transfer Amount</th>
                                            <th>Transfer Fee</th>
                                            <th>Date</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($users->transactions->take(-5)->reverse() as $transaction)
                                            <tr>
                                                <td>{{ $transaction->phone_number }}</td>
                                                <td>{{ $transaction->country_name }}</td>
                                                <td>{{ $transaction->transfer_amount }} EUR</td>
                                                <td>
                                                    @if ($transaction->transfer_fee === null)
                                                        0
                                                    @else
                                                        {{ $transaction->transfer_fee }} EUR
                                                    @endif
                                                </td>
                                                <td>{{ $transaction->created_at }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    <!--end::Map container-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Maps widget 1-->
                        </div>
                        <div class="col-xxl-6 mb-5 mb-xl-5">
                            <!--begin::Maps widget 1-->
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h1 class="card-title align-items-start flex-column">
                                          <span class="card-label fw-bold text-dark">Latest 7 Days Record</span>
                                    </h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <!--begin::Body-->
                                <div class="card-body d-flex flex-column justify-content-between pb-5 px-0">
                                    <!--begin::Tab Content-->
                                    <div class="tab-content ps-4 pe-6">
                                        <!--begin::Tap pane-->
                                        <div class="tab-pane fade active show" id="kt_charts_widget_32_tab_content_1">
                                            <!--begin::Chart-->
                                            <canvas id="TopUpGraph" style="height: 300px"></canvas>
                                            <!--end::Chart-->
                                        </div>
                                        <!--end::Tap pane-->
                                        <!--begin::Tap pane-->
                                        <div class="tab-pane fade" id="kt_charts_widget_32_tab_content_2">
                                            <!--begin::Chart-->
                                            <canvas id="ElectricityGraph" style="height: 300px"></canvas>
                                            <!--end::Chart-->
                                        </div>
                                        <!--end::Tap pane-->
                                    </div>
                                    <!--end::Tab Content-->
                                </div>
                                <!--end: Card Body-->
                                <!--end::Body-->
                            </div>

                            <!--end::Maps widget 1-->
                        </div>
                        <div class="col-xxl-6 mb-5 mb-xl-5">
                            <!--begin::Maps widget 1-->
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h1 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Last Month Transactions Amount</span>
                                    </h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body d-flex justify-content-between flex-column pt-0 pb-1 px-0">
                                    <!--begin::Info-->
                                    <div class="px-9 mb-5">
                                        <!--begin::Statistics-->
                                        <div class="d-flex align-items-center mb-2">
                                            <!--begin::Currency-->
                                            <span class="fs-4 fw-semibold text-gray-400 align-self-start me-1">EUR</span>
                                            <!--end::Currency-->
                                            <!--begin::Value-->
                                            <span class="fs-2hx fw-bold text-gray-800 me-2 lh-1 ls-n2">12,706</span>
                                            <!--end::Value-->
                                            <!--begin::Label-->
                                            <span class="badge badge-success fs-base">
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Statistics-->
                                        <!--begin::Description-->
                                        <span class="fs-6 fw-semibold text-gray-400">Transactions in Last Month</span>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Chart-->
                                    <canvas id="transactionChart" style="height: 300px"></canvas>
                                    <!--end::Chart-->
                                </div>
                                <!--end::Body-->
                            </div>

                            <!--end::Maps widget 1-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
    </div>
    <!--end:::Main-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var daySums = <?php echo json_encode($daySums); ?>;
            var chartContainer = $("#transactionChart");

            var chartContainerTopUp = $("#TopUpGraph");
            var chartContainerElectricity = $("#ElectricityGraph");


            var dateLabel = Object.keys(daySums).slice(0, 7); // Get the first 7 days
            var mobileTopUpDataWeekly = dateLabel.map(function (date) {
                return daySums[date] ? daySums[date][date + "MobileTopUp"] || 0 : 0;
            });
            console.log()
            var electricityBillDataWeekly = dateLabel.map(function (date) {
                return daySums[date] ? daySums[date][date + "ElectricityBill"] || 0 : 0;
            });
            function updateChart(chart, labels, topUpData, electricityData, chartType) {
                // Destroy the previous chart instance if it exists
                if (chart.chart) {
                    chart.chart.destroy();
                }

                var ctx = chart[0].getContext("2d");

                // Create a new chart instance
                chart.chart = new Chart(ctx, {
                    type: chartType, // Set the chart type to 'bar'
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Mobile TopUp',
                                data: topUpData,
                                backgroundColor: 'rgb(6, 51, 132)', // Specify your desired color
                                borderColor: 'rgb(6, 51, 132)', // Specify your desired color
                                 borderWidth: 2
                              },
                            {
                                label: 'Electricity Bill',
                                data: electricityData,
                                backgroundColor: '#63D2DB', // Specify your desired color
                            borderColor: '#63D2DB', // Specify your desired color
                            borderWidth: 2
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
            }
            updateChart(chartContainerTopUp, dateLabel, mobileTopUpDataWeekly, electricityBillDataWeekly, 'bar');
            // Create an array of date labels for the past 30 days, including any missing dates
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

            // Update the total amount spent in this month
            $(".fs-2hx").text(totalAmount);
            var ctx = chartContainer[0].getContext("2d");

            var transactionChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dateLabels,
                    datasets: [
                        {
                            label: 'Mobile TopUp',
                            data: mobileTopUpData,
                            backgroundColor: 'rgb(6, 51, 132)', // Specify your desired color
                            borderColor: 'rgb(6, 51, 132)', // Specify your desired color
                            borderWidth: 2
                        },
                        {
                            label: 'Electricity Bill',
                            data: electricityBillData,
                            backgroundColor: '#63D2DB', // Specify your desired color
                            borderColor: '#63D2DB', // Specify your desired color
                            borderWidth: 2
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
        });
    </script>

@endsection
