<?php
    $title="Contact Us";
    include __DIR__.'/../includes/header.inc.php';
?>

    <!-- Start of main content-->
    <main id="contact_main">
      <h1><?=$title?></h1>
      <form action="http://www.scott-media.com/test/form_display.php" method="post" id="contact_form">
        <!-- Start of Personal Information form-->
        <fieldset id="fieldset1">
          <legend>Personal Information</legend>

          <div class="form_group">
            <label for="first_name">First name:</label>
            <input type="text" id="first_name" name="first_name" maxlength="50" placeholder="Enter your first name"
              required>
          </div>

          <div class="form_group">
            <label for="last_name">Last name:</label>
            <input type="text" id="last_name" name="last_name" maxlength="50" placeholder="Enter your last name"
              required>
          </div>
          <div class="form_group">
            <label for="gender_male">Gender:</label>
            <div class="form_group_child">
              <div class="gender_each">
                <input type="radio" id="gender_male" name="gender" value="male">
                <label for="gender_male">Male</label>
              </div>
              <div class="gender_each">
                <input type="radio" id="gender_female" name="gender" value="female">
                <label for="gender_female">Female</label>
              </div>
              <div class="gender_each">
                <input type="radio" id="gender_other" name="gender" value="other">
                <label for="gender_other">Other</label>
              </div>
            </div>
          </div>

          <div class="form_group">
            <label for="birthdate">Birth Date:</label>
            <input type="text" id="birthdate" name="birthdate" placeholder="DD-MM-YYYY">
          </div>

          <div class="form_group">
            <label for="city">City:</label>
            <input type="text" id="city" maxlength="50" placeholder="Enter your city" required>
          </div>

          <div class="form_group">
            <label for="country">Country:</label>
            <select id="country" name="country">
              <option value="">Choose a country</option>
              <optgroup label="Asia">
                <option value="nepal">Nepal</option>
                <option value="india">India</option>
              </optgroup>

              <optgroup label="North America">
                <option value="canada">Canada</option>
                <option value="us">US</option>
              </optgroup>
            </select>
          </div>


        </fieldset>
        <!-- End of Personal Information form-->

        <!-- Start of Contact Information form-->
        <fieldset>
          <legend>Contact Information</legend>

          <div class="form_group">
            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" maxlength="50" placeholder="Enter your phone number" required>
          </div>


          <div class="form_group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
          </div>
        </fieldset>
        <!-- End of Contact Information form-->

        <!-- Start of Questions form-->
        <fieldset>
          <legend>Your Questions</legend>

          <div class="form_group">
            <label for="question1">Question 1 (optional):</label>
            <textarea name="question1" id="question1" rows="10" placeholder="Ask any question"></textarea>
          </div>

          <div class="form_group">
            <label for="question2">Question 2 (optional):</label>
            <textarea name="question2" id="question2" rows="10" placeholder="Ask any question"></textarea>
          </div>
        </fieldset>
        <!-- End of Comment form-->

        <div class="contact_terms_subscribe_submit">
          <label class="longlabel" for="agreement">
            <input type="checkbox" id="agreement" name="agreement" value="agreed" required>
            Agree to the Terms and Conditions.
          </label>
        </div>

        <div class="contact_terms_subscribe_submit">
          <label class="longlabel" for="subscribe_newsletter">
            <input type="checkbox" id="subscribe_newsletter" name="subscribe_newsletter" value="subscribed">
            Subscribe to Our Newsletters.

          </label>
        </div>

        <div class="contact_terms_subscribe_submit">
          <input type="submit" value="Send Form" class="btn btn_submit">
          <input type="reset" value="Clear Form" class="btn btn_clear">
        </div>

      </form>
    </main>
    <!-- Start of main content-->

<?php include __DIR__.'/../includes/footer.inc.php'?>
    