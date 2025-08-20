@extends('admin.admin_master')
@section('admin')
    <style>
        .buttons-csv {
            background-color: #159a80 !important; /* Override background color for CSV button */
            color: white !important; /* Text color */
        }

        .buttons-pdf {
            background-color: #EE324D !important; /* Override background color for PDF button */
            color: white;  !important;  /* Text color */
        }
        .buttons-copy {
            background-color: #6c757d  !important;
            color: white  !important;  /* Text color */

        }
        .buttons-excel {
            background-color: #023218  !important;
            color: white  !important;  /* Text color */
        }
        .buttons-print {
            background-color: #6658DD  !important;
            color: white  !important;  /* Text color */
        }
        .dt-buttons {
            display: flex !important;
            justify-content: flex-end !important;
        }


        /*.dt-button:hover {*/
        /*    background-color: #45a049;*/
        /*}*/
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-12">
                    <div class="card ">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        {{--                        select option report, from start date to end date, agent --}}
                        <div class="card-body">
                            <form action="{{ route('admin.getReport') }}" method="post" class="mb-3">
                                @csrf
                                <div class="row">
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Agent</label>
                                                <select class="form-select" name="agent_id" aria-label="Default select example" id="agentSelect">
                                                    <option value="" {{ old('agent_id') == '' ? 'selected' : '' }}>Select Agent</option>
                                                        @foreach($agents as $agent)
                                                            <option value="{{ $agent->id }}" {{ isset($agentId) && $agentId == $agent->id ? 'selected' : '' }}>
                                                            {{ $agent->name }}
                                                            </option>
                                                        @endforeach
                                                </select>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Start Date</label>
                                            <input type="date" name="start_date" class="form-control"
                                                   id="exampleInputEmail1" aria-describedby="emailHelp"
                                                   placeholder="Enter start date"
                                                   value="{{ isset($startDate) ? $startDate : old('start_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">End Date</label>
                                            <input type="date" name="end_date" class="form-control"
                                                   id="exampleInputEmail1" aria-describedby="emailHelp"
                                                   placeholder="Enter end date"
                                                   value="{{ isset($endDate) ? $endDate : old('end_date') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-11">
                                   </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-primary">Report</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (isset($html))
                                        {!! $html !!}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#agentSelect').select2();
            var table = $('#TransTable').DataTable({
                "paging": true,
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "ordering": true,
                "info": true,
                "searching": true,
                "dom": 'Bfrtip', // Add the Buttons extension
                "buttons": [ // Define the buttons for export
                    {
                        extend: 'copy',
                        text: 'Copy',
                        className: 'copy-btn' // Add a class to customize this button
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        className: 'csv-btn' // Add a class to customize this button
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'excel-btn' // Add a class to customize this button
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        className: 'pdf-btn', // Add a class to customize this button
                        customize: function (doc) {
                            debugger;
                            console.log(doc); // Log the doc object to inspect its structure

                            // Calculate total transactions
                            var totalTransactions = doc.content[1].table.body.length - 1; // Subtract 1 for the header row

                            // Add custom header with total transactions
                            doc.content.splice(0, 0, {
                                text: 'Sale Details',
                                fontSize: 16,
                                alignment: 'center',
                                margin: [0, 0, 0, 12] // Set top margin
                            }, {
                                text: 'Customer Name: <?php echo isset($data[0]->name) ? $data[0]->name : "N/A"; ?>',
                                fontSize: 12,
                                alignment: 'right',
                                margin: [0, 0, 0, 12]
                            },{
                                text: 'Total Transactions: ' + totalTransactions,
                                fontSize: 12,
                                alignment: 'right',
                                margin: [0, 0, 0, 12]
                            },{
                                text: 'Transaction Amount:: <?php echo isset($totalTransferAmount) ? $totalTransferAmount : "N/A"; ?>',
                                fontSize: 12,
                                alignment: 'right',
                                margin: [0, 0, 0, 12]
                            });


                            console.log('Customization applied successfully.'); // Log a message indicating that customization is applied
                        }
                    }
                ],
                "language": { // Customize the button labels
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "infoFiltered": "(filtered from _MAX_ total entries)",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
        });
    </script>
@endsection
