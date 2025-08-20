<div class="table-responsive">
    <table id="ReportTable"
           class="table table-centered mb-0 align-middle table-hover table-nowrap">
        <thead class="table-light">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Balance</th>
            <th>Commission Percentage</th>
            <th>Profit</th>
            <th>No of Transaction</th>
            <th>Outstanding Balance</th>
            <th>Total Spending (EUR)</th>
        </tr>
        </thead><!-- end thead -->
        <tbody>
        @foreach ($data as $user)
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
                    <div class="font-size-13">
                        <h5>{{ $user->commission_percentage ?? '0' }} %</h5>
                    </div>
                </td>
                <td>
                    <div class="font-size-13">
                        <h5>{{ ( ( $user->commission_percentage ?? '0') * $user->transactions->sum('transfer_amount') ) / 100 }}</h5>
                    </div>
                </td>
                <td>
                    @php
                        $transactions_count = 0;
                    @endphp

                    @foreach ($user->transactions as $count)
                        @php
                            $transactions_count += 1;
                        @endphp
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
                    {{$user->transactions->sum('transfer_amount')}}
                </td>

            </tr>
        @endforeach
        <!-- end -->
        </tbody><!-- end tbody -->
    </table> <!-- end table -->
</div>
