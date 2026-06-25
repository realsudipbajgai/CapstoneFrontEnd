<?php
    $title="Rooms";
    include __DIR__.'/../includes/header.inc.php';
?>
      <!-- Start of main content-->
      <main id="rooms_main">
       <h1>Search <?=$title?></h1>
        <form action="http://www.scott-media.com/test/form_display.php"
              method="post"
              id="contact_form">
          <div class="form-group">
            <input type="text"
                   id="rooms_destination"
                   name="rooms_destination"
                   maxlength="50"
                   placeholder="Search Destination"
                   required>
          </div>
          
          <!-- Initially, I was using input type date for this field
          and used content after for placeholder.
          It was not taking full width for iPhone Chrome when I 
          tested using Salsa Server, so I changed
          it back to text field-->
          <div class="form-group">
            <input type="text"
                   id="rooms_checkin"
                   name="rooms_checkin"
                    maxlength="11"
                   placeholder="Check In (DD-MM-YYYY)"
                   required>
          </div>
          <div class="form-group">
            <input type="text"
                   id="rooms_checkout"
                   name="rooms_checkout"
                   maxlength="11"
                   placeholder="Check out (DD-MM-YYYY)"
                   required>
          </div>
          <div class="form-group">
            <input type="number"
                   id="rooms_numberof_rooms"
                   name="rooms_numberof_rooms"
                   max="9"
                   min="1"
                   placeholder="Number of Rooms"
                   required>
          </div>
           <div class="form-group">
            <input type="submit" value="Search">
            <input type="reset" value="Clear">
          </div>
        </form>
      </main>
      <!-- Start of main content-->


<?php include __DIR__.'/../includes/footer.inc.php'?>