<div class="table-responsive">
    <table id="TransTable" class="table table-centered mb-0 align-middle table-hover table-nowrap">
        <thead class="table-light">
        <tr>
            <th>Product Category</th>
            <th>Country Name</th>
            <th>Phone Number</th>
            <th>Product SKU</th>
            <th>Transfer Amount</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        @php
            $totalTransferAmount = 0; // Initialize total transfer amount variable
        @endphp
        @foreach ($data as $user)
            @foreach($user->transactions as $transaction)
                <tr>
                    <td>
                        <h6>{{$transaction->invoice->product_category ?? "N/A"}}</h6>
                    </td>
                    <td>
                        <div class="font-size-13">
                            <h5>{{$transaction->country_name}}</h5>
                        </div>
                    </td>
                    <td>
                        <h6>{{ $transaction->phone_number }}</h6>
                    </td>
                    <td>
                        <h6>{{$transaction->product_sku }}</h6>
                    </td>
                    <td>
                        <div class="font-size-13">
                            <h5>{{$transaction->transfer_amount}} EUR</h5>
                        </div>
                    </td>
                    <td>
                        <div class="font-size-13">
                            <h5>{{ $transaction->created_at->format('d F Y') }}</h5>
                        </div>
                    </td>
                </tr>
                @php
                    $totalTransferAmount += $transaction->transfer_amount; // Add transfer amount to total
                @endphp
            @endforeach
        @endforeach
        <tr style="background-color: #203764; color: white;">
            <td>N/A</td>
            <td>N/A</td>
            <td>N/A</td>
            <td>N/A</td>
            <td>{{$totalTransferAmount}}</td>
            <td>N/A</td>
        </tr>
        </tbody>
    </table>
</div>
