@extends('frontend.layouts.app')
@section('css')
@endsection

@section('content')
     <!-- Top banner -->
     @include('frontend.layouts.banner')
     <!-- Top banner -->


    <!-- newarea -->
    <section class="newarea">
        <div class="container">
           



            <div class="row">
                <div class="col-lg-3 col-sm-3"></div>
                <livewire:frontend.delete-account-form/> 
                <div class="col-lg-3 col-sm-3"></div>
            </div>
        </div>
    </section>
    <!-- newarea -->



@endsection

@section('script')
    <script type="text/javascript"></script>
@endsection
