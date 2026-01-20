<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.kodesolution.com/2025/techix-html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 10 Oct 2025 09:37:37 GMT -->
<head>
<meta charset="utf-8" />
<title>Techix - Techonology Html Template</title>
<!-- Stylesheets -->
<link href="{{ url('assets/site/css/bootstrap.min.css')}}" rel="stylesheet" />
<link href="{{ url('assets/site/css/style.css')}}" rel="stylesheet" />
<link href="{{ url('assets/site/css/responsive.css')}}" rel="stylesheet" />

<link rel="shortcut icon" href="{{ url('assets/site/images/favicon.svg')}}" type="image/x-icon" />
<link rel="icon" href="{{ url('assets/site/images/favicon.svg')}}" type="image/x-icon" />

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body>
  <div class="page-wrapper">

    <!--Custom Cursor Wrapper -->
    <div id="custom-cursor-wrapper" class="tp-cursor">
      <div id="cursor-outer">
        <div id="cursorDot"></div>
      </div>
    </div>

    <!-- Preloader Start -->
      @include('layout.site.components.preloader')
    <!-- Preloader End -->

    <!-- Scroll To Top -->
    @include('layout.site.components.scrolltotop')
    <!-- End Scroll To Top -->

    <!-- Main Header-->
    @include('layout.site.components.header')
    <!--End Main Header -->

    <div id="smooth-wrapper">
      <div id="smooth-content">

        <!-- Hero Section Start -->
        @include('site.home.sections.hero')
        <!-- Hero Section End -->

        <!-- / About Section Start  /-->
        @include('site.home.sections.about')
        <!-- / About Section End  /-->

        <!-- / Service Section Start  /-->
        @include('site.home.sections.service')
        <!-- / Service Section End  /-->

        <!-- / Case Section Start  /-->
        @include('site.home.sections.case')
        <!-- / Case Section End  /-->

        <!-- / Funfact Section Start  /-->
        @include('site.home.sections.funfact')
        <!-- / Funfact Section End  /-->

        <!-- Marquee Section Start -->
        @include('site.home.sections.marquee')
        <!-- Marquee Section End -->

        <!-- Team Section Start -->
        @include('site.home.sections.team')
        <!-- Team Section End -->

        <!-- Award Section Start -->
        @include('site.home.sections.award')
        <!-- Award Section End -->

        <!-- Testimonial Section Start -->
        @include('site.home.sections.testimonial')
        <!-- Testimonial Section End -->

        <!-- pricing Section Start -->
        @include('site.home.sections.pricing')
        <!-- pricing Section End -->

        <!-- Contact Section Start -->
        @include('site.home.sections.contact')
        <!-- End Contact Section -->

        <!-- Brands Section Start -->
        @include('site.home.sections.brands')
        <!-- End Brands Section -->

        <!-- News Section Start -->
        @include('site.home.sections.news')
        <!-- End News Section -->

        <!-- Footer Section Start -->
       @include('layout.site.components.footer')
         <!-- End Footer Section -->

      </div>
    </div>
  </div>
  <!-- End Page Wrapper -->
  <script data-cfasync="false" src="{{ url('assets/site/js/email-decode.min.js')}}"></script><script src="{{ url('assets/site/js/jquery.js')}}"></script>
  <script src="{{ url('assets/site/js/popper.min.js')}}"></script>
  <script src="{{ url('assets/site/js/bootstrap.min.js')}}"></script>
  <script src="{{ url('assets/site/js/jquery.fancybox.js')}}"></script>
  <script src="{{ url('assets/site/js/jquery-ui.js')}}"></script>
  <script src="{{ url('assets/site/js/gsap.js')}}"></script>
  <script src="{{ url('assets/site/js/gsap-scroll-to-plugin.js')}}"></script>
  <script src="{{ url('assets/site/js/gsap-scroll-smoother.js')}}"></script>
  <script src="{{ url('assets/site/js/gsap-scroll-trigger.js')}}"></script>
  <script src="{{ url('assets/site/js/gsap-split-text.js')}}"></script>
  <script src="{{ url('assets/site/js/split-type.min.js')}}"></script>
  <script src="{{ url('assets/site/js/parallaxie.js')}}"></script>
  <script src="{{ url('assets/site/js/jquery.magnific-popup.min.js')}}"></script>
  <script src="{{ url('assets/site/js/wow.js')}}"></script>
  <script src="{{ url('assets/site/js/bxslider.js')}}"></script>
  <script src="{{ url('assets/site/js/nice-select.min.js')}}"></script>
  <script src="{{ url('assets/site/js/knob.js')}}"></script>
  <script src="{{ url('assets/site/js/appear.js')}}"></script>
  <script src="{{ url('assets/site/js/swiper.min.js')}}"></script>
  <script src="{{ url('assets/site/js/mixitup.js')}}"></script>
  <script src="{{ url('assets/site/js/script.js')}}"></script>

    
  <!-- form submit -->
  <script src="{{ url('assets/site/js/jquery.validate.min.js')}}"></script>
  <script src="{{ url('assets/site/js/jquery.form.min.js')}}"></script>
  <script src="{{ url('assets/site/js/contact-form-script.js')}}"></script>
</body>


<!-- Mirrored from html.kodesolution.com/2025/techix-html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 10 Oct 2025 09:38:23 GMT -->
</html>