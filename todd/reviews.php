<?php
    include 'header.php'
?>

<main>
    <section class="become-client-bnner review-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                             Reviews
                        </h2>
                        <!-- <p class="inner-sec-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has <br> been the industry's standard dummy text </p> -->
                    </div>
                </div>
                
            </div>
        </div>
    </section>


    <section class="rewies-main-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="slider-detail-area">
                        <!-- <div class="slider-title ">
                            <span>Testimonials</span>
                            <h2>Armadillo Medical Services <br> <i class="fa-solid fa-circle"></i> Philip Hunt MD <i class="fa-solid fa-circle"></i> Lisa Claiborne FNP <i class="fa-solid fa-circle"></i> Steven James PA-C <i class="fa-solid fa-circle"></i> Mary Anne Claiborne FNP </h2>
                            <div class="testo-p">
                                <p>As the 100%.Owner, President, and Physician of Armadillo Medical Services, P.C., I cannot speak highly enough of our experience with Telemate Hea'lth's Remote Patient Monitoring (RPM) services. Over the past 2-3 years, Telemate Health has been an invaluable partner in enhancing the quality of care we provide for our patients:</p>
                                <p>Tamara, Sheila, Willene, and Bill from the Telemate Health team have consistently demonstrated a remarkable.level of professionalism,knowledge, and dedication. Their expertise and assistance have been instrumental in seamiessly integrating remote patient monitoring into our value-based care clinic operations.</p>
                                <p>The Telemate Health platform has not only streamlined our patient care processes but has also empowered us to monitor and manage our patients' health more effectively. Their user-friendly technology has made it easy for our staff to track vital patient data and intervene promptly when necessary.</p>
                                <p>Overall, I am truly impressed with Telemate Health's commitment to supporting healthcare providers like us in delivering superior patient care. I wholeheartedly recommend their RPM_ services to any medical practice seeking to enhance patient outcomes and streamline clinical workflows."</p>
                                
                            </div>
                        </div> -->
                        <!-- <div class="slider-btn-explore">
                            <a class="primary-btn" href="reviews.php">Read More</a>
                        </div> -->
                    </div>
                    <div class="reviews-slid-back">
                        <div class="review-slid-main-hd">
                            <h2><?php echo getOption('reviewsHeading'); ?></h2>
                        </div>
                        <div class="slider-btn-area m-0">
                            <div class="review-back-area">
                                <div class="case-study-slider border-none">

                                    <?php $reviews = getResults("reviews", ['status' => 1, 'cta' => 0]); ?>
                                    <?php foreach($reviews as $review): ?>
                                    <div class="slider-img-area">
                                        <div class="slider-detail-area">
                                            <div class="slider-title">
                                                <strong><?php echo $review->title; ?></strong>
                                                <div class="hunt-review-para">
                                                    <p><?php echo $review->review; ?></p>
                                                    <!-- <a href="dr-hunt-review.php" class="test-read primary-btn">Read More</a> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>

                                </div>
                            </div>
                            <div class="apply-slider-btns slider-btn">
                                <button class="previous-btn"><i class="fa-solid fa-arrow-left"></i></button>
                                <button class="next-btn"><i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-----------------------------DESCRIBE WEB----------------------------->
            <?php $cta = getRow("reviews", ['status' => 1, 'cta' => 1]); ?>
            <section class="describe-web">
                  <div class="container">
                    <div class="row">
                      <div class="col-12">
                          <div class="describe-title">
                              <h3><?php echo $cta->review; ?></h3>
                              <p><?php echo $cta->title; ?></p>
                          </div>
                      </div>
                    </div>
                  </div>    
            </section>
        <!---------------------------AWARD-AREA------------------------------>

                 <!-- <section class="award-area bg-white" >
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="award-box-area">
                                    <div class="award-title">
                                        <h2>Stories of Clinical Excellence. </h2>
                                    </div>
                                    <div class="award-detail-area">
                                        <div class="opportune-detail-area">
                                            <div class="oportune-title">
                                                <h2>Patients have more immediate access to ask the nurse questions and receive answers that prevent avoidable ER visits or admissions. Our team of licensed nurses have identified DVT’s, pneumonia, infections, medication noncompliance, negative medication interactions, need for PT intervention and more</h2>
                                                <p>A monthly check-in call was made to a patient who had been on service for several months. Her vital sign readings were within normal limits. While on the call, the patient described a red, hard, painful area in her left A/C. The patient had a history of DVT. The nurse obtained an order for a mobile ultrasound and the DVT was identified, and anticoagulant begun.</p>
                                                <div class="read-more">
                                                    <p>At the start-of-care assessment, the patient stated having been sick for 2 weeks but had not gone to the hospital. She voiced feeling very weak and her 70-year-old husband was struggling to help her with transfers. She had fallen twice. Her nurse obtained orders and had mobile x-ray confirm no fracture with the falls. From the nursing report, her PCP increased her medication for depression. TeleMate Health’s CCM nurse sent a referral for behavioral health therapy and got the patient into an ALF for a 30-day respite stay, where she received physical therapy five days a week. Upon return home she was walking independently, mood was stabilized, and she was back to baseline. </p>
                                                    <p>A patient was discharged home from the hospital after a mastectomy with JP drain intact. The patient called her nurse panicked that there was very little drainage in the bulb. After a series of questions, the nurse identified that the amount of drainage was appropriate, the bulb still compressed, and color of drainage WNL. The nurse encouraged the patient to rest and call again if needed. The patient’s recovery went well, and a hospital readmission was avoided because the patient’s concern was alleviated.</p>
                                                </div>
                                            </div>
                                            <div class="opportune-btn">
                                                <button class="primary-btn">Read More</button>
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