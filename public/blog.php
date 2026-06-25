<?php
    $title="Blogs";
    include __DIR__.'/../includes/header.inc.php';
?>
      <!-- Start of main content-->
      <main id="blog_main">
        <h1>Our <?=$title?></h1>
        <div id="blog_cards">
          <div id="blog_card_1" class="card">
            <a href="#" title="Read the blog">
              <picture>
                <source media="(max-width:767px)" srcset="images/blog_welcome_mobile.jpg" height="345" width="767">
                  <img src="images/blog_welcome.jpg" alt="Resort Image" class="img_responsive" width="470" height="222">
              </picture>
              <article>
                <h2>Welcome to the Everest Resort</h2>
                <div class="blog_author_date">
                  <span>John Wick</span>
                  <span>Dec 9, 2022</span>
                </div>
                <p>Welcome to our resort! We hope you have a wonderful stay with us and enjoy all the amenities we have to offer. Our staff is dedicated to making your stay as enjoyable and comfortable as possible, so please don't hesitate to let us know if there is anything we can do to help. Enjoy your stay!</p>
              </article>
            </a>
          </div>
          <div id="blog_card_2" class="card">
            <a href="#" title="Read the blog">
              <picture>
                <source media="(max-width:767px)" srcset="images/blog_golf_mobile.jpg" height="345" width="767">
                  <img src="images/blog_golf.jpg" alt="Golf Ball" height="222" width="470" class="img_responsive">
              </picture>
              <article>
                <h2>Golf Tournament is Coming!!!!!!!!</h2>
                <div class="blog_author_date">
                  <span>Keanu Reeves</span>
                  <span>Dec 19, 2022</span>
                </div>
                <p>Our annual golf tournmanent is happening at the end of December. Please email us if you want to join the tournament. Open this link for more details.</p>
              </article>
            </a>
          </div>
          <div id="blog_card_3" class="card">
            <a href="#" title="Read the blog">
              <picture>
                <source media="(max-width:767px)" srcset="images/blog_marriage_mobile.jpg" height="345" width="767">
                  <img src="images/blog_marriage.jpg" alt="Marriage Venue Image" height="400" width="465" class="img_responsive" height="222" width="470">
              </picture>
              <article>
                <h2>Having Hard Time Choosing Wedding Venue?</h2>
                <div class="blog_author_date">
                  <span>Dwight Schrute</span>
                  <span>Dec 20, 2022</span>
                </div>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dicta optio officiis porro eaque, unde blanditiis. Illum, inventore corporis! Esse corrupti voluptatum tenetur ex, quasi aperiam cumque blanditiis earum veniam. Voluptatem.......</p>
              </article>
            </a>
          </div>
        
          
        </div>
      </main>
      <!-- Start of main content-->
<?php include __DIR__.'/../includes/footer.inc.php'?>
      