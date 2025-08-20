<div class="table-responsive">
    <table id="ReportTable" class="table table-centered mb-0 align-middle table-hover table-nowrap">
        <thead class="table-light">
        <tr>
            <th>Purchase Amount</th>
            <th>Purchase Ref No#</th>
            <th>Status</th>
            <th>Remaining Amount</th>
            <th>Date</th>
        </tr>
        </thead><!-- end thead -->
        <tbody>
        @foreach($data as $Balance)
            <tr>
                <td>
                    <h6 class="mb-0">
                        @if ($Balance->purchase_amount === null)
                            0
                        @else
                            {{ $Balance->purchase_amount }}
                        @endif
                    </h6>
                </td>
                <td>
                    <h6 class="mb-0">
                        @if ($Balance->purchase_reference === null)
                            0
                        @else
                            {{ $Balance->purchase_reference}}
                        @endif
                    </h6>
                </td>
                <td>
                    <h6 class="mb-0">
                        @if ( $Balance->payment === null)
                            0
                        @else
                            {{ $Balance->payment->status }}
                        @endif
                    </h6>
                </td>
                <td>
                    <div class="font-size-13">
                        <h6 class="mb-0">
                            @if ($Balance->payment->remaining_amount === 0)
                                0
                            @else
                                {{$Balance->payment->remaining_amount}}
                            @endif
                        </h6>
                    </div>
                </td>
                <td>
                    <div class="font-size-13">
                        <h6 class="mb-0">
                            {{ $Balance->updated_at->format('Y-m-d') }}
                        </h6>
                    </div>
                </td>
            </tr>
        @endforeach
        <!-- end -->
        </tbody><!-- end tbody -->
    </table> <!-- end table -->
</div>
