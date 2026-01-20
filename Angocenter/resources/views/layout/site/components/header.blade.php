  <header class="main-header header-style-one header-1">
      <div class="auto-container">
        <!-- Header Lower -->
        <div class="header-lower">
          <!-- Main box -->
          <div class="main-box">
            <!--Nav Box-->
            <div class="nav-outer">
              <div class="logo-box">
                <div class="logo">
                  <a href="index.html"><img src="{{ url('assets/site/images/white-logo.png') }}" alt="" title="techix" /></a>
                </div>
              </div>
              <div class="outer-box">
                <nav class="nav main-menu">
                  <ul class="navigation">
                    <li class="current dropdown">
                      <a href="index.html">Home</a>
                      <ul>
                        <li><a href="index.html">Home Layout 1</a></li>
                        <li><a href="index-marketing-automation.html">Home Layout 2</a></li>
                        <li><a href="index-sass-landing.html">Home Layout 3</a></li>
                        <li><a href="index-seo.html">Home Layout 4</a></li>
                        <li><a href="index-bussiness-consulting.html">Home Layout 5</a></li>
                        <li><a href="index-marketing-consulting.html">Home Layout 6</a></li>
                        <li><a href="index-it-solution.html">Home Layout 7</a></li>
                        <li><a href="index-financial-advisor.html">Home Layout 8</a></li>
                        <li class="dropdown"><a href="#">Single Styles</a>
                          <ul>
                            <li><a href="index-1-single.html">Single Style 1</a></li>
                            <li><a href="index-marketing-automation-single.html">Single Style 2</a></li>
                            <li><a href="index-sass-landing-single.html">Single Style 3</a></li>
                            <li><a href="index-seo-single.html">Single Style 4</a></li>
                            <li><a href="index-bussiness-consulting-single.html">Single Style 5</a></li>
                            <li><a href="index-marketing-consulting-single.html">Single Style 6</a></li>
                            <li><a href="index-it-solution-single.html">Single Style 7</a></li>
                            <li><a href="index-financial-advisor-single.html">Single Style 8</a></li>
                          </ul>
                        </li>
                        <li><a href="index-1-rtl.html">RTL Style</a></li>
                      </ul>
                    </li>
                    <li class="dropdown">
                      <a href="#">Pages</a>
                      <ul>
                        <li><a href="page-about.html">About</a></li>
                        <li><a href="page-contact.html">Contact</a></li>
                        <li class="dropdown">
                          <a href="#">Team</a>
                          <ul>
                            <li><a href="page-team.html">Our Team</a></li>
                            <li><a href="page-team-details.html">Team Details</a></li>
                          </ul>
                        </li>
                        <li class="dropdown"><a href="#">Shop</a>
                          <ul>
                            <li><a href="shop-products.html">Products</a></li>
                            <li><a href="shop-products-sidebar.html">Products with Sidebar</a></li>
                            <li><a href="shop-product-details.html">Product Details</a></li>
                            <li><a href="shop-cart.html">Cart</a></li>
                            <li><a href="shop-checkout.html">Checkout</a></li>
                          </ul>
                        </li>
                        <li><a href="page-testimonial.html">Testimonial</a></li>
                        <li><a href="page-pricing.html">Pricing</a></li>
                        <li><a href="page-faq.html">FAQ</a></li>
                        <li><a href="page-404.html">Page 404</a></li>
                      </ul>
                    </li>
                    <li class="dropdown">
                      <a href="#">Projects</a>
                      <ul>
                        <li><a href="page-projects.html">Our Projects</a></li>
                        <li><a href="page-project-details.html">Project Details</a></li>
                      </ul>
                    </li>
                    <li class="dropdown">
                      <a href="#">Services</a>
                      <ul>
                        <li><a href="page-services.html">Our Services</a></li>
                        <li><a href="page-service-details.html">Service Details</a></li>
                      </ul>
                    </li>
                    <li class="dropdown">
                      <a href="#">News</a>
                      <ul>
                        <li><a href="news-grid.html">News Grid</a></li>
                        <li><a href="news-details.html">News Details</a></li>
                      </ul>
                    </li>
                  </ul>
                </nav>
                <!-- Main Menu End-->
              </div>
              <div class="nav-right">
                <button class="ui-btn search-btn">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="page-contact.html" class="header-btn">Let's Talk</a>
                <!-- Mobile Nav toggler -->
                <div class="mobile-nav-toggler d-flex d-xl-none style-2">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Header Lower -->

      <!-- Mobile Menu  -->
      <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
       @include('layout.site.components.nav')
      </div>
      <!-- End Mobile Menu -->

      <!-- Header Search -->
      <div class="search-popup">
        <span class="search-back-drop"></span>
        <button class="close-search"><span class="fa fa-times"></span></button>

        <div class="search-inner">
          <form method="post" action="https://html.kodesolution.com/2025/techix-html/index.html">
            <div class="form-group">
              <input type="search" name="search-field" value="" placeholder="Search..." required="" />
              <button type="submit"><i class="fa fa-search"></i></button>
            </div>
          </form>
        </div>
      </div>
      <!-- End Header Search -->

      <!-- Sticky Header  -->
      <div class="sticky-header">
        <div class="auto-container">
          <div class="inner-container">
            <!--Logo-->
            <div class="logo">
              <a href="index.html"><img src="{{ url('assets/site/images/white-logo.png') }}" alt="img" /></a>
            </div>
            <!--Right Col-->
            <div class="nav-outer">
              <!-- Main Menu -->
              <nav class="main-menu">
                <div class="navbar-collapse show collapse clearfix">
                  <ul class="navigation clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                  </ul>
                </div>
              </nav>
              <!-- Main Menu End-->

            </div>
            <div class="nav-right d-flex">
              <!-- Mobile Nav toggler -->
              <div class="mobile-nav-toggler style-2">
                <span></span>
                <span></span>
                <span></span>
              </div>
              <a href="page-contact.html" class="header-btn">Let's Talk</a>
            </div>
          </div>
        </div>
      </div>
      <!-- End Sticky Menu -->
    </header>