<footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <!-- Insert website logo -->
          <img src="images/logo.png" alt="Website Logo">
          <!-- Display visitor count -->
          <p>Kibou International College</p>
          <!-- Display time zone --><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d126624.13129844434!2d80.324096!3d7.353433999999999!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae33d6bc03594fd%3A0x8b36117b636c0ecd!2sKibou%20International%20College%20%26%20Vocational%20Training%20Institute!5e0!3m2!1sen!2slk!4v1740404274219!5m2!1sen!2slk" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
         
        </div>
        <div class="col-md-4">
          <p>Time Zone: <?php
                        date_default_timezone_set('Asia/Kolkata');
                        $current_time = date('D M d Y H:i:s \G\M\TO (T)');
                        echo "<p>$current_time</p>";
                        ?></p>
        </div>
        <div class="col-md-4">
          <div class="footer-links">
           
          <p>follow us on</p>
          </div>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f facebook"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter twitter"></i></a>
            <a href="#"><i class="fab fa-instagram instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in linked-in"></i></a>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-md-12">
          <p>&copy; <?php echo date('Y'); ?> By <a href="https://www.facebook.com/APKA78" target="_blank">Proxia Technologies</a>. All rights reserved.</p>
        </div>
      </div>
    </div>
  </footer>



  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="./shared/app.js"></script>
</body>

</html>
