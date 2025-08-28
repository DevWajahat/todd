<?php
include 'header.php'
?>

<main>
    <section class="become-client-bnner portal-opportunities-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Patient Portal
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="patient-pot-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <form action="">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-inp-wrap">
                                    <label for="">First Name</label>
                                    <input type="text" placeholder="First Name">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-inp-wrap">
                                    <label for="">Last Name</label>
                                    <input type="text" placeholder="Last Name">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="radio-lab">
                                    <input type="radio" name="infoType" value="dob"> DOB
                                </label>
                            </div>
                            <div class="col-lg-6">
                                <label class="radio-lab">
                                    <input type="radio" name="infoType" value="ssn"> Last 4 SSN
                                </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div id="dobField" class="hidden">
                                    <div class="form-inp-wrap">
                                        <label for="dob">Date of Birth:</label>
                                        <input type="date" id="dob" name="dob">
                                    </div>
                                </div>

                                <div id="ssnField" class="hidden">
                                    <div class="form-inp-wrap">
                                        <label for="ssn">Last 4 digits of SSN:</label>
                                        <input type="text" id="ssn" name="ssn" maxlength="4" pattern="\d{4}" placeholder="1234">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-inp-wrap">
                                    <label for="">Captcha Here</label>
                                </div>
                            </div>
                        </div>
                        <div class="row rad-row">
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name=""> Access Medical Data
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name=""> Request My Medical Records 
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name=""> Change my insurance – my insurance has changed
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name=""> Pay My Bill
                                </label>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <label class="radio-lab pb-0">
                                    <input type="checkbox" name=""> <p>By clicking submit you are agreeing to all TeleMate Health <a href="privacy-policy.php">Privacy Practices for Protected Health Information</a>, and <a href="terms-conditions.php">Healthcare provider Terms and Conditions</a>”</p> 
                                </label>
                            </div>
                        </div>
                        <div class="row justify-content-center mt-5">
                            <button type="submit">Submit</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5">
                    <div class="img-wrapper">
                        <img src="assets/images/pat-pot-img.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!---------------------patient-main-area---------------->
    <!---------------------ISKO BAND KIYA THA CLIENT K KEHNE PER---------------->

    <!-- <section class="patient-main-area">
        //     <div class="container">
        //         <div class="row justify-content-center">
        //             <div class="col-12">
        //                 <div class="patien-heading">
        //                     <h2>Are you a TeleMate Health Patient?</h2>
        //                     <p>Access to your patient portal is available anytime from any device. Here, you can: </p>
        //                 </div>
        //             </div>
        //             <div class="col-xl-6 col-sm-8 col-12">
        //                 <div class="portal-tab-area">
        //                     <div class="portal-tab">
        //                         <a href="login.php">
        //                             <div class="ptb-img">
        //                                 <i class="fa-solid fa-id-card-clip"></i>
        //                             </div>
        //                             <div class="ptb-hd-area">
        //                                 <div class="ptb-title">
        //                                     <h1>View Your Vital Sign Readings</h1>
                                            
        //                                 </div>
        //                                 <div class="ptb-icon">
                                            
        //                                 </div>
        //                             </div>
        //                         </a>                 
        //                     </div>
        //                     <div class="portal-tab">
        //                         <a href="login.php">
        //                             <div class="ptb-img">
        //                              <i class="fa-solid fa-calendar"></i>
        //                             </div>
        //                             <div class="ptb-hd-area">
        //                                 <div class="ptb-title">
        //                                     <h1>Access Educational Materials and Equipment Tutorials</h1>
        //                                 </div>
        //                                 <div class="ptb-icon">
                                            
        //                                 </div>
        //                             </div>
        //                         </a>                 
        //                     </div>
        //                     <div class="portal-tab">
        //                         <a href="login.php">
        //                             <div class="ptb-img">
        //                                 <i class="fa-solid fa-video"></i>
        //                             </div>
        //                             <div class="ptb-hd-area">
        //                                 <div class="ptb-title">
        //                                     <h1>Send a Secure Message</h1>
        //                                 </div>
        //                                 <div class="ptb-icon">
                                            
        //                                 </div>
        //                             </div>
        //                         </a>                 
        //                     </div>
        //                     <div class="portal-tab">
        //                         <a href="login.php" class="border-none">
        //                             <div class="ptb-img">
        //                                 <i class="fa-solid fa-dollar-sign"></i>
        //                             </div>
        //                             <div class="ptb-hd-area">
        //                                 <div class="ptb-title">
        //                                     <h1>Make a Payment </h1>
        //                                 </div>
        //                                 <div class="ptb-icon">
                                            
        //                                 </div>
        //                             </div>
        //                         </a>                 
        //                     </div>

        //                 </div>
        //             </div>
        //             <div class="col-12">
        //                 <div class="ptb-get-btn">
        //                     <a class="primary-btn" href="login.php">Get Started</a>
        //                 </div>
        //             </div>
        //         </div>
        //     </div>   
        // </section> ->


