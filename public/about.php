<?php
    $title='About';
    include __DIR__.'/../includes/header.inc.php';
?>
      <!-- Start of main content-->
      <main id="about_main">
        <blockquote>
          <p>
            &#8220; Welcome to Everest Resort!!! We will provide you the best environement to enjoy and appreciate the beauty of nature.&#8221;
          </p>
          <img src="images/person.png" alt="Business Owner Image" height="224" width="224">
          <span>John Wick, Owner</span>
        </blockquote>
       
        <!-- <h1>Who We Are</h1> -->
        <h1><?=$title?> Us</h1>
        <p id="about_who_we_are">
          The Everest Resort is a popular destination for visitors from near and afar. The Resort has been providing a relaxing and rejuvenating holiday experience for generations of families. The resort offers stunning views of the mighty Himalayas on the front and the green forests on the back. 
          The Resort also features a variety of activities for guests to enjoy. There are trails for hiking, biking, and horseback riding, as well as fishing, boating and swimming at the lake. The Resort's championship golf course is a favorite among guests. There is also a spa, where guests can relax and enjoy a massage or facial. The Resort also provides a variety of special events and activities all year long, including art classes, cooking classes, and wine tastings.
        </p>
        <h1>Our Branches</h1>
        <div id="about_table_container">
        
        <table id="branches">
          <caption>Our Branches Around the World</caption>
          <tr> 
            <th>#</th>
            <th>Location</th>
            <th>Contact</th>
          </tr> 
          
          <tr> 
            <td>1</td>
            <td>Ontario, Canada</td>
            <td>+222 123 4335 <br>ontario@everestresort.ca</td>
            
          </tr>
          <tr> 
            <td>2</td>
            <td>Manitoba, Canada</td>
            <td>+232 433 0001 <br>manitoba@everestresort.ca</td>
          </tr> 
          <tr> 
            <td>3</td>
            <td>USA</td>
            <td>+532 222 1289 <br>usa@everestresort.ca</td>
          </tr>
          <tr> 
            <td>4</td>
            <td>Nepal</td>
            <td>+977 222 1289 <br>nepal@everestresort.ca</td>
          </tr> 
        </table>
        </div>
       </main>
      <!-- Start of main content-->
<?php include __DIR__.'/../includes/footer.inc.php'?>
      