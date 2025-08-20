@extends('users.body.header')
@section('main')

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">

                    <!--begin::Basic info-->
                    <div class="card mb-5 mb-xl-10" style="padding: 30px 0; margin-top: 30px;">
                        <!--begin::Card header-->
                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                             data-bs-target="#kt_account_profile_details" aria-expanded="true"
                             aria-controls="kt_account_profile_details">
                            <!--begin::Card title-->
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Recharge</h3>
                            </div>
                            @if(session()->has('notificationMessage'))
                                <div class="alert alert-danger" id="notificationMessage">
                                    {{ session('notificationMessage') }}
                                </div>
                        @endif
                        <!--end::Card title-->
                        </div>
                        <div id="kt_account_settings_profile_details" class="collapse show">
                            <!--begin::Form-->
                            <form action="{{route('user.transaction.utility')}}" method="POST" id="kt_account_profile_details_form" class="form">
                                @csrf
                                <input name="user_id" type="hidden" value="{{$users->id}}">
                                <input name="commsion" type="hidden" value="{{auth()->user()->commission_percentage}}" id="commsion_id">
                                <input name="send_currency_ios" type="hidden" value="" id="CurrencyIso">
                                <input name="product_sku" type="hidden" value="" id="skuCodeInput">
                                <input name="country_name" type="hidden" value="" id="CountryName">
                                <input name="product_name" type="hidden" value="" id="productName">
                                <input name="network_name" type="hidden" value="" id="network_name">
                                <input name="meter_name" type="hidden" value="" id="MeterName">

                                {{--                                <input name="transfer_amount" type="hidden" value="" id="transferAmountInput">--}}
                                <div class="card-body border-top p-9">
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                  <div id="loading-spinner-container">
                                                    <div id="loading-spinner"></div>
                                                </div>
                                                <span>Phone Number</span>
                                            </label>
                                            <div class="col-lg-8 fv-row">
                                                <input id="phoneNumber" name="phone_number" type="tel"   class="form-control form-control-lg form-control-solid" />
                                                <div id="valid-msg" class="text-danger"></div>
                                                <div id="error-msg" class="text-danger"></div>
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-6" id="provider">
                                            <!--begin::Label-->

                                            <!--end::Label-->
                                            <!--begin::Col-->


                                            <!--end::Label-->
                                            <div class="row mb-6 mt-10">


                                                <div class="tab-content" id="myTabContent">
                                                    <div class="tab-pane fade show" id="kt_tab_pane_1" role="tabpanel">
                                                        <p class="text-center fw-bold">Electricity Content</p>
                                                        <div id="ElectricityContent">
                                                            <!-- Data for top up items will be generated here -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="div-transfer" class="form-country my-3"
                                                 style="display: block; margin: 20px 0px;">
                                                <label id="transferlabel" class="form-label my-3 label-12 ali-rica-rica-text" style="font-weight: bold; display: block">Transfer Amount(Amount should be greater than )</label>
                                                <input type="text" name="transfer_amount" placeholder="Transfer amount"
                                                       class="form-control display-block-input mx-2" id="transferamount"
                                                       style="width: 40%; display: inline;" required="">
                                                <input type="number" step="0.01" placeholder="Add Transfer Fee" class="form-control display-block-input mx-2" id="transferfee" name="transfer_fee" style="width: 40%; display: inline; margin-bottom: 5px">
                                            </div>
                                            <div  class="form-country my-3"    style="display: block; margin: 20px 0px;">
                                            <input type="text" id="meter_id" name="meter_id" placeholder="Enter your meter number"
                                                   class="form-control display-block-input mx-2"
                                                   style="width: 40%; display: inline;" required="">
                                             </div>
                                            <br>
                                            <label id="estimatelabel" class="form-label my-3 label-12 ali-rica-rica-text" style="font-weight: bold; display: block"></label>
                                            <div id="validationMessage" style="color: red;"></div>
                                            <h2 id="Message" style="color: red;"></h2>
                                            <!--end::Input group-->
                                        </div>
                                        <!--end::Card body-->
                                        <!--begin::Actions-->
                                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                                            <button type="reset"
                                                    class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                            <button type="submit" class="btn btn-primary"
                                                    id="kt_account_profile_details_submit">Save
                                                Changes</button>
                                        </div>
                                        <!--end::Actions-->
                                    </div>
                                </div>
                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Basic info-->

                    <!--begin::Footer-->
                    <div id="kt_app_footer" class="app-footer">
                        <!--begin::Footer container-->
                        <div
                            class="app-container container-xxl d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                        </div>
                        <!--end::Footer container-->
                    </div>
                    <!--end::Footer-->
                </div>
                <!--end:::Main-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!-- Include jQuery and Select2 libraries if not already included -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="build/js/utils.js"></script>
    <script src="build/js/intlTelInput.js"></script>
    <script>
        $(document).ready(function() {
            $('#loading-spinner-container').hide();
            const ElectricityLink = $('#Electricity a');
            const ElectricityContent = $('#kt_tab_pane_1');
            ElectricityContent.empty();
            const labelEstimate = $('#estimatelabel');
            // Click event handler for Top Up
            const transferamount = $('#transferamount')
            let countryNameInput = $('#CountryName');
            const  networkNameInput= $('#network_name');
            const phoneNumberInput = $('#phoneNumber');
            const errorMsg = $("#error-msg");
            const validMsg = $("#valid-msg");
                        const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
            const africanCountryCodes = [
                "DZ", "AO", "BJ", "BW", "BF", "BI", "CM", "CV", "CF", "TD", "KM", "CG", "CD", "DJ", "EG", "GQ",
                "ER", "SZ", "ET", "GA", "GM", "GH", "GN", "CI", "KE", "LS", "LR", "LY", "MG", "MW", "ML", "MR", "MU",
                "MA", "MZ", "NA", "NE", "NG", "RE", "RW", "ST", "SN", "SC", "SL", "SO", "ZA", "SS", "SD", "TZ", "TG",
                "TN", "UG", "ZM", "ZW"
            ];
            const iti = window.intlTelInput(phoneNumberInput[0], {
                utilsScript: "build/js/utils.js",
                onlyCountries: africanCountryCodes
            });
            $('#Electricity').hide();
            $('#digitalProduct').hide();
            $('#Tv').hide();
            $('#div-transfer').hide();
            $('#provider').hide();
            phoneNumberInput.on('click', function() {
                phoneNumberInput.removeClass("error");
                errorMsg.html("");
                errorMsg.addClass("hide");
                validMsg.addClass("hide");
            });
            phoneNumberInput.on('blur', function() {
                $('#loading-spinner-container').hide();
                $('#logoContainer').empty();
                const phoneNumber = phoneNumberInput.val().trim();
                if (phoneNumber) {
                    if (iti.isValidNumber()) {
                        $('#loading-spinner-container').show();
                        let phoneNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
                        const selectedCountryName  = iti.getSelectedCountryData().name.replace(/[^\w\s]/gi, '');
                        countryNameInput.val(selectedCountryName);
                        phoneNumber = phoneNumber.replace(/^\+/, '');
                        phoneNumberInput.val(phoneNumber);
                        const countryIos = iti.getSelectedCountryData().iso2;
                        const regionCode = iti.getSelectedCountryData().iso2;

                        getProducts(countryIos, regionCode,
                            function (data) {
                                if (data.Electricity.length > 0) {
                                    $('#Electricity, #provider').show();
                                    $('#div-transfer').show();
                                    $('#transferamount').show();
                                    $('#transferlabel').show();
                                    $('#transferfee').show();
                                    $('#meter_id').show();
                                    $('#Message').text('');
                                      $('#loading-spinner-container').hide();
                                    renderArrayInDiv(data.Electricity, '#kt_tab_pane_1');

                                } else {
                                    $('#transferamount').hide();
                                    $('#transferlabel').hide();
                                    $('#transferfee').hide();
                                    $('#meter_id').hide();
                                    $('#provider,#div-transfer').show();
                                    $('#Electricity').hide();
                                    $('#Message').text('Data not avaiable');
                                       $('#loading-spinner-container').hide();
                                    renderArrayInDiv([], '#kt_tab_pane_1');
                                }
                            });
                    }
                    else
                    {
                        $('#loading-spinner-container').hide();
                        phoneNumberInput.addClass("error");
                        const errorCode = iti.getValidationError();
                        errorMsg.html(errorMap[errorCode]);
                        errorMsg.removeClass("hide");
                    }

                }
                else
                {
                      $('#provider,#div-transfer').hide();
                    renderArrayInDiv([], '#kt_tab_pane_1');
                }
            });
            function getProducts(countryIso, regionCodes, callback) {
                const additionalApiUrl = `/utility/?country_iso=${countryIso}&region_code=${regionCodes}`;
                $.ajax({
                    url: additionalApiUrl,
                    type: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    success: function(response) {
                        callback(response);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Additional API request failed:', errorThrown);
                    }
                });
            }
            function electricityProvider(countryIso, providerCode , callback) {
                const additionalApiUrl = `/getElectricityProvider/?providerCode=${providerCode}&countryIso=${countryIso}`;
                $.ajax({
                    url: additionalApiUrl,
                    type: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    success: function(response) {
                        callback(response);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Additional API request failed:', errorThrown);
                    }
                });
            }
            function renderArrayInDiv(arrayData, divId) {
                const myForm = $('#kt_account_profile_details_form');
                const div = $(divId);
                const transferAmountInput = $('#transferamount'); // Get the input field
                const skuCodeInput = $('#skuCodeInput');
                const transferAmountLabel = $('#transferlabel');
                const CurrencyIso = $('#CurrencyIso');
                const validationMessage = $('#validationMessage');
                const productInput = $('#productName')
                const MeterNameInput = $('#MeterName')
                // Clear the existing content in the div
                div.empty();
                if (arrayData.length >= 0) {
                    let rowContainer = $('<div class="row-container"></div>');
                    arrayData.forEach(function(item, index) {
                        var countryIso = iti.getSelectedCountryData().iso2;
                        electricityProvider(countryIso, item.provideCode, function(providerResponse) {
                            const logoUrl = providerResponse[0].LogoUrl;
                            const providerName = providerResponse[0].Name;
                            // Create a new box container for each item and append it to the row container
                            const boxContainer = $('<div class="box-container hover-elevate-up text-center"></div>');
                            const logoImg = $(`<img id="providerLogo-${providerName}" class="img-fluid rounded-0 mx-auto" src="${logoUrl}" style="display: block;">`);
                            const providerNameElement = $(`<p class="provider-name">${providerName}</p>`);
                            boxContainer.append(logoImg, providerNameElement);
                            boxContainer.click(function() {
                                networkNameInput.val(providerName);
                                const labelEstimate = $('#estimatelabel');
                                labelEstimate.text('');
                                validationMessage.text('');
                                transferAmountInput.val(item.MinSendValue);
                                skuCodeInput.val(item.SkuCode);
                                productInput.val(item.DefaultDisplayText);
                                CurrencyIso.val(item.SendCurrencyIso);
                                MeterNameInput.val(item.MeterName);
                                transferAmountLabel.text(`Transfer Amount (Amount should be between ${item.MinSendValue} and ${item.MaxSendValue} EUR)`);
                                transferAmountInput.on('blur', function () {
                                    var enteredValue = parseFloat(transferAmountInput.val());
                                    let currencyios= arrayData[0].SendCurrencyIso;
                                    let skucode = arrayData[0].SkuCode;
                                    estimatePrice(enteredValue,currencyios,skucode);
                                    if (enteredValue < item.MinSendValue || enteredValue > item.MaxSendValue) {
                                        validationMessage.text(`Amount should be between ${item.MinSendValue} and ${item.MaxSendValue} EUR`);
                                        labelEstimate.text('');
                                        transferAmountInput.addClass('is-invalid');
                                        myForm.off('submit'); // Remove any previous submit event handler
                                        myForm.on('submit', function(event) {
                                            event.preventDefault(); // Prevent form submission
                                        });
                                    } else {
                                        // Clear the validation message and remove the 'is-invalid' class
                                        validationMessage.text('');
                                        transferAmountInput.removeClass('is-invalid');
                                        myForm.off('submit'); // Remove any previous submit event handler
                                        myForm.on('submit', function(event) {
                                            // Continue with form submission
                                        });
                                    }
                                });
                            });

                            // Append the box container to the row container
                            rowContainer.append(boxContainer);

                            // If 4 items have been added to the row or it's the last item, add the row to the main div
                            if ((index + 1) % 4 === 0 || index === arrayData.length - 1) {
                                div.append(rowContainer);
                                // Create a new row container for the next set of boxes
                                rowContainer = $('<div class="row-container"></div>');
                            }
                        });
                        // Show the div if there are items in the array
                        div.show();
                    });
                } else {
                    // Hide the div if there are no items in the array
                    div.hide();
                }
            }
            function estimatePrice(sending_value, sending_currency_ios, sku_code) {
                const commsionValue = $('#commsion_id').val();
                const labelEstimate = $('estimatelabel');
                const apiURL = '/estimate'; // Use the endpoint without query parameters
                const formData = new FormData();
                formData.append('sending_value', sending_value);
                formData.append('sending_currency_ios', sending_currency_ios);
                formData.append('sku_code', sku_code);
                formData.append('commission', commsionValue);
                $.ajax({
                    url: apiURL,
                    type: 'POST',
                    data: formData, // Send the form data
                    processData: false, // Prevent jQuery from processing the data
                    contentType: false, // Use the correct content type for form data
                    success: function (response) {
                        const receiveCurrencyIso = response.Items[0].Price.ReceiveCurrencyIso;
                        const receiveValueExcludingTax = response.Items[0].Price.ReceiveValueExcludingTax;
                        const taxName = response.Items[0].Price.TaxName;
                        const receiveValue = response.Items[0].Price.ReceiveValue;
                        const concatenatedData = receiveCurrencyIso + ' ' + receiveValueExcludingTax + ' we be received Inc. ' + 'Total' + ' (' + receiveCurrencyIso + ' ' + receiveValue + ' gross), including <br> bonus if applicable  T&CS only apply to bonus credit';
                        $('#estimatelabel').html(concatenatedData);
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error('API request failed:', errorThrown);
                    }
                });
            }
        });
    </script>
@endsection
