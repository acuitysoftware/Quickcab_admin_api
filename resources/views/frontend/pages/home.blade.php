@extends('frontend.layouts.app')
@section('css')
@endsection

@section('content')
     <!-- Top banner -->
     @include('frontend.layouts.banner')
     <!-- Top banner -->



    <!-- homecontact -->
    <div class="homecontact">
        <div class="sectiontitle"><span>CONTACT</span> US</div>

        <div class="contactin">
            <div class="hcontactbox">
                <div class="hcontacticon"><i class="la la-phone-volume"></i></div>
                <p>Call at our tollfree numbers {{$siteSetting->phone }} , {{$siteSetting->phone_2 }}</p>
            </div>
            <div class="hcontactbox">
                <div class="hcontacticon"><i class="la la-envelope"></i></div>
                <p>{{$siteSetting->email }}</p>
            </div>
            <div class="hcontactbox">
                <div class="hcontacticon"><i class="la la-globe"></i></div>
                <p>www.quickcabtaxiservice.com</p>
            </div>
        </div>
    </div>
    <!-- homecontact -->

    <!-- location -->
    <div class="location">
        <div class="sectiontitle_small"><span>our</span> Locations</div>
        <iframe frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11386.029310475207!2d26.100772454509343!3d44.48426571765341!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40b2027ddad10337%3A0xc9ac8c7529a47d43!2sNeortic+Motors!5e0!3m2!1sen!2sro!4v1470314974120"></iframe>

    </div>
    <!-- location -->
@endsection

@section('script')
    <script type="text/javascript"></script>
@endsection
