<?php
session_start();
include 'header.php';
require_once 'backend/config.php';
?>

<link rel="stylesheet" href="./assets/css/provider.css">
<main>
    <section class="become-client-bnner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Program Provider Order
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <form action="backend/provider-order.php" method="post" id="patient-form" enctype="multipart/form-data">
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-12">

                        <div class="my-5">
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

                        <div class="rpm-form-deatil border-none">
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Patient Name*</h2>
                                    <div class="doble-input">
                                        <div class="petient-input-1">
                                            <input id="patient-first-name" name="patient_first_name" type="text" value="<?php echo getCookieValue('data')['patient_first_name']; ?>" required>
                                            <p>First Name</p>
                                            <div id="patient-first-name-error" class="error-message"></div> <!-- Error message container for first name -->
                                        </div>
                                        <div class="petient-input-1">
                                            <input id="patient-last-name" name="patient_last_name" type="text" value="<?php echo getCookieValue('data')['patient_last_name']; ?>" required>
                                            <p>Last Name</p>
                                            <div id="patient-last-name-error" class="error-message"></div> <!-- Error message container for last name -->
                                        </div>
                                    </div>
                                </div>
                                <div class="petient-title">
                                    <h2>Patient Date of Birth*</h2>
                                    <div class="petient-input-1">
                                    <input id="patient-dob" name="patient_dob" type="date" value="<?php echo getCookieValue('data')['patient_dob']; ?>" required>
                                    <div id="patient-dob-error" class="error-message"></div> <!-- Error message container for DOB -->
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title w-100">
                                    <h2>Visit was made via:*</h2>
                                    <fieldset id="group10" class="Visit-via">
                                        <div class="pet-radio-input">
                                            <input id="InPerson" type="radio" name="visit_was_made_via" value="In Person" required>
                                            <label for="InPerson">In Person</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="AudioVideo" type="radio" name="visit_was_made_via" value="Audio-Video" required>
                                            <label for="AudioVideo">Audio-Video</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="AudioOnly" type="radio" name="visit_was_made_via" value="Audio Only (Patient attests)" required checked>
                                            <label for="AudioOnly">Audio Only (Patient attests they do not have access to video or requests an audio only modality)</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="Other" type="radio" name="visit_was_made_via" value="other" required>
                                            <label for="Other">Other</label>
                                        </div>
                                    </fieldset>
                                    <input placeholder="Please type another option here" class="other-input" type="text">
                                    <div id="visit_was_made_via_error" class="error-message"></div> <!-- Error message container for CCM -->
                                </div>
                            </div>
                            <div class="pate-det ">
                                <div class="petient-title w-100">
                                    <h2>Diagnosis(es)</h2>
                                    <?php $diagnosis = getCookieValue('data')['diagnosis'] ?? []; ?>
                                    <fieldset id="group12" class="pet-radio ">
                                        <div class="dig-colm">
                                            <div class="pet-radio-input"> <input id="CHF" class="peripherals-input" type="checkbox" name="diagnosis[]" value="CHF" <?php echo in_array('CHF', $diagnosis) ? 'checked' : ''; ?>> <label for="CHF">CHF</label> </div>
                                            <div class="pet-radio-input"> <input id="DM" class="peripherals-input" type="checkbox" name="diagnosis[]" value="DM" <?php echo in_array('DM', $diagnosis) ? 'checked' : ''; ?>> <label for="DM">DM</label> </div>
                                            <div class="pet-radio-input"> <input id="peripherals-Other" class="peripherals-input" type="checkbox" name="diagnosis[]" value="Other" <?php echo in_array('Other', $diagnosis) ? 'checked' : ''; ?>> <label for="peripherals-Other">Other</label> </div>
                                            <div id="peripherals-error" class="error-message"></div> <!-- Error message container for peripherals -->
                                        </div>
                                        <div class="dig-colm">
                                            <div class="pet-radio-input"> <input id="CKD" class="peripherals-input" type="checkbox" name="diagnosis[]" value="CKD" <?php echo in_array('CKD', $diagnosis) ? 'checked' : ''; ?>> <label for="CKD">CKD</label> </div>
                                            <div class="pet-radio-input"> <input id="COPD" class="peripherals-input" type="checkbox" name="diagnosis[]" value="COPD" <?php echo in_array('COPD', $diagnosis) ? 'checked' : ''; ?>> <label for="COPD">COPD</label> </div>

                                        </div>
                                        <div class="dig-colm">
                                            <div class="pet-radio-input"> <input id="HTN" class="peripherals-input" type="checkbox" name="diagnosis[]" value="HTN" <?php echo in_array('HTN', $diagnosis) ? 'checked' : ''; ?>> <label for="HTN">HTN</label> </div>
                                            <div class="pet-radio-input"> <input id="Hyperlipidemia" class="peripherals-input" type="checkbox" name="diagnosis[]" value="Hyperlipidemia" <?php echo in_array('Hyperlipidemia', $diagnosis) ? 'checked' : ''; ?>> <label for="Hyperlipidemia">Hyperlipidemia</label> </div>
                                        </div>
                                        
                                    </fieldset>
                                    <input type="text" placeholder="Please type another option here" name="Diagnosis_Other" class="other-input peripherals <?php echo in_array('Other', $diagnosis) ? 'active' : ''; ?>" value="<?php echo getCookieValue('data')['Diagnosis_Other']; ?>">
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title w-100">
                                    <h2>TeleMate Health to evaluate and treat for Remote Patient Monitoring (RPM) with standard parameters.*</h2>
                                    <fieldset id="group11" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="rpm-yes" type="radio" value="yes" name="telemate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(rpm)_with_standard_parameters" required checked> <label for="rpm-yes">Yes = TeleMate Health determines peripherals based on diagnosis and standard parameters are applied</label> </div>
                                        <div class="pet-radio-input"> <input id="rpm-no" type="radio" value="no" name="telemate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(rpm)_with_standard_parameters" required> <label for="rpm-no">No = Provider determines peripherals and parameters.</label> </div>
                                    </fieldset>
                                    <div id="rpm-error" class="error-message"></div> <!-- Error message container for RPM -->
                                </div>
                            </div>
                            <div class="pate-det ">
                                <div class="petient-title rpm-show active">
                                    <h2>Patient to begin Remote Patient Monitoring with the following peripherals:</h2>
                                    <?php $patient_to_begin = getCookieValue('data')['patient_to_begin_remote_patient_monitoring_with_the_following_peripherals'] ?? []; ?>
                                    <fieldset id="group12" class="pet-radio d-block">
                                        <div class="pet-radio-input">
                                            <input id="BloodPressureMonitor" class="bpm-po-scale-inputs" type="checkbox" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="BPM" data-check='blood' <?php echo in_array('BPM', $patient_to_begin) ? 'checked' : ''; ?>>
                                            <label for="BloodPressureMonitor">Blood Pressure Monitor</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="PulseOximeterWithHRMonitor" class="bpm-po-scale-inputs" type="checkbox" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Pulse Oximeter" data-check='Pulse' <?php echo in_array('Pulse Oximeter', $patient_to_begin) ? 'checked' : ''; ?>>
                                            <label for="PulseOximeterWithHRMonitor">Pulse Oximeter with HR Monitor</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="Glucometer" type="checkbox" class="bpm-po-scale-inputs" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Glucometer" data-check='Glucometer' <?php echo in_array('Glucometer', $patient_to_begin) ? 'checked' : ''; ?>>
                                            <label for="Glucometer">Glucometer</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="Scale" type="checkbox" class="bpm-po-scale-inputs" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Scale" data-check='Scale' <?php echo in_array('Scale', $patient_to_begin) ? 'checked' : ''; ?>>
                                            <label for="Scale">Scale</label>
                                        </div>
                                        <div id="peripherals-error" class="error-message"></div>
                                    </fieldset>
                                </div>
                                <div class="petient-title">
                                <h2>Patient to begin Chronic Care Management (CCM)?*</h2>
                                <fieldset id="group112" class="pet-radio">
                                    <div class="pet-radio-input"> <input id="begin-chronicyes" type="radio" value="yes" name="begin-chronic" checked <?php echo getCookieValue('data')['begin-chronic'] == "yes" ? 'checked' : ''; ?>> <label for="begin-chronicyes">Yes</label> </div>
                                    <div class="pet-radio-input"> <input id="begin-chronicno" type="radio" value="no" name="begin-chronic" <?php echo getCookieValue('data')['begin-chronic'] == "no" ? 'checked' : ''; ?>> <label for="begin-chronicno">No</label> </div>
                                    <div id="rpm-error" class="error-message"></div> <!-- Error message container for RPM -->
                                </fieldset>
                            </div>    
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="bloodMonitorSec" class=" rpm-show active">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-12">
                        <div class="vital-sec-hd">
                            <h2>Vital Sign Goals</h2>
                            <p>Please slide to indicate changes to parameters. Standard parameters are preset.</p>
                        </div>
                        <div class="Blood" id="BloodPressureSection">
                            <div class="petient-title meter <?php echo in_array('BPM', $patient_to_begin) ? 'show' : ''; ?>" data-sec='blood'>
                                <h2 class="input-range-css">
                                <label for="amount6">Blood Pressure - Systolic (mmHg)</label>
                                <input type="text" id="amount6" name="blood_pressure_systolic_(mmHg)" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;" value="<?php echo getCookieValue('data')['blood_pressure_systolic_(mmHg)']; ?>">
                                </h2>

                                <div id="slider-range6" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title meter <?php echo in_array('BPM', $patient_to_begin) ? 'show' : ''; ?>" data-sec='blood'>
                                <h2 class="input-range-css">
                                <label for="amount7">Blood Pressure Diastolic (mmHg)</label>
                                <input type="text" id="amount7" name="blood_pressure_diastolic_(mmHg)" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;" value="<?php echo getCookieValue('data')['blood_pressure_diastolic_(mmHg)']; ?>">
                                </h2>

                                <div id="slider-range7" class="slider-range-meter"></div>
                            </div>
                        </div>
                        <div class="Heart"  id="PulseOximeterSection">
                            <div class="petient-title meter"  data-sec2='Pulse'>
                                <h2 class="input-range-css">
                                <label for="amount8">Heart Rate</label>
                                <input type="text" id="amount8" name="heart_rate" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;" value="<?php echo getCookieValue('data')['heart_rate']; ?>">
                                </h2>
                                <div id="slider-range8" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title meter <?php echo in_array('Pulse Oximeter', $patient_to_begin) ? 'show' : ''; ?>" data-sec='Pulse'>
                                 <h2 class="input-range-css">
                                <label for="amount9">O2 Stats</label>
                                <input type="text" id="amount9" name="O2_stats" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;" value="<?php echo getCookieValue('data')['O2_stats']; ?>">
                                </h2>
                                <div id="slider-range9" class="slider-range-meter"></div>
                            </div>
                        </div>
                        <div class="Glucose" id="GlucometerSection">
                            <div class="petient-title meter <?php echo in_array('Glucometer', $patient_to_begin) ? 'show' : ''; ?>" data-sec='Glucometer'>
                                <h2 class="input-range-css">
                                <label for="amount10">Blood Glucose</label>
                                <input type="text" id="amount10" name="blood_glucose" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;" value="<?php echo getCookieValue('data')['blood_glucose']; ?>">
                                </h2>
                                <div id="slider-range10" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title meter <?php echo in_array('Glucometer', $patient_to_begin) ? 'show' : ''; ?>" data-sec='Glucometer'>
                                <h2>Blood Glucometer Testing Frequency</h2>
                                <?php $blood_glucometer = getCookieValue('data')['blood_glucometer_testing_frequency'] ?? []; ?>
                                <fieldset id="group15" class="pet-radio d-block">
                                    <div class="pet-radio-input"> <input name="blood_glucometer_testing_frequency[]" id="qd" type="checkbox" value="QD" <?php echo in_array('QD', $blood_glucometer) ? 'checked' : ''; ?>> <label for="qd">QD</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="bid" type="checkbox" value="BID" <?php echo in_array('BID', $blood_glucometer) ? 'checked' : ''; ?>> <label for="bid">BID</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="tid-ac" type="checkbox" value="TID AC" <?php echo in_array('TID AC', $blood_glucometer) ? 'checked' : ''; ?>> <label for="tid-ac">TID AC</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="ac-hs" type="checkbox" value="AC and HS" <?php echo in_array('AC and HS', $blood_glucometer) ? 'checked' : ''; ?>> <label for="ac-hs">AC and HS</label></div>
                                </fieldset>
                                <div id="glucometer-error" class="error-message"></div> <!-- Error message container for glucometer frequency -->
                            </div>
                        </div>
                        <div class="Weight" id="ScaleSection">
                            <div class="petient-title w-100 meter <?php echo in_array('Scale', $patient_to_begin) ? 'show' : ''; ?>" data-sec='Scale'>
                                <h2>Weight</h2>
                                <textarea name="weight" cols="30" rows="10">Weight gain of 2 lbs or more in 2 consecutive days, or 5 lbs in a week</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-12">
                    <div class="pate-det">
                        <div class="petient-title">
                            <h2>Notes*</h2>
                            <fieldset id="notes-group" class="pet-radio">
                                <div class="pet-radio-input">
                                    <input id="Notesyes" type="radio" value="yes" name="Notes" onclick="toggleTextArea('Notesyes', 'notes-container')" required >
                                    <label for="Notesyes">Yes</label>
                                </div>
                                <div class="pet-radio-input">
                                    <input id="Notesno" type="radio" value="no" name="Notes" onclick="toggleTextArea('Notesno', 'notes-container')" required checked>
                                    <label for="Notesno">No</label>
                                </div>
                            </fieldset>
                            <div id="notes-error"></div>
                        </div>
                        <div class="petient-title">
                            <h2>Additional Order(s)*</h2>
                            <fieldset id="additional-group" class="pet-radio">
                                <div class="pet-radio-input">
                                    <input id="Additional-Orderyes" type="radio" value="yes" name="Additional-Order" onclick="toggleTextArea('Additional-Orderyes', 'additional-container')" required>
                                    <label for="Additional-Orderyes">Yes</label>
                                </div>
                                <div class="pet-radio-input">
                                    <input id="Additional-Orderno" type="radio" value="no" name="Additional-Order" onclick="toggleTextArea('Additional-Orderno', 'additional-container')" required checked>
                                    <label for="Additional-Orderno">No</label>
                                </div>
                            </fieldset>
                            <div id="additional-order-no-error"></div>
                        </div>
                    </div>
                    <div class="pate-det">
                        <div id="notes-container" class="petient-title" style="display:none;">
                            <h2>Notes:</h2>
                            <textarea name="notes_Text" id="notes_Text" class=""></textarea>
                        </div>
                        <div id="additional-container" class="petient-title" style="display:none;">
                            <h2>Additional Order(s):</h2>
                            <textarea name="Additional_Order_text" id="additionalTextarea" class=""></textarea>
                        </div>
                    </div>
                    <div class="pate-det">
                        <div class="petient-title w-100">
                            <h2>Pt was referred for RPM/CCM. Patient visit performed to establish a relationship, review diagnoses, and determine a care plan inclusive of in-home remote patient monitoring and chronic care management.*</h2>
                            <fieldset id="group11" class="pet-radio">
                                <div class="pet-radio-input"> <input id="Pt_was-yes" type="radio" value="yes" name="Pt_was_referred_for_RPM/CCM" required="" checked=""> <label for="Pt_was-yes">True</label> </div>
                                <div class="pet-radio-input"> <input id="Pt_was-no" type="radio" value="no" name="Pt_was_referred_for_RPM/CCM" required=""> <label for="Pt_was-no">False</label> </div>
                            </fieldset>
                            <div id="rpm-error" class="error-message"></div> <!-- Error message container for RPM -->
                        </div>
                    </div>


                        <div class="pate-det ">
                            <div class="petient-title w-100 ">
                                <h2>Provider Name*</h2>
                                <div class="doble-input">
                                    <div class="petient-input-1 input-width">
                                        <input name="provider_first_name" id="provider-first-name" type="text" required>
                                        <p>First Name</p>
                                        <div id="provider-first-name-error" class="error-message"></div> <!-- Error message container for provider first name -->
                                    </div>
                                    <div class="petient-input-1 input-width">
                                        <input name="provider_last_name" id="provider-last-name" type="text" required>
                                        <p>Last Name</p>
                                        <div id="provider-last-name-error" class="error-message"></div> <!-- Error message container for provider last name -->
                                    </div>
                                    <div class="petient-input-1 pet-small-input">
                                        <input name="provider_credential" id="provider-credential" type="text" required>
                                        <p>Credential</p>
                                        <div id="provider-credential-error" class="error-message"></div> <!-- Error message container for provider credential -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pate-det">
                            <div class="petient-title">
                                <h2>Time Spent with Patient*</h2>
                                <fieldset id="Spent" class="">
                                    <div class="pet-radio-input w-100">
                                        <input id="CPT-99441" type="radio" value="441" name="Time_Spent_with_Patient" required checked>
                                        <label for="CPT-99441">5-10 minutes (CPT 99441)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="CPT-99442" type="radio" value="442" name="Time_Spent_with_Patient" required>
                                        <label for="CPT-99442">11-20 minutes (CPT 99442)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="CPT-99443" type="radio" value="443" name="Time_Spent_with_Patient" required>
                                        <label for="CPT-99443">21-30 minutes (CPT 99443)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="15-min" type="radio" value="443" name="Time_Spent_with_Patient" required>
                                        <label for="15-min">In-person 15 min (CPT 99341)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="30-min" type="radio" value="443" name="Time_Spent_with_Patient" required>
                                        <label for="30-min">In-person 30 min (CPT 99342)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="60-min" type="radio" value="443" name="Time_Spent_with_Patient" required>
                                        <label for="60-min">In-person 60 min (CPT 99344)</label>
                                    </div>
                                    <div class="pet-radio-input w-100">
                                        <input id="75-min" type="radio" value="443" name="Time_Spent_with_Patient" required>
                                        <label for="75-min">In-person 75 min (CPT 99345)</label>
                                    </div>
                                </fieldset>
                                <div id="time-spent-error"></div>
                            </div>
                            <div class="petient-title petient-input-1">
                                <h2>Provider Phone</h2>
                                <input name="provider_phone" id="provider-phone" type="tel" placeholder="000-000-0000" maxlength="15">
                                <div class="sign-para">
                                    <p>Please enter a valid phone number.</p>
                                </div>
                            </div>
                        </div>
                        <div class="pate-det">
                            <div class="petient-title">
                                <h2>Provider Signature:*</h2>
                                <div class="flex-row">
                                    <div class="wrapper">
                                        <div  id="signature" >
                                        </div>
                                    </div>
                                    <div class="clear-btn">
                                        <button type="button" id="reset"><span> Reset </span></button>
                                        <textarea id="signature_capture" name="provider_signature" hidden=""></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="petient-title petient-input-1">
                                <h2  class="radio-title-width">Today's Date*</h2>
                                <input id="currentDate" type="date" name="today's_date" class="required-input" required>
                            </div>
                        </div>
                            <!-- <form method="post" class="file-uploader" action="" enctype="multipart/form-data"> -->
                                <div class="file-uploader__message-area">
                                    <p>File Upload</p>
                                </div>
                                <div class="file-chooser">
                                    <input id="file-upl" class="file-chooser__input" type="file" name="files[]" multiple required>
                                </div>
                                <label class="file-uploader__submit-button" for="file-upl">
                                    <div class="uploder-css">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <h2>BROWSE FILE</h2>
                                        <P>Drag And Drop File Here</P>
                                    </div>
                                </label>
                            <!-- </form> -->
                        <div class="pate-det justify-content-end">
                            <div class="petient-title petient-input-1">
                                <!-- <h2>Please verify that you are human*</h2>
                                <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                <div id="recaptcha-error"></div> -->
                            </div>
                            <div class="submit-btn-patient border-none">
                                <button type="submit" id="submit-btn">Submit</button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.3.5/signature_pad.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script src="https://cdn.rawgit.com/willowsystems/jSignature/master/libs/jSignature.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
    // document.addEventListener("DOMContentLoaded", function() {
    //     document.getElementById("submit-btn").addEventListener("click", function(event) {
    //         event.preventDefault();

    //         // Validation for Chronic Care Management
    //         var chronicYes = document.getElementById("begin-chronicyes");
    //         var chronicNo = document.getElementById("begin-chronicno");
    //         var ccmError = document.getElementById("ccm-error");
    //         var isCCMValid = chronicYes.checked || chronicNo.checked;

    //         if (!isCCMValid) {
    //             ccmError.textContent = "Please select an option.";
    //             ccmError.style.display = "block";
    //         } else {
    //             ccmError.textContent = "";
    //             ccmError.style.display = "none";
    //         }

    //     });
    // });
