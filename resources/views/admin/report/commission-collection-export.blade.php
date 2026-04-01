<table>
    <thead>

        <tr>
            <th>Sl No</th>
            <th>Payment Date</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Driver Name</th>
            <th>Total Calculated Fare</th>
            <th>Total Commission</th>
            <th>Paid Amount</th>
            <th>Pending Amount</th>
        </tr>
    </thead>
    <tbody>

        @foreach ($collections as $key => $collection)
            <tr>

                <td>{{ $loop->iteration }}</td>
                <td>{{ date('d.m.Y', strtotime($collection->date)) }}</td>
                <td>{{ date('d.m.Y', strtotime($collection->from_date)) }}</td>
                <td>{{ date('d.m.Y', strtotime($collection->to_date)) }}</td>
                <td> {{ $collection->driver->name }}</td>
                <td> ₹{{ $collection->total_fare_amount }}</td>
                <td> ₹{{ $collection->commission_amount }}</td>
                <td> ₹{{ $collection->paid_amount }}</td>
                <td> ₹{{ $collection->pending_amount }}</td>
            </tr>
        @endforeach

    </tbody>
</table>
