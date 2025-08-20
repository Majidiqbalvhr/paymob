@extends('users.body.header')
@section('main')

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-">
                    <div class="card mb-5 mb-xl-10">
                        <!--begin::Header-->
                        <div class="card-header border-0 pt-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold fs-3 mb-1">Transactions</span>
                                <span class="text-muted mt-1 fw-semibold fs-7">User Transfer History</span>
                            </h3>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-3">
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

                            <!--begin::Table container-->
                            <div class="table-responsive">
                                <!--begin::Table-->
                                <table id="userTable" class="table align-middle gs-0 gy-6">
                                    <!--begin::Table head-->
                                    <thead>
                                    <tr class="fw-bold text-muted bg-light">
                                        <th class="ps-4 min-w-150px rounded-start">Phone Number</th>
                                        <th class="min-w-125px">Country Name</th>
                                        <th class="min-w-125px">Product SKU</th>
                                        <th class="min-w-150px">Transfer Amount</th>
                                        <th class="min-w-150px">Transfer Fee</th>
                                        <th class="min-w-150px">Date</th>
                                        <th class="min-w-150px text-center rounded-center">Action</th>
                                    </tr>
                                    </thead>
                                    <!--end::Table head-->
                                    <!--begin::Table body-->
                                    <tbody>
                                    @foreach($users->transactions->reverse() as $transaction)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50px me-5">
                                                    </div>
                                                    <div class="d-flex justify-content-start flex-column">
                                                        <h5>{{$transaction->phone_number}}</h5>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <h7 class="text-dark fw-bold d-block mb-1 fs-6">{{$transaction->country_name}}</h7>

                                            </td>
                                            <td>
                                                <label
                                                    class="text-dark fw-bold d-block mb-1 fs-6">{{$transaction->product_sku}}</label>
                                            </td>
                                            <td>
                                                <label href="#"
                                                       class="text-dark fw-bold d-block mb-1 fs-6">{{$transaction->transfer_amount}}
                                                    EUR</label>
                                                <span class="text-muted fw-semibold text-muted d-block fs-7">Paid</span>
                                            </td>
                                            <td>
                                                @if ($transaction->transfer_fee === null)
                                                    <h5>0</h5>
                                                @else
                                                    <label
                                                        class="text-dark fw-bold d-block mb-1 fs-6">{{$transaction->transfer_fee}}
                                                        EUR</label>
                                                    <span
                                                        class="text-muted fw-semibold text-muted d-block fs-7">Paid</span>

                                                @endif
                                            </td>
                                            <td>
                                                <a href="#"
                                                   class="text-dark fw-bold d-block mb-1 fs-6">{{$transaction->created_at}}</a>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{route('view.transaction',encrypt($transaction->id))}}"
                                                   class="btn btn-bg-light btn-color-muted btn-active-color-primary btn-sm px-4 me-2">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                    <!--end::Table body-->
                                </table>
                                <!--end::Table-->
                            </div>
                            <!--end::Table container-->
                        </div>
                        <!--begin::Body-->
                    </div>


                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#userTable').DataTable({
                "paging": true, // Enable pagination
                "pageLength": 5, // Set the number of records per page
                "lengthMenu": [5, 10, 25, 50], // Define options for the number of records per page
                "ordering": true, // Enable column sorting
                "info": true, // Show table information (e.g., "Showing 1 to 5 of 10 entries")
                "searching": true, // Enable search box
                "order": [[5, 'desc']],

            });
        });
    </script>
@endsection