</script>






<script>

$("form").validate({
    errorPlacement: function(error, element) {
        if(element.attr("name") == 'visit_was_made_via'){
            error.appendTo("#visit_was_made_via_error");
        } else if(element.attr("name") == 'telemate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(rpm)_with_standard_parameters'){
            error.appendTo("#rpm-error");
        } else if(element.attr("name") == 'Notes'){
            error.appendTo("#notes-error");
        } else if(element.attr("name") == 'Additional-Order'){
            error.appendTo("#additional-order-no-error");
        } else if(element.attr("name") == 'Time_Spent_with_Patient'){
            error.appendTo("#time-spent-error");
        } else {
            error.insertAfter(element);
        }
    },
    submitHandler: function(form) {
        var recaptcha = grecaptcha.getResponse();
        if (recaptcha === "") {
            $("#recaptcha-error").text("Please verify that you are not a robot.");
        } else {
            $("#recaptcha-error").text(""); // Clear any previous error message
            form.submit();
        }
    }
});

function toggleTextArea(radioId, containerId) {
    var container = document.getElementById(containerId);
    if (document.getElementById(radioId).checked && radioId.includes('yes')) {
        container.style.display = 'block';
        container.querySelector('textarea').required = true;
    } else {
        container.style.display = 'none';
        container.querySelector('textarea').required = false;
    }
}


