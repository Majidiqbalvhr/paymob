@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    {{--                    display success message--}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('success') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <!-- Modal -->
                            <div class="d-flex justify-content-between">
                                <h3 class=" mb-4">{{$Authuser->name}} Associatives Admins</h3>
                            </div>
                            <div class="table-responsive">
                                <table id="userTable"
                                       class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Balance</th>
                                        <th>No of Transaction</th>
                                        <th>Outstanding Balance</th>
                                        <th>Total Spending (EUR)</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                    </thead><!-- end thead -->
                                    <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                            </td>
                                            <td>
                                                <h6>{{ $user->email }}</h6>
                                            </td>
                                            <td>
                                                <h6>{{ $user->phone_number ?? '' }}</h6>
                                            </td>

                                            <td>
                                                <div class="font-size-13">
                                                    <h5>{{ $user->wallet->balance ?? '0' }} $</h5>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $Agents = \App\Models\User::where('added_by_id',$user->id)->with('transactions')->get();
                                                    $transactions_count = 0;
                                                @endphp

                                                @foreach ($Agents as $Agent)
                                                    @foreach ($Agent->transactions as $count)
                                                        @php
                                                            $transactions_count += 1;
                                                        @endphp
                                                    @endforeach
                                                @endforeach
                                                <h6>{{$transactions_count ?? '0' }}</h6>
                                            </td>
                                            <td>
                                                @php
                                                    $remaining_amount = 0;
                                                @endphp

                                                @foreach($user->purchaseBalance as $total_balance)
                                                    @php
                                                        $remaining_amount += $total_balance->payment->remaining_amount;
                                                    @endphp
                                                @endforeach
                                                <h6>{{$remaining_amount ?? '0' }}</h6>
                                            </td>
                                            <td>
                                                @php
                                                $totalSpendAmount = 0;
                                                foreach ($Agents as $Agent) {
                                                $totalSpendAmount += $Agent->transactions->sum('transfer_amount');
                                                }
                                                @endphp
                                            {{ $totalSpendAmount }}
                                            <td>
                                                <h4>
                                                    <a class="mx-2"
                                                       href="{{ route('view.admin.agents.history', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer;color: black" class="fas fa-user" title="Admin information"></i>
                                                    </a>
                                                    <a class="mx-2"
                                                       href="{{ route('view.balance.history', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer;color: green" class="fas fa-book" title="Balance history"></i>
                                                    </a> <a class="mx-2"
                                                            href="{{ route('edit.profile', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer;color: grey" class="fas fa-eye" title="Agent Profile"></i>
                                                    </a>
                                                    <a class="mx-2"
                                                       href="{{ route('edit.AgentProfile', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer" class="fas fa-edit" title="Edit Agent Profile"></i>
                                                    </a>
                                                    <a href="{{ route('delete.profile', encrypt($user->id)) }}"><i
                                                            style="color: rgb(214, 16, 16)" style="cursor: pointer"
                                                            class="fas fa-trash-alt" title="Delete Agent"></i>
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
                // "order": [[5, 'asc']],
            });
        });
    </script>
@endsection
