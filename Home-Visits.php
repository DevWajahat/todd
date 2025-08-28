<?php
session_start();
include 'header.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<main>
    <section class="become-client-bnner home-visit-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            <?php echo getOption('homeVisitsHeading'); ?>
                        </h2>
                    </div>
                </div>

            </div>
        </div>
    </section>

        <section class="vission-sec">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="vission-area">
                            <div class="container cms-content" style="font-family: var(--ProductSans-Medium); font-size:18px; line-height:30px;">
                                <?php echo getOption('homeVisitsContent'); ?>
                            </div>
                            <!-- <p>At TeleMate Health, we believe that our patients deserve the best care, regardless of location or circumstance. Our Home-Based services are designed to ensure that you receive top-tier healthcare within the comfort of your own home. By offering personalized care from experienced providers, we are dedicated to improving the health and quality of life for those who may face challenges visiting traditional healthcare facilities.</p> -->
                            <!-- <div class="vission-img">
                                <img src="./assets/images/care-img-1.png" alt="">
                            </div> -->
                        </div>
                    </div>
                    <!-- <div class="col-12">
                        <div class="vission-area">
                            <div class="vission-img">
                                <img src="./assets/images/care-img-5.png"" alt="">
                            </div>
                            <div class="vission-text-area">
                                <p>We are bridging the gaps, bringing healthcare to you. With TeleMate Health, our providers come equipped with the expertise and tools necessary to deliver comprehensive care right where you are. We provide a level of monitoring and clinical intervention that is unique to the patient. With TeleMate Health, you’ll receive the same exceptional care in both our remote patient monitoring and at-home visits. Our at-home visits are the perfect solution to ensure that everyone receives the quality care they deserve, preventing unnecessary hospital visits and bringing medical autonomy back to the patient.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="vission-area flex-c">
                            <div class="vission-text-area">
                                <p>We value the patient's team of current healthcare providers. A continuum of care and management is vital to patients' success in their healthcare journey. TeleMate Health's desire is to integrate into the patient's current healthcare team, bridging any gaps and assisting when the patient may need an added layer of care at home.</p>
                            </div>
                            <div class="vission-img">
                                <img src="./assets/images/care-img-3.png"" alt="">
                            </div>
                        </div>
                    </div> -->
                    
                </div>
            </div>
        </section>
<?php
include 'footer.php'
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.tiny.cloud/1/afavn4ymyxhovb2ye9oyj9uxpucfwhvm5c9rkbjaxbr8yof7/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    $(document).ready(function() {
    // Select the content area where your dynamic content is loaded.
    const $contentArea = $('.cms-content');

    // Find all images that are floated (either left or right) within the content area.
    $contentArea.find('img').each(function() {
        const $img = $(this);
        const floatStyle = $img.css('float');

        // Check if the image has a float property.
        if (floatStyle === 'left' || floatStyle === 'right') {
            // Find the parent element that contains both the image and the surrounding text.
            const $parent = $img.parent();

            // Check if the parent is a paragraph (<p>) or another block element.
            // This is a simple check to ensure we are targeting the right container.
            if ($parent.is('p') || $parent.is('div')) {
                // Add a clearfix class to the parent.
                // You will need to define the .clearfix CSS class as shown below.
                $parent.addClass('clearfix');
            }
        }
    });
});
</script>