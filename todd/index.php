<?php
include 'header.php';
?>

    <main>
<!------------------- HERO-BANNER ----------------->

        <section class="hero-banner" style="background-image: url(<?php echo getOptionImage('bannerImage'); ?>);">
            <div class="container">
              <div class="row">
                <div class="col-12 ">
                    <div class="hero-main-area-slid">
                        <div class="hero-main-area">
                            <div class="wel-hd">
                                <p><?php echo getOption('bannerHeading'); ?></p>
                            </div>
                            <div class="hero-title-area">
                                <div class="hero-title">
                                    <h2><?php echo getOption('bannerSubHeading'); ?></h2>
                                </div>
                            </div>
                            <div class="hero-para">
                                <p><?php echo getOption('bannerDescription'); ?></p>
                            </div>
                            <div class="hero-btn">
                                <a class="primary-btn" href="about-us.php">Read More</a>
                            </div>
                        </div>
                        <!-- <div class="hero-main-area">
                            <div class="wel-hd">
                                <p>Welcome to:</p>
                            </div>
                            <div class="hero-title-area">
                                <div class="hero-title">
                                    <h2>Telemate Health's <br> Virtual and Mobile <br> Healthcare Platform</h2>
                                </div>
                            </div>
                            <div class="hero-para">
                                <p>TeleMate Health is a HIPAA-compliant, virtual healthcare platform and business integration model that provides turnkey solutions across the healthcare continuum. TeleMate Health’s alternative care delivery model is pivotal in delivering proactive, quality patient care in a safe in-home setting. </p>
                            </div>
                            <div class="hero-btn">
                                <a class="primary-btn" href="#">Become a Client</a>
                            </div>
                        </div>
                        <div class="hero-main-area">
                            <div class="wel-hd">
                                <p>Welcome to:</p>
                            </div>
                            <div class="hero-title-area">
                                <div class="hero-title">
                                    <h2>Telemate Health's <br> Virtual and Mobile <br> Healthcare Platform</h2>
                                </div>
                            </div>
                            <div class="hero-para">
                                <p>TeleMate Health is a HIPAA-compliant, virtual healthcare platform and business integration model that provides turnkey solutions across the healthcare continuum. TeleMate Health’s alternative care delivery model is pivotal in delivering proactive, quality patient care in a safe in-home setting. </p>
                            </div>
                            <div class="hero-btn">
                                <a class="primary-btn" href="#">Become a Client</a>
                            </div>
                        </div> -->
                    </div>

                </div>
              </div>
            </div>
        </section>
                            <!-- <div class="hero-nmb">
                                <p>01</p>
                                <p>02</p>
                                <p>03</p>
                            </div> -->


<!------------------- WEB-IMPROVEMENT-------------------->

        <section class="web-improvment">
            <div class="container">
              <div class="row justify-content-center">
                <div class="col-12">
                    <div class="improve-title">
                        <h3><?php echo getOption('SectionTwoHeading'); ?></h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                       <img src="<?php echo getOptionImage('SecTwoBoxOneImage'); ?>" alt="">
                       <h2><span><?php echo getOption('SecTwoBoxOneHeading'); ?></span><br><?php echo getOption('SecTwoBoxOneDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxTwoImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxTwoHeading'); ?></span><br><?php echo getOption('SecTwoBoxTwoDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxThreeImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxThreeHeading'); ?></span><br><?php echo getOption('SecTwoBoxThreeDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxFourImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxFourHeading'); ?></span><br><?php echo getOption('SecTwoBoxFourDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxFiveImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxFiveHeading'); ?></span><br><?php echo getOption('SecTwoBoxFiveDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxSixImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxSixHeading'); ?></span><br><?php echo getOption('SecTwoBoxSixDescription'); ?></h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="improve-icon">
                        <img src="<?php echo getOptionImage('SecTwoBoxSevenImage'); ?>" alt="">
                        <h2><span><?php echo getOption('SecTwoBoxSevenHeading'); ?></span><br><?php echo getOption('SecTwoBoxSevenDescription'); ?></h2>
                    </div>
                </div>
              </div>
            </div>
        </section>

        <div class="web-improve-slider">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxOneImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxOneHeading'); ?></span><br><?php echo getOption('SecTwoBoxOneDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxTwoImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxTwoHeading'); ?></span><br><?php echo getOption('SecTwoBoxTwoDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxThreeImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxThreeHeading'); ?></span><br><?php echo getOption('SecTwoBoxThreeDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxFourImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxFourHeading'); ?></span><br><?php echo getOption('SecTwoBoxFourDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxFiveImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxFiveHeading'); ?></span><br><?php echo getOption('SecTwoBoxFiveDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxSixImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxSixHeading'); ?></span><br><?php echo getOption('SecTwoBoxSixDescription'); ?></h2>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="improve-icon">
                    <img src="<?php echo getOptionImage('SecTwoBoxSevenImage'); ?>" alt="">
                    <h2><span><?php echo getOption('SecTwoBoxSevenHeading'); ?></span><br><?php echo getOption('SecTwoBoxSevenDescription'); ?></h2>
                </div>
            </div>
        </div>