</script>






















<script>
    const checkboxes = document.querySelectorAll('.bpm-po-scale-inputs');


const meters = document.querySelectorAll('.meter')
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        checkboxes.forEach((check, i) => {
            // console.log(check.checked)

            if(check.checked) {
                console.log(check.dataset.check)
                $(`[data-sec=${check.dataset.check}]`).addClass('show')
                // meters[i].classList.add('active')
                // }else if (!check.checked) {
                    // meters[i].classList.remove('active')
                }else if (!check.checked) {
                    $(`[data-sec=${check.dataset.check}]`).removeClass('show')
            }

            if(check.dataset.check == 'blood' && !check.checked) {
                $(`[data-sec2]`).removeClass('show')
            }
            if(check.dataset.check == 'Pulse' && !check.checked) {
                // $(`[data-sec2]`).removeClass('show')
            }

            if(check.dataset.check == 'blood' && check.checked || check.dataset.check == 'Pulse' && check.checked) {
                $(`[data-sec2]`).addClass('show')
            }

        })

    });
});
</script>
<!-- <script>
    const checkboxes = document.querySelectorAll('.bpm-po-scale-inputs');


    const meters = document.querySelectorAll('.meter')
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            checkboxes.forEach((check, i) => {
                console.log(check.checked)
                if(check.checked) {
                    meters[i].classList.add('active')
                    }else if (!check.checked) {
                    meters[i].classList.remove('active')
                }
            })

        });
    });



