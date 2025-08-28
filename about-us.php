<?php
session_start();
include 'header.php';
?>

<main>
    <section class="become-client-bnner about-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            About Us
                        </h2>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- <section class="rewies-main-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="about-tab-img-area">
                        <div class="abt-tab-img">
                            <img src="assets/images/about-tab.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="abt-tab-detail-area">
                        <div class="abt-tb-detail">
                            <span>About Our Company</span>
                            <h1>All About TeleMate Health. What Is Our Goal</h1>
                        </div>
                        <div class="abt-tab-btns">
                            <button class="add-btn-abt active" data-tab-target="#Values">Values</button>
                            <button class="add-btn-abt " data-tab-target="#Mission">Mission</button>
                            <button class="add-btn-abt " data-tab-target="#Vision">Vision</button>
                        </div>
                        <div class="abt-descrip-area active" id="Values" data-tab-content >
                            <div class="abt-descrip">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English</p>
                            </div>
                        </div>
                        <div class="abt-descrip-area " id="Mission" data-tab-content >
                            <div class="abt-descrip">
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English</p>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                            </div>
                        </div>
                        <div class="abt-descrip-area " id="Vision" data-tab-content >
                            <div class="abt-descrip">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

<!----------------- COM-DETAIL ------------------>
         <!-- <section class="com-details">
          <div class="container">
            <div class="row align-items-center justify-content-center">
              <div class="col-lg-6 col-12">
                  <div class="company-details-area">
                      <div class="com-wel-p">
                          <p>Our Company</p>
                      </div>
                      <div class="com-title">
                      TeleMate Health is a Remote Patient Monitoring (RPM) and Chronic Care Management (CCM) company.
                      </div>
                      <div class="com-para">
                          <p>Our fundamental goal is to provide a clinical level of monitoring and intervention that is unique to healthcare and fills in the healthcare gaps. It is our desire to deliver an individualized, quality healthcare alternative to the community by minimizing barriers, improving safety, and decreasing hospitalizations.</p>
                      </div>
                      <div class="com-btn">
                          <a class="primary-btn" href="about-us.php">Read More</a>
                      </div>
                  </div>
              </div>
              <div class="col-lg-6 col-12">
                  <div class="com-vedio-area">
                      <div class="com-vedio">
                          <img class="img-fluid" src="assets/images/com-vedio.png" alt="">
                      </div>
                      <div class="on-vedio-btn">
                          <button><i class="fa-solid fa-play"></i></button>
                          <p>Watch Video</p>
                      </div>
                  </div>
              </div>
            </div>
          </div>
        </section> -->


