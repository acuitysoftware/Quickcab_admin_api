<!-- navbar -->
<div class="navbar-area">
    <div class="main-responsive-nav">
       <div class="container">
          <div class="main-responsive-menu">
             <div class="logo">
                <a href="{{route('home')}}">
                <img src="{{$siteSetting->logo_path }}" alt="image">
                </a>
             </div>
          </div>
       </div>
    </div>
    <div class="main-navbar">
       <div class="container">     
     
          <nav class="navbar navbar-expand-md navbar-light">

           <div class="socialtop">
               <a href="{{$social_links[0]->link }}" target="_blank"><i class="la la-facebook"></i></a>
               <a href="{{$social_links[1]->link }}" target="_blank"><i class="la la-twitter"></i></a>
               <a href="{{$social_links[2]->link }}" target="_blank"><i class="la la-instagram"></i></a>
           </div> 
             <a class="navbar-brand" href="{{route('home')}}">
             <img src="{{$siteSetting->logo_path }}" alt="image">
             </a>
             <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent"> 
                <ul class="navbar-nav">
                   <li class="nav-item"><a href="{{route('home')}}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a></li>
                   <li class="nav-item"><a href="{{route('term.conditions')}}" class="nav-link {{ Request::is('term-and-conditions') ? 'active' : '' }}">Term and Conditions</a></li>
                   <li class="nav-item"><a href="{{route('privacy.policy')}}" class="nav-link {{ Request::is('privacy-policy') ? 'active' : '' }}">Privacy Policy</a></li>
                   {{-- <li class="nav-item"><a href="aboutus.html" class="nav-link">About us</a></li>
                   <li class="nav-item"><a href="testimonials.html" class="nav-link">Testimonials</a></li> --}}
                   <li class="nav-item"><a href="{{route('contact.us')}}" class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}">Contact</a></li>
                   <li class="nav-item"><a href="{{route('delete.account')}}" class="nav-link {{ Request::is('delete-account') ? 'active' : '' }}">Delete Account</a></li>
                </ul>                     
             </div>
          </nav>
       </div>
    </div>
 </div>
<!-- navbar -->