</script> -->
<script>
    const peripheralsInput = document.querySelector('.other-input.peripherals');
    const peripInputCheckboxs = document.querySelectorAll('.peripherals-input');

    peripInputCheckboxs.forEach((peripInputCheckbox) => {
    peripInputCheckbox.addEventListener('change', () => {
        let isOtherChecked = false;

        peripInputCheckboxs.forEach((checkbox) => {
        if (checkbox.value === "Other" && checkbox.checked) {
            isOtherChecked = true;
        }
        });

        if (isOtherChecked) {
        peripheralsInput.classList.add('active');
        } else {
        peripheralsInput.classList.remove('active');
        }
    });
    });
</script>
<!-- <script>
    function validateForm() {
        // Get all radio buttons with name="CPT"
        var radios = document.getElementsByName("CPT");
        var formValid = false;

        // Check if any radio button is checked
        for (var i = 0; i < radios.length; i++) {
            if (radios[i].checked) {
                formValid = true; // At least one radio button is checked
                break;
            }
        }

        // If no radio button is checked, display error message
        if (!formValid) {
            document.getElementById("error-msg").style.display = "block";
            return false; // Prevent form submission
        } else {
            document.getElementById("error-msg").style.display = "none";
            // Form submission logic here
            // You can uncomment the following line to submit the form
            // document.getElementById("myForm").submit();
        }
    }
