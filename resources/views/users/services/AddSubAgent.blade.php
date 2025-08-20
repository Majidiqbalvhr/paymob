@extends('users.body.header')
@section('main')
    <style>
        .iti.iti--allow-dropdown.iti--show-flags {
            width: 100% !important;
        }
    </style>

    <div class="card">
        <!--begin::Body-->
        <div class="card-body p-lg-17">
            <!--begin::Row-->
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
            <div class="row mb-3">
                <!--begin::Col-->
                <div class="col-md-12">
                    <!--begin::Form-->
                    <form action="{{route('user.sub.agent.store')}}" class="form mb-15" method="post" id="kt_contact_form">
                        @csrf
                        <h1 class="fw-bold text-dark mb-9">Add Sub Agent</h1>
                        <div class="row mb-5">
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold mb-2">Name</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" class="form-control @error('name') is-invalid @enderror form-control-solid" placeholder="Enter Name" name="name" required/>
                                <!--end::Input-->
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--end::Label-->
                                <label class="fs-5 fw-semibold mb-2 d-block">Phone Number</label>
                                <!--end::Label-->
                                <!--end::Input-->
                                <input type="tel" id="phoneNumber" class="form-control @error('phone_number') is-invalid @enderror form-control-solid" placeholder="Enter Phone Number" name="phone_number" required/>
                                <!--end::Input-->
                                <div id="valid-msg" class="text-danger"></div>
                                <div id="error-msg" class="text-danger"></div>
                                @error('phone_number')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                        </div>
                        <div class="row mb-5">
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold mb-2">Email</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="email" class="form-control @error('email') is-invalid @enderror form-control-solid" placeholder="Enter Email" name="email" required/>
                                <!--end::Input-->
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--end::Label-->
                                <label class="fs-5 fw-semibold mb-2">Confirm Email</label>
                                <!--end::Label-->
                                <!--end::Input-->
                                <input type="email" class="form-control @error('confirm_email') is-invalid @enderror form-control-solid" placeholder="Confirm Email" name="confirm_email" required/>
                                <!--end::Input-->
                                @error('confirm_email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                        </div>
                        <div class="row mb-5">
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold mb-2">Password</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="password" class="form-control @error('password') is-invalid @enderror form-control-solid" placeholder="Enter Password" name="password" required/>
                                <!--end::Input-->
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--end::Label-->
                                <label class="fs-5 fw-semibold mb-2">Confirm Password</label>
                                <!--end::Label-->
                                <!--end::Input-->
                                <input type="password" class="form-control @error('confirm_password') is-invalid @enderror form-control-solid" placeholder="Confirm Password" name="confirm_password" required/>
                                <!--end::Input-->
                                @error('confirm_password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <!--end::Col-->
                        </div>
                        <div class="row mb-5">
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--end::Label-->
                                <label class="fs-5 fw-semibold mb-2">Percentage</label>
                                <!--end::Label-->
                                <!--end::Input-->
                                <input type="number" class="form-control form-control-solid" data-max="{{ $user->commission_percentage ?? 100 }}" id="Agent_percentage" placeholder="Enter percentage" name="percentage" step="any" required/>
                                <span id="percentage_error" class="text-danger"></span>
                                <!--end::Input-->
                            </div>
                            <!--end::Col-->
                            <!--begin::Col-->
                            <div class="col-md-6 fv-row">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold mb-2">Profile Picture</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="file" class="form-control form-control-solid" placeholder="" name="profile_picture" accept=".jpg, .jpeg, .png"/>
                                <!--end::Input-->
                            </div>
                            <!--end::Col-->
                        </div>
                        <button type="button" class="btn btn-primary" id="kt_contact_submit_button">
                            <!--begin::Indicator label-->
                            <span class="indicator-label">Add Sub Agent</span>
                            <!--end::Indicator label-->
                            <!--begin::Indicator progress-->
                            <span class="indicator-progress">Please wait...
															<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            <!--end::Indicator progress-->
                        </button>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Body-->
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="build/js/utils.js"></script>
    <script src="build/js/intlTelInput.js"></script>
    <script>
        $(document).ready(function() {
            const phoneNumberInput = $('#phoneNumber');
            const iti = window.intlTelInput(phoneNumberInput[0], {
                utilsScript: "build/js/utils.js"
            });
            $('#Agent_percentage').on('input', function() {
                var maxPercentage = parseFloat($(this).data('max'));
                var enteredPercentage = parseFloat($(this).val());
                var errorSpan = $('#percentage_error');
                if (enteredPercentage > maxPercentage) {
                    errorSpan.text('Please enter a percentage less than or equal to ' + maxPercentage);
                    $(this).addClass('is-invalid'); // Add Bootstrap is-invalid class for styling
                } else {
                    errorSpan.text(''); // Clear error message
                    $(this).removeClass('is-invalid'); // Remove Bootstrap is-invalid class
                }
            });

            $('#kt_contact_submit_button').on('click', function() {
                var maxPercentage = parseFloat($('#Agent_percentage').data('max'));
                var enteredPercentage = parseFloat($('#Agent_percentage').val());
                if (enteredPercentage > maxPercentage) {
                    $('#percentage_error').text('Please enter a percentage less than or equal to ' + maxPercentage);
                    $('#Agent_percentage').addClass('is-invalid'); // Add Bootstrap is-invalid class for styling
                    return false; // Prevent form submission
                } else {
                    $('#percentage_error').text(''); // Clear error message
                    $('#Agent_percentage').removeClass('is-invalid'); // Remove Bootstrap is-invalid class
                    $('#kt_contact_form').submit(); // Submit the form
                }
            });
        });
    </script>
@endsection
