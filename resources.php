<?php
include 'header.php'
?>

<main>
    <section class="become-client-bnner review-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">Resources</h2>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <div class="patient-pot-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="links-area">
                        <?php $resources = getResults('resources'); ?>
                        <?php foreach ($resources as $resource) : ?>

                        <a href="<?php echo $resource->resource_link; ?>" data-target="box1">
                            <img src="assets/images/link-img.png" alt="">
                            <p><?php echo $resource->resource; ?></p>
                        </a>
                        <?php endforeach; ?>
                        <!-- <a href="https://www.mealsonwheelsamerica.org/find-meals-and-services/" data-target="box2">
                            <img src="assets/images/link-img.png" alt="">
                            <p>Meals on Wheels</p>
                        </a>
                        <a href="https://oig.hhs.gov/fraud/consumer-alerts/medical-identity-theft/" data-target="box3">
                            <img src="assets/images/link-img.png" alt="">
                            <p>Medical Identity Theft: Protect Yourself</p>
                        </a>
                        <a href="https://www.caringinfo.org/" data-target="box4">
                            <img src="assets/images/link-img.png" alt="">
                            <p>Senior Adult and Advanced Care Resources</p>
                        </a>
                        <a href="https://www.uwtn.org/your-local-uw" data-target="box5">
                            <img src="assets/images/link-img.png" alt="">
                            <p>Tennessee United Way</p>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hov-link-boxes"  id="defaultBox">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet.</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hov-link-boxes" id="box1">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet. 1</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hov-link-boxes" id="box2">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet. 2</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hov-link-boxes" id="box3">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet. 3</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hov-link-boxes" id="box4">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet. 4</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div>
                    </div>
                    <div class="hov-link-boxes" id="box5">
                        <div class="img-wrapper">
                            <img src="assets/images/pat-pot-img.png" alt="">
                        </div>
                        <div class="link-box-content-wrapper">
                            <h3 class="service-title"><b>Lorem ipsum dolor sit amet. 5</b></h3>
                            <div class="content-container">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Inventore corrupti doloremque deleniti necessitatibus optio quia.</p>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include 'footer.php'
?>


<script>
  const links = document.querySelectorAll('.links-area a');
  const contentBoxes = document.querySelectorAll('.hov-link-boxes'); 
  const defaultBox = document.getElementById('defaultBox');

  links.forEach(link => {
    const targetId = link.getAttribute('data-target');
    const targetBox = document.getElementById(targetId);

    link.addEventListener('mouseenter', () => {
      contentBoxes.forEach(box => box.classList.remove('active'));
      targetBox.classList.add('active');
    });

    link.addEventListener('mouseleave', () => {
      contentBoxes.forEach(box => box.classList.remove('active'));
      defaultBox.classList.add('active');
    });
  });
</script>