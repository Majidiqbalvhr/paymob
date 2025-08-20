@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="card text-center">
                        <img class="img-thumbnail rounded-circle avatar-xl mx-auto my-2 img-fluid"
                             src="{{ !empty($adminData->profile_image) ? url('upload/admin_images/' . $adminData->profile_image) : url('upload/no_image.jpg') }}"
                             alt="Failed to load">

                        <div class="card-body">
                            <h4 class="card-title">Name : {{ $userData->name }}</h4>
                            <hr>
                            <h4 class="card-title">Email :{{ $userData->email }} </h4>
                            <hr>
                            <h4 class="card-title">Phone Number :{{ $userData->phone_number }} </h4>

                            <h4 class="card-title">Shop/Company Name : {{ $userData->shop_company_name ?? '' }}</h4>


                            <h4 class="card-title">Shop/Company Address : {{ $userData->shop_company_address ?? '' }}</h4>


                            <h4 class="card-title">Codice Fiscal : {{ $userData->codice_fiscal ?? '' }}</h4>

                            <h4 class="card-title">
                                Piva Number : {{ $userData->piva_number ?? '' }}</h4>


                            <h4 class="card-title">
                                PEC ID : {{ $userData->pec_id ?? '' }}</h4>


                            <h4 class="card-title">
                                Codice Univoco : {{ $userData->codice_univoco ?? '' }}</h4>

                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5>Select Status</h5>
                            <select name="status" id="PaymentStatus">
                                <option value="default" selected>Select Status</option>
                                <option value="complete">Complete</option>
                                <option value="partial">Partial</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="card" id="transferMoney">
                        <div class="card-body">
                            <h5>Transfer Money</h5>
                            <form method="POST" action="{{ route('add.money') }}" novalidate=""
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <input type="hidden" name="selected_status" id="selectedStatus" value="">
                                    <input type="hidden" value="{{ $userData->id }}" name="user_id">
                                    <label for="exampleInputEmail1" id="ReceivebalanceLabel" class="form-label">Receive
                                        Amount</label>
                                    <input type="number" step="0.01" name="receive_balance" class="form-control"
                                           id="Receivebalance"
                                           aria-describedby="balance" placeholder="Enter amount of receive balance">
                                    <label for="exampleInputEmail1" class="form-label">Send Amount</label>
                                    <input type="number" step="0.01" name="balance" class="form-control" id="balance"
                                           aria-describedby="balance" placeholder="Enter amount of balance">
                                    @php
                                    $isAdmin = $user->hasRole('SuperAdmin')
                                    @endphp
                                    @if($isAdmin)
                                        <label for="exampleInputEmail1" class="form-label">Enter Commission
                                            Percentage</label>
                                    <input class="form-control" id="commission_percentage" type="number"
                                           name="commission_percentage"
                                           required autofocus autocomplete="name"
                                           value="{{ $userData->commission_percentage ?? 0 }}"
                                           placeholder="Enter Commission percentage" step="0.01"/>
                                    @endif
                                    <label>User balace is = {{$userData->wallet->balance}} EUR</label>

                                </div>
                                <button type="submit" class="btn btn-primary" id="add_money">Add balance</button>
                            </form>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
            </div>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#transferMoney').hide(); // Hide the completed section initially
            $('#PaymentStatus').on('change', function () {
                var selectedStatus = $(this).val();

                // Hide or show sections based on the selected status
                if (selectedStatus === 'complete') {
                    var selectedStatus = $(this).val();
                    $('#selectedStatus').val(selectedStatus);
                    $('#transferMoney').show();
                    $('#Receivebalance,#ReceivebalanceLabel').hide();
                } else if (selectedStatus === 'partial' || selectedStatus === 'pending') {
                    var selectedStatus = $(this).val();
                    $('#selectedStatus').val(selectedStatus);
                    $('#transferMoney').show();
                    $('#Receivebalance,#ReceivebalanceLabel').show();
                } else {
                    $('#transferMoney').hide();
                }
            });
             $('#Receivebalance, #balance').on('input', function() {
                var value = parseFloat($(this).val());
                if (value < 0) {
                    // Add danger alert class to the input
                    $(this).addClass('is-invalid');
                    // Disable the submit button
                    $('#add_money').prop('disabled', true);
                } else {
                    // Remove danger alert class from the input
                    $(this).removeClass('is-invalid');
                    // Enable the submit button
                    $('#add_money').prop('disabled', false);
                }
            });

            $('#select-img').change(function (e) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#show-img').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
            $('#balance').on('input', function() {
                var sendAmount = parseFloat($(this).val());
                var receiveAmount = parseFloat($('#Receivebalance').val());

                // If sendAmount is less than receiveAmount, show validation error
                if (!isNaN(receiveAmount) && sendAmount < receiveAmount) {
                    $(this).addClass('is-invalid');
                    $('#add_money').prop('disabled', true); // Disable the submit button
                } else {
                    $(this).removeClass('is-invalid');
                    $('#add_money').prop('disabled', false); // Enable the submit button
                }
            });
        });
    </script>

@endsection
