<table>
    <thead>

        <tr>
            <th>Sl</th>
            <th>Date</th>
            <th>Drop of Time</th>
            <th>Driver Name</th>
            <th>Driver Phone</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Location</th>
            <th>Total Fare</th>
            <th>Rating</th>
        </tr>
    </thead>
    <tbody>

        @foreach ($bookings as $key=>$booking)
            <tr>

                <td>{{ $loop->iteration }}</td>
                <td>{{ date('d.m.Y', strtotime($booking->date)) }}</td>
                <td>{{ date('H:i A', strtotime($booking->time)) }}</td>
                <td> {{ $booking->driver_name }}</td>
                <td> {{ $booking->driver_phone }}</td>
                <td> {{ $booking->customer_name }}</td>
                <td> {{ $booking->customer_phone }} </td>
                <td> {{ $booking->pickup_location }}<br>{{ $booking->drop_location }}</td>
                <td> ₹{{ $booking->total }}</td>
                <td> {{$booking->review->rating??0}}</td>
            </tr>
        @endforeach

    </tbody>
</table>
