@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('notificationMessage'))
                            <div class="alert alert-success" id="notificationMessage">
                                {{ session('notificationMessage') }}
                            </div>

                            <script>
                                setTimeout(function() {
                                    $('#notificationMessage').fadeOut('slow');
                                }, 5000); // 5000 milliseconds = 5 seconds
                            </script>
                        @endif
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4"> Transaction History</h3>
                            <!-- Button trigger modal -->
                        </div>
                        <div class="table-responsive">
                            <table id="userTable" class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                <thead class="table-light">
                                <tr>
                                    <th>Agent Name</th>
                                    <th>Product Catagory</th>
                                    <th>Country Name</th>
                                    <th>Phone Number</th>
                                    <th>Product SKU</th>
                                    <th>Transfer Amount</th>
                                    <th>Transfer Fee</th>
                                    <th>Date</th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                                </thead><!-- end thead -->
                                <tbody>
                                @foreach ($users as $user)
                                    @foreach($user->transactions as $transaction)
                                    <tr>
                                        <td>
                                            <h6 class="mb-0">{{ $user->name }}</h6>
                                        </td>
                                        <td>
                                            <h6>{{$transaction->invoice->product_category ?? ""}}</h6>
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
                                        <td>
                                            <h4>
                                                <a class="mx-2" href="{{ route('view.transaction.admin', encrypt($transaction->id)) }}"><i
                                                        style="cursor: pointer" class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.delete.transaction', encrypt($transaction->id)) }}"><i
                                                        style="color: rgb(214, 16, 16)" style="cursor: pointer"
                                                        class="fas fa-trash-alt"></i>
                                                </a>
                                            </h4>
                                        </td>
                                    </tr>
                                    @endforeach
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
            "order": [[7, 'desc']],

        });
    });
</script>
@endsection