</script> -->
<!-- <script>
    function validateForm() {
        // Get all radio buttons with name="begin-chronic"
        var radios = document.getElementsByName("begin-chronic");
        var formValid = false;

        // Check if any radio button is checked
        for (var i = 0; i < radios.length; i++) {
            if (radios[i].checked) {
                formValid = true; // At least one radio button is checked
                break;
            }
        }

        // If no radio button is checked, display error message
        if (!formValid) {
            document.getElementById("ccm-error").style.display = "block";
            return false; // Prevent form submission
        } else {
            document.getElementById("ccm-error").style.display = "none";
            // Form submission logic here
            // You can uncomment the following line to submit the form
            // document.getElementById("myForm").submit();
        }
    }
</script> -->



<script>
function getDate() {
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1; // January is 0!
    var yyyy = today.getFullYear();
    
    if (dd < 10) {
        dd = '0' + dd;
    }
    if (mm < 10) {
        mm = '0' + mm;
    }
    
    today = yyyy + '-' + mm + '-' + dd;

    // Set the value of the input field to today's date
    document.getElementById("currentDate").value = today;
    
    // Set the min attribute to today's date to restrict past dates
    document.getElementById("currentDate").setAttribute('min', today);
}

window.onload = function() {
    getDate();
};
</script>


<script>
    function prevStep(currentStepId) {
  var currentStep = document.getElementById(currentStepId);
  var prevStep = currentStep.previousElementSibling;
  currentStep.classList.remove("current-step");
  prevStep.classList.add("current-step");
}

function updateLicensureClasses() {
  var selectedValue = document.getElementById("stateSelect").value;
  var petientTitles = document.querySelectorAll(".petient-title");

  if (selectedValue === "Non-Clinical") {
    petientTitles.forEach(function (petientTitle) {
      petientTitle.classList.add("active");
    });
  } else {
    petientTitles.forEach(function (petientTitle) {
      petientTitle.classList.remove("active");
    });
  }
}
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
</script>
<style>
            .slider-range {
            margin: 20px;
        }
</style>

