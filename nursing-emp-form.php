<?php
session_start();
include 'header.php'
?>

<main>

    <!-- <section class="become-client-bnner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                             Employment Application
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <form id="patientform" action="backend/nursing-emp-form.php" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-12">

                        <div class="mt-5">
                            <?php if ($_SESSION['success_message']): ?>
                                <div class="alert alert-success" role="alert">
                                    <?php echo $_SESSION['success_message']; ?>
                                </div>
                            <?php elseif ($_SESSION['error_message']): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $_SESSION['error_message']; ?>
                                </div>
                            <?php endif;?>
                        </div>

                        <div class="form-title">
                            <h1>NURSING</h1>
                        </div>
                        <div class="rpm-form-deatil border-none form-step js-step step-one current-step" id="step-1">
                            <div class="pate-det flex-column">
                                <div class="petient-title">
                                    <h2>Required Document*</h2>
                                </div>
                                <div class="req-f-table">
                                    <div class="overflow-table">
                                        <div class="col-12">
                                            <div class="table-parent">
                                                <table
                                                    class="datatables-ajax table-responsive table-stripe table"
                                                    id="orders-table">
                                                    <thead>
                                                        <tr class="tbl-head">
                                                        <th></th>
                                                        <th class="bg-gray">Attached</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="comm-report-tbl">
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">Resume</td>
                                                            <fieldset id="group1">
                                                                <td><input type="radio" name="required_document_resume" value="Resume"></td>
                                                            </fieldset>

                                                        </tr>
                                                        <tr class="odd active-tr">
                                                            <td class="sorting_1 bg-gray">Drivers License</td>
                                                            <fieldset id="group2">
                                                                <td><input type="radio" name="required_document_drivers_license" value="Drivers License"></td>
                                                            </fieldset>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <form method="post" class="file-uploader" action="" enctype="multipart/form-data"> -->
                                <div class="file-uploader__message-area">
                                    <p>File Upload</p>
                                </div>
                                <div class="file-chooser">
                                    <input id="file-upl" class="file-chooser__input" type="file" name="files[]" multiple>
                                </div>
                                <label class="file-uploader__submit-button" for="file-upl">
                                    <div class="uploder-css">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <h2>BROWSE FILE</h2>
                                        <P>Drag And Drop File Here</P>
                                    </div>
                                </label>
                            <!-- </form> -->
                            <div class="pate-det flex-column">
                                <div class="petient-title">
                                    <h2>Optional Documents:*</h2>
                                </div>
                                <div class="req-f-table">
                                    <div class="overflow-table">
                                        <div class="col-12">
                                            <div class="table-parent">
                                                <table
                                                    class="datatables-ajax table-responsive table-stripe table"
                                                    id="orders-table">
                                                    <thead>
                                                        <tr class="tbl-head">
                                                        <th></th>
                                                        <th class="bg-gray">Attached</th>
                                                        <th class="bg-gray">Not Attached</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="comm-report-tbl">
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">Cover Letter</td>
                                                            <fieldset id="group1">
                                                                <td><input type="radio" value="Attached" name="cover_letter" ></td>
                                                                <td><input type="radio" value="Not Attached" name="cover_letter"></td>
                                                            </fieldset>

                                                        </tr>
                                                        <tr class="odd active-tr">
                                                            <td class="sorting_1 bg-gray">Licensure</td>
                                                            <fieldset id="group2">
                                                                <td><input type="radio" value="Attached" name="Licensure"></td>
                                                                <td><input type="radio" value="Not Attached" name="Licensure"></td>
                                                            </fieldset>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title w-100">
                                    <h2>Applicant Name*</h2>
                                    <div class="doble-input">
                                        <div class="petient-input-1 input-width-50">
                                        <input type="text" name="applicant_first_name" required class="required-input">
                                            <p>First Name</p>
                                        </div>
                                        <div class="petient-input-1 input-width-50">
                                            <input type="text" required name="applicant_last_name" class="required-input">
                                            <p>Last Name</p>
                                        </div>
                                        <!-- <div class="petient-input-1 pet-small-input">
                                            <input type="text">
                                            <p>Credential</p>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title petient-input-1">
                                    <h2>Applicant Phone Number*</h2>
                                    <input type="tel" required name="applicant_phone_number" class="required-input" id="phoneNumber"  maxlength="12">
                                    <div class="sign-para">
                                        <p>Please enter a valid phone number.</p>
                                    </div>
                                </div>
                                <div class="petient-title petient-input-1">
                                    <h2>Applicant Email</h2>
                                    <input type="email" required name="applicant_email" class="required-input">
                                    <div class="sign-para">
                                        <p>example@example.com</p>
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Type of Licensure*</h2>
                                    <select required class="form-select required-input" name="type_of_licensure" id="stateSelect" aria-label="Default select example" onchange="updateLicensureClasses()">
                                        <option value="">Please Select</option>
                                        <option value="MD">MD</option>
                                        <option value="Nurse Practitioner">Nurse Practitioner</option>
                                        <option value="Physician Assistant">Physician Assistant</option>
                                        <option value="RN, BSN">RN, BSN</option>
                                        <option value="RN, ASN">RN, ASN</option>
                                        <option value="LPN/LVN">LPN/LVN</option>
                                        <option value="Paramedic/EMT">Paramedic/EMT</option>
                                        <option value="Non-Clinical">Non - Clinical</option>
                                    </select>
                                </div>
                                <div class="petient-title Licensure">
                                    <h2>Certifications</h2>
                                    <select class="form-select" multiple name="Certifications" aria-label="Default select example">
                                        <option value="BLS">BLS</option>
                                        <option value="ACLS">ACLS</option>
                                        <option value="Internal-Medicine-(MD)">Internal Medicine (MD)</option>
                                        <option value="A-GNP">A-GNP Adult-Gerontology Primary Care Nurse Practitioner</option>
                                        <option value="ACCNS-AG">ACCNS-AG Clinical Nurse Specialist; Wellness through Acute Care (Adult-Gerontology)</option>
                                        <option value="ACHPN">ACHPN Advanced Certified Hospice and Palliative Nurse</option>
                                        <option value="ACNP-BC">ACNP-BC Acute Care Nurse Practitioner</option>
                                        <option value="ACNPC">ACNPC Acute Care NP - Adult </option>
                                        <option value="ACNPC-AG">ACNPC-AG Acute Care Nurse Practitioner (Adult-Gerontology)</option>
                                        <option value="ACNS-BC">ACNS-BC Adult Health Clinical Nurse Specialist</option>
                                        <option value="ADM-BC">ADM-BC Advanced Diabetes Management</option>
                                        <option value="AE-C">AE-C Certified Asthma Educator</option>
                                        <option value="AGACNP-BC">AGACNP-BC Adult-Gerontology Acute Care Nurse Practitioner</option>
                                        <option value="AGCNS-BC">AGCNS-BC Adult-Gerontology Clinical Nurse Specialist</option>
                                        <option value="AGPCNP-BC">AGPCNP-BC Adult-Gerontology Primary Care Nurse Practitioner</option>
                                        <option value="AHN-BC">AHN-BC Advanced Holistic Nurse, Board Certified</option>
                                        <option value="AMB-BC">AMB-BC Ambulatory Care Nursing</option>
                                        <option value="ANP-BC">ANP-BC Adult Nurse Practitioner</option>
                                        <option value="AOCNP">AOCNP Advanced Oncology Certified Nurse Practitioner</option>
                                        <option value="APHN-BC">APHN-BC Advanced Practice Holistic Nurse</option>
                                        <option value="AWCC">AWCC Advanced Wound Care Certified</option>
                                        <option value="BC-ADM">BC-ADM Board Certified-Advanced Diabetes Management</option>
                                        <option value="CARN">CARN Certified Addictions Registered Nurse</option>
                                        <option value="CARN-AP">CARN-AP Certified Addictions Registered Nurse - Advanced Practice</option>
                                        <option value="CBHC">CBHC Correctional Behavioral Health Certification</option>
                                        <option value="CCCN">CCCN Certified Continence Care Nurse</option>
                                        <option value="CCCN-AP">CCCN-AP Certified Continence Care Nurse-Advanced Practice</option>
                                        <option value="CCNS">CCNS Acute/Critical Care Clinical Nurse Specialist - Adult</option>
                                        <option value="CCRN-E">CCRN-E Tele-ICU Acute/Critical Care Nursing (Adult)</option>
                                        <option value="CCRN-K">CCRN-K Acute/Critical Care Knowledge Professional (Adult, Pediatric &amp; Neonatal)</option>
                                        <option value="CCCTM">CCCTM Certified in Care Coordination and Transition Management</option>
                                        <option value="CD-LPN/CD-LVN">CD-LPN/CD-LVN Certified Dialysis Licensed Practical/Vocational Nurse</option>
                                        <option value="CDCES">CDCES Certified Diabetes Care and Education Specialist</option>
                                        <option value="CDE">CDE Certified Diabetes Educator</option>
                                        <option value="CDN">CDN Certified Dialysis Nurse</option>
                                        <option value="CEN">CEN Certified Emergency Nurse</option>
                                        <option value="CENP">CENP Certified in Executive Nursing Practice</option>
                                        <option value="CFCN">CFCN Certified Foot Care Nurse</option>
                                        <option value="CFPN">CFPN Certified Foundational Perioperative Nurse</option>
                                        <option value="CGRN">CGRN Certified Gastroenterology Registered Nurse</option>
                                        <option value="CHFN">CHFN Certified Heart Failure Nurse</option>
                                        <option value="CHFN-K">CHFN-K Non-Clinical Heart Failure Nurse</option>
                                        <option value="CHPCA">CHPCA Certified Hospice and Palliative Care Administrator</option>
                                        <option value="CHPLN">CHPLN Certified Hospice and Palliative Licensed Nurse</option>
                                        <option value="CHPN">CHPN Certified Hospice and Palliative Nurse</option>
                                        <option value="CHPNA">CHPNA Certified Hospice and Palliative Nursing Assistant</option>
                                        <option value="CHPPN">CHPPN Certified Hospice and Palliative Pediatric Nurse</option>
                                        <option value="CHSA">CHSA Certified Health Service Administrator</option>
                                        <option value="CIC">CIC Certified in Infection Control</option>
                                        <option value="CM">CM Occupational Health Nursing Case Management</option>
                                        <option value="CMC">CMC Cardiac Medicine (Adult)</option>
                                        <option value="CMCN">CMCN Certification in Managed Care Nursing</option>
                                        <option value="CMGT-BC">CMGT-BC Nursing Case Management Certification</option>
                                        <option value="CMSRN">CMSRN Certified Medical-Surgical Registered Nurse</option>
                                        <option value="CNAMB">CNAMB Certified Ambulatory Surgery Nurse</option>
                                        <option value="CNE">CNE Certified Nurse Educator</option>
                                        <option value="CNE-cl">CNE-cl Certified Academic Clinical Nurse Educator</option>
                                        <option value="CNL">CNL Clinical Nurse Leader</option>
                                        <option value="CNML">CNML Nurse Manager and Leader</option>
                                        <option value="CNN">CNN Certified Nephrology Nurse</option>
                                        <option value="CNN-NP">CNN-NP Certified Nephrology Nurse-Nurse Practitioner</option>
                                        <option value="CNOR">CNOR Certified Perioperative Nurse</option>
                                        <option value="CNS-BC">CNS-BC Clinical Nurse Specialist, Core</option>
                                        <option value="CNS-CP">CNS-CP Certified Clinical Nurse Specialist Perioperative</option>
                                        <option value="COHN">COHN Certified Occupational Health Nurse</option>
                                        <option value="COHN-S">COHN-S Certified Occupational Health Nurse-Specialist</option>
                                        <option value="CORLN">CORLN Certified Otorhinolaryngology Nurse</option>
                                        <option value="CPHQ">CPHQ Certified Professional in Healthcare Quality</option>
                                        <option value="CPHRM">CPHRM Certified Professional in Healthcare Risk Management</option>
                                        <option value="CRNI">CRNI Certified Registered Nurse Infusion</option>
                                        <option value="CRNO">CRNO Certification for Registered Nurses of Ophthalmology</option>
                                        <option value="CRRN">CRRN Certified Rehabilitation Registered Nurse</option>
                                        <option value="CSC">CSC Cardiac Surgery (Adult)</option>
                                        <option value="CTRN">CTRN Certified Transport Registered Nurse</option>
                                        <option value="CUNP">CUNP Certified Urologic Nurse Practitioner</option>
                                        <option value="CURN">CURN Certified Urologic Registered Nurse</option>
                                        <option value="CV-BC">CV-BC Cardiac Vascular Nursing Certification</option>
                                        <option value="CWCA">CWCA Certified Wound Care Associate</option>
                                        <option value="CWCN">CWCN Certified Wound Care Nurse</option>
                                        <option value="CWCN-AP">CWCN-AP Certified Wound Care Nurse-Advanced Practice</option>
                                        <option value="CWOCN">CWOCN Certified Wound Ostomy Continence Nurse</option>
                                        <option value="CWOCN-AP">CWOCN-AP Certified Wound Ostomy Continence Nurse-Advanced Practice</option>
                                        <option value="CWON">CWON Certified Wound Ostomy Nurse</option>
                                        <option value="CWON-AP">CWON-AP Certified Wound Ostomy Nurse-Advanced Practice</option>
                                        <option value="CWS">CWS Certified Wound Specialist</option>
                                        <option value="ENP-BC">ENP-BC Emergency Nurse Practitioner (specialty certification)</option>
                                        <option value="FNP-BC">FNP-BC Family Nurse Practitioner</option>
                                        <option value="FNP-C">FNP-C Family Nurse Practitioner</option>
                                        <option value="GERO-BC">GERO-BC Gerontological Nursing Certification</option>
                                        <option value="GNP-BC">GNP-BC Gerontological Nurse Practitioner</option>
                                        <option value="HN-BC">HN-BC Holistic Nurse, Board Certified</option>
                                        <option value="HNB-BC">HNB-BC Holistic Baccalaureate Nurse, Board Certified</option>
                                        <option value="HWNC-BC">HWNC-BC Health and Wellness Nurse Coach, Board Certified</option>
                                        <option value="LNCC">LNCC Legal Nurse Consultant Certified</option>
                                        <option value="MEDSURG-BC">MEDSURG-BC Medical-Surgical Nursing Certification</option>
                                        <option value="MWC">MWC Medical Writer Certified</option>
                                        <option value="NC-BC">NC-BC Nurse Coach, Board Certified</option>
                                        <option value="NE-BC">NE-BC Nurse Executive</option>
                                        <option value="NEA-BC">NEA-BC Nurse Executive, Advanced</option>
                                        <option value="NHDP-BC">NHDP-BC National Healthcare Disaster Certification</option>
                                        <option value="NI-BC">NI-BC Informatics Nursing Certification</option>
                                        <option value="NP-C">NP-C Adult Nurse Practitioner</option>
                                        <option value="NPD-BC">NPD-BC Nursing Professional Development Certification</option>
                                        <option value="NPDA-BC">NPDA-BC Nursing Professional Development Advanced - Board Certified</option>
                                        <option value="OCN">OCN Oncology Certified Nurse</option>
                                        <option value="OCNS-C">OCNS-C Orthopaedic Clinical Nurse Specialist - Certified</option>
                                        <option value="OMS">OMS Ostomy Management Specialist</option>
                                        <option value="ONC">ONC Orthopaedic Nurse Certified</option>
                                        <option value="ONP-C">ONP-C Orthopaedic Nurse Practitioner-Certified</option>
                                        <option value="PCCN">PCCN Progressive Care Nursing (Adult)</option>
                                        <option value="PCCN-K">PCCN-K Progressive Care Knowledge Professional (Adult)</option>
                                        <option value="PHCNS-BC">PHCNS-BC Public/Community Health Clinical Nurse Specialist </option>
                                        <option value="PHNA-BC">PHNA-BC Public Health Nursing, Advanced</option>
                                        <option value="PMGT-BC">PMGT-BC Pain Management Nursing Certification</option>
                                        <option value="PMH-BC">PMH-BC Psychatric-Mental Health Nursing Certification</option>
                                        <option value="PMHCNS-BC">PMHCNS-BC Adult Psychiatric-Mental Health Clinical Nurse Specialist</option>
                                        <option value="PMHNP-BC">PMHNP-BC Adult Psychiatric-Mental Health Nurse Practitioner</option>
                                        <option value="RN-BC-Certified Vascular Nurse ">RN-BC Certified Vascular Nurse </option>
                                        <option value="RN-BC-College Health Nursing ">RN-BC College Health Nursing </option>
                                        <option value="RN-BC-Community Health Nursing ">RN-BC Community Health Nursing </option>
                                        <option value="RN-BC-Faith Community Nursing">RN-BC Faith Community Nursing</option>
                                        <option value="RN-BC-General Nursing, Practice ">RN-BC General Nursing, Practice </option>
                                        <option value="RN-BC-Hemostasis Nursing">RN-BC Hemostasis Nursing</option>
                                        <option value="RN-BC-Home Health Nursing">RN-BC Home Health Nursing</option>
                                        <option value="RN-BC-Rheumatology Nursing">RN-BC Rheumatology Nursing</option>
                                        <option value="SCRN">SCRN Stroke Certified Registered Nurse</option>
                                        <option value="WCC">WCC Wound Care Certified</option>
                                        <option value="WHNP-BC">WHNP-BC Women’s Health Care Nurse Practitioner</option>
                                        <option value="Other">Other</option>
                                        <option value="None">None</option>
                                    </select>
                                    <p class="mt-0">("Ctrl" + click to select muliple)</p>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title Licensure">
                                    <h2>State of Licensure</h2>
                                    <select class="form-select" name="state_of_licensure" aria-label="Default select example">
                                        <option value="">Please Select</option>
                                        <option value="Alabama">Alabama</option>
                                        <option value="Alaska">Alaska</option>
                                        <option value="Arizona">Arizona</option>
                                        <option value="Arkansas">Arkansas</option>
                                        <option value="California">California</option>
                                        <option value="Colorado">Colorado</option>
                                        <option value="Connecticut">Connecticut</option>
                                        <option value="Delaware">Delaware</option>
                                        <option value="Florida">Florida</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Hawaii">Hawaii</option>
                                        <option value="Idaho">Idaho</option>
                                        <option value="Illinois">Illinois</option>
                                        <option value="Indiana">Indiana</option>
                                        <option value="Iowa">Iowa</option>
                                        <option value="Kansas">Kansas</option>
                                        <option value="Kentucky">Kentucky</option>
                                        <option value="Louisiana">Louisiana</option>
                                        <option value="Maine">Maine</option>
                                        <option value="Maryland">Maryland</option>
                                        <option value="Massachusetts">Massachusetts</option>
                                        <option value="Michigan">Michigan</option>
                                        <option value="Minnesota">Minnesota</option>
                                        <option value="Mississippi">Mississippi</option>
                                        <option value="Missouri">Missouri</option>
                                        <option value="Montana">Montana</option>
                                        <option value="Nebraska">Nebraska</option>
                                        <option value="Nevada">Nevada</option>
                                        <option value="New Hampshire">New Hampshire</option>
                                        <option value="New Jersey">New Jersey</option>
                                        <option value="New Mexico">New Mexico</option>
                                        <option value="New York">New York</option>
                                        <option value="North Carolina">North Carolina</option>
                                        <option value="North Dakota">North Dakota</option>
                                        <option value="Ohio">Ohio</option>
                                        <option value="Oklahoma">Oklahoma</option>
                                        <option value="Oregon">Oregon</option>
                                        <option value="Pennsylvania">Pennsylvania</option>
                                        <option value="Rhode Island">Rhode Island</option>
                                        <option value="South Carolina">South Carolina</option>
                                        <option value="South Dakota">South Dakota</option>
                                        <option value="Tennessee">Tennessee</option>
                                        <option value="Texas">Texas</option>
                                        <option value="Utah">Utah</option>
                                        <option value="Vermont">Vermont</option>
                                        <option value="Virginia">Virginia</option>
                                        <option value="Washington">Washington</option>
                                        <option value="West Virginia">West Virginia</option>
                                        <option value="Wisconsin">Wisconsin</option>
                                        <option value="Wyoming">Wyoming</option>
                                        <option value="Non-Clinical">Non-Clinical</option>
                                    </select>
                                </div>
                                <div class="petient-title Licensure">
                                    <h2>License Number</h2>
                                    <div class="petient-input-1">
                                       <input type="number" name="license_number">
                                    </div>
                                </div>
                            </div>
                            <!-- <h1>Please share anything you would like us to know that is not in your resume.</h1> -->
                            <textarea id="myTextarea" name="please_share_anything_you_would_like_us_to_know_that_is_not_in_your_resume"></textarea>
                            <div class="petient-title mt-2">
                                <h2 class="radio-title-width">How were you referred to us:</h2>
                                <fieldset  id="group100" class="pet-radio d-block">
                                    <div class="pet-radio-input w-100"> <input id="our-website" class="refer-input" type="radio" value="our_website" name="How_were_you_referred_to_us"> <label for="our-website">Our website</label> </div>
                                    <div class="pet-radio-input w-100"><input id="faceBook" class="refer-input" type="radio" value="FaceBook" name="How_were_you_referred_to_us"> <label for="faceBook">FaceBook</label> </div>
                                    <div class="pet-radio-input w-100"><input id="employee-referral" class="refer-input" type="radio" value="employee_referral" name="How_were_you_referred_to_us"> <label for="employee-referral">Employee referral</label> </div>
                                    <div class="pet-radio-input w-100"><input id="professional-reference" class="refer-input" type="radio" value="professional_reference" name="How_were_you_referred_to_us"> <label for="professional-reference">Professional Referral</label> </div>
                                    <div class="pet-radio-input w-100"><input id="linkedIn" class="refer-input" type="radio" value="linkedIn" name="How_were_you_referred_to_us"> <label for="linkedIn">LinkedIn</label> </div>
                                    <div class="pet-radio-input w-100"><input id="other" class="refer-input" type="radio" value="Other" name="How_were_you_referred_to_us"> <label for="other">Other</label> </div>
                                </fieldset>
                            </div>
                            <div class="refered-input-area">
                                <input class="refered-input" placeholder="Please type another option here" id="" type="text" value="" name="">
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Professional Reference</h2>
                                     <textarea name="" id=""></textarea>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Personal Reference</h2>
                                     <textarea name="" id=""></textarea>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Are you authorized to work in the U.S. on an unrestricted basis?*</h2>
                                    <fieldset  id="group100" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes" type="radio" value="Yes" name="are_you_authorized_to_work_in_the_us_on_an_unrestricted_basis"> <label for="yes">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no" type="radio" value="No" name="are_you_authorized_to_work_in_the_us_on_an_unrestricted_basis"> <label for="no">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Are you legally eligible to work in the country in which this position is located?*</h2>
                                    <fieldset id="group101" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-1" type="radio" value="Yes" name="are_you_legally_eligible_to_work_in_the_country_in_which_this_position_is_located"> <label for="yes-1">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-1" type="radio" value="No" name="are_you_legally_eligible_to_work_in_the_country_in_which_this_position_is_located"> <label for="no-1">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Are you at least 18 years of age?*</h2>
                                    <fieldset id="group102" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-3" type="radio" value="Yes" name="are_you_at_least_18_years_of_age"> <label for="yes-3">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-3" type="radio" value="No" name="are_you_at_least_18_years_of_age"> <label for="no-3">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Are you a U.S. Citizen?*</h2>
                                    <fieldset id="group103" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-4" type="radio" value="Yes" name="are_you_a_us_citizen"> <label for="yes-4">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-4" type="radio" value="No" name="are_you_a_us_citizen"> <label for="no-4">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Will you now or in the future require the organization to commence (“sponsor”) an immigration case in order to employ you (for example, H-1B or other employment-based immigration case)?*</h2>
                                    <fieldset id="group104" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-5" type="radio" value="Yes" name="will_you_now_or_in_the_future_require_the_organization_to_commence_sponsor_an_immigration_case_in_order_to_employ_you"> <label for="yes-5">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-5" type="radio" value="No" name="will_you_now_or_in_the_future_require_the_organization_to_commence_sponsor_an_immigration_case_in_order_to_employ_you"> <label for="no-5">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Do you have relatives who work for our company, or any of TeleMate Health's clients?*</h2>
                                    <fieldset id="group105" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-6" type="radio" value="Yes" name="do_you_have_relatives_who_work_for_our_company_or_any_of_telemate_health's_clients"> <label for="yes-6">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-6" type="radio" value="No" name="do_you_have_relatives_who_work_for_our_company_or_any_of_telemate_health's_clients"> <label for="no-6">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Are you a current or former employee of TeleMate Health or any of TeleMate Health's clients?*</h2>
                                    <fieldset id="group106" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-7" type="radio" value="Yes" name="are_you_a_current_or_former_employee_of_telemate_health_or_any_of_telemate_health's_clients"> <label for="yes-7">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-7" type="radio" value="No" name="are_you_a_current_or_former_employee_of_telemate_health_or_any_of_telemate_health's_clients"> <label for="no-7">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Are you bound by any non-compete agreements or any non-solicitation agreement/order?*</h2>
                                    <fieldset id="group107" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-8" type="radio" value="Yes" name="are_you_bound_by_any_non-compete_agreements_or_any_non-solicitation_agreement/order"> <label for="yes-8">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-8" type="radio" value="No" name="are_you_bound_by_any_non-compete_agreements_or_any_non-solicitation_agreement/order"> <label for="no-8">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Are you able to perform the essential, job-related functions of the position for which you are applying with or without reasonable accommodation?*</h2>
                                    <fieldset id="group108" class="pet-radio">
                                        <div class="pet-radio-input"> <input  id="yes-9"  type="radio" value="Yes" name="are_you_able_to_perform_the_essential_job-related_functions_of_the_position_for_which_you_are_applying_with_or_without_reasonable_accommodation"> <label for="yes-9">YES</label> </div>
                                       <div  class="pet-radio-input"><input  id="no-9"  type="radio" value="No" name="are_you_able_to_perform_the_essential_job-related_functions_of_the_position_for_which_you_are_applying_with_or_without_reasonable_accommodation"> <label for="no-9">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Your position with TeleMate Health may require you to work remotely. Do you have a designated workstation at your residence that is HIPAA compliant and secure? You will be asked to provide evidence as needed based on the job location.*</h2>
                                    <fieldset id="group109" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="yes-10" type="radio" value="Yes" name="your_position_with_telemate_health_may_require_you_to_work_remotely_do_you_have_a_designated_workstation_at_your_residence_that_is_hipaa_compliant_and_secure_you_will_be_asked_to_provide_evidence_as_needed_based_on_the_job_location"> <label for="yes-10">YES</label> </div>
                                       <div  class="pet-radio-input"><input id="no-10" type="radio" value="No" name="your_position_with_telemate_health_may_require_you_to_work_remotely_do_you_have_a_designated_workstation_at_your_residence_that_is_hipaa_compliant_and_secure_you_will_be_asked_to_provide_evidence_as_needed_based_on_the_job_location"> <label for="no-10">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Do you have internet with a speed of at least 25 mbps?*</h2>
                                    <fieldset id="group10" class="pet-radio">
                                        <div class="pet-radio-input"> <input  id="yes-11"  type="radio" value="Yes" name="do_you_have_internet_with_a_speed_of_at_least_25_mbps"> <label for="yes-11">YES</label> </div>
                                       <div  class="pet-radio-input"><input  id="no-11"  type="radio" value="No" name="do_you_have_internet_with_a_speed_of_at_least_25_mbps"> <label for="no-11">NO</label> </div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                    <h2  class="radio-title-width">Have you been excluded, or are you currently under investigation for healthcare fraud, abuse, or misconduct; or restricted from participating in any Federal or State healthcare program, including Medicare and/or Medicaid?*</h2>
                                    <fieldset id="group1010" class="pet-radio">
                                        <div class="pet-radio-input"> <input  id="yes-12"  type="radio" value="Yes" name="have_you_been_excluded,_or_are_you_currently_under_investigation_for_healthcare_fraud,_abuse,_or_misconduct;_or_restricted_from_participating_in_any_federal_or_state_healthcare_program,_including_medicare_and/or_medicaid"> <label for="yes-12">YES</label> </div>
                                       <div  class="pet-radio-input"><input  id="no-12"  type="radio" value="No" name="have_you_been_excluded,_or_are_you_currently_under_investigation_for_healthcare_fraud,_abuse,_or_misconduct;_or_restricted_from_participating_in_any_federal_or_state_healthcare_program,_including_medicare_and/or_medicaid"> <label for="no-12">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2 class="radio-title-width">Have you ever been convicted, forfeited bond, or are you currently on probation for any felony (or any equal offense under military law)? (A felony is defined as an offense punishable by imprisonment for a term of one year or greater.)*</h2>
                                    <fieldset id="group1011" class="pet-radio">
                                        <div class="pet-radio-input"> <input  id="yes-13"  type="radio" value="Yes" name="have_you_ever_been_convicted,_forfeited_bond,_or_are_you_currently_on_probation_for_any_felony_(or_any_equal_offense_under_military_law)?_(a_felony_is_defined_as_an_offense_punishable_by_imprisonment_for_a_term_of_one_year_or_greater.)"> <label for="yes-13">YES</label> </div>
                                       <div  class="pet-radio-input"><input  id="no-13"  type="radio" value="No" name="have_you_ever_been_convicted,_forfeited_bond,_or_are_you_currently_on_probation_for_any_felony_(or_any_equal_offense_under_military_law)?_(a_felony_is_defined_as_an_offense_punishable_by_imprisonment_for_a_term_of_one_year_or_greater.)"> <label for="no-13">NO</label> </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="employ-form-para employ-form-check ">
                                <p>If yes, give details on a separate sheet of paper for each felony offense. Include (1) date, (2) charge, (3) place, (4) court, and (5) action taken. You must disclose any felony conviction involving a sentence or suspended sentence. You may omit: (1) any offense committed before your 18th birthday which was finally adjudicated in a juvenile court; (2) any conviction which has been expunged under federal or state law. A conviction will not necessarily disqualify you from the job for which you are applying. A conviction will be judged on its own merits with respect to time, circumstances, and seriousness.</p>
                                <textarea name="" id="" cols="30" rows="2" name="have_you_ever_been_convicted,_forfeited_bond,_or_are_you_currently_on_probation_for_any_felony_(or_any_equal_offense_under_military_law)?_(a_felony_is_defined_as_an_offense_punishable_by_imprisonment_for_a_term_of_one_year_or_greater_details."></textarea>
                            </div>
                            <div class="employ-form-para">
                                <p>I certify that the facts set forth in this Application for Employment are true and complete to the best of my knowledge. I understand that if I am employed, false statements, omissions or misrepresentations may result in my dismissal. I authorize the Employer to make an investigation of any of the facts set forth in this application and release the Employer from any liability. The employer may contact any listed references on this application.I acknowledge and understand that the company is an “at will” employer. Therefore, any employee (regular, temporary, or other type of category employee) may resign at any time, just as the employer may terminate the employment relationship with any employee at any time, with or without cause, with or without notice to the other party.</p>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Applicant Signature:*</h2>
                                    <div class="flex-row">
                                        <div class="wrapper">
                                            <div  id="signature">
                                            </div>
                                        </div>
                                        <div class="clear-btn">
                                         <button type="button" id="reset"><span> Reset </span></button>
                                            <textarea id="signature_capture" name="applicant_signature" hidden=""></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="petient-title petient-input-1">
                                    <h2  class="radio-title-width">Today's Date:*</h2>
                                    <input type="date" name="today's_date" required class="required-input">
                                </div>
                            </div>
                            <div class="border-top">
                                <button id="nextButton" class="step-next" type="button" onclick="validateAndNextStep()">Next</button>
                            </div>
                        </div>
                        <div class="rpm-form-deatil border-none form-step js-step step-two" id="step-3">
                            <div class="employ-form-para">
                                <h2>**OPTIONAL INFORMATION***</h2>
                                <span>VETERANS PREFERENCE:</span>
                                <p>Tennessee veteran’s preference is extended to applicants listed on the appointment or promotional list. To be eligible for veterans preference, you must have received an honorable discharge from the army, navy, air force, marine corps or coast guard or any member of the reserve components,as defined in 10 U.S.C. § 10101, who performs active federal service in the armed forces of the United States.Proof of dates of military service, honorable discharge, disability, death, and residence are required and must be provided to the Department of Human Resources in order to receive Veterans Preference. A spouse or surviving spouse of a veteran is eligible if these conditions are met: as a result of such military services, the veteran suffered a one hundred (100%) percent service-connected disability or is permanently and totally disabled; or the veteran died in the line of duty during such military service; and the surviving spouse has not remarried since thedeath of the veteran.</p>
                            </div>
                            <div class="disable-form-inputs">
                                <div class="pate-det">
                                    <div class="petient-title clicnical">
                                        <h2>Veteran Status*</h2>
                                        <select required class="required-input" name="veteran_status" class="form-select" aria-label="Default select example" id="selectVeteran">
                                                <option value="">Please Select</option>
                                                <option value="I am a veteran of the Vietnam era.">I am a veteran of the Vietnam era.</option>
                                                <option value="I am a special disabled veteran.">I am a special disabled veteran.</option>
                                                <option value="I am a recently separated veteran.">I am a recently separated veteran.</option>
                                                <option value="I am an other protected veteran.">I am an other protected veteran.</option>
                                                <option value="I am not a veteran.">I am not a veteran.</option>
                                                <option value="Decline to Specify.">Decline to Specify.</option>
                                            </select>
                                    </div>
                                    <div class="petient-title">
                                        <h2>Applicant Signature:*</h2>
                                        <div class="flex-row">
                                            <div class="wrapper">
                                                <div  id="signature3">
                                                </div>
                                            </div>
                                            <div class="clear-btn">
                                            <button type="button" id="reset3"><span> Reset </span></button>
                                                <textarea id="signature3_capture" name="veteran_applicant_signature" hidden=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="employ-form-para">
                                    <h2>**OPTIONAL INFORMATION***</h2>
                                    <p>The following information is for Equal Employment Opportunity/Affirmative Action purposes only. To assist the State of TN in its commitment to equal employment opportunity, applicants are asked to voluntarily provide the following information. The State of TN is authorized under federal law to retain this information for research and statistical reasons. This information will not be used in an employment decision and an applicant’s failure or refusal to provide this information will not affect an applicant’s employment opportunities. Data will be held confidential and only used in accordance with applicable federal law. Refusal to provide information will not subject the applicant to any adverse treatment.</p>
                                </div>
                                <div class="pate-det">
                                    <div class="petient-title clicnical">
                                        <h2>Race*</h2>
                                        <select required class="required-input" name="race" class="form-select" aria-label="Default select example">
                                            <option value="">Please Select</option>
                                            <option value="American Native or Alaska Native">American Native or Alaska Native</option>
                                            <option value="Asian">Asian</option>
                                            <option value="Black or African American">Black or African American</option>
                                            <option value="Native Hawaiian or Other Pacific Islander">Native Hawaiian or Other Pacific Islander</option>
                                            <option value="White">White</option>
                                            <option value="Two or more races">Two or more races</option>
                                            <option value="Decline to specify">Decline to specify</option>
                                        </select>
                                    </div>
                                    <div class="petient-title clicnical">
                                        <h2>Disability*</h2>
                                        <select required class="required-input" name="disability" class="form-select" aria-label="Default select example">
                                            <option value="">Please Select</option>
                                            <option value="I have a disability and would like to be considered under the affirmative action program.">I have a disability and would like to be considered under the affirmative action program.</option>
                                            <option value="I do not have a disability or would not like to be considered under the affirmative action program.">I do not have a disability or would not like to be considered under the affirmative action program.</option>
                                            <option value="Decline to Specify.">Decline to Specify.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="pate-det">
                                    <div class="petient-title clicnical">
                                        <h2>Ethnicity*</h2>
                                        <select required class="required-input" name="ethnicity" class="form-select" aria-label="Default select example">
                                            <option value="">Please Select</option>
                                            <option value="Hispanic or Latino">Hispanic or Latino</option>
                                            <option value="Other">Other</option>
                                            <option value="Decline to specify">Decline to specify</option>
                                        </select>
                                    </div>
                                    <div class="petient-title clicnical">
                                        <h2>Gender</h2>
                                        <select required class="required-input" name="gender" class="form-select" aria-label="Default select example">
                                            <option value="">Please Select</option>
                                            <option value="Female">Female</option>
                                            <option value="Male">Male</option>
                                            <option value="Other">Other</option>
                                            <option value="Prefer not to Identify">Prefer not to Identify</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="pate-det">
                                    <div class="petient-title">
                                        <h2>Name</h2>
                                        <div class="doble-input">
                                            <div class="petient-input-1">
                                                <input name="veteran_first_name" type="text">
                                                <p>First Name</p>
                                            </div>
                                            <div class="petient-input-1">
                                                <input name="veteran_last_name" type="text">
                                                <p>Last Name</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="petient-title">
                                        <h2>Date</h2>
                                        <div class="petient-input-1">
                                        <input name="date" type="date">
                                        </div>
                                    </div>
                                </div>
                                <div class="pate-det">
                                    <div class="petient-title w-100">
                                        <h2>Signature</h2>
                                        <div class="flex-row">
                                            <div class="wrapper">
                                                <div  id="signature2">
                                                </div>
                                            </div>
                                            <div class="clear-btn">
                                            <button type="button" id="reset2"><span> Reset </span></button>
                                                <textarea id="signature2_capture" name="veteran_signature" hidden=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top ">
                            <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                <!-- Button to submit form -->
                                <button class="step-submit" type="button" onclick="validateAndSubmit()">Submit</button>
                                <!-- Button to move to previous step -->
                                <button class="step-previous" type="button" onclick="prevStep('step-3')">Previous</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</main>



