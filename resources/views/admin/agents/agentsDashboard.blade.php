@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                {{-- display success message --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3 class=" mb-4"> Agents</h3>
                            <!-- Button trigger modal -->

                            <button type="button" class="btn btn-primary waves-effect waves-light mb-3"
                                data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Add New Agent
                            </button>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add New Agent</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form class="form-horizontal mt-3" method="POST"
                                            action="{{ route('add.profile') }}">
                                            @csrf
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="name" type="text" name="name"
                                                        required autofocus autocomplete="name" placeholder="Name" />
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="email" type="email" name="email"
                                                        required autofocus autocomplete="email" placeholder="Email" />
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="confirm_email" type="email"
                                                        name="confirm_email" required autofocus autocomplete="email"
                                                        placeholder="Confirm Email" />

                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="phone_number" type="text"
                                                        name="phone_number" required placeholder="phone number"
                                                        pattern="[0-9]{8,}" />
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="password" type="password"
                                                        name="password" required autofocus autocomplete="new-password"
                                                        placeholder="Password" />
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <div class="col-12">
                                                    <input class="form-control" id="password_confirmation"
                                                        type="password" name="password_confirmation" required autofocus
                                                        autocomplete="new-password" placeholder="Confirm Passowrd" />
                                                </div>
                                            </div>
                                            @if($hasPermission)
                                                <div class="form-group mb-3 row">
                                                    <div class="col-12">
                                                        <select class="form-control" name="User_type" required>
                                                            <option disabled selected>Select User Type</option>
                                                            @foreach(UserRoles() as $role)
                                                                <option value="{{ $role->id }}">{{ $role->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                    </div>
                                                </div>
                                            @endif
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary waves-effect waves-light"
                                                    data-bs-dismiss="modal">Discard
                                                </button>
                                                <button type="submit"
                                                    class="btn btn-primary waves-effect waves-light">submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div><!-- end card -->
                        <div class="table-responsive">
                            <table id="userTable"
                                class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        @if($Authuser->hasRole('SuperAdmin'))
                                            <th>Type</th>
                                        @endif
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Balance</th>
                                        @if($Authuser->hasRole('SuperAdmin'))
                                            <th>Commission Percentage</th>
                                            <th>Profit</th>
                                        @endif
                                        <th>No of Transaction</th>
                                        <th>Outstanding Balance</th>
                                        <th>Total Spending (EUR)</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                </thead><!-- end thead -->
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                            </td>
                                            @if($Authuser->hasRole('SuperAdmin'))
                                                <td>
                                                    <h6 class="mb-0">
                                                      @if ($user->added_by_id == $Authuser->id)
                                                          {{ "Agent" }}
                                                      @else
                                                          {{ "SubAgent" }}
                                                      @endif
                                                    </h6>
                                                </td>
                                            @endif

                                            <td>
                                                <h6>{{ $user->email }}</h6>
                                            </td>
                                            <td>
                                                <h6>{{ $user->phone_number ?? '' }}</h6>
                                            </td>

                                            <td>
                                                <div class="font-size-13">
                                                    <h5>{{ $user->wallet->balance ?? '0' }}
                                                        $</h5>
                                                </div>
                                            </td>
                                            @if($Authuser->hasRole('SuperAdmin'))
                                                <td>
                                                    <div class="font-size-13">
                                                        <h5>{{ $user->commission_percentage ?? '0' }}
                                                            %</h5>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="font-size-13">
                                                        <h5>{{ ( ( $user->commission_percentage ?? '0') * $user->transactions->sum('transfer_amount') ) / 100 }}
                                                        </h5>
                                                    </div>
                                                </td>
                                            @endif
                                            <td>
                                                @php
                                                    $transactions_count = 0;
                                                @endphp

                                                @foreach($user->transactions as $count)
                                                    @php
                                                        $transactions_count += 1;
                                                    @endphp
                                                @endforeach
                                                <h6>{{ $transactions_count ?? '0' }}</h6>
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
                                                <h6>{{ $remaining_amount ?? '0' }}</h6>
                                            </td>
                                            <td>
                                                {{ $user->transactions->sum('transfer_amount') }}
                                            </td>
                                            <td>
                                                <h4>
                                                    <a class="mx-2"
                                                        href="{{ route('view.balance.history', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer;color: green" class="fas fa-book"
                                                            title="Balance history"></i>
                                                    </a> <a class="mx-2"
                                                        href="{{ route('edit.profile', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer;color: grey" class="fas fa-eye"
                                                            title="Agent Profile"></i>
                                                    </a>
                                                    <a class="mx-2"
                                                        href="{{ route('edit.AgentProfile', encrypt($user->id)) }}"><i
                                                            style="cursor: pointer" class="fas fa-edit"
                                                            title="Edit Agent Profile"></i>
                                                    </a>
                                                    <a
                                                        href="{{ route('delete.profile', encrypt($user->id)) }}"><i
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
