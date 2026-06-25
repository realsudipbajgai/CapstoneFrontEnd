<?php
    $title="Home";
    include __DIR__.'/../includes/header.inc.php';
?>
      <!-- Start of main content-->
      <main id="home_main">
       
        <!-- Start of Banner-->
        <div id="home_banner">
          <img src="images/banner.jpg" width="960" height="444" alt="Banner Image of Resort" class="img_responsive">
        </div>
        <!-- Start of Banner-->

        <!-- Content-->
        <div id="home_content">
          <!-- Booknow and sign up cta-->
          <div id="home_booknow_signup_cta">
            <a class="home_cta" title="Book Now" href="#">BOOK NOW OR CHECK AVAILABILITY</a>
            <a class="home_cta" title="Sign Up for email list" href="#">SIGN UP FOR OUR EMAIL LIST</a>
          </div>


          <!-- Start of Latest resort News-->
          <div id="home_latest_resort_news">
            <h1 class="headings">LATEST RESORT NEWS</h1>
            <p>
              Our new branch has just opened in Mexico featuring a beachfront resort, two golf courses and many more exciting outdoor activies. We are also 
              offering special discounts to visitors in an effort to boost tourism in the region. These discounts include reduced rate on accomodations and activies as well as the free meals and drinks.
            </p>
            <a class="home_cta" title="Read full article" href="#">Read More</a>
          </div>
          <!-- End of Latest resort News-->

          <!-- Start of About Us section-->
          <div id="home_about_us" class="home_section_box_shadow">
            <h1 class="headings text_center">ABOUT US</h1>
            <div id="home_about_us_content">
              <div>
                <picture>
                  <source media="(max-width:767px)" srcset="images/Home_About_US_Mobile.jpg">
                  <source media="print" srcset="images/banner.jpg">
                  <img src="images/home_about_us_desktop.jpg" width="470" height="210" alt="Resort Image" class="img_responsive">
                </picture>
              </div>
              <div class="text_center">
                <p>The Everest Resort is a popular destination for visitors from near and afar. The Resort has been providing a relaxing and rejuvenating holiday experience for generations of families. The resort offers stunning views of the mighty Himalayas on the front and the green forests on the back.</p>
                <a href="#" class="home_cta" title="Read More About Us">Read More</a>
              </div>
            </div>
          </div>
          <!-- End of About Us section-->

          <!-- Start of services-->
          <div id="home_services" class="home_section_box_shadow">
            <h1 class="headings text_center">WHAT WE OFFER</h1>
            <div id="home_services_content" class="font_nunito_sans">
              <div>
                <p>Dining</p>
                <picture>
                  <source media="(max-width:600px)" srcset="images/Services-Dining-Mobile.jpg">
                  <img src="images/Services-Dining-Desktop.jpg" width="310" height="150" alt="Dining Service Image" class="img_responsive">
                </picture>
              </div>
              <div>
                <p>Marriage</p>
                <picture>
                  <source media="(max-width:600px)" srcset="images/Services-Marriage-Mobile.jpg">
                  <img src="images/Services-Marriage-Desktop.jpg" width="310" height="150" alt="Marriage Service Image" class="img_responsive">
                </picture>
              </div>
              <div>
                <p>Spa</p>
                <picture>
                  <source media="(max-width:600px)" srcset="images/Services-Spa-Mobile.jpg">
                  <img src="images/Services-Spa-Desktop.jpg" width="310" height="150"  alt="Spa Service Image" class="img_responsive">
                </picture>
              </div>
            </div>
          </div>

          <!-- End of services-->
        </div>
      </main>
      <!-- Start of main content-->
<?php include __DIR__.'/../includes/footer.inc.php'?>