<?php include 'footer.php'?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
<script src="https://cdn.tiny.cloud/1/afavn4ymyxhovb2ye9oyj9uxpucfwhvm5c9rkbjaxbr8yof7/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script src="https://cdn.rawgit.com/willowsystems/jSignature/master/libs/jSignature.min.js"></script>
<script src="assets/js/employment-form.js"></script>
<script>
    const referedInputs = document.querySelectorAll('.refer-input');
    const otherReferedType = document.querySelector('.refered-input-area');

    referedInputs.forEach((referedInput) => {
        referedInput.addEventListener('change', () => {
            console.log(referedInput.value);
            if (referedInput.value === "Other") {
                otherReferedType.classList.add('active');
            } else {
                otherReferedType.classList.remove('active');
            }
        });
    });
</script>
<script>var tele = document.querySelector('#phoneNumber');

tele.addEventListener('keyup', function(e){
  if (event.key != 'Backspace' && (tele.value.length === 3 || tele.value.length === 7)){
  tele.value += '-';
  }
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    var selectVeteran = document.getElementById('selectVeteran');
    var disableFormInputs = document.querySelector('.disable-form-inputs');
    var requiredInputs = disableFormInputs.querySelectorAll('.required-input');

    selectVeteran.addEventListener('change', function() {
        if (this.value === "I am not a veteran.") {
            requiredInputs.forEach(function(input) {
                input.removeAttribute('required');
                input.classList.remove('required-input');
            });
        } else {
            // Add the required attribute and class back if a veteran option is selected
            requiredInputs.forEach(function(input) {
                input.setAttribute('required', 'required');
                input.classList.add('required-input');
            });
        }
    });
});