<!---------------------ISKO BAND KIYA THA CLIENT K KEHNE PER---------------->

    <!---------------------HELP-DESCRIPTION ---------------->

    <!-- <section class="help-description mg-200 m-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="help-title">
                            <h2 class="text-color-black">Telemate Portal Features</h2>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>Build a calendar</h1>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image-2.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>HIPPA compliant audio <br> and video meeting space</h1>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image-3.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>Device Exchange Form</h1>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image-4.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>Opt out of SMS (Text)</h1>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image-5.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>View EMR Report</h1>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p><img class="img-fluid" src="assets/images/icon-image-6.png" alt=""></p>
                            </div>
                            <div class="calc-title">
                                <h1>Patient Consent Form</h1>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

    <!----------------- APPLY ------------------>
    <!-- <section class="apply-sec-portal">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-11">
                        <div class="apply-back-area border-none">
                            <div class="row">
                                <div class="col-12">
                                    <div class="portal-app-title-area">
                                        <div class="apply-title protl-ap-tile">
                                            <span>News & Updates</span>
                                            <h1>Latest in EHR, EMR, & Patient Portals </h1>
                                        </div>
                                        <div class="portal-apply-btn">
                                            <a class="primary-btn" href="#">View All</a>
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="apply-forms-area ">
                                        <div class="apply-detail-area">
                                            <div class="apply-form-img">
                                                <img src="assets/images/apply-img.png" alt="">
                                            </div>
                                            <div class="apply-details">
                                                <div class="job-time">
                                                    <p>Healthcare</p>
                                                </div>
                                                <div class="job-title">
                                                    <h2>Healthcare App development in 2024</h2>
                                                    
                                                    
                                                    <span>Feb 09, 2024</span>
                                                </div>
                                                
                                            </div>
                                            <div class="apply--btn">
                                                <a href="#">Read Full Description</a>
                                            </div>
                                            
                                        </div>
                                        <div class="apply-detail-area">
                                            <div class="apply-form-img">
                                                <img src="assets/images/apply-img-2.png" alt="">
                                            </div>
                                            <div class="apply-details">
                                                <div class="job-time">
                                                    <p>Healthcare</p>
                                                </div>
                                                <div class="job-title">
                                                    <h2>Healthcare App development in 2024</h2>
                                                    
                                                    <span>Feb 09, 2024</span>
                                                </div>
                                                
                                            </div>
                                            <div class="apply--btn">
                                                <a href="#">Read Full Description</a>
                                            </div>
                                            
                                        </div>
                                        <div class="apply-detail-area">
                                            <div class="apply-form-img">
                                                <img src="assets/images/apply-img-3.png" alt="">
                                            </div>
                                            <div class="apply-details">
                                                <div class="job-time">
                                                    <p>Healthcare</p>
                                                </div>
                                                <div class="job-title">
                                                    <h2>Healthcare App development in 2024</h2>
                                                    
                                                    <span>Feb 09, 2024</span>
                                                </div>
                                                
                                            </div>
                                            <div class="apply--btn">
                                                <a href="#">Read Full Description</a>
                                            </div>
                                            
                                        </div>
                                        <div class="apply-detail-area">
                                            <div class="apply-form-img">
                                                <img src="assets/images/apply-img.png" alt="">
                                            </div>
                                            <div class="apply-details">
                                                <div class="job-time">
                                                    <p>Healthcare</p>
                                                </div>
                                                <div class="job-title">
                                                    <h2>Healthcare App development in 2024</h2>
                                                    
                                                    <span>Feb 09, 2024</span>
                                                </div>
                                                
                                            </div>
                                            <div class="apply--btn">
                                                <a href="#">Read Full Description</a>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="apply-slider-btns">
                                        <button class="previous"><i class="fa-solid fa-arrow-left"></i></button>
                                        <button class="next"><i class="fa-solid fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

    <!----------------- CONTACT-US ------------------>

    <!-- <form action="">
            <section class="contact-us-sec bg-black">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="contact-detail-area portal-contc-detail-area">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="contact-page-hd">
                                            <h2 class="text-color-white">We Are Here For Your Care</h2>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="c-email-area">
                                            <div class="c-em">
                                                <p class="text-color-white">Email Address</p>
                                                <input type="text" placeholder="Type here">
                                            </div>
                                            <div class="c-em">
                                                <p class="text-color-white">Phone Number</p>
                                                <input type="text" placeholder="Number here">
                                            </div>
                                        </div>
                                        <div class="cont-check-area">
                                            <div class="c-check-title">
                                                <h2 class="text-color-white">Please check the box as per your requirement:</h2>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="patient">
                                                <label class="text-color-white" for="patient">I am a current patient and need clinical support</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="device">
                                                <label class="text-color-white" for="device">I am a current patient and need device support</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="leave">
                                                <label class="text-color-white" for="leave">I am a current patient and want to leave a review</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="learn">
                                                <label class="text-color-white" for="learn">I am a potential patient and want to learn more</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="office">
                                                <label class="text-color-white" for="office">I am a provider or provider office and want to learn more</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="healthcare">
                                                <label class="text-color-white" for="healthcare">We are a hospital or healthcare system and want to learn more</label>
                                            </div>
                                            <div class="c-check">
                                                <input type="checkbox" id="insurance">
                                                <label class="text-color-white" for="insurance">We are healthcare insurance company and want to learn more</label>
                                            </div>
                                        </div>
                                        <div class="cont-text-area">
                                            <div class="c-text-title">
                                                <h2 class="text-color-white">Other</h2>
                                                <p class="text-color-white"> If you have any other questions please describe them below:</p>
                                            </div>
                                            <div class="c-text">
                                                <textarea name="" id="" cols="30" rows="10" placeholder="Type here"></textarea>
                                            </div>
                                            <div class="c-submit-btn">
                                                <button >SUBMIT</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="our-newsletter-sec">
                                            <div class="news-title">
                                                <h2>Our Newsletter</h2>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.</p>
                                            </div>
                                            <div class="news-email-btn">
                                                <input type="text" placeholder="Email">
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

    <!---------------------------AWARD-AREA------------------------------>

    <!-- <section class="award-area bg-white" >
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="award-box-area">
                                    <div class="award-title">
                                        <h2>Awards & Recognition</h2>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
                                    </div>
                                    <div class="award-detail-area">
                                        <div class="opportune-detail-area">
                                            <div class="oportune-title">
                                                <span>Opportunities</span>
                                                <h2>Telemate Health Marketplace Excellence</h2>
                                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets</p>
                                            </div>
                                            <div class="opportune-btn">
                                                <button class="primary-btn">Request a Demo</button>
                                            </div>
                                        </div>
                                        <div class="opportun-img">
                                            <img class="img-fluid" src="assets/images/award.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section> -->
