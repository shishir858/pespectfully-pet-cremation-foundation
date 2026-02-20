<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="./assets/images/it_logo-removebg-preview.png" type="image/x-icon">
    <title>Respectfully Pet Cremation Foundation | Our Services</title>

    <link href="//fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
  </head>
  <body>
<!--header-->
<?php include 'header.php'; ?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function() {
  const params = new URLSearchParams(window.location.search);
  if(params.has('status')) {
    const status = params.get('status');
    let swalOptions = {};
    if(status === 'success') {
      swalOptions = {
        icon: 'success',
        title: 'Thank you!',
        text: 'We have received your donation details.',
        confirmButtonColor: '#ff5200',
      };
    } else if(status === 'error') {
      swalOptions = {
        icon: 'error',
        title: 'Oops!',
        text: 'There was an error sending your donation details. Please try again later.',
        confirmButtonColor: '#ff5200',
      };
    }
    if(Object.keys(swalOptions).length) {
      Swal.fire(swalOptions).then(function() {
        window.location.href = window.location.pathname;
      });
    }
  }
})();
</script>

<section class="donate-section" style="min-height:100vh; background:#f8fafc; padding:110px 0 48px 0;">
  <div class="container-fluid" style="max-width:1100px; margin:auto;">
    <div class="row justify-content-center align-items-center">
      <div class="col-12">
        <div class="card shadow-lg border-0 p-3 p-md-4" style="border-radius:22px;">
         <h4 class="text-center" style="font-weight:700; color:#2d3a4a; position:relative; letter-spacing:1px;">
                          Donate Now
                          <img src="assets/images/icon1.png" alt="Paw Icon" style="position:absolute; left:10px; top:-18px; width:44px; height:44px; opacity:0.92;">
                        </h4>
                          <p class="text-center mb-4" style="color:#4a5a6a; font-size:16px; font-weight:500;">Your small help can make a big difference for a pet in need.</p>
                          
        <div class="d-flex flex-column flex-md-row align-items-stretch gap-4">
            <div class="d-flex flex-column align-items-center justify-content-center mb-3 mb-md-0" style="flex:1;">
              <img src="assets/images/barcode.jpeg" alt="QR Code" style="max-width:260px; width:100%; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.13);" />
              <p class="mt-2 mb-0" style="font-size:15px; color:#555;">Scan QR code to pay</p>
              <img src="assets/images/health.png" alt="Heart Icon" style="margin-top:18px; width:38px; opacity:0.85;">
            </div>
            <div style="flex:1; min-width:0;">
              <div style="background:#fff; border-radius:16px; box-shadow:0 6px 32px rgba(0,0,0,0.13); padding:24px 12px 16px 12px; position:relative;">
                <img src="assets/images/donate.png" alt="Pet Love Icon" style="position:absolute; right:12px; top:-28px; width:38px; height:38px; opacity:0.88;">
                <form action="donate_process.php" method="post" enctype="multipart/form-data">
                  <div class="form-group mb-2">
                    <label for="donor_name" style="font-size:14px;">Name</label>
                    <input type="text" class="form-control w-100" id="donor_name" name="donor_name" required>
                  </div>
                  <div class="form-group mb-2">
                    <label for="donor_phone" style="font-size:14px;">Phone</label>
                    <input type="tel" class="form-control w-100" id="donor_phone" name="donor_phone" required>
                  </div>
                  <div class="form-group mb-2">
                    <label for="donation_amount" style="font-size:14px;">Amount</label>
                    <input type="number" class="form-control w-100" id="donation_amount" name="donation_amount" min="1" required>
                  </div>
                  <div class="form-group mb-2">
                    <label for="payment_screenshot" style="font-size:14px;">Payment Screenshot</label>
                    <div style="position:relative;">
                      <label for="payment_screenshot" style="display:flex;align-items:center;gap:10px;cursor:pointer;background:#f5f6fa;border:1.5px dashed #ff5200;border-radius:8px;padding:16px 14px;transition:box-shadow .2s;">
                        <img src="assets/images/eco.png" alt="Upload" style="width:32px;height:32px;opacity:0.8;">
                        <span id="screenshot-label-text" style="color:#888;font-size:15px;">Click or drag image here (JPG, PNG, JPEG)</span>
                        <input type="file" class="form-control-file" id="payment_screenshot" name="payment_screenshot" accept="image/*" required style="display:none;">
                      </label>
                    </div>
                  </div>
                  <div class="mb-3 text-center">
                    <p style="font-size:13px; color:#888; margin-top:4px;">Your donation helps pets</p>
                  </div>
                  <button type="submit" class="btn w-100" style="font-weight:600; font-size:16px; background:#ff5200; border:none; color:#fff;">Submit Donation</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- footer 14 -->