</script>
<script>
$('#signature').jSignature();
var $sigdiv = $('#signature');
var datapair = $sigdiv.jSignature('getData', 'svgbase64');

$('#signature').bind('change', function(e) {
    $('.sign2').hide();
    $('.nursing-signature').hide();

    var data = $('#signature').jSignature('getData');
    $("#signature_capture").val(data);
    $("#help").slideDown(300);
});

$('#reset').click(function(e) {
    $('#signature').jSignature('clear');
    $("#signature_capture").val('');
    $('.sign2').show();
    $('.nursing-signature').show();
    //$("#help").slideUp(300);
    e.preventDefault();
});

$('#signature2').jSignature();
var $sigdiv = $('#signature2');
var datapair = $sigdiv.jSignature('getData', 'svgbase64');

$('#signature2').bind('change', function(e) {
    $('.sign2').hide();
    $('.nursing-signature').hide();

    var data = $('#signature2').jSignature('getData');
    $("#signature2_capture").val(data);
    $("#help").slideDown(300);
});

$('#reset2').click(function(e) {
    $('#signature2').jSignature('clear');
    $("#signature2_capture").val('');
    $('.sign2').show();
    $('.nursing-signature').show();
    //$("#help").slideUp(300);
    e.preventDefault();
});

$('#signature3').jSignature();
var $sigdiv = $('#signature3');
var datapair = $sigdiv.jSignature('getData', 'svgbase64');

$('#signature3').bind('change', function(e) {
    $('.sign2').hide();
    $('.nursing-signature').hide();

    var data = $('#signature3').jSignature('getData');
    $("#signature3_capture").val(data);
    $("#help").slideDown(300);
});

$('#reset3').click(function(e) {
    $('#signature3').jSignature('clear');
    $("#signature3_capture").val('');
    $('.sign2').show();
    $('.nursing-signature').show();
    //$("#help").slideUp(300);
    e.preventDefault();
});
</script>

<!-- <script>
var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:

  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
} -->




<script>
  // Function to scroll to the top
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // Function to handle "Next" button click
  function clickNextAndScrollTop() {
    // Perform the action for the "Next" button click
    console.log('Next button clicked!'); // Replace this with the actual action you want

    // Scroll to the top
    scrollToTop();
  }

  // Add event listener to the "Next" button
  document.getElementById('nextButton').addEventListener('click', clickNextAndScrollTop);
</script>