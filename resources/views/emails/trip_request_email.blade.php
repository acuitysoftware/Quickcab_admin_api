@extends('emails.layouts')
@section('content')
<td style="padding:0 35px;">
    <h1
        style="color:#1e1e2d; font-weight:500; margin:0;font-size:32px;font-family:'Rubik',sans-serif;">
        Trip Start OTP</h1>
    <span
        style="display:inline-block; vertical-align:middle; margin:29px 0 26px; border-bottom:1px solid #cecece; width:100px;"></span>
    <p style="color:#455056; font-size:15px;line-height:24px; margin:0;">
        Your trip start OTP is: {{$data['otp']}}. Please do not share this OTP any one.
    </p>
    
</td>
@endsection