</main>

<?php
include 'footer.php'
?>


<script>
    // mobiscroll.datepicker('#demo-booking-multiple', {
    //     controls: ['calendar', 'timegrid'],
    //     min: '2024-02-26T00:00',
    //     max: '2024-08-26T00:00',
    //     minTime: '08:00',
    //     maxTime: '19:59',
    //     stepMinute: 60,
    //     // example for today's labels and invalids
    //     labels: [{
    //         start: '2024-02-25',
    //         textColor: '#e1528f',
    //         title: '1 SPOTS'
    //     }],
    //     invalid: [{
    //         start: '2024-02-26T08:00',
    //         end: '2024-02-26T13:00'
    //     }, {
    //         start: '2024-02-26T15:00',
    //         end: '2024-02-26T17:00'
    //     }, {
    //         start: '2024-02-26T19:00',
    //         end: '2024-02-26T20:00'
    //     }]
    // });





    $(".apply-forms-area").slick({
        dots: false,
        infinite: true,
        speed: 300,
        arrows: true,
        slidesToShow: 3,
        slidesToScroll: 3,
        nextArrow: $(".next"),
        prevArrow: $(".previous"),
        // responsive: [
        //   {
        //     breakpoint: 1024,
        //     settings: {
        //       slidesToShow: 3,
        //       slidesToScroll: 3,
        //       infinite: true,
        //       dots: true
        //     }
        //   },
        //   {
        //     breakpoint: 600,
        //     settings: {
        //       slidesToShow: 2,
        //       slidesToScroll: 2
        //     }
        //   },
        //   {
        //     breakpoint: 480,
        //     settings: {
        //       slidesToShow: 1,
        //       slidesToScroll: 1
        //     }
        //   }
        //   // You can unslick at a given breakpoint now by adding:
        //   // settings: "unslick"
        //   // instead of a settings object
        // ]

    });
</script>


<script>
    const radios = document.getElementsByName("infoType");
    const dobField = document.getElementById("dobField");
    const ssnField = document.getElementById("ssnField");

    radios.forEach(radio => {
        radio.addEventListener("change", function() {
            if (this.value === "dob") {
                dobField.classList.remove("hidden");
                ssnField.classList.add("hidden");
            } else if (this.value === "ssn") {
                ssnField.classList.remove("hidden");
                dobField.classList.add("hidden");
            }
        });
    });
</script>