<!--------------- REMOTE-AREA -------------------->

        <section class="remote-area">
            <div class="container">
              <div class="row justify-content-center">
                <div class="col-12">
                    <div class="remote-title">
                        <h2><?php echo getOption('SectionThreeHeading'); ?></h2>
                    </div>
                </div>
                <div class="col-12">
                    <div class="remote-slider">
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="remote-img">
                                    <div><img class="img-fluid" src="<?php echo getOptionImage('SecThreeBoxOneImage'); ?>" alt=""></div>
                                    <div class="content-remote">
                                        <a href="solution.php">Learn More</a>
                                    </div>
                                </div>
                                <div class="remote-img-title">
                                    <h1><?php echo getOption('SecThreeBoxOneHeading'); ?></h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="remote-img">
                                    <div><img class="img-fluid" src="<?php echo getOptionImage('SecThreeBoxTwoImage'); ?>" alt=""></div>
                                    <div class="content-remote">
                                        <a href="solution.php">Learn More</a>
                                    </div>
                                </div>
                                <div class="remote-img-title">
                                    <h1><?php echo getOption('SecThreeBoxTwoHeading'); ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div>
        </section>

<!---------------------HELP-DESCRIPTION ---------------->
          <?php $review = getRow("reviews", ['status' => 1, 'homepage' => 1]); ?>
          <section class="help-description">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-12">
                        <div class="slider-btn-area">
                          <div class="case-study-slider">
                              <div class="slider-img-area">
                                  <div class="slider-detail-area">
                                      <div class="slider-title">
                                          <span>Testimonials</span>
                                          <h2><?php echo $review->title; ?></h2>
                                          <p><?php echo $review->review; ?></p>
                                      </div>
                                      <div class="slider-btn-explore">
                                            <a class="primary-btn" href="reviews.php">Read All</a>
                                      </div>
                                  </div>
                              </div>
                              <!-- <div class="slider-img-area">
                                  <div class="slider-detail-area">
                                      <div class="slider-title">
                                          <span>Testimonials</span>
                                          <h2>Philip W. Hunt MD<br></h2>
                                          <p>I wholeheartedly recommend their RPM services to any medical practice seeking to enhance patient outcomes and streamline clinical work flows.</p>
                                      </div>
                                      <div class="slider-btn-explore">
                                            <a class="primary-btn" href="dr-hunt-review.php">Read More</a>
                                      </div>
                                  </div>
                              </div>
                              <div class="slider-img-area">
                                  <div class="slider-detail-area">
                                      <div class="slider-title">
                                          <span>Testimonials</span>
                                          <h2>Pam</h2>
                                          <p>I had to sit down and reevaluate my life and my health issues. I made the decision to go forward and not backwards. I owe a lot of my staying on task to TeleMate Health.</p>
                                      </div>
                                      <div class="slider-btn-explore">
                                            <a class="primary-btn" href="reviews.php">Read More</a>
                                      </div>
                                  </div>
                              </div> -->
                          </div>
                          <div class="slider-btn">
                              <div class="">
                                  <button class="previous-btn"><i class="fa-solid fa-arrow-left"></i></button>
                                  <button class="next-btn"><i class="fa-solid fa-arrow-right"></i></button>
                              </div>
                          </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="help-title">
                            <h2><?php echo getOption('SectionFourHeading'); ?></h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="help-detail-area">
                            <div class="help-img">
                                <img class="img-fluid" src="<?php echo getOptionImage('SectionFourBoxOneImage'); ?>" alt="">
                            </div>
                            <div class="help-titls">
                                <h2><?php echo getOption('SecFourBoxOneHeading'); ?></h2>
                                <p><?php echo getOption('SecFourBoxOneDescription'); ?></p>
                                <div class="help-point">
                                    <div>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointOne'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointTwo'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointThree'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointFour'); ?></p>
                                    </div>
                                    <div>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointFive'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointSix'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointSeven'); ?></p>
                                        <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxOnePointEight'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="help-detail-area">
                            <div class="help-img">
                                <img class="img-fluid" src="<?php echo getOptionImage('SectionFourBoxTwoImage'); ?>" alt="">
                            </div>
                            <div class="help-titls">
                                <h2><?php echo getOption('SecFourBoxTwoHeading'); ?></h2>
                                <p><?php echo getOption('SecFourBoxTwoDescription'); ?></p>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxTwoPointOne'); ?></p>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxTwoPointTwo'); ?></p>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxTwoPointThree'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="help-detail-area">
                            <div class="help-img">
                                <img class="img-fluid" src="<?php echo getOptionImage('SectionFourBoxThreeImage'); ?>" alt="">
                            </div>
                            <div class="help-titls">
                                <h2><?php echo getOption('SecFourBoxThreeHeading'); ?></h2>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxThreePointOne'); ?></p>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxThreePointTwo'); ?></p>
                                <p><i class="fa-regular fa-circle"></i><?php echo getOption('SecFourBoxThreePointThree'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="help-detail-area border-none">
                            <div class="help-img">
                                <img class="img-fluid" src="assets/images/premium.jpeg" alt="">
                            </div>
                            <div class="help-titls">
                                <h2>Home Health</h2>
                                <p><i class="fa-regular fa-circle"></i>Significantly reduce patient readmissions and ED visits</p>
                                <p><i class="fa-regular fa-circle"></i>Improve outcomes and aid in improving your star rating</p>
                                <p><i class="fa-regular fa-circle"></i>Adding us at the SOC adds another layer of nursing support and clinical education reinforcement improving compliance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </section>

<!-----------------------------DESCRIBE WEB----------------------------->

          <!-- <section class="describe-web">
                  <div class="container">
                    <div class="row">
                      <div class="col-12">
                          <div class="describe-title">
                              <h3>"This platform is mind blowing. I can't believe we get <br> this level of customization on finger tips"</h3>
                              <p>William Robertson, Physician</p>
                          </div>
                      </div>
                    </div>
                  </div>
          </section> -->

<!-----------------------------FEATURED CONTENT----------------------------->

            <!-- <section class="featured-area">
                  <div class="container">
                    <div class="row">
                      <div class="col-12">
                          <div class="featured-title">
                            <h2>Featured Content</h2>
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
                          </div>
                      </div>
                      <div class="col-12">
                          <div class="feature-tab-btn">
                              <div class="feature-btns">
                                  <button class="glry-btn arrival-btn active" data-tab-target="#Videos">Videos</button>
                              </div>
                              <div class="feature-btns">
                                  <button class="glry-btn arrival-btn" data-tab-target="#News">News</button>
                              </div>
                              <div class="feature-btns">
                                  <button class="glry-btn arrival-btn" data-tab-target="#Resources">Resources</button>
                              </div>
                          </div>
                      </div>
                      <div class="col-12">
                          <div id="Videos" data-tab-content class=" feature-area active">
                                <div  class="prod-slider">
                                    <div class="feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class= "feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature-2.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class=" feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature-3.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                </div>
                          </div>
                          <div id="News" data-tab-content class=" feature-area ">
                                <div class="prod-slider">
                                    <div class="feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature-2.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class= "feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature-3.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class=" feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                </div>
                          </div>
                          <div id="Resources" data-tab-content class=" feature-area ">
                                <div class="prod-slider">
                                    <div class="feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class= "feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                    <div class=" feature-videos-area">
                                        <div class="feat-img">
                                            <img class="img-fluid" src="assets/images/feature.png" alt="">
                                            <div class="play-btn">
                                                <a href="#"><i class="fa-solid fa-play"></i></a>
                                            </div>
                                        </div>
                                        <div class="feat-detail">
                                            <p>Lorem Ipsum is simply a dummy text for printing industry</p>
                                        </div>
                                    </div>
                                </div>
                          </div>
                      </div>
                      <div class="col-12">
                          <div class="view-btn">
                              <a class="primary-btn" href="#">View All</a>
                          </div>
                      </div>
                    </div>
                  </div>
            </section> -->



            <!-- <form action="">
                <section class="contact-us-sec bg-black">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="contact-detail-area">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="contact-page-hd">
                                                <h2>Schedule a meeting to learn more about how TeleMate Health can help you</h2>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-12">
                                            <div class="c-email-area">
                                                <div class="c-em">
                                                    <p>Name</p>
                                                    <input type="text" placeholder="Name Here..">
                                                </div>
                                                <div class="c-em">
                                                    <p>Title</p>
                                                    <input type="text" placeholder="Title Here..">
                                                </div>
                                                <div class="c-em">
                                                    <p>Email</p>
                                                    <input type="email" placeholder="Email here..">
                                                </div>
                                                <div class="c-em">
                                                    <p>Phone</p>
                                                    <input type="number" placeholder="Number Here..">
                                                </div>

                                            </div>
                                            <div class="apoint-btn">
                                                <button class="primary-btn">SUBMIT</button>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12">
                                            <div class="our-newsletter-sec">
                                                <div class="news-title">
                                                    <h2>Our Newsletter</h2>
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.</p>
                                                </div>
                                                <div class="news-email-btn">
                                                    <input type="email" placeholder="Email">
                                                    <button>SUBMIT</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </form> -->
    </main>

<?php
include 'footer.php'
?>
            <script>
               $('[data-fancybox]').fancybox({
                // Options will go here
                buttons : [
                    'close'
                ],
                wheel : false,
                transitionEffect: "slide",
                // thumbs          : false,
                // hash            : false,
                loop            : false,
                // keyboard        : true,
                toolbar         : false,
                // animationEffect : false,
                arrows          : false,
                clickContent    : false
                });
            </script>
                <script>
                    $('.hero-main-area-slid').slick({
                    dots: false,
                    infinite: true,
                    speed: 1500,
                    slidesToShow: 1,
                    autoplay: true,
                    autoplaySpeed: 1500,
                    slidesToScroll: 1,
                    // responsive: [
                    //     {
                    //     breakpoint: 1024,
                    //     settings: {
                    //         slidesToShow: 3,
                    //         slidesToScroll: 3,
                    //         infinite: true,
                    //         dots: true
                    //     }
                    //     },
                    //     {
                    //     breakpoint: 600,
                    //     settings: {
                    //         slidesToShow: 2,
                    //         slidesToScroll: 2
                    //     }
                    //     },
                    //     {
                    //     breakpoint: 480,
                    //     settings: {
                    //         slidesToShow: 1,
                    //         slidesToScroll: 1
                    //     }
                    //     }
                    //     // You can unslick at a given breakpoint now by adding:
                    //     // settings: "unslick"
                    //     // instead of a settings object
                    // ]
                    });
                </script>
                <script>
                    $('.remote-slider').slick({
                    dots: true,
                    infinite: true,
                    speed: 1500,
                    slidesToShow: 3,
                    autoplay: true,
                    autoplaySpeed: 1500,
                    slidesToScroll: 3,
                    responsive: [
                        {
                        breakpoint: 770,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                        },
                        {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                        },
                        {
                        breakpoint: 481,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    });
                </script>

                <script>

                </script>