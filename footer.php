<?php
require_once 'backend/config.php';
?>

<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-5">
                <div class="footer-logo">
                    <a href="."><img class="" src="assets/images/telematehealth-logo.png" alt=""></a>
                    <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p> -->
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 col-12">
                <nav class="footer-nav">
                    <div class="footer-title">
                        <h2>Navigation</h2>
                    </div>
                    <ul class="footer-ul">
                        <li>
                            <a href="index.php">Company</a>
                        </li>
                        <li>
                            <a href="solution.php">Solutions</a>
                        </li>
                        <li>
                            <a href="for-patient.php">For Our Patients</a>
                        </li>
                        <li>
                            <a href="resources.php">Resources</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 col-12">
                <nav class="footer-nav">
                    <div class="footer-title">
                        <h2>Important Links</h2>
                    </div>
                    <ul class="footer-ul">
                        <li>
                            <a href="contact-us.php">Contact Us</a>
                        </li>
                        <!-- <li>
                            <a href="#">Remote Access</a>
                        </li> -->
                        <li>
                            <a href="employ-opportunities.php">Opportunities</a>
                        </li>
                        <li>
                            <a href="reviews.php">Reviews</a>
                        </li>
                        <li>
                            <a href="become-client.php">Obtain Services</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="col-lg-3 col-12">
                <nav class="footer-nav">
                    <div class="footer-title">
                        <h2>Contact</h2>
                    </div>
                    <ul class="footer-ul">
                        <li>
                            <a href="mailto:<?php echo getOption('contactEmail'); ?>">
                                <i class="fa-regular fa-envelope"></i>
                                <?php echo getOption('contactEmail'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="tel:<?php echo getOption('contactPhone'); ?>">
                                <i class="fa-solid fa-phone"></i>
                                <?php echo getOption('contactPhone'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:support@telematehealth.com">Support</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <ul class="nav justify-content-center footer-sec-nav">
            <li><a class="nav-link mt-4" href="privacy-policy.php">Privacy Policy</a></li>
            <li><a class="nav-link mt-4" href="terms-conditions.php">Notice of Privacy Practices</a></li>
            <li><a class="nav-link mt-4" href="hippa.php">HIPAA</a></li>
            <li><a class="nav-link mt-4" href="site-usage.php">Site Usage</a></li>
            <li><a class="nav-link mt-4" href="social-media-term-use.php">Social Media Terms of Use</a></li>
        </ul>
    </div>
</footer>
<div class="copyright-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="copyright-inner">
                    <p class="copyright-p">Copyright © <?php echo date('Y'); ?><strong> TeleMate Health </strong>All Rights Reserved.</p>
                    <p class="copyright-p">Designed by: <a class="text-decoration-none" target="blank" href="https://www.webdesignglory.com/">Web Design Glory</a></p>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/mobiscroll-jquery@4.0.0/dist/js/mobiscroll.jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/mobiscroll@3.2.6/js/mobiscroll.jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/index.js"></script>



<script>
    $(function() {
        $("#slider-range1").slider({
            /*Blood Pressure - Systolic (mmHg)*/
            range: true,
            min: 80,
            max: 190,
            values: [90, 170],
            slide: function(event, ui) {
                $("#amount1").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount1").val("" + $("#slider-range1").slider("values", 0) +
            " - " + $("#slider-range1").slider("values", 1));
    });
</script>
<script>
    $(function() {
        $("#slider-range2").slider({
            range: true,
            min: 40,
            max: 100,
            values: [50, 90],
            slide: function(event, ui) {
                $("#amount2").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount2").val("" + $("#slider-range2").slider("values", 0) +
            " - " + $("#slider-range2").slider("values", 1));
    });
</script>
<script>
    $(function() {
        $("#slider-range3").slider({
            range: true,
            min: 40,
            max: 120,
            values: [50, 110],
            slide: function(event, ui) {
                $("#amount3").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount3").val("" + $("#slider-range3").slider("values", 0) +
            " - " + $("#slider-range3").slider("values", 1));
    });
</script>
<script>
    $(function() {
        $("#slider-range4").slider({
            range: true,
            min: 85,
            max: 100,
            values: [90, 100],
            slide: function(event, ui) {
                $("#amount4").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount4").val("" + $("#slider-range4").slider("values", 0) +
            " - " + $("#slider-range4").slider("values", 1));
    });
</script>
<script>
    $(function() {
        $("#slider-range5").slider({
            range: true,
            min: 75,
            max: 200,
            values: [85, 180],
            slide: function(event, ui) {
                $("#amount5").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount5").val("" + $("#slider-range5").slider("values", 0) +
            " - " + $("#slider-range5").slider("values", 1));
    });
</script>
<script>
    <?php $blood_pressure = getCookieValue('data')['blood_pressure_systolic_(mmHg)']; ?>
    $(function() {
        $("#slider-range6").slider({
            range: true,
            min: 80,
            max: 190,
            values: <?php echo $blood_pressure ? '[' . str_replace('-', ',', $blood_pressure) . ']' : '[ 90, 170 ]'; ?>,
            slide: function(event, ui) {
                $("#amount6").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount6").val("" + $("#slider-range6").slider("values", 0) + " - " + $("#slider-range6").slider("values", 1));
    });
</script>
<script>
    <?php $blood_pressure_diastolic = getCookieValue('data')['blood_pressure_diastolic_(mmHg)']; ?>
    $(function() {
        $("#slider-range7").slider({
            range: true,
            min: 40,
            max: 100,
            values: <?php echo $blood_pressure_diastolic ? '[' . str_replace('-', ',', $blood_pressure_diastolic) . ']' : '[ 50, 90 ]'; ?>,
            slide: function(event, ui) {
                $("#amount7").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount7").val("" + $("#slider-range7").slider("values", 0) +
            " - " + $("#slider-range7").slider("values", 1));
    });
</script>
<script>
    <?php $heart_rate = getCookieValue('data')['heart_rate']; ?>
    $(function() {
        $("#slider-range8").slider({
            range: true,
            min: 40,
            max: 120,
            values: <?php echo $heart_rate ? '[' . str_replace('-', ',', $heart_rate) . ']' : '[ 50, 110 ]'; ?>,
            slide: function(event, ui) {
                $("#amount8").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount8").val("" + $("#slider-range8").slider("values", 0) +
            " - " + $("#slider-range8").slider("values", 1));
    });
</script>
<script>
    <?php $O2_stats = getCookieValue('data')['O2_stats']; ?>
    $(function() {
        $("#slider-range9").slider({
            range: true,
            min: 85,
            max: 100,
            values: <?php echo $O2_stats ? '[' . str_replace('-', ',', $O2_stats) . ']' : '[ 90, 100 ]'; ?>,
            slide: function(event, ui) {
                $("#amount9").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount9").val("" + $("#slider-range9").slider("values", 0) +
            " - " + $("#slider-range9").slider("values", 1));
    });
</script>
<script>
    <?php $blood_glucose = getCookieValue('data')['blood_glucose']; ?>
    $(function() {
        $("#slider-range10").slider({
            range: true,
            min: 75,
            max: 200,
            values: <?php echo $blood_glucose ? '[' . str_replace('-', ',', $blood_glucose) . ']' : '[ 85, 180 ]'; ?>,
            slide: function(event, ui) {
                $("#amount10").val("" + ui.values[0] + " - " + ui.values[1]);
            }
        });
        $("#amount10").val("" + $("#slider-range10").slider("values", 0) +
            " - " + $("#slider-range10").slider("values", 1));
    });

    $(function() {
        // Find all checked checkboxes with the given name and trigger click
        $('input[name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]"]:checked').each(function() {
            $(this).prop('checked', true); // Reaffirm the checked state (not strictly necessary)
            // $(this).trigger('click'); // Trigger the click event
        });
    });
</script>
</body>

</html>

<?php
$_SESSION['error_message'] = null;
$_SESSION['success_message'] = null;
?>