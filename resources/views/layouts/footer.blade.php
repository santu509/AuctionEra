
<link rel="stylesheet" href="{{ asset('asset/css/buyer/footer.css') }}">

<footer class="ae-footer">
  <div class="container pt-5 pb-4">
    <div class="row g-4">
      <!-- Brand & About -->
      <div class="col-lg-4 col-md-6">
        <div class="mb-3">
          <img src="{{ asset('asset/image/logo.png') }}" alt="AuctionEra" style="height: 44px; ">
        </div>
        <p class="pe-lg-4">
          AuctionEra is the premier destination for live and timed auctions. Connecting collectors, sellers, and connoisseurs with transparent, real-time bidding.
        </p>
        <div class="d-flex mt-3">
          <a href="#" class="ae-social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="ae-social-btn" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" class="ae-social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="ae-social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-3 col-6">
        <h6 class="ae-footer-heading">Auctions</h6>
        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
          <li><a href="#">Live Auctions</a></li>
          <li><a href="#">Upcoming Events</a></li>
          <li><a href="#">Past Results</a></li>
          <li><a href="#">Featured Lots</a></li>
          <li><a href="#">Category Index</a></li>
        </ul>
      </div>

      <!-- Support Links -->
      <div class="col-lg-2 col-md-3 col-6">
        <h6 class="ae-footer-heading">Support</h6>
        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
          <li><a href="#">Help Center / FAQ</a></li>
          <li><a href="#">Buyer Protection</a></li>
          <li><a href="#">Seller Guidelines</a></li>
          <li><a href="#">Escrow & Payment</a></li>
          <li><a href="#">Terms & Privacy</a></li>
        </ul>
      </div>

      <!-- Newsletter Subscription -->
      <div class="col-lg-4 col-md-12">
        <h6 class="ae-footer-heading">Never Miss a Drop</h6>
        <p class="small">Get instant email alerts when rare collections or high-interest auctions go live.</p>
        <form class="ae-newsletter d-flex mb-3">
          <input type="email" class="form-control shadow-none" placeholder="Enter your email" required>
          <button class="btn px-3" type="submit">Subscribe</button>
        </form>
        <div class="small">
          <i class="fa-solid fa-shield-check text-success me-1"></i> No spam. Unsubscribe at any time.
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Copyright Bar -->
  <div class="ae-footer-bottom">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <p class="mb-0 text-center text-md-start">
        &copy; <script>document.write(new Date().getFullYear())</script> <strong>AuctionEra</strong>. All rights reserved. Bidding • Selling • Succeeding.
      </p>
      <div class="d-flex gap-3 text-muted">
        <a href="#">Privacy Policy</a>
        <span>•</span>
        <a href="#">Terms of Service</a>
        <span>•</span>
        <a href="#">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

  <script src="{{ asset('asset/bootstrap-5/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>