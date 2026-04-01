<!-- footer -->
<div class="footer-area">
    <div class="container">
       <div class="row">
          <div class="col-lg-6 col-sm-6">
             <div class="single-footer-widget">
                <div class="footerlogo">
                   <a href="index.html">
                      <img src="{{$siteSetting->logo_path }}" alt="image">
                   </a>
                </div>
                <h3><span>About</span> us</h3>
                <p>{{$siteSetting->about_text }}</p>

                <div class="flo">
                   <label>Follow us at :</label>
                   <a href="{{$social_links[0]->link }}" target="_blank"><i class="la la-facebook"></i></a>
                   <a href="{{$social_links[1]->link }}" target="_blank"><i class="la la-twitter"></i></a>
                   <a href="{{$social_links[2]->link }}" target="_blank"><i class="la la-instagram"></i></a>
                </div>

             </div>
          </div>

          <div class="col-lg-1 col-sm-1"></div>

          <livewire:frontend.contact-us-form/> 




       </div>
    </div>
 </div>
 <div class="copyright-area">
    <div class="container">

       <div class="row">
          <div class="col-lg-6 col-sm-6">
             <p>© Copyright {{date('Y')}} <span>{{ config('app.name', 'quickcabtaxiservice') }}</span> | All Right's Reserved</p>
          </div>

          <div class="col-lg-6 col-sm-6">
             <p class="righttext">
                Powered by :
                <a href="https://acuitysoftwareservices.com/" target="_blank">
                   Acuity Software
                </a>
             </p>
          </div>
       </div>



    </div>
 </div>
 <!-- footer -->