<script>












    // input 1
    var vm = new Vue({
    el: '#app',
    data: {
        minAngle: 40,
        maxAngle: 190
    },
    computed: {
        sliderMin: {
        get: function () {
            return parseInt(this.minAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val > this.maxAngle) {
            this.maxAngle = val;
            }
            this.minAngle = val;
        }
        },
        sliderMax: {
        get: function () {
            return parseInt(this.maxAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val < this.minAngle) {
            this.minAngle = val;
            }
            this.maxAngle = val;
        }
        }
    },
    methods: {
        updateMin(event) {
        this.minAngle = event.target.value;
        },
        updateMax(event) {
        this.maxAngle = event.target.value;
        }
    }
    });

    // input 2
    var vm = new Vue({
    el: '#app-1',
    data: {
        minAngle: 40,
        maxAngle: 190
    },
    computed: {
        sliderMin: {
        get: function () {
            return parseInt(this.minAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val > this.maxAngle) {
            this.maxAngle = val;
            }
            this.minAngle = val;
        }
        },
        sliderMax: {
        get: function () {
            return parseInt(this.maxAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val < this.minAngle) {
            this.minAngle = val;
            }
            this.maxAngle = val;
        }
        }
    },
    methods: {
        updateMin(event) {
        this.minAngle = event.target.value;
        },
        updateMax(event) {
        this.maxAngle = event.target.value;
        }
    }
    });

    // input 3
    var vm = new Vue({
    el: '#app-2',
    data: {
        minAngle: 40,
        maxAngle: 120
    },
    computed: {
        sliderMin: {
        get: function () {
            return parseInt(this.minAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val > this.maxAngle) {
            this.maxAngle = val;
            }
            this.minAngle = val;
        }
        },
        sliderMax: {
        get: function () {
            return parseInt(this.maxAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val < this.minAngle) {
            this.minAngle = val;
            }
            this.maxAngle = val;
        }
        }
    },
    methods: {
        updateMin(event) {
        this.minAngle = event.target.value;
        },
        updateMax(event) {
        this.maxAngle = event.target.value;
        }
    }
    });

    // input 4
    var vm = new Vue({
    el: '#app-3',
    data: {
        minAngle: 75,
        maxAngle: 200
    },
    computed: {
        sliderMin: {
        get: function () {
            return parseInt(this.minAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val > this.maxAngle) {
            this.maxAngle = val;
            }
            this.minAngle = val;
        }
        },
        sliderMax: {
        get: function () {
            return parseInt(this.maxAngle);
        },
        set: function (val) {
            val = parseInt(val);
            if (val < this.minAngle) {
            this.minAngle = val;
            }
            this.maxAngle = val;
        }
        }
    },
    methods: {
        updateMin(event) {
        this.minAngle = event.target.value;
        },
        updateMax(event) {
        this.maxAngle = event.target.value;
        }
    }
    });

    // input 5
    var vm = new Vue({
        el: '#app-4',
        data: {
            minAngle: 75,
            maxAngle: 200
        },
        computed: {
            sliderMin: {
            get: function () {
                return parseInt(this.minAngle);
            },
            set: function (val) {
                val = parseInt(val);
                if (val > this.maxAngle) {
                this.maxAngle = val;
                }
                this.minAngle = val;
            }
            },
            sliderMax: {
            get: function () {
                return parseInt(this.maxAngle);
            },
            set: function (val) {
                val = parseInt(val);
                if (val < this.minAngle) {
                this.minAngle = val;
                }
                this.maxAngle = val;
            }
            }
        },
        methods: {
            updateMin(event) {
            this.minAngle = event.target.value;
            },
            updateMax(event) {
            this.maxAngle = event.target.value;
            }
        }
    });


    // var canvas = document.getElementById("signature-pad");

    // function resizeCanvas() {
    //     var ratio = Math.max(window.devicePixelRatio || 1, 1);
    //     canvas.width = canvas.offsetWidth * ratio;
    //     canvas.height = canvas.offsetHeight * ratio;
    //     canvas.getContext("2d").scale(ratio, ratio);
    // }
    // window.onresize = resizeCanvas;
    // resizeCanvas();

    // var signaturePad = new SignaturePad(canvas, {
    //     backgroundColor: 'white'
    // });

    // document.getElementById("clear").addEventListener('click', function() {
    //     signaturePad.clear();
    // })

    // var canvas = document.getElementById("signature-pad-2");

    // function resizeCanvas() {
    //     var ratio = Math.max(window.devicePixelRatio || 1, 1);
    //     canvas.width = canvas.offsetWidth * ratio;
    //     canvas.height = canvas.offsetHeight * ratio;
    //     canvas.getContext("2d").scale(ratio, ratio);
    // }
    // window.onresize = resizeCanvas;
    // resizeCanvas();

    // var signaturePad2 = new SignaturePad(canvas, {
    //     backgroundColor: 'white'
    // });

    // document.getElementById("clear2").addEventListener('click', function() {
    //     signaturePad2.clear();
    // })

// document.addEventListener("DOMContentLoaded", function() {
//     document.getElementById("submit-btn").addEventListener("click", function(event) {
//         event.preventDefault();

//         // Validation for Patient Name
//         var firstName = document.getElementById("patient-first-name").value;
//         var lastName = document.getElementById("patient-last-name").value;
//         var firstNameError = document.getElementById("patient-first-name-error");
//         var lastNameError = document.getElementById("patient-last-name-error");
//         var isValid = true;

//         if (firstName.trim() === "") {
//             firstNameError.textContent = "First name is required.";
//             isValid = false;
//         }
//         if (lastName.trim() === "") {
//             lastNameError.textContent = "Last name is required.";
//             isValid = false;
//         }

//         // Validation for Patient Date of Birth
//         var dob = document.getElementById("patient-dob").value;
//         var dobError = document.getElementById("patient-dob-error");

//         if (dob.trim() === "") {
//             dobError.textContent = "Date of birth is required.";
//             isValid = false;
//         }
//         // Validation for Chronic Care Management (CCM)
//         // var ccmYes = document.getElementById("ccm-yes");
//         // var ccmNo = document.getElementById("ccm-no");
//         // var ccmError = document.getElementById("ccm-error");

//         // if (!ccmYes.checked && !ccmNo.checked) {
//         //     ccmError.textContent = "Please select an option for Chronic Care Management (CCM).";
//         //     isValid = false;
//         // }

