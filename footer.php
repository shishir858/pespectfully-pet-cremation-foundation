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

<style>
.fixed-contact-btns {
  position: fixed;
  right: 18px;
  bottom: 90px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.fixed-contact-btns a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 54px;
  height: 54px;
  border-radius: 50%;
  background: #25d366;
  color: #fff;
  font-size: 28px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.13);
  transition: box-shadow .2s, transform .2s;
  text-decoration: none;
}
.fixed-contact-btns a.call-btn {
  background: #ff5200;
  margin-top: 0;
}
.fixed-contact-btns a:hover {
  box-shadow: 0 8px 24px rgba(0,0,0,0.18);
  transform: scale(1.08);
}
.fixed-donate-heart {
  position: fixed;
  left: 18px;
  bottom: 90px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.heart-anim {
  width: 54px;
  height: 54px;
  border-radius: 50%;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 16px rgba(0,0,0,0.13);
  cursor: pointer;
  animation: heartbeat 1.2s infinite;
  border: 2.5px solid #ff5200;
}
.heart-anim svg {
  width: 32px;
  height: 32px;
  fill: #ff5200;
}
@keyframes heartbeat {
  0%, 100% { transform: scale(1); }
  10% { transform: scale(1.08); }
  20% { transform: scale(0.95); }
  30% { transform: scale(1.12); }
  50% { transform: scale(0.92); }
  70% { transform: scale(1.1); }
  80% { transform: scale(0.98); }
}
</style>
<div class="fixed-contact-btns">
  <a href="https://wa.me/919811998877" target="_blank" title="WhatsApp" style="background:#25d366;"><i class="fa fa-whatsapp"></i></a>
  <a href="tel:+919811998877" class="call-btn" title="Call Now"><i class="fa fa-phone"></i></a>
</div>
<div class="fixed-donate-heart">
  <a href="donate.php" title="Donate Now" class="heart-anim">
    <svg viewBox="0 0 32 32"><path d="M23.6,5.6c-2.1,0-4.1,1-5.6,2.6C16,8.6,15.9,8.6,15.9,8.6c-1.5-1.6-3.5-2.6-5.6-2.6C6.1,5.6,3,8.7,3,12.5c0,7.1,12.1,13.6,12.6,13.9c0.2,0.1,0.5,0.1,0.7,0C16.9,26.1,29,19.6,29,12.5C29,8.7,25.9,5.6,23.6,5.6z"/></svg>
  </a>
  <span class="donate-suggestion-text" style="margin-top:10px; margin-left:8px; color:#ff5200; font-weight:600; font-size:15px; background:#fff; border-radius:6px; padding:4px 14px; box-shadow:0 2px 8px rgba(0,0,0,0.08); display:inline-block;">Support a Pet, Donate!</span>
</div>
<style>
@media (max-width: 600px) {
  .donate-suggestion-text { display: none !important; }
}
</style>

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