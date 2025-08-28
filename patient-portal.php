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

                    <?php if ($_SESSION['success_message']): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $_SESSION['success_message']; ?>
                        </div>
                    <?php elseif ($_SESSION['error_message']): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $_SESSION['error_message']; ?>
                        </div>
                    <?php endif; ?>

                    <form action="backend/patient-portal.php" method="post" id="patient-portal">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-inp-wrap">
                                    <label for="">First Name</label>
                                    <input type="text" name="first_name" placeholder="First Name" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-inp-wrap">
                                    <label for="">Last Name</label>
                                    <input type="text" name="last_name" placeholder="Last Name" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="radio-lab">
                                    <input type="radio" name="info_type" value="dob" required> DOB
                                </label>
                            </div>
                            <div class="col-lg-6">
                                <label class="radio-lab">
                                    <input type="radio" name="info_type" value="ssn" required> Last 4 SSN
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
                                        <input type="number" id="ssn" name="ssn" maxlength="4" pattern="\d{4}" placeholder="1234">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row rad-row">
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name="option[]" value="Access Medical Data"> Access Medical Data
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name="option[]" value="Request My Medical Records"> Request My Medical Records
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name="option[]" value="Change my insurance – my insurance has changed"> Change my insurance – my insurance has changed
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="radio-lab">
                                    <input type="checkbox" name="option[]" value="Pay My Bill"> Pay My Bill
                                </label>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-lg-12">
                                <div class="form-inp-wrap">
                                    <label for="">
                                        <canvas id="captchaCanvas" width='100' height="40"></canvas>
                                    </label>
                                    <input type="number" id="captchaInput" placeholder="Enter Captcha" required>
                                    <div id="result"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <label class="radio-lab pb-0">
                                    <input type="checkbox">
                                    <p>By clicking submit you are agreeing to all TeleMate Health <a href="privacy-policy.php">Privacy Practices for Protected Health Information</a>, and <a href="terms-conditions.php">Healthcare provider Terms and Conditions</a> By checking this box you are agreeing to receive phone and messages from TeleMate Health.You may Opt-out/unsubscribe anytime by replying STOP."</p>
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
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="patien-heading">
                        <h2>Are you a TeleMate Health Patient?</h2>
                        <p>Access to your patient portal is available anytime from any device. Here, you can: </p>
                    </div>
                </div>
                <div class="col-xl-6 col-sm-8 col-12">
                    <div class="portal-tab-area">
                        <div class="portal-tab">
                            <a href="login.php">
                                <div class="ptb-img">
                                    <i class="fa-solid fa-id-card-clip"></i>
                                </div>
                                <div class="ptb-hd-area">
                                    <div class="ptb-title">
                                        <h1>View Your Vital Sign Readings</h1>

                                    </div>
                                    <div class="ptb-icon">

                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="portal-tab">
                            <a href="login.php">
                                <div class="ptb-img">
                                    <i class="fa-solid fa-calendar"></i>
                                </div>
                                <div class="ptb-hd-area">
                                    <div class="ptb-title">
                                        <h1>Access Educational Materials and Equipment Tutorials</h1>
                                    </div>
                                    <div class="ptb-icon">

                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="portal-tab">
                            <a href="login.php">
                                <div class="ptb-img">
                                    <i class="fa-solid fa-video"></i>
                                </div>
                                <div class="ptb-hd-area">
                                    <div class="ptb-title">
                                        <h1>Send a Secure Message</h1>
                                    </div>
                                    <div class="ptb-icon">

                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="portal-tab">
                            <a href="login.php" class="border-none">
                                <div class="ptb-img">
                                    <i class="fa-solid fa-dollar-sign"></i>
                                </div>
                                <div class="ptb-hd-area">
                                    <div class="ptb-title">
                                        <h1>Make a Payment </h1>
                                    </div>
                                    <div class="ptb-icon">

                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-12">
                    <div class="ptb-get-btn">
                        <a class="primary-btn" href="login.php">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section> -->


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

    <!-- <section class="award-area bg-white">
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
    //         textColor: '#df76b7ff',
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
    });
</script>


<script>
    const radios = document.getElementsByName("info_type");
    const dobField = document.getElementById("dobField");
    const ssnField = document.getElementById("ssnField");

    radios.forEach(radio => {
        radio.addEventListener("change", function() {
            if (this.value === "dob") {

                dobField.classList.remove("hidden");
                dobField.querySelector('input').required = true;

                ssnField.classList.add("hidden");
                ssnField.querySelector('input').required = false;

            } else if (this.value === "ssn") {

                ssnField.classList.remove("hidden"); 
                ssnField.querySelector('input').required = true;

                dobField.classList.add("hidden");
                dobField.querySelector('input').required = false;
            }
        });
    });

    let captchaValue;

    function generateCaptcha() {
        captchaValue = Math.floor(100000 + Math.random() * 900000).toString();
        const canvas = document.getElementById('captchaCanvas');
        const ctx = canvas.getContext('2d');

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        
        ctx.fillStyle = '#f0f0f0'; 
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.font = '24px Arial';
        ctx.fillStyle = '#000';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'center';
        ctx.fillText(captchaValue, canvas.width / 2, canvas.height / 2);
    }

    function validateCaptcha() {
        const userInput = document.getElementById('captchaInput').value;
        if (userInput === captchaValue) {
            document.getElementById('result').innerText = "Code Validated";
            return true;
        } else {
            document.getElementById('result').innerText = "Validation code does not match";
            generateCaptcha(); 
            return false;   
        }
    }

    window.onload = generateCaptcha;

    document.getElementById('patient-portal').addEventListener('submit', function(e) {
        e.preventDefault();

        if (validateCaptcha()) {
            this.submit(); 
        } else {
            alert("Invalid CAPTCHA. Please try again.");
        }
    });
</script>