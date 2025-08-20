@extends('admin.admin_master')
@section('admin')
    <style>
        .tab-content>.tab-pane {
            margin-top: 3rem;
        }

        .tab-content {
            margin-left: 4.9rem;
        }

        .row-container {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 1rem;
        }

        /* Style for the container of each box */
        .box-container {
            flex: 0 0 20%;
            padding: 10px;
            height: 6.5rem;
            text-align: center;
            margin: 10px;
            border-radius: 1.4rem;
            box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;
            cursor: pointer;
            transition: all ease 0.5s;
        }

        .box-container:hover {
            background-color: #7C75FE;
        }

        .box-container p {
            margin-top: auto;
            margin-bottom: auto
        }

        .b-text {
            color: rgb(125, 125, 126);
            font-size: 1rem;
            font-weight: bold;
        }

        .s-text {
            color: rgb(73, 73, 73);
            font-size: 1.2rem;
            font-weight: bold;
        }

        .select2-selection {
            padding-bottom: 2.5rem !important
        }

        .select2 {
            width: 96.5% !important;
            margin-bottom: 2rem !important
        }

        .c-btn {
            background-color: white;
            color: black;
            border-radius: 1.2rem;
            padding: 9px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            margin-right: 2px;
            margin-left: 2px;
            transition-duration: 0.7s all ease;
            cursor: pointer;
            box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;
        }

        .c-btn:hover {
            background-color: #78E9CF;
            color: black;
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">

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
                                <div class="alert alert-danger">
                                    {{ session('notificationMessage') }}
                                </div>
                        @endif
                        <!--end::Card title-->
                        </div>
                        <!--begin::Card header-->
                          <div id="loading-spinner-container">
                                            <div id="loading-spinner"></div>
                        </div>
                        <!--begin::Content-->
                        <div id="kt_account_settings_profile_details" class="collapse show">
                            <!--begin::Form-->
                            <form action="{{route('admin.transaction')}}" method="POST" id="kt_account_profile_details_form" class="form">
                                @csrf
                                <input name="send_currency_ios" type="hidden" value="" id="CurrencyIso">
                                <input name="product_sku" type="hidden" value="" id="skuCodeInput">
                                <input name="country_name" type="hidden" value="" id="CountryName">
                                <input name="product_name" type="hidden" value="" id="productName">
                                <input name="network_name" type="hidden" value="" id="network_name">

                                <div class="card-body border-top p-9">
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">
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
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                <span>Providers</span>
                                            </label>

                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8 fv-row">
                                                <div class="row row-cols-1 row-cols-md-3 g-4">
                                                    <div class="col">
                                                        <div class="card card h-100 p-0 hover-elevate-up"
                                                             style="cursor: pointer;
                                                              box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;">
                                                            <div class="card-body p-0 d-flex justify-content-center align-items-center px-4 py-4">
                                                                <img id="providerLogo" class="img-fluid rounded-0 "
                                                                     src="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Col-->
                                            <div class="row mb-6 mt-10">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                    <span>Select A Package</span>
                                                </label>

                                                <!--end::Label-->
                                                <!--begin::Col-->

                                                <div class="col-lg-8 fv-row">
                                                    <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6"
                                                        style="border-bottom: none">
                                                        <li class="nav-item" id="topUp">
                                                            <a class=" c-btn mx-2" data-bs-toggle="tab"
                                                               href="#kt_tab_pane_1"><i
                                                                    style="color:#11ac2b; font-size: 2rem"
                                                                    class="fa-solid fa-money-bill-1 fa-xl mx-2"></i>Top
                                                                Up</a>

                                                        </li>
                                                        <li class="nav-item" id="data">
                                                            <a class=" c-btn mx-2" data-bs-toggle="tab"
                                                               href="#kt_tab_pane_2">
                                                                <i style="color: #df4721; font-size: 2rem"
                                                                   class="fa-solid fa-chart-simple mx-2 "></i>
                                                                Data</a>
                                                        </li>
                                                        <li class="nav-item" id="bundle">
                                                            <a class=" c-btn mx-2" data-bs-toggle="tab"
                                                               href="#kt_tab_pane_3"><i class="fa-solid fa-gift"
                                                                                        style="color: #616EFC; font-size: 2rem"></i>
                                                                Bundle</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="tab-content" id="myTabContent">
                                                    <div class="tab-pane fade show" id="kt_tab_pane_1" role="tabpanel">
                                                        <p class="text-center fw-bold"></p>
                                                        <div id="topUpContent">
                                                            <!-- Data for top up items will be generated here -->
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                                                        <p class="text-center fw-bold">Data</p>
                                                        <div id="dataContent">
                                                            <!-- Data for data items will be generated here -->
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                                                        <p class="text-center fw-bold">Bundle</p>
                                                        <div id="bundleContent">
                                                            <!-- Data for bundle items will be generated here -->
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
                                                <input type="number"  placeholder="Add Tranfer Fee"
                                                       class="form-control display-block-input mx-2" id="transferfee"
                                                       name="transfer_fee" style="width: 40%; display: inline; margin-bottom:5px">
                                            </div>
                                            <label id="estimatelabel" class="form-label my-3 label-12 ali-rica-rica-text" style="font-weight: bold; display: block"></label>

                                            <div id="validationMessage" style="color: red;"></div><div id="validationMessage" style="color: red;"></div>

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

        </div>
    </div>

    <!-- Include jQuery and Select2 libraries if not already included -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
    <script src="build/js/utils.js"></script>
    <script src="build/js/intlTelInput.js"></script>
    <script>
        $(document).ready(function() {
            const topUpLink = $('#topUp a');
            const dataLink = $('#data a');
            const bundleLink = $('#bundle a');
            $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', true);
            const topUpContent = $('#kt_tab_pane_1');
            const dataContent = $('#kt_tab_pane_2');
            const bundleContent = $('#kt_tab_pane_3');
            const networkNameInput = $('#network_name');
            const labelEstimate = $('#estimatelabel');
            topUpContent.empty();
            dataContent.empty();
            bundleContent.empty();
            // Click event handler for Top Up
            topUpLink.click(function() {
                topUpContent.show();
                dataContent.hide();
                bundleContent.hide();
                labelEstimate.text('');
            });

            // Click event handler for Data
            dataLink.click(function() {
                topUpContent.hide();
                dataContent.show();
                bundleContent.hide();
                labelEstimate.text('');
            });

            // Click event handler for Bundle
            bundleLink.click(function() {
                topUpContent.hide();
                dataContent.hide();
                bundleContent.show();
                labelEstimate.text('');
            });
            const transferamount = $('#transferamount')
            let countryNameInput = $('#CountryName');
            const phoneNumberInput = $('#phoneNumber');
            const errorMsg = $("#error-msg");
            const validMsg = $("#valid-msg");
            const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
            const iti = window.intlTelInput(phoneNumberInput[0], {
                utilsScript: "build/js/utils.js"
            });
            const providerLogo = $('#providerLogo');
            $('#topUp').hide();
            $('#data').hide();
            $('#bundle').hide();

            $('#div-transfer').hide();
            $('#provider').hide();
            phoneNumberInput.on('click', function() {
                phoneNumberInput.removeClass("error");
                errorMsg.html("");
                errorMsg.addClass("hide");
                validMsg.addClass("hide");
            });
            $('#loading-spinner-container').hide();
            phoneNumberInput.on('blur', function() {
                $('#loading-spinner-container').show();
                const phoneNumber = phoneNumberInput.val().trim();
                if (phoneNumber) {
                    if (iti.isValidNumber()) {
                        const countryIso = iti.getSelectedCountryData().iso2;
                        let phoneNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
                        console.log(phoneNumber);
                        const selectedCountryName  = iti.getSelectedCountryData().name.replace(/[^\w\s]/gi, '');
                        countryNameInput.val(selectedCountryName);
                        phoneNumber = phoneNumber.replace(/^\+/, '');
                        phoneNumberInput.val(phoneNumber);
                        const apiUrl = `/provider/?accountNumber=${phoneNumber}`;
                        console.log(apiUrl);
                        $.ajax({
                            url: apiUrl,
                            type: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                                'api_key': '',
                            },
                            success: function (data) {
                                if (data.ResultCode === 1 && data.Items.length > 0) {
                                       $('#loading-spinner-container').hide();
                                    // Get the logo URL from the API response
                                    const logoUrl = data.Items[0].LogoUrl;
                                    const networkName = data.Items[0].Name;
                                    networkNameInput.val(networkName);
                                    console.log(logoUrl);
                                    if (logoUrl) {
                                        // Populate the logo in the card
                                        providerLogo.attr('src', logoUrl);
                                    }
                                    const countryIos = iti.getSelectedCountryData().iso2;
                                    const regionCode = iti.getSelectedCountryData().iso2;
                                    getProducts(countryIos, regionCode, phoneNumber,
                                        function (data) {
                                            $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', false);
                                            $("#transferamount").val("");
                                            renderArrayInDiv([],
                                                '#kt_tab_pane_1'
                                            ); // Clear the content of #kt_tab_pane_1
                                            renderArrayInDiv([],
                                                '#kt_tab_pane_2'
                                            ); // Clear the content of #kt_tab_pane_1
                                            renderArrayInDiv([],
                                                '#kt_tab_pane_3'
                                            ); // Clear the content of #kt_tab_pane_1
                                            topUpContent.empty();
                                            dataContent.empty();
                                            bundleContent.empty();
                                            if (data.topUpArray.length > 0 || data.topUpArray2.length > 0) {
                                                $('#topUp').show();
                                                $('#provider').show();
                                                if (data.topUpArray.length > 0) {
                                                    console.log("call one time");

                                                    topUpLink.click(function () {
                                                        $('#div-transfer').show();
                                                        topUpContent.show();
                                                        dataContent.hide();
                                                        bundleContent.hide();
                                                        renderArray2InDiv(data.topUpArray,
                                                            '#kt_tab_pane_1');
                                                    });

                                                }
                                                if (data.topUpArray2.length > 0) {
                                                    $('#div-transfer').show();
                                                    renderArrayInDiv(data.topUpArray2,
                                                        '#kt_tab_pane_1');
                                                }
                                            } else {
                                                $('#topUp').hide();
                                                renderArrayInDiv([],
                                                    '#kt_tab_pane_1'
                                                ); // Clear the content of #kt_tab_pane_1
                                            }
                                            // Check if dataPackageArray is present and show/hide the corresponding list item
                                            if (data.dataPackageArray.length > 0) {
                                                $('#data').show();
                                                renderArrayInDiv(data.dataPackageArray,
                                                    '#kt_tab_pane_2');
                                                $('#div-transfer').show();
                                                $('#provider').show();
                                            } else {
                                                $('#data').hide();
                                                renderArrayInDiv([],
                                                    '#kt_tab_pane_2'); // Clear the co
                                            }
                                            // Check if bundleArray is present and show/hide the corresponding list item
                                            if (data.bundleArray.length > 0) {
                                                $('#bundle').show();
                                                renderArrayInDiv(data.bundleArray,
                                                    '#kt_tab_pane_3');
                                                $('#div-transfer').show();
                                                $('#provider').show();
                                            } else {
                                                $('#bundle').hide();
                                                renderArrayInDiv([],
                                                    '#kt_tab_pane_3'); // Clear the co
                                            }
                                        });

                                }
                            }
                        });
                    }
                    else {
                        phoneNumberInput.addClass("error");
                        const errorCode = iti.getValidationError();
                        errorMsg.html(errorMap[errorCode]);
                        errorMsg.removeClass("hide");
                        $('#loading-spinner-container').hide();
                    }
                }
                else
                {
                     $('#div-transfer').hide();
                    $('#provider').hide();
                    $('#loading-spinner-container').hide();
                    $('#bundle').hide();
                    renderArrayInDiv([],'#kt_tab_pane_3');
                }
            });
            function getProducts(countryIso, regionCodes, phoneNumber, callback) {
                const additionalApiUrl = `/product/?countryIsos=${countryIso}&regionCodes=${regionCodes}&accountNumber=${phoneNumber}`;
                $.ajax({
                    url: additionalApiUrl,
                    type: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'api_key': '', // Replace with your actual API key
                    },
                    success: function(response) {
                        // Call the callback function with the response data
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
                // Clear the existing content in the div
                div.empty();
                console.log("array len", arrayData.length);
                if (arrayData.length > 0) {
                    let rowContainer = $('<div class="row-container"></div>');
                    arrayData.forEach(function(item, index) {
                        // Create a new box container for each item and append it to the row container
                        const boxContainer = $('<div class="box-container hover-elevate-up"></div>');
                        const newItem = $('<p></p>');
                        const firstLine = $('<span class="s-text"></span>').text(item.MaxSendValue + ' ' + item.SendCurrencyIso);
                        const secondLine = $('<span class="b-text"></span>').text(item.DefaultDisplayText);
                        newItem.append(firstLine, '<br>', secondLine);
                        boxContainer.append(newItem);
                        // Add a click event handler to set the input field's value
                        if(arrayData.length == 1)
                        {
                            console.log("tum is")
                        }
                        boxContainer.click(function() {
                            const labelEstimate = $('#estimatelabel');
                            labelEstimate.text('');
                            validationMessage.text('');
                            transferAmountInput.removeClass('is-invalid');
                            console.log('item is',item)
                            transferAmountInput.val(item.MaxSendValue);
                            skuCodeInput.val(item.SkuCode);
                            CurrencyIso.val(item.SendCurrencyIso);// Set the input field's value
                            productInput.val(item.DefaultDisplayText);
                            transferAmountLabel.text(`Transfer Amount (Amount should be between ${item.MinSendValue} and ${item.MaxSendValue} EUR)`);

                            transferAmountInput.on('input', function () {
                                var enteredValue = parseFloat(transferAmountInput.val());
                                if (enteredValue < item.MinSendValue || enteredValue > item.MaxSendValue) {
                                    // Display a validation message
                                    validationMessage.text(`Amount should be between ${item.MinSendValue} and ${item.MaxSendValue} EUR`);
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

                        // If 5 items have been added to the row or it's the last item, add the row to the main div
                        if ((index + 1) % 4 === 0 || index === arrayData.length - 1) {
                            div.append(rowContainer);
                            // Create a new row container for the next set of boxes
                            rowContainer = $('<div class="row-container"></div>');
                        }
                    });
                    // Show the div if there are items in the array
                    div.show();
                } else {
                    // Hide the div if there are no items in the array
                    div.hide();
                }
                  var formSubmitted = false;
                     myForm.one('submit', function () {
                        $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', true);
                        $('#loading-spinner-container').show();
                        formSubmitted = true;
                        return true; // Submit the form
                        });
                        if (formSubmitted) {
                            $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', true);
                        }
            }
            function renderArray2InDiv(arrayData, divId) {
                const myForm = $('#kt_account_profile_details_form');
                const transferAmountInput = $('#transferamount');
                const transferAmountLabel = $('#transferlabel');
                const skuCodeInput = $('#skuCodeInput');
                const CurrencyIso = $('#CurrencyIso');
                var validationMessage = $('#validationMessage');
                const productInput = $('#productName');
                if (transferAmountInput.hasClass('is-invalid')) {
                    transferAmountInput.removeClass('is-invalid');
                    validationMessage.text('');
                }
                if (arrayData.length > 0) {
                    console.log("array data is ", arrayData);

                    // Find the minimum and maximum values in the array
                    const minSendValue = Math.min(...arrayData.map(item => item.MinSendValue));
                    const maxSendValue = Math.max(...arrayData.map(item => item.MaxSendValue));

                    // Set the label text to display the range
                    transferAmountLabel.text(`Transfer Amount (Amount should be between ${minSendValue} and ${maxSendValue} EUR)`);

                    // Set the initial input values
                    transferAmountInput.val(minSendValue);
                    skuCodeInput.val(arrayData[0].SkuCode);
                    CurrencyIso.val(arrayData[0].SendCurrencyIso);
                    productInput.val(arrayData[0].DefaultDisplayText)
                    // Add an event listener to the input field
                    transferAmountInput.on('input', function() {
                        let enteredValue = parseFloat(transferAmountInput.val()); // Parse as float
                        let currencyios= arrayData[0].SendCurrencyIso;
                        let skucode = arrayData[0].SkuCode;
                        estimatePrice(enteredValue,currencyios,skucode);
                        if (enteredValue < minSendValue || enteredValue > maxSendValue) {
                            // Display a validation message
                            validationMessage.text(`Amount should be between ${minSendValue} and ${maxSendValue} EUR`);
                            transferAmountInput.addClass('is-invalid');

                            // Prevent the form from being submitted
                            myForm.off('submit'); // Remove any previous submit event handler
                            myForm.on('submit', function(event) {
                                event.preventDefault(); // Prevent form submission
                            });
                        } else {
                            // Clear the validation message and remove the 'is-invalid' class
                            validationMessage.text('');
                            transferAmountInput.removeClass('is-invalid');

                            // Allow the form to be submitted
                            myForm.off('submit'); // Remove any previous submit event handler
                            myForm.on('submit', function(event) {
                            });
                        }
                    });
                     var formSubmitted = false;
                     myForm.one('submit', function () {
                        $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', true);
                        $('#loading-spinner-container').show();
                        formSubmitted = true;
                        return true; // Submit the form
                        });
                        if (formSubmitted) {
                            $('#kt_account_profile_details_submit, [type="reset"]').prop('disabled', true);
                        }
                }
            }
            function estimatePrice(sending_value, sending_currency_ios, sku_code) {
                const labelEstimate = $('estimatelabel');
                const commsionValue = $('#commsion_id').val();
                const apiURL = '/estimate'; // Use the endpoint without query parameters
                const formData = new FormData();
                formData.append('sending_value', sending_value);
                formData.append('sending_currency_ios', sending_currency_ios);
                formData.append('sku_code', sku_code);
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

                        const concatenatedData = receiveCurrencyIso + ' ' + receiveValueExcludingTax + ' we be received Inc. ' + taxName + ' (' + receiveCurrencyIso + ' ' + receiveValue + ' gross), including <br> bonus if applicable  T&CS only apply to bonus credit';
                        $('#estimatelabel').html(concatenatedData);

                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error('API request failed:', errorThrown);
                    }
                });
            }
            function errorhandler()
            {
            
            }

        });
    </script>
@endsection
