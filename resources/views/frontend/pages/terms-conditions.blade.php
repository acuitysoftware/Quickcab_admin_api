@extends('frontend.layouts.app')
@section('css')
@endsection

@section('content')
<div class="newbanner2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
            <h3>{{$cms->page_name}}</h3>
            </div>
        </div>
    </div>
</div>
<section class="grayBG" style="padding: 50px 0;">
    <div class="container">
        <div class="col-lg-12 col-sm-12">
            {!!$cms->description_2!!}
            {!!$cms->description!!}
        </div>
    </div>
</section>
@endsection

@section('script')
    <script type="text/javascript"></script>
@endsection
