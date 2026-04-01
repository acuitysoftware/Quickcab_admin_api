@extends('frontend.layouts.app')
@section('css')
@endsection

@section('content')
    <!-- Top banner -->
    @include('frontend.layouts.banner')
    <!-- Top banner -->




    <!-- section_area-->
    <section class="section_area">
        <div class="section_areaL">
            <img src="{{ url('public/frontend/images/tbanner3.png') }}" alt="image">
        </div>
        <div class="section_areaR">
            <h2>Taxi Service <span>App On the Market , Get it now</span></h2>
            <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin
                literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at
                Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem
                Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable
                source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes
                of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular
                during the Renaissance. </p>
            <b>Download Taxi Service App on Iphone & android market places</b>

            <div class="appstore">
                <a href="#"><img src="{{ url('public/frontend/images/gp.png') }}" alt="image"></a> <a
                    href="#"><img src="{{ url('public/frontend/images/as.png') }}" alt="image"></a>
            </div>
        </div>
    </section>
    <!-- section_area -->





    <!-- newarea -->
    <section class="newarea">
        <div class="container">
            <div class="section-title">
                <span>What We Offer</span>
                <h2>Welcome to Us</h2>
            </div>

            <div class="titletext">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of
                type and scrambled it to make a type specimen book. </div>



            <div class="row">
                <div class="col-lg-4 col-sm-4">
                    <div class="col-lg-12 col-sm-12">
                        <img src="{{ url('public/frontend/images/icon4.png') }}" alt="image">
                        <h5>Address Pickup</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>
                    </div>
                    <div class="col-lg-12 col-sm-12">
                        <img src="{{ url('public/frontend/images/icon5.png') }}" alt="image">
                        <h5>Airport Transfer</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-4">
                    <img src="{{ url('public/frontend/images/icon8.png') }}" alt="image">
                </div>

                <div class="col-lg-4 col-sm-4">
                    <div class="col-lg-12 col-sm-12">
                        <img src="{{ url('public/frontend/images/icon6.png') }}" alt="image">
                        <h5>Long Distance</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>

                    </div>
                    <div class="col-lg-12 col-sm-12">
                        <img src="{{ url('public/frontend/images/icon7.png') }}" alt="image">
                        <h5>Taxi Tours</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- newarea -->




    <!-- newarea -->
    <section class="newarea2">
        <div class="container">
            <div class="section-title">
                <span>Car Classes & Rates</span>
                <h2>Choose Your Car</h2>
            </div>


            <div class="row">
                <div class="col-lg-4 col-sm-4">
                    <div class="Ccar active">
                        <img src="{{ url('public/frontend/images/Ccar1.png') }}" alt="">
                        <h5>Address Pickup</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>
                        <span>$ 2.5/ min</span>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-4">
                    <div class="Ccar">
                        <img src="{{ url('public/frontend/images/Ccar2.png') }}" alt="">
                        <h5>Address Pickup</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>
                        <span>$ 6.5/ min</span>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-4">
                    <div class="Ccar">
                        <img src="{{ url('public/frontend/images/Ccar3.png') }}" alt="">
                        <h5>Address Pickup</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>
                        <span>$ 9.5/ min</span>
                    </div>
                </div>

                {{-- @if (count($cars) > 0)
                    @foreach ($cars as $key => $car)
                        <div class="col-lg-4 col-sm-4">
                            <div class="Ccar {{$key==0?'active':''}}">
                                <img src="{{ url('storage/app/public/' . $car->image) }}" alt="">
                                <h5>{{ $car->name }}</h5>
                                <p>{{ $car->description }} </p>
                                @if (count($car->prices) > 0)
                                    @foreach ($car->prices as $key => $price)
                                        <span>₹ {{ $price->price_per_km }}/KM</span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif --}}
            </div>
        </div>
    </section>
    <!-- newarea -->






    <section class="testimonial-area ">
        <div class="container">
            <div class="section-title">
                <span>Client Testimonials</span>
                <h2>What My Clients Say</h2>
            </div>


            <div class="testimonial-slider owl-carousel owl-theme">
               @if(count($testimonials)>0)
               @foreach($testimonials as $key=>$testimonial)
                <div class="single-feedback-item">
                    <div class="icon">
                        <img src="{{url('storage/app/public/'.$testimonial->image)}}" alt="image">
                    </div>
                    <div class="testimonial-desc">
                        <h3>{{$testimonial->name}}</h3>
                        <p>{!!$testimonial->description!!}</p>
                    </div>

                </div>


                @endforeach
               @endif

            </div>
        </div>
    </section>
@endsection

@section('script')
    <script type="text/javascript"></script>
@endsection
