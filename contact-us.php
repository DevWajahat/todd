<?php
session_start();
include 'header.php';
?>

<main>
    <section class="become-client-bnner contact-us-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Contact Us
                        </h2>
                        <!-- <p class="inner-sec-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has <br> been the industry's standard dummy text </p> -->
                    </div>
                </div>

            </div>
        </div>
    </section>
    <form action="backend/contact-us.php" method="post" id="contact">
        <section class="contact-us-sec">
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
                        <?php endif; ?>

                        <div class="contact-detail-area">
                            <div class="row">
                                <div class="col-12">
                                    <div class="contact-page-hd">
                                        <h2>We Are Here For Your Care</h2>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-12">
                                    <div class="c-email-area">
                                        <div class="c-em">
                                            <p>Name</p>
                                            <input type="text" name="name" placeholder="Type here" required>
                                        </div>
                                        <div class="c-em">
                                            <p>Email Address</p>
                                            <input type="email" name="email" placeholder="Type here" required>
                                        </div>
                                        <div class="c-em">
                                            <p>Phone Number</p>
                                            <input type="tel" name="phone_number" placeholder="Number here" required>
                                        </div>
                                    </div>
                                    <div class="cont-check-area">
                                        <div class="c-check-title">
                                            <h2>Please check the box as per your requirement:</h2>
                                        </div>
                                        <!-- <div class="c-check">
                                            <input type="radio" id="patient" name="requirements" value="I am a current patient and need clinical support">
                                            <label for="patient">I am a current patient and need clinical support</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="device" name="requirements" value="I am a current patient and need device support">
                                            <label for="device">I am a current patient and need device support</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="leave" name="requirements" value="I am a current patient and want to leave a review">
                                            <label for="leave">I am a current patient and want to leave a review</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="learn" name="requirements" value="I am a potential patient and want to learn more">
                                            <label for="learn">I am a potential patient and want to learn more</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="office" name="requirements" value="I am a provider or provider office and want to learn more">
                                            <label for="office">I am a provider or provider office and want to learn more</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="healthcare" name="requirements" value="We are a hospital or healthcare system and want to learn more">
                                            <label for="healthcare">We are a hospital or healthcare system and want to learn more</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="We are healthcare insurance company and want to learn more">
                                            <label for="insurance">We are healthcare insurance company and want to learn more</label>
                                        </div> -->
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="I am a patient and would like to opt out of the SMS">
                                            <label for="insurance">I am a patient and would like to opt out of the SMS</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="I would like the Privacy Officer to contact me">
                                            <label for="insurance">I would like the Privacy Officer to contact me</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="I would like the accounting team to contact me">
                                            <label for="insurance">I would like the accounting team to contact me</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="I would like to request my personal medical records">
                                            <label for="insurance">I would like to request my personal medical records</label>
                                        </div>
                                        <div class="c-check">
                                            <input type="radio" id="insurance" name="requirements" value="I am an insurance payer and would like to request medical records">
                                            <label for="insurance">I am an insurance payer and would like to request medical records</label>
                                        </div>
                                    </div>
                                    <div class="cont-text-area">
                                        <div class="c-text-title">
                                            <h2>Other</h2>
                                            <p>If you have any other questions please describe them below:</p>
                                        </div>
                                        <div class="c-text">
                                            <textarea name="question" cols="30" rows="10" placeholder="Type here" required></textarea>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-lg-12">
                                                <label class="radio-lab pb-0">
                                                    <input type="checkbox">
                                                    <p>By clicking submit you are agreeing to all TeleMate Health <a href="privacy-policy.php">Privacy Practices for Protected Health Information</a>, and <a href="terms-conditions.php">Healthcare provider Terms and Conditions</a> By checking this box you are agreeing to receive phone and messages from TeleMate Health.You may Opt-out/unsubscribe anytime by replying STOP."</p>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="c-submit-btn">
                                            <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                            <input type="text" name="spamCheck" style="display:none;">
                                            <button>SUBMIT</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-4 col-12">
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
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>

</main>
<?php
include 'footer.php'
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("contact").addEventListener("submit", function(event) {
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
                document.getElementById("contact").submit();
            }
        });
    });
</script>