<div class="w3l-footer-main">
  <div class="w3l-sub-footer-content">
      <section class="_form-3">
          <div class="form-main">
              <div class="container">
               
              </div>
          </div>
      </section>
      <!-- Footers-14 -->
      <footer class="footer-14">
          <div id="footers14-block">
              <div class="container">
                  <div class="footers20-content">
                      <div class="d-grid grid-col-4 grids-content">
                          <div class="column">
                                                            <h4>Our Address</h4>
                                                                <p>Delhi, India</p>
                          </div>
                          <div class="column">
                              <h4>Helpline (24/7)</h4>
                              <p>Call us anytime</p>
                              <p><a href="tel:9811998877">9811998877</a></p>
                          </div>
                          <div class="column">
                              <h4>Mail Us</h4>
                              <p><a href="mailto:respectfullypetcremation@gmail.com">respectfullypetcremation@gmail.com</a></p>
                          </div>
                          <div class="column">
                              <h4>Follow Us On</h4>
                              <ul>
                                  <li><a href="#facebook"><span class="fa fa-facebook"
                                              aria-hidden="true"></span></a>
                                  </li>
                                  <li><a href="#linkedin"><span class="fa fa-linkedin"
                                              aria-hidden="true"></span></a>
                                  </li>
                                  <li><a href="#twitter"><span class="fa fa-twitter"
                                              aria-hidden="true"></span></a>
                                  </li>
                                  
                                
                              </ul>
                          </div>
                      </div>
                  </div>
                  <div class="footers14-bottom d-flex justify-content-center">
                      <div class="copyright">
                          <p>© 2026 Respectfully Pet Cremation Foundation. All rights reserved. Delhi, India.</p>
                      </div>
                      <!-- <div class="language-select d-flex">
                          <span class="fa fa-language" aria-hidden="true"></span>
                          <select>
                              <option>English</option>
                              <option>Estonina</option>
                              <option>Deutsch</option>
                              <option>Nederlan;ds</option>
                          </select>
                      </div> -->
                  </div>
              </div>
          </div>
          <!-- move top -->
          <button onclick="topFunction()" id="movetop" title="Go to top">
              &uarr;
          </button>
          <script>
              // When the user scrolls down 20px from the top of the document, show the button
              window.onscroll = function () {
                  scrollFunction()
              };

              function scrollFunction() {
                  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                      document.getElementById("movetop").style.display = "block";
                  } else {
                      document.getElementById("movetop").style.display = "none";
                  }
              }

              // When the user clicks on the button, scroll to the top of the document
              function topFunction() {
                  document.body.scrollTop = 0;
                  document.documentElement.scrollTop = 0;
              }
          </script>
          <!-- /move top -->

      </footer>
      <!-- Footers-14 -->
  </div>
</div>
<!-- //footer 14 -->


<script src="assets/js/jquery-3.3.1.min.js"></script> <!-- Common jquery plugin -->

<script src="assets/js/theme-change.js"></script><!-- theme switch js (light and dark)-->
<script src="assets/js/owl.carousel.js"></script>

<!-- script for banner slider-->
<script>
  $(document).ready(function () {
    $('.owl-one').owlCarousel({
      loop: true,
      dots: false,
      margin: 0,
      nav: true,
      responsiveClass: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplaySpeed: 1000,
      autoplayHoverPause: false,
      responsive: {
        0: {
          items: 1
        },
        480: {
          items: 1
        },
        667: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    })
  })
</script>
<!-- //script -->

<!-- script for tesimonials carousel slider -->
<script>
  $(document).ready(function () {
    $("#owl-demo1").owlCarousel({
      loop: true,
      margin: 20,
      nav: false,
      responsiveClass: true,
      responsive: {
        0: {
          items: 1
        },
        736: {
          items: 1
        },
        1000: {
          items: 2,
          loop: false
        }
      }
    })
  })
</script>
<!-- //script for tesimonials carousel slider -->

<script src="assets/js/counter.js"></script>

<!--/MENU-JS-->
<script>
  $(window).on("scroll", function () {
    var scroll = $(window).scrollTop();

    if (scroll >= 80) {
      $("#site-header").addClass("nav-fixed");
    } else {
      $("#site-header").removeClass("nav-fixed");
    }
  });

  //Main navigation Active Class Add Remove
  $(".navbar-toggler").on("click", function () {
    $("header").toggleClass("active");
  });
  $(document).on("ready", function () {
    if ($(window).width() > 991) {
      $("header").removeClass("active");
    }
    $(window).on("resize", function () {
      if ($(window).width() > 991) {
        $("header").removeClass("active");
      }
    });
  });
</script>
<!--//MENU-JS-->

<!-- disable body scroll which navbar is in active -->
<script>
  $(function () {
    $('.navbar-toggler').click(function () {
      $('body').toggleClass('noscroll');
    })
  });
</script>
<!-- //disable body scroll which navbar is in active -->

<!--bootstrap-->
<script src="assets/js/bootstrap.min.js"></script>
<!-- //bootstrap-->
</body>

</html>
