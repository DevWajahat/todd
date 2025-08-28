<?php
include 'header.php'
?>

<style>
    .integrate-img {
        box-shadow: unset;
        overflow: unset;
    }

    .integrate-img-area {
        box-shadow: 1px 1px 20px #000;
    }

    .primary-btn {
        text-decoration: none;
    }
</style>

<main>
    <section class="become-client-bnner solution-opportunities-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            RPM/CCM
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------------ solution-tabs ---------------->
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <p class="inner-sec-para"><?php echo getOption('SoltionsSectionOneHeading'); ?></p>
                </div>
                <div class="col-12">
                    <div class="sol-tab-btn-area">
                        <div class="sol-tab-btn">
                            <div class="sol-tab-btns">
                                <h2><?php echo getOption('SoltionsSectionOneBoxOneHeading'); ?></h2>
                                <p><?php echo getOption('SoltionsSectionOneBoxOneDescription'); ?></p>
                            </div>
                            <div class="sol-tab-btns">
                                <h2><?php echo getOption('SoltionsSectionOneBoxTwoHeading'); ?></h2>
                                <p><?php echo getOption('SoltionsSectionOneBoxTwoDescription'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="Remote" data-tab-content class="feature-area active">
        <!----------------- RPM-DETAIL ------------------>
        <!-- <section class="rpm-detail">
         <div class="container">
             <div class="row align-items-center">
                 <div class="col-lg-6 col-12">
                     <div class="company-details-area">
                         <div class="com-wel-p">
                             <p>Remote Patient Monitoring (RPM)</p>
                         </div>
                         <div class="com-title">
                             The Best Remote Patient Monitoring (RPM) Platform Just Got Even Better
                         </div>
                         <div class="com-para">
                             <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                         </div>
                         <div class="com-btn">
                             <a class="primary-btn" href="#">Request A Demo</a>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-6 col-12">
                     <div class="com-vedio-area">
                         <div class="com-vedio " >
                             <img data-aos-duration="100" data-aos="zoom-in" class="img-fluid" src="assets/images/rpm.png" alt="">
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         </section> -->
        <!----------------- patient-love-thoughts ------------------>
        <!-- <section class="thoughts">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <div class="thoughts-box-area">
                         <div class="thought-hd">
                             <h2>Why Do Patients Love Us</h2>
                         </div>
                         <div class="row justify-content-center">
                                 <div class="col-8">
                                     <div class="thoughts-area">
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                             <p>We offer blood pressure cuffs, pulse oximeters, scales and glucometers. We also have plans for future equipment to be added.</p>
                                         </div>
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                             <p>The patient has the same TeleMate Health nurse day-to-day. This continuity of care builds trust and patients are more likely to contact their nurse with questions or when reassurance is needed. </p>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-11">
                                     <div class="thoughts-area">
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                             <p>The patient’s vital sign readings are received in real time. We triage readings and call patients as needed. We trend results for a comprehensive report to the patient's providers.</p>
                                         </div>
                                         <div class="thoughts-boxs"data-aos-duration="100" data-aos="fade-left">
                                             <p>TeleMate Health views the patient holistically and meets them where they are in their healthcare journey. </p>
                                             <p>We integrate with the patient’s current healthcare team, closing in any gaps that may exist.</p>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-12">
                                     <div class="thoughts-area">
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                             <p>We provide medication and disease management for both patient and family. Reinforced education improves adherence to the provider's plan of care.</p>
                                         </div>
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                             <p>We can help coordinate pharmacy delivery, food needs, medical equipment, DME, transportation, caregiver assistance and appointments. </p>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-12">
                                     <div class="thoughts-area">
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                             <p>TeleMate Health can assist with reminders for medications, appointments and vital sign testing</p>
                                         </div>
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                             <p>For our aging population of patients, the equipment has been made very simple to use. Plug in, turn on, and no other action is required. There’s no app to download and no screens to navigate. </p>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-8">
                                     <div class="thoughts-area">
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                             <p>The patient can have TeleMate Health’s service during an acute exacerbation, or for life. The plan of care is individualized to the patient.</p>
                                         </div>
                                         <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                             <p>TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse and home health therapies if needed.</p>
                                         </div>
                                     </div>
                                 </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         </section> -->
        <!----------------- patient-love-thoughts ------------------>
        <!-- <section class="thoughts-slider">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <div class="thoughts-box-area-slider">
                         <div class="thought-hd">
                             <h2>Why Do Patients Love Us</h2>
                         </div>
                         <div class="row justify-content-center">
                             <div class="col-12">
                                 <div class="thoughts-area thoughts-slider-area">
                                     <div class="thoughts-boxs" >
                                         <p>We offer blood pressure cuffs, pulse oximeters, scales and glucometers. We also have plans for future equipment to be added.</p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>The patient has the same TeleMate Health nurse day-to-day. This continuity of care builds trust and patients are more likely to contact their nurse with questions or when reassurance is needed. </p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>The patient’s vital sign readings are received in real time. We triage readings and call patients as needed. We trend results for a comprehensive report to the patient's providers.</p>
                                     </div>
                                     <div class="thoughts-boxs">
                                         <p>TeleMate Health views the patient holistically and meets them where they are in their healthcare journey. </p>
                                         <p>We integrate with the patient’s current healthcare team, closing in any gaps that may exist.</p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>We provide medication and disease management for both patient and family. Reinforced education improves adherence to the provider's plan of care.</p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>We can help coordinate pharmacy delivery, food needs, medical equipment, DME, transportation, caregiver assistance and appointments. </p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>TeleMate Health can assist with reminders for medications, appointments and vital sign testing</p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>For our aging population of patients, the equipment has been made very simple to use. Plug in, turn on, and no other action is required. There’s no app to download and no screens to navigate. </p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>The patient can have TeleMate Health’s service during an acute exacerbation, or for life. The plan of care is individualized to the patient.</p>
                                     </div>
                                     <div class="thoughts-boxs" >
                                         <p>TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse and home health therapies if needed.</p>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         </section>   -->
        <!----------------- why-patient-love ------------------>
        <!-- <section class="why-patient-love bg-black">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <div class="why-pt-hd">
                         <h1>Why Do Our Patients Love Us</h1>
                     </div>
                 </div>
                 <div class="why-p-dec-boxs-area">
                     <div class="row justify-content-center">
                         <div class="col-xl-4 col-md-6 col-sm-6 col-12">
                             <div class="why-box" data-aos-duration="100" data-aos="flip-right">
                                 <div class="why-icon">
                                     <img class="why-img" src="assets/images/wb-icon-2.png" alt="">
                                 </div>
                                 <div class="why-det">
                                     <p>The patient has 24/7/365 access to a nurse, and has a primary nurse assigned M-F 8-5 CST </p>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-md-6 col-sm-6 col-12">
                             <div class="why-box" data-aos-duration="100" data-aos="flip-down">
                                 <div class="why-icon">
                                     <img class="why-img"  src="assets/images/wb-icon.png" alt="">
                                 </div>
                                 <div class="why-det">
                                     <p>This feature, in coordination with our proprietary EMR, workflow, and knowledgeable and compassionate nursing team has already saved lives and avoided countless ER visits</p>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-md-6 col-sm-6 col-12">
                             <div class="why-box" data-aos-duration="100" data-aos="flip-left">
                                 <div class="why-icon">
                                     <img class="why-img" src="assets/images/wb-icon-5.png" alt="">
                                 </div>
                                 <div class="why-det">
                                     <p>Provide the patient with peace of mind. They know our professional clinical guidance is in their best interest because we have earned their trust and confidence</p>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-md-6 col-sm-6 col-12">
                             <div class="why-box" data-aos-duration="100" data-aos="fade-right">
                                 <div class="why-icon">
                                     <img class="why-img" src="assets/images/wb-icon-3.png" alt="">
                                 </div>
                                 <div class="why-det">
                                     <p>Our nurses truly care and don’t rush patients or ask repetitive questions that simply check a box</p>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-md-6 col-sm-6 col-12">
                             <div class="why-box" data-aos-duration="100" data-aos="fade-left">
                                 <div class="why-icon">
                                     <img class="why-img" src="assets/images/wb-icon-4.png" alt="">
                                 </div>
                                 <div class="why-det">
                                     <p>We know our patients, so our nurses know when something is “off”, or outside their normal baseline and determine when and what type of intervention is needed</p>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         </section> -->
        <!----------------- equip-mission ------------------>
        <!--
         <section class="equip-sec ">
             <div class="container">
                 <div class="row">
                     <div class="col-12">
                         <div class="equip-main-title">
                             <h2>Equipment</h2>
                         </div>
                         <div class="equip-sec-area">
                             <div class="row">
                                 <div class="col-4">

                                     <div class="equip-box-area">
                                         <div class="equip-box-title-1">
                                             <h1>Medical Grade Devices</h1>
                                         </div>
                                         <div class="equip-nmb">
                                             <img src="assets/images/equip-num-1.png" alt="">
                                         </div>
                                         <div class="equip-img">
                                             <img src="assets/images/equip-1.png" alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-4">
                                     <div class="equip-box-area">
                                         <div class="equip-box-title-1">
                                             <h1>Cellular Based, no app or internet required</h1>
                                         </div>
                                         <div class="equip-nmb">
                                             <img src="assets/images/equip-num-2.png" alt="">
                                         </div>
                                         <div class="equip-img">
                                             <img src="assets/images/equip-2.png" alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-4">
                                     <div class="equip-box-area">
                                         <div class="equip-box-title-1">
                                             <h1>Preprogrammed and ready to use out of the box</h1>
                                         </div>
                                         <div class="equip-nmb">
                                             <img src="assets/images/equip-num-3.png" alt="">
                                         </div>
                                         <div class="equip-img">
                                             <img src="assets/images/equip-3.png" alt="">
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section> -->
        <!----------------- RPM LEVEL&DETAIL CCM ------------------>
        <section class="rpm-detail level-rpm">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="level-of-care">
                            <div class="le-of-care-title">
                                <h2><?php echo getOption('SoltionsSectionTwoHeading'); ?></h2>
                                <p><?php echo getOption('SoltionsSectionTwoSubHeading'); ?></p>
                            </div>
                            <div class="row justify-content-between">
                                <div class="col-xl-4 col-12">
                                    <div class="level-numbers-area">
                                        <div class="level-hd">
                                            <h1><?php echo getOption('SoltionsSectionTwoBoxOneHeading'); ?></h1>
                                        </div>
                                        <div class="level-img">
                                            <img class="img-fluid" src="<?php echo getOptionImage('SoltionsSectionTwoBoxOneImage'); ?>" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-12">
                                    <div class="level-numbers-area">
                                        <div class="level-hd">
                                            <h1><?php echo getOption('SoltionsSectionTwoBoxTwoHeading'); ?></h1>
                                        </div>
                                        <div class="level-img">
                                            <img class="img-fluid" src="<?php echo getOptionImage('SoltionsSectionTwoBoxTwoImage'); ?>" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-12">
                                    <div class="level-numbers-area">
                                        <div class="level-hd">
                                            <h1><?php echo getOption('SoltionsSectionTwoBoxThreeHeading'); ?></h1>
                                        </div>
                                        <div class="level-img">
                                            <img class="img-fluid" src="<?php echo getOptionImage('SoltionsSectionTwoBoxThreeImage'); ?>" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ----------------INTEGRATE-AREA----------------------->
        <section class="integrat-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="equip-main-title">
                            <h2><?php echo getOption('SoltionsSectionThreeMainHeading'); ?></h2>
                        </div>
                        <div class="integrat-title">
                            <h2><?php echo getOption('SoltionsSectionThreeHeading'); ?></h2>
                            <span><?php echo getOption('SoltionsSectionThreeSubHeading'); ?></span>
                            <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p> -->
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="int-rel">
                            <div class="integrate-slider">

                                <?php $sliders = getResults("sliders", ['status' => 1]); ?>
                                <?php foreach ($sliders as $slider): ?>
                                    <div class="integrate-detail-area">
                                        <div class="integrate-detail">
                                            <h2><?php echo $slider->text; ?></h2>
                                            <!-- <img src="assets/images/logo-second.png" alt=""> -->
                                        </div>
                                        <div class="integrate-img">
                                            <!-- <a href="assets/images/integrate-2.png" > -->
                                            <div>
                                                <img class="img-fluid" src="<?php echo getImage('sliders/' . $slider->image); ?>" alt="">
                                            </div>
                                            <!-- <div class="integrate-zoom">
                                            <button onclick="invoice()">
                                                <img class="img-fluid" src="assets/images/zoom.png" alt="">
                                                <p>Zoom-In</p>
                                            </button>
                                        </div> -->
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                            <div class="rel-slider-btns slider-btn">
                                <button class="previous-btn"><i class="fa-solid fa-arrow-left"></i></button>
                                <button class="next-btn"><i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <div class="integrate-detail-area">
                                <div class="integrate-img">
                                    <div class="integrate-img-area mb-3">
                                        <img class="img-fluid" src="<?php echo getOptionImage('SoltionsSectionFourRightImage'); ?>" alt="">
                                    </div>
                                    <a href="https://marketplace.athenahealth.com/product/telemate-health" class="primary-btn w-100 d-block text-center" target="_blank"> Athena Health </a>
                                </div>
                                <div class="integrate-detail">
                                    <span><?php echo getOption('SoltionsSectionFourHeading'); ?></span>
                                    <h2><i class="fa-solid fa-play"></i><?php echo getOption('SoltionsSectionFourPointOne'); ?></h2>
                                    <h2><i class="fa-solid fa-play"></i><?php echo getOption('SoltionsSectionFourPointTwo'); ?></h2>
                                    <h2><i class="fa-solid fa-play"></i><?php echo getOption('SoltionsSectionFourPointThree'); ?></h2>
                                    <h2><i class="fa-solid fa-play"></i><?php echo getOption('SoltionsSectionFourPointFour'); ?></h2>
                                    <div class="integrate-hippa">
                                        <img src="<?php echo getOptionImage('SoltionsSectionFourLeftImage'); ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- <div class="col-12">
      <div class="integrate-detail-area integrate-detail-area-reverse">
              <div class="integrate-img">
                  <a href="assets/images/integrate.png" data-fancybox="group" data-caption="">
                      <div>
                          <img class="img-fluid" src="assets/images/integrate.png" alt="">
                      </div>
                      <div class="integrate-zoom">
                          <button onclick="invoice()">
                              <img class="img-fluid" src="assets/images/zoom.png" alt="">
                              <p>Zoom-In</p>
                          </button>

                      </div>
                  </a>
              </div>
          <div class="integrate-detail">
              <span>Clinical Insights at a Glance</span>
              <h2>Single-Pane Clinic and Patient Overview</h2>
              <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
          </div>
      </div>
      </div>
      <div class="col-12">
          <div class="integrate-detail-area">
              <div class="integrate-detail">
              <span>Clinical Insights at a Glance</span>
              <h2>Single-Pane Clinic and Patient Overview</h2>
              <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
              </div>
              <div class="integrate-img">
                  <a href="assets/images/integrate.png" data-fancybox="group" data-caption="">
                      <div>
                          <img class="img-fluid" src="assets/images/integrate.png" alt="">
                      </div>
                      <div class="integrate-zoom">
                          <button onclick="invoice()">
                              <img class="img-fluid" src="assets/images/zoom.png" alt="">
                              <p>Zoom-In</p>
                          </button>

                      </div>
                  </a>
              </div>
          </div>
      </div> -->
        <!----------------- equip-mission ------------------>
        <!--
      <section class="emr-sec">
          <div class="container">
              <div class="row">
                  <div class="col-12">
                      <div class="equip-main-title">
                          <h2>EMR</h2>
                      </div>
                      <div class="equip-sec-area">
                          <div class="row">
                              <div class="col-4">

                                  <div class="equip-box-area">
                                      <div class="equip-box-title">
                                          <h1>Medical Grade Devices</h1>
                                      </div>
                                      <div class="equip-nmb">
                                          <img src="assets/images/equip-num-1.png" alt="">
                                      </div>
                                      <div class="equip-img">
                                          <img src="assets/images/equip-4.png" alt="">
                                      </div>
                                  </div>
                              </div>
                              <div class="col-4">
                                  <div class="equip-box-area">
                                      <div class="equip-box-title">
                                          <h1>Cellular Based, no app or internet required</h1>
                                      </div>
                                      <div class="equip-nmb">
                                          <img src="assets/images/equip-num-2.png" alt="">
                                      </div>
                                      <div class="equip-img">
                                          <img src="assets/images/equip-5.png" alt="">
                                      </div>
                                  </div>
                              </div>
                              <div class="col-4">
                                  <div class="equip-box-area">
                                      <div class="equip-box-title">
                                          <h1>Preprogrammed and ready to use out of the box</h1>
                                      </div>
                                      <div class="equip-nmb">
                                          <img src="assets/images/equip-num-3.png" alt="">
                                      </div>
                                      <div class="equip-img">
                                          <img src="assets/images/equip-6.png" alt="">
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>         -->
        <!----------------- why-doctor-love ------------------>
        <!-- <section class="doctor-love">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="doc-hd">
                  <h1>Why do doctors love us?</h1>
                  </div>
              </div>
              <div class="col-12">
                  <div class="doc-desc-area">
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-in">NO cost to provider or patient, NO equipment to purchase, NO additional staff required, and NO billing required</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-out">Assists in ACO cost savings and delivers data for annual reporting metrics resulting in increased profitability</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-out ">We dramatically reduce hospitalizations/ED visits and increases PCP billable time/profitability</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-in">Our solution provides patient onboarding, device setup, patient monitoring, ongoing patient communication, and RPM clinical documentation</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-in">TeleMate Health’s licensed nursing staff monitor patients daily, provide direct record access, and provide monthly reporting</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-out">Improves provider -> patient communication and relationship</p>
                      </div>
                      <div class="doc-box-desc">
                          <p data-aos-duration="100" data-aos="zoom-in">Improve patient care between office visits, prioritize office visits or medication adjustments based on patient analytics</p>
                      </div>
                  </div>
              </div>
              <div class="col-12">
                  <div class="doc-desc-area doc-desc-mob-slider">
                      <div class="doc-box-desc">
                          <p >NO cost to provider or patient, NO equipment to purchase, NO additional staff required, and NO billing required</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >Assists in ACO cost savings and delivers data for annual reporting metrics resulting in increased profitability</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >We dramatically reduce hospitalizations/ED visits and increases PCP billable time/profitability</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >Our solution provides patient onboarding, device setup, patient monitoring, ongoing patient communication, and RPM clinical documentation</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >TeleMate Health’s licensed nursing staff monitor patients daily, provide direct record access, and provide monthly reporting</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >Improves provider -> patient communication and relationship</p>
                      </div>
                      <div class="doc-box-desc">
                          <p >Improve patient care between office visits, prioritize office visits or medication adjustments based on patient analytics</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!----------------- why-doctor-love ------------------>
        <!-- <section class="hospital-love bg-black">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="hos-hd">
                  <h1>Why do Hospitals love us?</h1>
                  </div>
              </div>
              <div class="col-12">
                  <div class="hos-desc-area">
                      <div class="hos-box-desc hos-div-1">
                          <div class="hos-box-design-main"></div>
                          <div class="hos-box-design">
                              <p>No equipment or staffing cost to hospital.  </p>
                              <p> Nothing to lose and everything to gain</p>
                          </div>
                      </div>
                      <div class="hos-box-desc hos-div-2">
                          <div class="hos-box-design-main"></div>
                          <div class="hos-box-design">
                              <p>Reduces readmissions saving hospitals $$ millions annually</p>
                          </div>
                      </div>
                      <div class="hos-box-desc hos-div-3">
                          <div class="hos-box-design-main"></div>
                          <div class="hos-box-design">
                              <p>Hospitals can receive a CMS bonus by reducing readmissions and improving quality metrics</p>
                          </div>
                      </div>
                      <div class="hos-box-desc hos-div-4">
                          <div class="hos-box-design-main"></div>
                          <div class="hos-box-design">
                              <p>Increased readmissions negatively impacts staffing and overall care to all hospitalized patients</p>
                          </div>
                      </div>
                      <div class="hos-box-desc hos-div-5">
                          <div class="hos-box-design-main"></div>
                          <div class="hos-box-design">
                              <p>Hospitals are financially penalized for readmissions, but most may not have a viable solution to reduce or prevent them. It’s one of the largest factors in increased healthcare costs</p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!----------------- RPM LEVEL&DETAIL CCM ------------------>
        <!-- <section class="rpm-detail level-rpm">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="rpm-detail-title">
                  <h2>Our proprietary EMR was designed and built specific to this white space of RPM and CCM in healthcare.</h2>
                  </div>
              </div>
              <div class="col-12">
                  <div class="level-of-care">
                  <div class="le-of-care-title">
                      <h2>Level Of care</h2>
                      <p>Patients are grouped by the level of care needed so the nursing team delivers targeted, patient-centered care.</p>
                  </div>
                  <div class="row justify-content-between" >
                      <div class="col-xl-5 col-12">
                          <div class="level-numbers-area">
                              <div class="level-hd">
                              <h1>Level 2</h1>
                              <p>Disease and Medication Management</p>
                              </div>
                              <div class="level-img" >
                              <img class="img-fluid" src="assets/images/level-img-2.png" alt="">
                              </div>
                          </div>
                      </div>
                      <div class="col-xl-5 col-12">
                          <div class="level-numbers-area" >
                              <div class="level-hd">
                              <h1>Level 1</h1>
                              <p>Hospital to Home</p>
                              </div>
                              <div class="level-img">
                              <img class="img-fluid" src="assets/images/level-img-1.png" alt="">
                              </div>
                          </div>
                      </div>
                  </div>
                  </div>
              </div>
              <div class="col-12">
                  <div class="level-of-care">
                      <div class="le-of-care-title">
                          <h2>Setting Reminders</h2>
                          <p>Our aging population often need help remembering time sensitive information</p>
                      </div>
                      <div class="row justify-content-between">
                          <div class="col-xl-5 col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                  <h1>•Medication adherence</h1>
                                  </div>
                                  <div class="level-img" >
                                  <img class="img-fluid" src="assets/images/level-img-2.png" alt="">
                                  </div>
                              </div>
                          </div>
                          <div class="col-xl-5 col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                  <h1>•Vital sign testing</h1>
                                  </div>
                                  <div class="level-img">
                                  <img class="img-fluid" src="assets/images/level-img-1.png" alt="">
                                  </div>
                              </div>
                          </div>
                          <div class="col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                  <h1>•Physician or other healthcare related appointments</h1>
                                  </div>
                                  <div class="level-img" >
                                  <img class="img-fluid" src="assets/images/level-img-3.png" alt="">
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-12">
                  <div class="level-of-care">
                  <div class="le-of-care-title">
                      <h2>Automated Assessment Tools</h2>
                      <p>Our aging population often need help remembering time sensitive information</p>
                  </div>
                  <div class="row justify-content-between">
                      <div class="col-xl-5 col-12">
                          <div class="level-numbers-area">
                              <div class="level-hd">
                                  <h1>•Fall risk assessment</h1>
                              </div>
                              <div class="level-img" >
                                  <img class="img-fluid" src="assets/images/level-img-4.png" alt="">
                              </div>
                          </div>
                      </div>
                      <div class="col-xl-5 col-12">
                          <div class="level-numbers-area">
                              <div class="level-hd">
                                  <h1>•PHQ9</h1>
                              </div>
                              <div class="level-img">
                                  <img class="img-fluid" src="assets/images/level-img-5.png" alt="">
                              </div>
                          </div>
                      </div>
                      <div class="col-12">
                          <div class="level-numbers-area">
                              <div class="level-hd">
                              <h1>•Medication adherence</h1>
                              </div>
                              <div class="level-img" >
                                  <img class="img-fluid" src="assets/images/level-img-6.png" alt="">
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-12">
                  <div class="level-of-care">
                      <div class="le-of-care-title">
                          <h2>Automated EMR Prioritized Nurse Actions:</h2>
                          <p>Our aging population often need help remembering time sensitive information</p>
                      </div>
                      <div class="row justify-content-between">
                          <div class="col-xl-5 col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                      <h1>•Alert calls</h1>
                                      <p>Nurses receive alerts in real time for vital sign readings outside the patient’s set parameters</p>
                                  </div>
                                  <div class="level-img" >
                                      <img class="img-fluid" src="assets/images/level-img-7.png" alt="">
                                  </div>
                              </div>
                          </div>
                          <div class="col-xl-5 col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                      <h1>•Acute care calls</h1>
                                      <p>Frequency of calls are predetermined and scheduled to the patient’s nurse as an assignment to be completed that day</p>
                                  </div>
                                  <div class="level-img">
                                  <img class="img-fluid" src="assets/images/level-img-8.png" alt="">
                                  </div>
                              </div>
                          </div>
                          <div class="col-12">
                              <div class="level-numbers-area">
                                  <div class="level-hd">
                                      <h1>•Monthly check-in calls</h1>
                                      <p>For a holistic view of the patient’s overall wellbeing</p>
                                  </div>
                                  <div class="level-img" >
                                  <img class="img-fluid" src="assets/images/level-img-9.png" alt="">
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!----------------- How does it work? ------------------>
        <!-- <section class="WORK bg-black">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="WORK-box-area">
                  <div class="work-hd">
                      <h2>How does it work?</h2>
                  </div>
                  <div class="row justify-content-center">
                      <div class="col-12">
                          <div class="work-area">
                              <div class="work-arrow1">
                              <div class="work-boxs">
                                  <p>•TeleMate Health’s Transition Coordinator makes initial contact with the patient to explain the program and receive consent​</p>
                              </div>
                              </div>
                              <div class="work-arrow2">
                              <div class="work-boxs">
                                  <p>•TeleMate Health sends appropriate peripherals. Arrives in 2-3 business days</p>
                              </div>
                              </div>
                              <div class="work-arrow3">
                              <div class="work-boxs">
                                  <p>•TeleMate Health is notified via EMR alert once equipment is received. The patient is called for equipment set up and to obtain initial reading</p>
                              </div>
                              </div>

                              <div class="work-arrow4">
                              <div class="work-boxs">
                                  <p>•The CCM team is available to set up any community resources needed; transportation, DME, meals, home health, pharmacy delivery, respite care, etc.</p>
                              </div>
                              </div>
                              <div class="work-arrow5">
                              <div class="work-boxs">
                                  <p>•The daily monitoring nurse makes an introduction and monitoring begins​</p>
                              </div>
                              </div>
                              <div class="work-arrow6">
                              <div class="work-boxs">
                                  <p>•The start of care nurse initiates review of care plan, medication reconciliation, initiation of call frequency and clinical pathway​</p>
                              </div>
                              </div>

                              <div class="work-arrow7">
                              <div class="work-boxs">
                                  <p>•Billing and claims management team - submits and manages claims each month</p>
                              </div>
                              </div>
                              <div class="work-arrow8">
                              <div class="work-boxs">
                                  <p>•IT is available for any equipment concerns</p>
                              </div>
                              </div>
                              <div class="work-arrow9">
                              <div class="work-boxs">
                                  <p>•On-call nursing team available 24/7</p>
                              </div>
                              </div>
                          </div>
                      </div>
                  </div>

                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!----------------- Acute Care Transition ------------------>
        <!-- <section class="acute-care">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="accure-hd">
                      <h1>Acute Care Transition</h1>
                  </div>
              </div>
              <div class="col-xl-6 col-12">
                  <div class="accurate-box-area">
                      <div class="acur-img">
                          <img src="assets/images/acurate-hospital.png" alt="">
                      </div>
                      <div class="acur-det">
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>Order Received</p>
                          </div>
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>TeleMate Health hospital liaison meets with patient, explains service and obtains consent</p>
                          </div>
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>Order Received</p>
                          </div>
                          <div class="acur-para">
                              <span>Most hospital readmissions happen within the first 24-48 hours after discharge. Having the equipment sent home with the patient makes a difference.</span>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-xl-6 col-12">
                  <div class="accurate-box-area">
                      <div class="acur-img">
                          <img src="assets/images/acurate-home.png" alt="">
                      </div>
                      <div class="acur-det">
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>DAY 1: The patient's start of care is completed, initial readings obtained, acute care calls initiated, and clinical pathway begun</p>
                          </div>
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>Medication reconciliation completed and patient education reinforced on new medications. Dosage reminders set as needed</p>
                          </div>
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>The patient is assigned the same daily nurse. Consistency is important to build rapport and trust within the continuum of care</p>
                          </div>
                          <div class="acur-para">
                              <i class="fa-solid fa-plus"></i>
                              <p>The patient is assigned to a CCM team for any community resource needs</p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!----------------- How does it benefit Everyone? ------------------>
        <!-- <section class="benefit-detail">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="WORK-box-area">
                      <div class="benefit-title">
                          <h2>How does it benefit Everyone?</h2>
                          <p>The Math is Simple...</p>
                      </div>
                      <div class="row justify-content-center">
                          <div class="col-12">
                              <div class="benefit-area" >
                                  <div class="work-number1" >
                                      <div class="benefit-boxs">
                                          <p>Reduce patient healthcare costs</p>
                                      </div>
                                  </div>
                                  <div class="work-number2">
                                      <div class="benefit-boxs">
                                          <p>Improved patient to provider communication and clinical outcomes</p>
                                      </div>
                                  </div>
                                  <div class="work-number3">
                                      <div class="benefit-boxs">
                                          <p>Immediate profitability the provider</p>
                                      </div>
                                  </div>
                                  <div class="work-number4">
                                      <div class="benefit-boxs">
                                          <p>Improved quality metrics </p>
                                          <p>=</p>
                                          <p>increased revenue to the provider</p>
                                      </div>
                                  </div>
                                  <div class="work-number5">
                                      <div class="benefit-boxs">
                                          <p>Zero upfront costs for equipment and we assume the loss for any damaged or lost equipment</p>
                                      </div>
                                  </div>
                                  <div class="work-number6">
                                      <div class="benefit-boxs">
                                          <p>No CDI team needed</p>
                                      </div>
                                  </div>
                                  <div class="work-number7">
                                      <div class="benefit-boxs">
                                          <p>TeleMate Health assumes all financial risks and liability of clinical accuracy and Medicare requirements</p>
                                      </div>
                                  </div>
                                  <div class="work-number8">
                                      <div class="benefit-boxs">
                                          <p>Reduced hospital readmissions within 30 days = Average savings >$15k per patient</p>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div class="col-12">
                              <div class="thoughts-area">
                                  <div class="thoughts-boxs">
                                      <p>TeleMate Health can assist with reminders for medications, appointments and vital sign testing</p>
                                  </div>
                                  <div class="thoughts-boxs">
                                      <p>For our aging population of patients, the equipment has been made very simple to use. Plug in, turn on, and no other action is required. There’s no app to download and no screens to navigate. </p>
                                  </div>
                              </div>
                          </div>
                          <div class="col-8">
                              <div class="thoughts-area">
                                  <div class="thoughts-boxs">
                                      <p>The patient can have TeleMate Health’s service during an acute exacerbation, or for life. The plan of care is individualized to the patient.</p>
                                  </div>
                                  <div class="thoughts-boxs">
                                      <p>TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse and home health therapies if needed.</p>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
        <!------------------- WEB-IMPROVEMENT-------------------->
        <!-- <section class="web-improvment">
      <div class="container">
          <div class="row align-items-center">
              <div class="col-12">
                  <div class="improve-title">
                      <h3>What Are The Benefits Of Remote Patient Monitoring (RPM)</h3>
                  </div>
              </div>
              <div class="col-xl-6 col-12">
                  <div class="company-details-area">
                      <div class="com-wel-p">
                          <p>Benefits</p>
                      </div>
                      <div class="com-title text-color-white">
                          Personal Benefits Of (RPM)
                      </div>
                      <div class="com-para ">
                          <p class="text-color-white">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                      </div>
                      <div class="com-btn">
                          <a class="primary-btn" href="#">Read More</a>
                      </div>
                  </div>
              </div>
              <div class="col-xl-6 col-12">
                  <div class="com-vedio-area">
                      <div class="com-vedio mx-5">
                          <img class="img-fluid" src="assets/images/rpm-back-1.png" alt="">
                      </div>
                      <div class="rpm-count-img">
                          <img src="assets/images/1.png" alt="">
                      </div>
                  </div>
              </div>
          </div>
          <div class="row align-items-center reverse">
              <div class="col-xl-6 col-12">
                  <div class="com-vedio-area">
                      <div class="com-vedio mx-5">
                          <img class="img-fluid" src="assets/images/rpm-back-2.png" alt="">
                      </div>
                      <div class="rpm-count-img">
                          <img src="assets/images/2.png" alt="">
                      </div>
                  </div>
              </div>
              <div class="col-xl-6 col-12">
                  <div class="company-details-area">
                      <div class="com-wel-p">
                          <p>Benefits</p>
                      </div>
                      <div class="com-title text-color-white">
                          Financial Benefits Of (RPM)
                      </div>
                      <div class="com-para ">
                          <p class="text-color-white">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                      </div>
                      <div class="com-btn">
                          <a class="primary-btn" href="#">Read More</a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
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
        <!---------------------------APPOINTMENT------------------------------>
        <!-- <section>
      <div class="container">
          <div class="row justify-content-center">
              <div class="col-lg-10 col-12">
                  <div class="appointment-area">
                      <div class="appoint-title">
                          <h1>ready to take first step?</h1>
                          <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it</p>
                      </div>
                      <div class="apoint-btn">
                          <a class="primary-btn" href="#">Schedule An appointment</a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </section> -->
    </div>
    <div id="Chronic" data-tab-content class=" feature-area">
        <!----------------- RPM-DETAIL ------------------>
        <section class="rpm-detail rpm-circle">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12">
                        <div class="company-details-area">
                            <div class="com-wel-p">
                                <p>Remote Patient Monitoring (RPM)</p>
                            </div>
                            <div class="com-title">
                                The Best Remote Patient Monitoring (RPM) Platform Just Got Even Better
                            </div>
                            <div class="com-para">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                            </div>
                            <div class="com-btn">
                                <a class="primary-btn" href="#">Request A Demo</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="com-vedio-area">
                            <div class="com-vedio">
                                <img class="img-fluid" src="assets/images/rpm-2.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
        </section>
        <!----------------- patient-love-thoughts ------------------>
        <section class="thoughts">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="thoughts-box-area">
                            <div class="thought-hd">
                                <h2>Why Do Patients Love Us</h2>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-8">
                                    <div class="thoughts-area">
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                            <p>We offer blood pressure cuffs, pulse oximeters, scales and glucometers. We also have plans for future equipment to be added.</p>
                                        </div>
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                            <p>The patient has the same TeleMate Health nurse day-to-day. This continuity of care builds trust and patients are more likely to contact their nurse with questions or when reassurance is needed. </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-11">
                                    <div class="thoughts-area">
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                            <p>The patient’s vital sign readings are received in real time. We triage readings and call patients as needed. We trend results for a comprehensive report to the patient's providers.</p>
                                        </div>
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                            <p>TeleMate Health views the patient holistically and meets them where they are in their healthcare journey. </p>
                                            <p>We integrate with the patient’s current healthcare team, closing in any gaps that may exist.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="thoughts-area">
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                            <p>We provide medication and disease management for both patient and family. Reinforced education improves adherence to the provider's plan of care.</p>
                                        </div>
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                            <p>We can help coordinate pharmacy delivery, food needs, medical equipment, DME, transportation, caregiver assistance and appointments. </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="thoughts-area">
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                            <p>TeleMate Health can assist with reminders for medications, appointments and vital sign testing</p>
                                        </div>
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                            <p>For our aging population of patients, the equipment has been made very simple to use. Plug in, turn on, and no other action is required. There’s no app to download and no screens to navigate. </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="thoughts-area">
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-right">
                                            <p>The patient can have TeleMate Health’s service during an acute exacerbation, or for life. The plan of care is individualized to the patient.</p>
                                        </div>
                                        <div class="thoughts-boxs" data-aos-duration="100" data-aos="fade-left">
                                            <p>TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse and home health therapies if needed.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!----------------- patient-love-thoughts ------------------>
        <section class="thoughts-slider">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="thoughts-box-area-slider">
                            <div class="thought-hd">
                                <h2>Why Do Patients Love Us</h2>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12">
                                    <div class="thoughts-area thoughts-slider-area">
                                        <div class="thoughts-boxs">
                                            <p>We offer blood pressure cuffs, pulse oximeters, scales and glucometers. We also have plans for future equipment to be added.</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>The patient has the same TeleMate Health nurse day-to-day. This continuity of care builds trust and patients are more likely to contact their nurse with questions or when reassurance is needed. </p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>The patient’s vital sign readings are received in real time. We triage readings and call patients as needed. We trend results for a comprehensive report to the patient's providers.</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>TeleMate Health views the patient holistically and meets them where they are in their healthcare journey. </p>
                                            <p>We integrate with the patient’s current healthcare team, closing in any gaps that may exist.</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>We provide medication and disease management for both patient and family. Reinforced education improves adherence to the provider's plan of care.</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>We can help coordinate pharmacy delivery, food needs, medical equipment, DME, transportation, caregiver assistance and appointments. </p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>TeleMate Health can assist with reminders for medications, appointments and vital sign testing</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>For our aging population of patients, the equipment has been made very simple to use. Plug in, turn on, and no other action is required. There’s no app to download and no screens to navigate. </p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>The patient can have TeleMate Health’s service during an acute exacerbation, or for life. The plan of care is individualized to the patient.</p>
                                        </div>
                                        <div class="thoughts-boxs">
                                            <p>TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse and home health therapies if needed.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!------------------- WEB-IMPROVEMENT-------------------->
        <section class="web-improvment bg-dark-blue">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="improve-title">
                            <h3>Real-time Improved Outcomes & Cost Savings</h3>
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6  col-sm-6 col-12">
                        <div class="improve-icon">
                            <i class="fa-solid fa-bed-pulse"></i>
                            <h2>1000+ Satisfied Clients</h2>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6  col-sm-6 col-12">
                        <div class="improve-icon">
                            <i class="fa-solid fa-house-medical"></i>
                            <h2>1000+ Hospitals Neglected</h2>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6  col-sm-6 col-12">
                        <div class="improve-icon">
                            <i class="fa-solid fa-shield"></i>
                            <h2>$500k Medical Relief</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!---------------------HELP-DESCRIPTION ---------------->
        <section class="help-description mg-200">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-12">
                        <div class="slider-btn-area">
                            <div class="case-study-slider-2">
                                <div class="slider-img-area">
                                    <!-- <div class="slider-img">
      <img class="img-fluid" src="assets/images/slider-img.png" alt="">
      <div class="slider-vedio-btn">
          <button><i class="fa-solid fa-play"></i></button>
          <p>Watch Video</p>
      </div>
      </div> -->
                                    <div class="slider-detail-area">
                                        <div class="slider-title">
                                            <span>Testimonials</span>
                                            <h2>Our nurses provide reassurance to patients. Many patients just need to speak with a nurse to ask questions in order to gain clarity or assistance to prevent an ER visit or acute admission.</h2>
                                            <p>A patient was discharged home from the hospital after a mastectomy with JP drain intact. The patient called her nurse panicked that there was very little drainage in the bulb. After a series of questions, the nurse identified that the amount of drainage was appropriate, the bulb still compressed, and color of drainage WNL. The nurse encouraged the patient to rest and call again if needed. The patient’s recovery went well, and a hospital readmission was avoided because the patient’s concern was alleviated.</p>
                                        </div>
                                        <div class="slider-btn-explore">
                                            <a class="primary-btn" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-img-area">
                                    <!-- <div class="slider-img">
      <img class="img-fluid" src="assets/images/slider-img.png" alt="">
      <div class="slider-vedio-btn">
          <button><i class="fa-solid fa-play"></i></button>
          <p>Watch Video</p>
      </div>
      </div> -->
                                    <div class="slider-detail-area">
                                        <div class="slider-title">
                                            <span>Testimonials</span>
                                            <h2>Our nurses provide reassurance to patients. Many patients just need to speak with a nurse to ask questions in order to gain clarity or assistance to prevent an ER visit or acute admission.</h2>
                                            <p>A patient was discharged home from the hospital after a mastectomy with JP drain intact. The patient called her nurse panicked that there was very little drainage in the bulb. After a series of questions, the nurse identified that the amount of drainage was appropriate, the bulb still compressed, and color of drainage WNL. The nurse encouraged the patient to rest and call again if needed. The patient’s recovery went well, and a hospital readmission was avoided because the patient’s concern was alleviated.</p>
                                        </div>
                                        <div class="slider-btn-explore">
                                            <a class="primary-btn" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-img-area">
                                    <!-- <div class="slider-img">
      <img class="img-fluid" src="assets/images/slider-img.png" alt="">
      <div class="slider-vedio-btn">
          <button><i class="fa-solid fa-play"></i></button>
          <p>Watch Video</p>
      </div>
      </div> -->
                                    <div class="slider-detail-area">
                                        <div class="slider-title">
                                            <span>Testimonials</span>
                                            <h2>Our nurses provide reassurance to patients. Many patients just need to speak with a nurse to ask questions in order to gain clarity or assistance to prevent an ER visit or acute admission.</h2>
                                            <p>A patient was discharged home from the hospital after a mastectomy with JP drain intact. The patient called her nurse panicked that there was very little drainage in the bulb. After a series of questions, the nurse identified that the amount of drainage was appropriate, the bulb still compressed, and color of drainage WNL. The nurse encouraged the patient to rest and call again if needed. The patient’s recovery went well, and a hospital readmission was avoided because the patient’s concern was alleviated.</p>
                                        </div>
                                        <div class="slider-btn-explore">
                                            <a class="primary-btn" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-img-area">
                                    <!-- <div class="slider-img">
      <img class="img-fluid" src="assets/images/slider-img.png" alt="">
      <div class="slider-vedio-btn">
          <button><i class="fa-solid fa-play"></i></button>
          <p>Watch Video</p>
      </div>
      </div> -->
                                    <div class="slider-detail-area">
                                        <div class="slider-title">
                                            <span>Testimonials</span>
                                            <h2>Our nurses provide reassurance to patients. Many patients just need to speak with a nurse to ask questions in order to gain clarity or assistance to prevent an ER visit or acute admission.</h2>
                                            <p>A patient was discharged home from the hospital after a mastectomy with JP drain intact. The patient called her nurse panicked that there was very little drainage in the bulb. After a series of questions, the nurse identified that the amount of drainage was appropriate, the bulb still compressed, and color of drainage WNL. The nurse encouraged the patient to rest and call again if needed. The patient’s recovery went well, and a hospital readmission was avoided because the patient’s concern was alleviated.</p>
                                        </div>
                                        <div class="slider-btn-explore">
                                            <a class="primary-btn" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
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
                            <h2 class="text-color-black">Real-time Improved Outcomes & Cost Savings</h2>
                            <p class="text-color-black">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p>100</p>
                            </div>
                            <div class="calc-title">
                                <h1>Net Promoter Score</h1>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p>100%</p>
                            </div>
                            <div class="calc-title">
                                <h1>Readmission Reduction</h1>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="remote-calculation-area">
                            <div class="calc-icon">
                                <p>100</p>
                            </div>
                            <div class="calc-title">
                                <h1>Cost of Care Reduction</h1>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!---------------------------APPOINTMENT------------------------------>
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-12">
                        <div class="appointment-area">
                            <div class="appoint-title">
                                <h1>ready to take first step?</h1>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it</p>
                            </div>
                            <div class="apoint-btn">
                                <a class="primary-btn" href="#">Schedule An appointment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<?php
include 'footer.php'
?>





<script>

</script>