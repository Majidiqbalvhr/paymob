@extends('users.body.header')
@section('main')
    <style>
        .rowCheckbox{
            width: 95px !important;
        }
        input[disabled], button[disabled] {
             background-color: #3E97FF !important;
        }
    </style>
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
                            <h3 class="card-title">Balance History</h3>
                            <button class="btn-primary mt-5 border-radius-10" data-bs-toggle="modal" data-bs-target="#kt_modal_pay_balance"  id="getSelectedRows">Pay Amount</button>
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
                                        <th class="ps-4 min-w-150px rounded-start">Select</th>
                                        <th class="ps-4 min-w-150px rounded-start">Serial No.</th>
                                        <th class="ps-4 min-w-150px rounded-start">Purchase Amount</th>
                                        <th class="ps-4 min-w-150px rounded-start">Remaining Amount</th>
                                        <th class="min-w-150px">Date</th>
                                    </tr>
                                    </thead>
                                    <!--end::Table head-->
                                    <!--begin::Table body-->
                                    <tbody>
                                    @php $i = 0; @endphp
                                    @foreach($users->purchaseBalance->reverse() as $transaction)
                                        @if($transaction->purchase_amount != null)
                                            @php $i++; @endphp
                                            <tr>
                                                <td>
                                                    <input type="checkbox" value="{{$transaction->id}}" class="rowCheckbox">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="d-flex justify-content-start flex-column">
                                                            <span class="text-dark fw-bolder text-hover-primary fs-6">{{ $i }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="d-flex justify-content-start flex-column">
                                                            <span class="text-dark fw-bolder text-hover-primary fs-6">EUR {{ $transaction->purchase_amount }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="d-flex justify-content-start flex-column">
                                                            <span class="text-dark fw-bolder text-hover-primary fs-6 remaining_amount">EUR {{ $transaction->payment->remaining_amount ?? 0 }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="d-flex justify-content-start flex-column">
                                                            <span class="text-dark fw-bolder text-hover-primary fs-6">{{ $transaction->created_at }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    </tbody>
                                    <!--end::Table body-->
                                </table>

                                <!--end::Table-->
                            </div>
                            <!--end::Table container-->
                        </div>
                        <!--end::Body-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="kt_modal_pay_balance" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bold">Pay Amount Through Paypal</h2>
                    <!--end::Modal title-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form action="{{route('payment')}}" id="kt_modal_update_password_form" class="form" method="post" action="">
                        @csrf
                        <input type="hidden" name="transarr[]" id="transarr">
                        <input type="hidden" name="amountArray[]" id="amountArray">
                        <div class="fv-row mb-10">
                            <label class="required form-label fs-6 mb-2">Amount</label>
                            <input class="form-control form-control-lg form-control-solid"
                                   type="text" id="pay_amount" placeholder="Enter Amount" name="amount" autocomplete="off" required readonly/>
                        </div>
                        <!--end::Input group=-->
                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button class="btn btn-light me-3" data-kt-users-modal-action="close">
                                Discard
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span class="indicator-label">Submit</span>
                                <span class="indicator-progress">Please wait...
																<span
                                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#userTable').DataTable();
            $('#getSelectedRows').prop('disabled', true);

            // Handle row selection/deselection
            $('#userTable tbody').on('change', '.rowCheckbox', function () {
                $('#getSelectedRows').prop('disabled', false);
                $(this).closest('tr').toggleClass('selected', this.checked);
            });

            // Example: Get selected rows
            $('#getSelectedRows').click(function () {
                var selectedRows = $('#userTable tbody tr.selected');
                var selectedIDs = [];
                var selectedAmounts = [];
                var totalAmount = 0;

                selectedRows.each(function () {
                    // Extract the ID from selected rows
                    var id = $(this).find('.rowCheckbox').val();
                    selectedIDs.push(id);

                    // Extract the remaining amount from selected rows
                    var amountText = $(this).find('.remaining_amount').text().trim();

                    // Extract numeric value from the amount text
                    var amountNumeric = parseInt(amountText.replace('EUR ', '').replace(',', '').trim());
                    selectedAmounts.push(amountNumeric);
                    // Add the numeric value to the total amount
                    totalAmount += amountNumeric;
                });

                // Set the value of the hidden input field
                $('#transarr').val(selectedIDs.join(','));
                $('#pay_amount').val(totalAmount);
                $('#amountArray').val(selectedAmounts);

                console.log(selectedIDs); // Array of selected IDs
                console.log(totalAmount); // Array of selected remaining amounts
                console.log(selectedAmounts); // Array of selected remaining amounts
            });
        });


    </script>
@endsection