//         // Validation for TeleMate Health for Remote Patient Monitoring (RPM)
//         var rpmYes = document.getElementById("rpm-yes");
//         var rpmNo = document.getElementById("rpm-no");
//         var rpmError = document.getElementById("rpm-error");

//         if (!rpmYes.checked && !rpmNo.checked) {
//             rpmError.textContent = "Please select an option for TeleMate Health for Remote Patient Monitoring (RPM).";
//             isValid = false;
//         }


//         // var beginchronicyes = document.getElementById("begin-chronicyes");
//         // var beginchronicno = document.getElementById("begin-chronicno");
//         // var ccmError = document.getElementById("ccm-error");

//         // if (!beginchronicyes.checked && !beginchronicno.checked) {
//         //     console.log("hello")
//         //     ccmError.textContent = "Please select an option.";
//         //     isValid = false;
//         // }


//         // Validation for Patient to begin Remote Patient Monitoring with peripherals
//         var bpMonitor = document.getElementById("bp-monitor");
//         var pulseOximeter = document.getElementById("pulse-oximeter");
//         var glucometer = document.getElementById("glucometer");
//         var scale = document.getElementById("scale");
//         var peripheralsError = document.getElementById("peripherals-error");

//         if (!rpmYes.checked) {
//             if (!bpMonitor.checked && !pulseOximeter.checked && !glucometer.checked && !scale.checked) {
//             peripheralsError.textContent = "Please select at least one peripheral for Remote Patient Monitoring.";
//             isValid = false;
//         }
//         }


//         // If all validations pass, you can submit the form
//         if (isValid) {
//             // For now, I'm just logging the success message
//         }
//         if (isValid) {
//             document.getElementById("patient-form").submit();
//         }
//     });
// });


$("#provider-phone").inputmask({
    "mask": "999-999-9999"
});

// document.addEventListener("DOMContentLoaded", function() {
//     document.getElementById("submit-btn").addEventListener("click", function(event) {
//         event.preventDefault();

//         // Validation for Blood Glucometer Testing Frequency
//         var qd = document.getElementById("qd");
//         var bid = document.getElementById("bid");
//         var tidAc = document.getElementById("tid-ac");
//         var acHs = document.getElementById("ac-hs");
//         var glucometerError = document.getElementById("glucometer-error");
//         var isValid = false;

//         if (qd.checked || bid.checked || tidAc.checked || acHs.checked) {
//             isValid = true;
//         }

//         if (!isValid) {
//             glucometerError.textContent = "Please select at least one frequency for Blood Glucometer Testing.";
//         } else {
//             glucometerError.textContent = "";
//             // Form submission logic here
//         }
//     });
// });

// document.addEventListener("DOMContentLoaded", function() {
//     document.getElementById("submit-btn").addEventListener("click", function(event) {
//         event.preventDefault();

//         // Validation for Provider Name
//         var providerFirstName = document.getElementById("provider-first-name").value;
//         var providerLastName = document.getElementById("provider-last-name").value;
//         var providerCredential = document.getElementById("provider-credential").value;
//         var providerFirstNameError = document.getElementById("provider-first-name-error");
//         var providerLastNameError = document.getElementById("provider-last-name-error");
//         var providerCredentialError = document.getElementById("provider-credential-error");
//         var isValid = true;

//         if (providerFirstName.trim() === "") {
//             providerFirstNameError.textContent = "First name is required.";
//             isValid = false;
//         } else {
//             providerFirstNameError.textContent = "";
//         }

//         if (providerLastName.trim() === "") {
//             providerLastNameError.textContent = "Last name is required.";
//             isValid = false;
//         } else {
//             providerLastNameError.textContent = "";
//         }

//         if (providerCredential.trim() === "") {
//             providerCredentialError.textContent = "Credential is required.";
//             isValid = false;
//         } else {
//             providerCredentialError.textContent = "";
//         }

//         // Validation for Nurse Name
//         var nurseFirstName = document.getElementById("nurse-first-name").value;
//         var nurseLastName = document.getElementById("nurse-last-name").value;
//         var nurseCredential = document.getElementById("nurse-credential").value;
//         var nurseFirstNameError = document.getElementById("nurse-first-name-error");
//         var nurseLastNameError = document.getElementById("nurse-last-name-error");
//         var nurseCredentialError = document.getElementById("nurse-credential-error");

//         if (nurseFirstName.trim() === "") {
//             nurseFirstNameError.textContent = "First name is required.";
//             isValid = false;
//         } else {
//             nurseFirstNameError.textContent = "";
//         }

//         if (nurseLastName.trim() === "") {
//             nurseLastNameError.textContent = "Last name is required.";
//             isValid = false;
//         } else {
//             nurseLastNameError.textContent = "";
//         }

//         if (nurseCredential.trim() === "") {
//             nurseCredentialError.textContent = "Credential is required.";
//             isValid = false;
//         } else {
//             nurseCredentialError.textContent = "";
//         }

//         // Validation for Today's Date
//         var todaysDate = document.getElementById("todays-date").value;
//         var todaysDateError = document.getElementById("todays-date-error");

//         if (todaysDate.trim() === "") {
//             todaysDateError.textContent = "Today's date is required.";
//             isValid = false;
//         } else {
//             todaysDateError.textContent = "";
//         }

//         // Form submission
//         if (isValid) {
//             // Form submission logic here
//         }
//     });
// });

