@extends('emails.layouts')
@section('content')
<td style="padding:0 35px;">
    <h1
        style="color:#1e1e2d; font-weight:500; margin:0;font-size:32px;font-family:'Rubik',sans-serif;">
        Trip End</h1>
    <span
        style="display:inline-block; vertical-align:middle; margin:29px 0 26px; border-bottom:1px solid #cecece; width:100px;"></span>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Your trip completed successfully.Check trip details below:
        </p>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Pickup Location : {{$booking->pickup_location}}
        </p>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Drop Location : {{$booking->drop_location}}
        </p>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Distance : {{$booking->total_distance}}
        </p>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Time Taken : {{$booking->trip_time}}
        </p>
        <p style="color:#455056; font-size:15px;line-height:24px; margin:0; text-align: left;">
            Total Amount : {{$booking->total_amount}}
        </p>
    
</td>
@endsection