<!----------------- TOOD AND TEAM ------------------>





        <!----------------- vission-mission ------------------>

                <section class="vission-sec">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">

                                <?php if ($_SESSION['success_message']): ?>
                                    <div class="alert alert-success" role="alert">
                                        <?php echo $_SESSION['success_message']; ?>
                                    </div>
                                <?php elseif ($_SESSION['error_message']): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?php echo $_SESSION['error_message']; ?>
                                    </div>
                                <?php endif;?>

                                <p class="inner-sec-para"><?php echo getOption('secOneHeading'); ?></p>
                            </div>
                            <div class="col-12">
                                <div class="todd-and-team">
                                    <img class="img-fluid" src="<?php echo getOptionImage('secOneImage'); ?>" alt="">
                                    <h1><?php echo getOption('secTwoHeading'); ?><br> “<?php echo getOption('secTwoSubHeading'); ?>”</h1>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="vission-area flex-c">
                                    <div class="vission-text-area">
                                        <h2>Vision</h2>
                                        <p><?php echo getOption('visionText'); ?></p>
                                    </div>
                                    <div class="vission-img">
                                        <img src="<?php echo getOptionImage('visionImage'); ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="vission-area">
                                    <div class="vission-img">
                                        <img src="<?php echo getOptionImage('missionImage'); ?>" alt="">
                                    </div>
                                    <div class="vission-text-area">
                                        <h2>Mission</h2>
                                        <p><?php echo getOption('missionText'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="vission-area">
                                    <!-- <div class="vission-img">
                                        <img src="assets/images/mission.png" alt="">
                                    </div> -->
                                    <div class="vission-text-area">
                                        <h2>Core Values</h2>
                                        <p><i class="fa-solid fa-play"></i><?php echo getOption('coreValueOne'); ?></p>
                                        <p><i class="fa-solid fa-play"></i><?php echo getOption('coreValueTwo'); ?></p>
                                        <p><i class="fa-solid fa-play"></i><?php echo getOption('coreValueThree'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
    <!---------------------- what-we-do----------- -->
    <!-- <section class="what-we-do">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="wwd-title">
                        <p>What We Do</p>
                        <h1>Capabilities that speak for <br> themselves.</h1>
                    </div>
                </div>
                <div class="col-12">
                    <div class="capability-box-area">
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>Better Outcomes, Faster</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon-2.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>Real-Time Tracking</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon-3.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>AI-Powered Global Search</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon-4.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>Communications Center</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon-5.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>Patient Adherence Tracking</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                        <div class="capabil-box">
                            <div class="capabil-img">
                                <img src="assets/images/wwd-icon-6.png" alt="">
                            </div>
                            <div class="capabil-title">
                                <h2>Vitals Dashboard</h2>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-----------------------TEAM---------------->

            <!-- <section class="TEAM">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                      <div class="our-team-title">
                          <h3>Our Team</h3>
                      </div>
                  </div>
                    <div class="col-12">
                        <div class="team-slider">
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/ceo-img-1.png" alt=""></div>
                                    <div class="content-team">
                                        <h2>Tamara Griffin</h2>
                                        <span>Founder & CEO</span>
                                        <p>Tamara has worked in multiple healthcare facets inclusive of; hospital direct patient care and hospital supervision, home health care subject</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/ceo-img-2.png" alt=""></div>
                                    <div class="content-team">
                                        <h2>Frank Kurzynske</h2>
                                        <span>CMO</span>
                                        <p>Dr. Kurzynske is a board-certified Internal Medicine physician since 2015 who specializes in primary care.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/ceo-img-3.png" alt=""></div>
                                    <div class="content-team">
                                        <h2>Todd Griffin</h2>
                                        <span>COO</span>
                                        <p>Todd was a combat medic in the US Army and graduated nursing school while serving. Todd has 30+ years of acute care clinical experience and 20+ years of clinical IT experience.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/Sheila.jpg" alt=""></div>
                                    <div class="content-team">
                                        <h2>Sheila</h2>
                                        <span>SSE</span>
                                        <p>Sheila comes to TeleMate Health as a seasoned Senior Sales Executive with over 17 years of experience in the Home Health care industry.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/Bill.JPG" alt=""></div>
                                    <div class="content-team">
                                        <h2>Bill</h2>
                                        <span>BDE</span>
                                        <p>Bill has over 25 years of Business Development experience with a demonstrated history of working in the pharmaceutical, home care, and home health industries.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/Christina.JPG" alt=""></div>
                                    <div class="content-team">
                                        <h2>Christina</h2>
                                        <span>PTA</span>
                                        <p>As a native of Nashville, TN Christina is a graduate of Father Ryan High School, Volunteer State Community College and Middle TN State University.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/Dana.jpg" alt=""></div>
                                    <div class="content-team">
                                        <h2>Dana Coile</h2>
                                        <span>DN</span>
                                        <p>Dana Coile serves the team as the Director of Nursing, leading her team of nurses with positivity and experience from 25 plus years in health care. </p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="remote-detail-area">
                                <div class="team-img">
                                    <div><img class="img-fluid" src="assets/images/Tricia.jpg" alt=""></div>
                                    <div class="content-team">
                                        <h2>Tricia Clare</h2>
                                        <span>COS</span>
                                        <p>TriciaClare is committed to driving the mission and vision of TeleMate Health forward.</p>
                                        </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
              </div>
          </section> -->
<!---------------------- CEO-DETAIL------------->
    <section class="ceo-detail">
        <div class="container">
            <?php $teams = getResults("teams", ['status' => 1]);?>
            <?php foreach ($teams as $key => $team): ?>
            <?php if(isOdd($key)): ?>
            <div class="row js flex-c">
                <div class="col-lg-8 col-12 mg-tb">
                    <div class="ceo-decription-area">
                        <i class="fa-solid fa-quote-left fa-flip-vertical"></i>
                        <p><?php echo $team->description; ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-10 mg-tb">
                    <div class="note-ceo-img-area">
                        <div class="nc-img">
                            <img src="<?php echo getImage('teams/'.$team->image); ?>" alt="">
                            <a onclick="bookingPopup('<?php echo $team->email; ?>')" class="ceo-email-link"><i class="fa-regular fa-envelope"></i></a>
                            <a class="ceo-linkin-link" href="<?php echo $team->linkedin; ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="ceo-detail">
                        <h2><?php echo $team->name; ?></h2>
                        <p><?php echo $team->position; ?></p>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="row js">
                <div class="col-lg-4 col-10 mg-tb">
                    <div class="note-ceo-img-area">
                        <div class="nc-img">
                            <img src="<?php echo getImage('teams/'.$team->image); ?>" alt="">
                            <a onclick="bookingPopup('<?php echo $team->email; ?>')" class="ceo-email-link"><i class="fa-regular fa-envelope"></i></a>
                            <a class="ceo-linkin-link" href="<?php echo $team->linkedin; ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="ceo-detail">
                        <h2><?php echo $team->name; ?></h2>
                        <p><?php echo $team->position; ?></p>
                    </div>
                </div>
                <div class="col-lg-8 col-12 mg-tb">
                    <div class="ceo-decription-area">
                        <i class="fa-solid fa-quote-left fa-flip-vertical"></i>
                        <p><?php echo $team->description; ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach;?>
        </div>
    </section>
</main>
    <form action="backend/about-us.php" method="post" id="about">
            <div class="booking-pop-up-back">
                <div class="reschdule-popup">
                    <div class="close-btn-reschdule" onclick="bookingPopupClose()" >
                    <i  class="fa-solid fa-xmark"></i>
                    </div>
                    <!-- <div class="pop-heading">
                    <h3>Reschedule Booking</h3>
                    </div> -->
                    <div class="pop-book-details-area">
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <div class="details-box">
                                    <h3>Name</h3>
                                    <input name="name" type="text" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="details-box">
                                    <h3>Email</h3>
                                    <input name="email" type="email" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="details-box">
                                    <h3>Phone Number</h3>
                                    <input name="phone_number" type="tel" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="details-box">
                                    <h3>Subject</h3>
                                    <input name="subject" type="text" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="details-box">
                                    <textarea name="message" id="myTextarea"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="pop-btns">
                                    <div class="pop-reched-btn">
                                        <input type="hidden" name="to" id="to">
                                        <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                        <button>Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>


<?php
include 'footer.php'
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.tiny.cloud/1/afavn4ymyxhovb2ye9oyj9uxpucfwhvm5c9rkbjaxbr8yof7/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>

$('.team-slider').slick({
    dots: true,
    infinite: true,
    speed: 1500,
    slidesToShow: 4,
    autoplay: true,
    autoplaySpeed: 1500,
    slidesToScroll: 4,
    responsive: [{
            breakpoint: 1203,
            settings: {
                slidesToShow: 3,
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

const bookingPopupWrap = document.querySelector('.booking-pop-up-back')

function bookingPopup(email) {
    bookingPopupWrap.classList.add('active')
    $('#to').empty().val(email);
}

function bookingPopupClose() {
    bookingPopupWrap.classList.remove('active')
}

tinymce.init({
    selector: '#myTextarea'
});

// $('#toEmail').click(function(e){
//     alert(e);
// });  

</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("about").addEventListener("submit", function(event) {
        event.preventDefault();

        var recaptcha = document.getElementById("g-recaptcha-response").value;
        var isValid = true;

        if (recaptcha === "") {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                showConfirmButton: false,
                text: 'Please complete the reCAPTCHA to submit the form.',
            });
            isValid = false;
        }

        if (isValid) {
            document.getElementById("about").submit();
        }
    });
});
</script>