$(document).ready(function() {
    // Document ready hone par event listener attach karna
    $('#rpm-yes, #rpm-no').change(function() {

        if ($('#rpm-yes').is(":checked")) {
            $('.rpm-show').addClass("active");
            // $('div.rpm-note2').addClass("menuitemshow");
            // $('div.rpm-show').addClass("show");
            // $('div.vital-sec').addClass("show");
        } else {
            // $('div.rpm-note2').removeClass("menuitemshow");////////////////
            // $('div.rpm-show').addClass("show");
            $('.rpm-show').removeClass("active");
            // $('div.vital-sec').addClass("show");
        }
        if ($('#rpm-no').is(":checked")) {
            $('.rpm-show').removeClass("active");
            // $('div.rpm-note2').removeClass("menuitemshow");//
            // $('div.rpm-show').removeClass("show");
            // $('div.vital-sec').addClass("show");
        }
    });
});



(function($) {
    $.fn.uploader = function(options) {
        var settings = $.extend({
                MessageAreaText: "No files selected.",
                MessageAreaTextWithFiles: "File List:",
                DefaultErrorMessage: "Unable to open this file.",
                BadTypeErrorMessage: "We cannot accept this file type at this time.",
                acceptedFileTypes: [
                    "pdf",
                    "jpg",
                    "gif",
                    "jpeg",
                    "bmp",
                    "tif",
                    "tiff",
                    "png",
                    "xps",
                    "doc",
                    "docx",
                    "fax",
                    "wmp",
                    "ico",
                    "txt",
                    "cs",
                    "rtf",
                    "xls",
                    "xlsx"
                ]
            },
            options
        );

        var uploadId = 1;
        //update the messaging
        $(".file-uploader__message-area p").text(
            options.MessageAreaText || settings.MessageAreaText
        );

        //create and add the file list and the hidden input list
        var fileList = $('<ul class="file-list"></ul>');
        var hiddenInputs = $('<div class="hidden-inputs hidden"></div>');
        $(".file-uploader__message-area").after(fileList);
        $(".file-list").after(hiddenInputs);

        //when choosing a file, add the name to the list and copy the file input into the hidden inputs
        $(".file-chooser__input").on("change", function() {
            var files = $(this)[0].files;

            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var fileName = file.name; // Directly access the file name

                // Your existing code continues...
                var file = files[i];
                var fileName = file.name.match(/([^\\\/]+)$/)[0];

                //clear any error condition
                $(".file-chooser").removeClass("error");
                $(".error-message").remove();

                //validate the file
                var check = checkFile(fileName);
                if (check === "valid") {
                    // move the 'real' one to hidden list
                    $(".hidden-inputs").append($(".file-chooser__input"));

                    //insert a clone after the hiddens (copy the event handlers too)
                    $(".file-chooser").append(
                        $(".file-chooser__input").clone({
                            withDataAndEvents: true
                        })
                    );

                    //add the name and a remove button to the file-list
                    $(".file-list").append(
                        '<li style="display: none;"><span class="file-list__name">' +
                        fileName +
                        '</span><button class="removal-button" data-uploadid="' +
                        uploadId +
                        '"></button></li>'
                    );
                    $(".file-list").find("li:last").show(800);

                    //removal button handler
                    $(".removal-button").on("click", function(e) {
                        e.preventDefault();

                        //remove the corresponding hidden input
                        $(
                            '.hidden-inputs input[data-uploadid="' +
                            $(this).data("uploadid") +
                            '"]'
                        ).remove();

                        //remove the name from file-list that corresponds to the button clicked
                        $(this)
                            .parent()
                            .hide("puff")
                            .delay(10)
                            .queue(function() {
                                $(this).remove();
                            });

                        //if the list is now empty, change the text back
                        if ($(".file-list li").length === 0) {
                            $(".file-uploader__message-area").text(
                                options.MessageAreaText || settings.MessageAreaText
                            );
                        }
                    });

                    //so the event handler works on the new "real" one
                    $(".hidden-inputs .file-chooser__input")
                        .removeClass("file-chooser__input")
                        .attr("data-uploadId", uploadId);

                    //update the message area
                    $(".file-uploader__message-area").text(
                        options.MessageAreaTextWithFiles ||
                        settings.MessageAreaTextWithFiles
                    );

                    uploadId++;
                } else {
                    //indicate that the file is not ok
                    $(".file-chooser").addClass("error");
                    var errorText =
                        options.DefaultErrorMessage || settings.DefaultErrorMessage;

                    if (check === "badFileName") {
                        errorText =
                            options.BadTypeErrorMessage || settings.BadTypeErrorMessage;
                    }

                    $(".file-chooser__input").after(
                        '<p class="error-message">' + errorText + "</p>"
                    );
                }
            }
        });

        var checkFile = function(fileName) {
            var accepted = "invalid",
                acceptedFileTypes =
                this.acceptedFileTypes || settings.acceptedFileTypes,
                regex;

            for (var i = 0; i < acceptedFileTypes.length; i++) {
                regex = new RegExp("\\." + acceptedFileTypes[i] + "$", "i");

                if (regex.test(fileName)) {
                    accepted = "valid";
                    break;
                } else {
                    accepted = "badFileName";
                }
            }

            return accepted;
        };
    };
})($);

//init
$(document).ready(function() {
    $(".fileUploader").uploader({
        MessageAreaText: "No files selected. Please select a file."
    });
});



// Uses jSignature for signature imput: https://willowsystems.github.io/jSignature/

</script>


<script>
    const otherInput = document.querySelector('.other-input');
    const radioButtons = document.querySelectorAll('input[type="radio"][name="visit_was_made_via"]');

    radioButtons.forEach(function(radioButton) {
        radioButton.addEventListener('change', function() {
            if (radioButtons[3].checked) { // Check if "Other" radio button is selected
                otherInput.style.display = 'inline-block';
            } else {
                otherInput.style.display = 'none';
            }
        });
    });
</script>