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
    
    
    <form id="patientform" action="backend/shippin-emp-form.php" method="post" enctype="multipart/form-data">
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-10">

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
                            <h1>Inventory Management and Shipping and Receiving</h1>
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
                                    <h2>State of Licensure</h2>
                                    <select required class="form-select" name="state_of_licensure" aria-label="Default select example">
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
                            </div>
                            <div class="pate-det">
                                <div class="petient-title Licensure">
                                    <h2>License Number</h2>
                                    <div class="petient-input-1">
                                       <input type="number" name="license_number">
                                    </div>
                                </div>
                            </div>
                            <!-- <h1>Please share anything you would like us to know that is not in your resume.</h1> -->
                            <textarea id="myTextarea" name="please_share_anything_you_would_like_us_to_know_that_is_not_in_your_resume"></textarea>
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
                                <button id="submit" class="step-next" type="button" onclick="validateAndNextStep()">Next</button>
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
                            <div class="border-top">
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





<?php
    include 'footer.php'
?>
<script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
<script src="https://cdn.tiny.cloud/1/afavn4ymyxhovb2ye9oyj9uxpucfwhvm5c9rkbjaxbr8yof7/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.3.5/signature_pad.min.js" integrity="sha512-kw/nRM/BMR2XGArXnOoxKOO5VBHLdITAW00aG8qK4zBzcLVZ4nzg7/oYCaoiwc8U9zrnsO9UHqpyljJ8+iqYiQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script src="https://cdn.rawgit.com/willowsystems/jSignature/master/libs/jSignature.min.js"></script>
<script src="assets/js/employment-form.js"></script>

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

$('#reset').click(function(e){
  $('#signature').jSignature('clear');
  $("#signature_capture").val('');
  $('.sign2').show();
  $('.nursing-signature').show();
  //$("#help").slideUp(300);
  e.preventDefault();
});
</script>

<script>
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

$('#reset2').click(function(e){
  $('#signature2').jSignature('clear');
  $("#signature2_capture").val('');
  $('.sign2').show();
  $('.nursing-signature').show();
  //$("#help").slideUp(300);
  e.preventDefault();
});
</script>


<script>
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

$('#reset3').click(function(e){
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