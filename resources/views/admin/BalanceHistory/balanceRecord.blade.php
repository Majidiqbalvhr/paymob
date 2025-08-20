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
                                <h3 class=" mb-4"> {{$user->name}} - Payments History</h3>
                                <!-- Button trigger modal -->
                            </div>
                            <div class="table-responsive">
                                <table id="userTable" class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Purchase Amount</th>
                                        <th>Purchase Ref No#</th>
                                        <th>Status</th>
                                        <th>Remaining Amount</th>
                                        <th>Date</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                    </thead><!-- end thead -->
                                    <tbody>
                                        @foreach($balanceHistory as $Balance)
                                            <tr>
                                                <td>
                                                    <h6 class="mb-0">
                                                        @if ($Balance->purchase_amount === null)
                                                            0
                                                        @else
                                                            {{ $Balance->purchase_amount }}
                                                        @endif
                                                    </h6>
                                                </td>
                                                <td>
                                                    <h6 class="mb-0">
                                                        @if ($Balance->purchase_reference === null)
                                                            0
                                                        @else
                                                            {{ $Balance->purchase_reference}}
                                                        @endif
                                                    </h6>
                                                </td>
                                                <td>
                                                    <h6 class="mb-0">
                                                        @if ( $Balance->payment === null)
                                                            0
                                                        @else
                                                            {{ $Balance->payment->status }}
                                                        @endif
                                                    </h6>
                                                </td>
                                                <td>
                                                    <div class="font-size-13">
                                                        <h6 class="mb-0">
                                                            @if ($Balance->payment->remaining_amount === 0)
                                                                0
                                                            @else
                                                                {{$Balance->payment->remaining_amount}}
                                                            @endif
                                                        </h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="font-size-13">
                                                        <h6 class="mb-0">
                                                            {{ $Balance->updated_at->format('Y-m-d') }}
                                                        </h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <h4>
                                                        <!-- Anchor link that opens the modal -->
                                                            <a class="mx-2"
                                                               data-purchase_amount="{{ $Balance->purchase_amount ?? 0 }}"
                                                               data-purchase_reference="{{ $Balance->purchase_reference ?? 0 }}"
                                                               data-status="{{ $Balance->payment->status ?? null }}"
                                                               data-remaining_amount="{{ $Balance->payment->remaining_amount ?? 0  }}"
                                                               data-balance_id="{{ $Balance->id }}"
                                                               data-bs-toggle="modal" data-bs-target="#exampleModal"><i
                                                                    style="cursor: pointer" class="fas fa-edit"></i>
                                                            </a>
                                                    </h4>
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
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Update Payments</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="myForm" method="post" action="{{ route('update.balance.history') }}">
                        @csrf
                        <input type="hidden" id="balance_id" name="balance_id" value="">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="validationCustom01" class="form-label">Receiving Amount</label>
                                    <input type="number" step="0.01" class="form-control" name="receive_amount" placeholder="Enter Receiving Amount" value="" required="">
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="validationCustom02" class="form-label">Remaining Amount</label>
                                    <input type="number" step="0.01" class="form-control" name="remaining_amount"  placeholder="Remaining Amount" value="" required="" readonly>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="validationCustom02" class="form-label">Payment Reference Number</label>
                                    <input type="number" step="0.01" class="form-control" name="purchase_reference"  placeholder="Purchase Reference No#" value="" required="" readonly>
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="validationCustom03" class="form-label">Status</label>
                                    <select name="status" class="form-select" required="">
                                        <option value="default" selected>Select Status</option>
                                        <option value="complete">Complete</option>
                                        <option value="partial">Partial</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select a valid state.
                                    </div>

                                </div>
                            </div>

                        </div>
                        <label for="validationCustom03" id="message" class="form-label text-danger">Please enter a valid amount</label>
                        <div>
                            <button class="btn btn-primary" type="submit">Submit form</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div><!-- end card -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Listen for the click event on the link
            $('a[data-bs-toggle="modal"]').click(function() {
                // Get the data attributes from the clicked link
                $('#message').hide();
                $('#myForm').find('button[type="submit"]').prop('disabled', true);
                var purchaseAmount = $(this).data('purchase_amount');
                var purchaseReference = $(this).data('purchase_reference');
                var status = $(this).data('status');
                var remainingAmount = $(this).data('remaining_amount');
                var balanceId = $(this).data('balance_id');
                var modal = $('#exampleModal');
                modal.find('input[name="remaining_amount"]').val(remainingAmount);
                modal.find('input[name="purchase_reference"]').val(purchaseReference);
                modal.find('input[name="balance_id"]').val(balanceId);
                // Set the selected option in the status dropdown
                modal.find('select[name="status"]').val(status);
                var receiveAmountInput = modal.find('input[name="receive_amount"]');
                const temp = remainingAmount;
                console.log("temp value",temp);
                receiveAmountInput.on('input', function() {
                    var receiveAmount = parseFloat($(this).val());
                    if(remainingAmount !== 0)
                    {
                        if (isNaN(receiveAmount)) {
                            modal.find('input[name="remaining_amount"]').val(temp);
                            $('#myForm').find('button[type="submit"]').prop('disabled', true);
                            $('#message').hide();
                        }
                        if (receiveAmount > remainingAmount) {
                            $('#myForm').find('button[type="submit"]').prop('disabled', true);
                            $('#message').show();
                        }
                        if (receiveAmount <= remainingAmount) {
                            const newBalance = remainingAmount - receiveAmount;
                            console.log("new amount", newBalance);
                            modal.find('input[name="remaining_amount"]').val(newBalance);
                            $('#message').hide();
                            $('#myForm').find('button[type="submit"]').prop('disabled', false);
                        }
                    }
                    else
                    {
                        $('#myForm').find('button[type="submit"]').prop('disabled', true);
                    }
                });


            });
        });
    </script>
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
            "order": [[4, 'desc']], 
            
        });
    });
</script>
@endsection
