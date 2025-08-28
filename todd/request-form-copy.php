<?php
session_start();
include 'header.php'
?>

<main>
    <section class="become-client-bnner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Request for RPM/CCM Services
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <form action="backend/request-form.php" method="post" id="patient-form" onsubmit="return validateForm()" enctype="multipart/form-data">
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

                        <!-- <div class="form-title">
                            <h2>Please complete this form if you are interested in Remote Patient Monitoring. A TeleMate Health representative will call you in the next 2-3 business days.</h2>
                        </div> -->
                        <div class="rpm-form-deatil border-none">
                            <div class="pate-det flex-column">
                                <div class="petient-title">
                                    <h2>Please attach or fax the following:*</h2>
                                </div>
                                <div class="req-f-table">
                                    <div class="overflow-table">
                                        <div class="col-12">
                                            <div class="table-parent">
                                                <table class="datatables-ajax table-responsive table-stripe table" id="orders-table">
                                                    <thead>
                                                        <tr class="tbl-head">
                                                            <th></th>
                                                            <th class="bg-gray">Attached</th>
                                                            <th class="bg-gray">Faxed</th>
                                                            <th class="bg-gray">Don't Have</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="comm-report-tbl">
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">Demographic Page (Required)</td>
                                                            <fieldset id="group1">
                                                                <td><input type="radio" value="Attached" name="demographic_page" required></td>
                                                                <td><input type="radio" value="Faxed" name="demographic_page" required></td>
                                                                <td><input type="radio" value="Don't Have" name="demographic_page" required></td>
                                                            </fieldset>
                                                        </tr>
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">H&P</td>
                                                            <fieldset id="group2">
                                                                <td><input type="radio" value="Attached" name="H&P" required></td>
                                                                <td><input type="radio" value="Faxed" name="H&P" required></td>
                                                                <td><input type="radio" value="Don't Have" name="H&P" required></td>
                                                            </fieldset>
                                                        </tr>
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">Medication List</td>
                                                            <fieldset id="group3">
                                                                <td><input type="radio" value="Attached" name="medication_list" required></td>
                                                                <td><input type="radio" value="Faxed" name="medication_list" required></td>
                                                                <td><input type="radio" value="Don't Have" name="medication_list" required></td>
                                                            </fieldset>
                                                        </tr>
                                                        <tr class="even active-tr">
                                                            <td class="sorting_1 bg-gray">Hospital Discharge Summary (as applicable)</td>
                                                            <fieldset id="group4">
                                                                <td><input type="radio" value="Attached" name="hospital_discharge_summary" required></td>
                                                                <td><input type="radio" value="Faxed" name="hospital_discharge_summary" required></td>
                                                                <td><input type="radio" value="Don't Have" name="hospital_discharge_summary" required></td>
                                                            </fieldset>
                                                        </tr>
                                                        <!-- Add more rows as needed -->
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
                            <!-- <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Patient Date Of Birth*</h2>
                                </div> -->
                                <!-- Your input fields and validation messages go here -->
                            <!-- </div> -->
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Patient Name*</h2>
                                    <div class="doble-input">
                                        <div class="petient-input-1">
                                            <input id="patient-first-name" name="patient_first_name" type="text" required>
                                            <p>First Name</p>
                                            <div id="patient-first-name-error" class="error-message"></div> <!-- Error message container for first name -->
                                        </div>
                                        <div class="petient-input-1">
                                            <input id="patient-last-name" name="patient_last_name" type="text" required>
                                            <p>Last Name</p>
                                            <div id="patient-last-name-error" class="error-message"></div> <!-- Error message container for last name -->
                                        </div>
                                    </div>
                                </div>
                                <div class="petient-title">
                                    <h2>Patient Date of Birth*</h2>
                                    <div class="petient-input-1">
                                    <input id="patient-dob" name="patient_dob" type="date" required>
                                    <div id="patient-dob-error" class="error-message"></div> <!-- Error message container for DOB -->
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title petient-input-1 input-width">

                                    <h2>Patient Phone Number*</h2>
                                    <input id="patient-phone" name="patient_phone_number" type="tel" placeholder="(000) 000-0000" maxlength="15" required>
                                    <div id="patient-phone-error" class="error-message"></div> <!-- Error message container for patient's phone -->

                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title w-100">
                                    <h2>Patient to begin Chronic Care Management (CCM)?*</h2>
                                    <fieldset id="group10" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="ccm-yes" type="radio" value="yes" name="patient_to_begin_chronic_care_management_ccm" required> <label for="ccm-yes">Yes</label> </div>
                                        <div class="pet-radio-input"> <input id="ccm-no" type="radio" value="no" name="patient_to_begin_chronic_care_management_ccm" required> <label for="ccm-no">No</label> </div>
                                        <div id="ccm-error" class="error-message"></div> <!-- Error message container for CCM -->
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title w-100">
                                    <h2>TeleMate Health to evaluate and treat for Remote Patient Monitoring (RPM) with standard parameters.*</h2>
                                    <fieldset id="group11" class="pet-radio">
                                        <div class="pet-radio-input"> <input id="rpm-yes" type="radio" value="yes" name="telemate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(rpm)_with_standard_parameters" required> <label for="rpm-yes">Yes = TeleMate Health determines peripherals based on diagnosis and standard parameters are applied</label> </div>
                                        <div class="pet-radio-input"> <input id="rpm-no" type="radio" value="no" name="telemate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(rpm)_with_standard_parameters" required> <label for="rpm-no">No = Provider determines peripherals and parameters.</label> </div>
                                        <div id="rpm-error" class="error-message"></div> <!-- Error message container for RPM -->
                                    </fieldset>
                                </div>
                                
                            </div>

                            <div class="pate-det rpm-show">
                                <div class="petient-title w-100">
                                    <h2>Patient to begin Remote Patient Monitoring with the following peripherals:</h2>
                                    <fieldset id="group12" class="pet-radio d-block">
                                        <div class="pet-radio-input">
                                            <input id="BloodPressureMonitor" class="bpm-po-scale-inputs" type="checkbox" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="BPM" data-check='blood' >
                                            <label for="BloodPressureMonitor">Blood Pressure Monitor</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="PulseOximeterWithHRMonitor" class="bpm-po-scale-inputs" type="checkbox" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Pulse Oximeter" data-check='Pulse'>
                                            <label for="PulseOximeterWithHRMonitor">Pulse Oximeter with HR Monitor</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="Glucometer" type="checkbox" class="bpm-po-scale-inputs" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Glucometer" data-check='Glucometer'>
                                            <label for="Glucometer">Glucometer</label>
                                        </div>
                                        <div class="pet-radio-input">
                                            <input id="Scale" type="checkbox" class="bpm-po-scale-inputs" name="patient_to_begin_remote_patient_monitoring_with_the_following_peripherals[]" value="Scale" data-check='Scale'>
                                            <label for="Scale">Scale</label>
                                        </div>
                                        <div id="peripherals-error" class="error-message"></div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="pate-det rpm-note">
                                    <div class="petient-title w-100 ">
                                        <h2>Notes:</h2>
                                        <textarea name="teleMate_health_to_evaluate_and_treat_for_remote_patient_monitoring_(RPM)_with_standard_parameters_notes" id="" cols="30" rows="10"></textarea>
                                    </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section id="bloodMonitorSec" class=" rpm-show">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-12">
                        <div class="vital-sec-hd">
                            <h2>Vital Sign Goals</h2>
                            <p>Please slide to indicate changes to parameters. Standard parameters are preset.</p>
                        </div>
                        <div class="Blood" id="BloodPressureSection">
                            <div class="petient-title meter show" data-sec='blood'>
                                <h2 class="input-range-css">
                                <label for="amount6">Blood Pressure - Systolic (mmHg)</label>
                                <input type="text" id="amount6" name="blood_pressure_systolic_(mmHg)" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;">
                                </h2>

                                <div id="slider-range6" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title meter show" data-sec='blood'>
                                <h2 class="input-range-css">
                                <label for="amount7">Blood Pressure Diastolic (mmHg)</label>
                                <input type="text" id="amount7" name="blood_pressure_diastolic_(mmHg)" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;">
                                </h2>

                                <div id="slider-range7" class="slider-range-meter"></div>
                            </div>
                        </div>
                        <div class="Heart"  id="PulseOximeterSection">
                            <div class="petient-title meter show"  data-sec2='Pulse'>
                                <h2 class="input-range-css">
                                <label for="amount8">Heart Rate</label>
                                <input type="text" id="amount8" name="heart_rate" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;">
                                </h2>

                                <div id="slider-range8" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title meter show" data-sec='Pulse'>
                                 <h2 class="input-range-css">
                                <label for="amount9">O2 Stats</label>
                                <input type="text" id="amount9" name="O2_stats" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;">
                                </h2>

                                <div id="slider-range9" class="slider-range-meter"></div>
                            </div>

                        </div>
                        <div class="Glucose" id="GlucometerSection">
                            <div class="petient-title  meter show" data-sec='Glucometer'>
                                <h2 class="input-range-css">
                                <label for="amount10">Blood Glucose</label>
                                <input type="text" id="amount10" name="blood_glucose" class="ammount-css" readonly="" style="border:0; color:#f6931f; font-weight:bold;">
                                </h2>

                                <div id="slider-range10" class="slider-range-meter"></div>
                            </div>
                            <div class="petient-title  meter show" data-sec='Glucometer'>
                                <h2>Blood Glucometer Testing Frequency</h2>
                                <fieldset id="group15" class="pet-radio d-block">
                                    <div class="pet-radio-input"> <input name="blood_glucometer_testing_frequency[]" id="qd" type="checkbox" value="QD"> <label for="qd">QD</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="bid" type="checkbox" value="BID"> <label for="bid">BID</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="tid-ac" type="checkbox" value="TID AC"> <label for="tid-ac">TID AC</label></div>
                                    <div class="pet-radio-input"><input name="blood_glucometer_testing_frequency[]" id="ac-hs" type="checkbox" value="AC and HS"> <label for="ac-hs">AC and HS</label></div>
                                </fieldset>
                                <div id="glucometer-error" class="error-message"></div> <!-- Error message container for glucometer frequency -->
                            </div>
                        </div>
                        <div class="Weight" id="ScaleSection">
                            <div class="petient-title w-100  meter show" data-sec='Scale'>
                                <h2>Weight</h2>
                                <textarea name="weight" cols="30" rows="10">Weight gain of 2 lbs or more in 2 consecutive days, or 5 lbs in a week</textarea>
                            </div>
                        </div>
                        <div class="pate-det">
                                <div class="petient-title w-100 ">
                                    <h2>Notes:</h2>
                                    <textarea name="notes" id="" cols="30" rows="10"></textarea>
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
                        <div class="vital-sec-hd">
                            <span>Please choose only the appropriate signature box. It will automatically close the other one.</span>
                        </div>
                        <div class="pate-det">
                            <div class="petient-title privide-signature sign1 ">
                                <h2>Provider Signature:</h2>
                                <div class="flex-row ">
                                    <div class="wrapper">



                                        <form method="post" class="noprint" id="signature-form">
                                            <div id="signature"></div>
                                            <div>
                                            <div class="clear-btn">
                                            <button type="button" id="reset"><span> Reset </span></button>
                                                <textarea id="signature_capture" name="provider_signature" hidden></textarea>
                                            </div>
                                        </form>

                                        </div> <!--#content-->
                                        <!-- <canvas name="provider_signature" id="signature-pad" width="306" height="80"></canvas> -->
                                    </div>

                                </div>
                            </div>
                            <div class="petient-title nursing-signature sign2 ">
                                <h2>Nurse Signature</h2>
                                <div class="flex-row ">
                                <div class="wrapper">



                                  <form method="post" class="noprint" id="signature-form2">
                                      <div id="signature2"></div>
                                      <div>
                                      <div class="clear-btn">
                                  <button type="button" id="reset2"><span> Reset </span></button>
                                          <textarea id="signature_capture2" name="nurse_signature" hidden></textarea>
                                      </div>
                                  </form>

                                  </div> <!--#content-->
                                  <!-- <canvas name="provider_signature" id="signature-pad" width="306" height="80"></canvas> -->
                              </div>
                              </div>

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
                        <div class="pate-det nursing-signature">
                            <div class="petient-title w-100">
                                <h2>Nurse Name</h2>
                                <div class="doble-input">
                                    <div class="petient-input-1 input-width">
                                        <input name="nurse_first_name" id="nurse-first-name" type="text">
                                        <p>First Name</p>
                                        <div id="nurse-first-name-error" class="error-message"></div> <!-- Error message container for nurse first name -->
                                    </div>
                                    <div class="petient-input-1 input-width">
                                        <input name="nurse_last_name" id="nurse-last-name" type="text">
                                        <p>Last Name</p>
                                        <div id="nurse-last-name-error" class="error-message"></div> <!-- Error message container for nurse last name -->
                                    </div>
                                    <div class="petient-input-1 pet-small-input">
                                        <input name="nurse_credential" id="nurse-credential" type="text">
                                        <p>Credential</p>
                                        <div id="nurse-credential-error" class="error-message"></div> <!-- Error message container for nurse credential -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pate-det">
                            <div class="petient-title petient-input-1">
                                <h2>Today's Date:*</h2>
                                <input id="currentDate" type="date" name="today's_date" class="required-input">
                                <div id="todays-date-error" class="error-message"></div> <!-- Error message container for today's date -->
                            </div>
                            <div class="petient-title petient-input-1">
                                <h2>Provider Phone</h2>
                                <input name="provider_phone" id="provider-phone" type="tel" placeholder="(000) 000-0000" maxlength="15">
                                <div class="sign-para">
                                    <p>Please enter a valid phone number.</p>
                                </div>
                            </div>
                        </div>
                        <div class="pate-det">
                            <div class="petient-title petient-input-1">
                                <h2>Please verify that you are human*</h2>
                                <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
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
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script> -->
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script src="https://cdn.rawgit.com/willowsystems/jSignature/master/libs/jSignature.min.js"></script>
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
    // document.getElementById("submit-btn").addEventListener("click", function(event) {
    //     event.preventDefault();

    //     // Validation for Patient Name
    //     var firstName = document.getElementById("patient-first-name").value;
    //     var lastName = document.getElementById("patient-last-name").value;
    //     var firstNameError = document.getElementById("patient-first-name-error");
    //     var lastNameError = document.getElementById("patient-last-name-error");
    //     var isValid = true;

        // if (firstName.trim() === "") {
        //     firstNameError.textContent = "First name is required.";
        //     isValid = false;
        // } else {
        //     firstNameError.textContent = ""; // Clear error message if valid
        // }
        // if (lastName.trim() === "") {
        //     lastNameError.textContent = "Last name is required.";
        //     isValid = false;
        // } else {
        //     lastNameError.textContent = ""; // Clear error message if valid
        // }

        // Validation for Patient Date of Birth
        // var dob = document.getElementById("patient-dob").value;
        // var dobError = document.getElementById("patient-dob-error");

        // if (dob.trim() === "") {
        //     dobError.textContent = "Date of birth is required.";
        //     isValid = false;
        // } else {
        //     dobError.textContent = ""; // Clear error message if valid
        // }

        // Validation for Patient Phone Number
        // var phone = document.getElementById("patient-phone").value;
        // var phoneError = document.getElementById("patient-phone-error");
        // var phonePattern = /^[0-9]{10}$/; // Adjust the pattern as needed

        // if (!phonePattern.test(phone.trim())) {
        //     phoneError.textContent = "Please enter a valid phone number.";
        //     isValid = false;
        // } else {
        //     phoneError.textContent = ""; // Clear error message if valid
        // }

        // Validation for Chronic Care Management (CCM)
        // var ccmYes = document.getElementById("ccm-yes");
        // var ccmNo = document.getElementById("ccm-no");
        // var ccmError = document.getElementById("ccm-error");

        // if (!ccmYes.checked && !ccmNo.checked) {
        //     ccmError.textContent = "Please select an option for Chronic Care Management (CCM).";
        //     isValid = false;
        // } else {
        //     ccmError.textContent = ""; // Clear error message if valid
        // }

        // Validation for TeleMate Health for Remote Patient Monitoring (RPM)
        // var rpmYes = document.getElementById("rpm-yes");
        // var rpmNo = document.getElementById("rpm-no");
        // var rpmError = document.getElementById("rpm-error");

        // if (!rpmYes.checked && !rpmNo.checked) {
        //     rpmError.textContent = "Please select an option for TeleMate Health for Remote Patient Monitoring (RPM).";
        //     isValid = false;
        // } else {
        //     rpmError.textContent = ""; // Clear error message if valid
        // }

        // Validation for Patient to begin Remote Patient Monitoring with peripherals
        // var bpMonitor = document.getElementById("bp-monitor");
        // var pulseOximeter = document.getElementById("pulse-oximeter");
        // var glucometer = document.getElementById("glucometer");
        // var scale = document.getElementById("scale");
        // var peripheralsError = document.getElementById("peripherals-error");

        // if (rpmYes.checked) {
        //     if (!bpMonitor.checked && !pulseOximeter.checked && !glucometer.checked && !scale.checked) {
        //         peripheralsError.textContent = "Please select at least one peripheral for Remote Patient Monitoring.";
        //         isValid = false;
        //     } else {
        //         peripheralsError.textContent = ""; // Clear error message if valid
        //     }
        // } else {
        //     peripheralsError.textContent = ""; // Clear error message if RPM is not selected
        // }

        // If all validations pass, you can submit the form
        // if (isValid) {
        //     document.getElementById("patient-form").submit();
        // }
//     });
// });


$("#patient-phone").inputmask({
    "mask": "(999) 999-9999"
});
$("#provider-phone").inputmask({
    "mask": "(999) 999-9999"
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
//         var recaptcha = document.getElementById("g-recaptcha-response").value;
//         var providerFirstNameError = document.getElementById("provider-first-name-error");
//         var providerLastNameError = document.getElementById("provider-last-name-error");
//         var providerCredentialError = document.getElementById("provider-credential-error");
//         var isValid = true;

//         if (recaptcha === "") {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Oops...',
//                 showConfirmButton: false,
//                 text: 'Please complete the reCAPTCHA to submit the form.',
//             });
//             error = true;;
//         }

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
            $('div.rpm-note').addClass("menuitemshow");
            // $('div.rpm-show').addClass("show");
            // $('div.vital-sec').addClass("show");
        } else {
            $('div.rpm-note').removeClass("menuitemshow");
            // $('div.rpm-show').addClass("show");
            $('.rpm-show').removeClass("active");
            // $('div.vital-sec').addClass("show");
        }
        if ($('#rpm-no').is(":checked")) {
            $('.rpm-show').removeClass("active");
            $('div.rpm-note').removeClass("menuitemshow");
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
        MessageAreaText: "File Upload"
    });
});



// Uses jSignature for signature imput: https://willowsystems.github.io/jSignature/

// $(document).ready(function() {
//     $('#signature').jSignature();
//     var $sigdiv = $('#signature');
//     var datapair = $sigdiv.jSignature('getData', 'svgbase64');

//     $('#signature').bind('change', function(e) {
//         $('.sign2').hide();
//         $('.nursing-signature').hide();

//         var data = $('#signature').jSignature('getData');
//         $("#signature_capture").val(data);
//         $("#help").slideDown(300);

//         // Validation for Nurse Information
//         var nurseFirstName = $('#nurse-first-name').val().trim();
//         var nurseLastName = $('#nurse-last-name').val().trim();
//         var nurseCredential = $('#nurse-credential').val().trim();

//         var nurseFirstNameError = $('#nurse-first-name-error');
//         var nurseLastNameError = $('#nurse-last-name-error');
//         var nurseCredentialError = $('#nurse-credential-error');

//         var isValid = true;

//         if (nurseFirstName === "") {
//             nurseFirstNameError.text("First name is required.");
//             isValid = false;
//         } else {
//             nurseFirstNameError.text(""); // Clear error message if valid
//         }

//         if (nurseLastName === "") {
//             nurseLastNameError.text("Last name is required.");
//             isValid = false;
//         } else {
//             nurseLastNameError.text(""); // Clear error message if valid
//         }

//         if (nurseCredential === "") {
//             nurseCredentialError.text("Credential is required.");
//             isValid = false;
//         } else {
//             nurseCredentialError.text(""); // Clear error message if valid
//         }

//         if (!isValid) {
//             $('.nursing-signature').show();
//         }
//     });

//     $('#reset').click(function(e) {
//         $('#signature').jSignature('clear');
//         $("#signature_capture").val('');
//         $('.sign2').show();
//         $('.nursing-signature').show();
//         e.preventDefault();
//     });
// });
$(document).ready(function() {
    $('#signature').jSignature();
    var $sigdiv = $('#signature');
    var datapair = $sigdiv.jSignature('getData', 'svgbase64');

    $('#signature').bind('change', function(e) {
        $('.sign2').hide();
        $('.nursing-signature').hide();
        $("#nurse-first-name").prop('required', false);
        $("#nurse-last-name").prop('required', false);
        $("#nurse-credential").prop('required', false);

        var data = $('#signature').jSignature('getData');
        $("#signature_capture").val(data);
        $("#help").slideDown(300);
    });

    $('#reset').click(function(e) {
        $('#signature').jSignature('clear');
        $("#signature_capture").val('');
        $('.sign2').show();
        $('.nursing-signature').show();
        $("#nurse-first-name").prop('required', true);
        $("#nurse-last-name").prop('required', true);
        $("#nurse-credential").prop('required', true);
        e.preventDefault();
    });

    $('#signature2').jSignature();
    var $sigdiv2 = $('#signature2');
    var datapair2 = $sigdiv2.jSignature('getData', 'svgbase64');

    $('#signature2').bind('change', function(e) {
        $('.sign1').hide();
        $('.nursing-signature').show();
        $("#nurse-first-name").prop('required', true);
        $("#nurse-last-name").prop('required', true);
        $("#nurse-credential").prop('required', true);

        var data2 = $('#signature2').jSignature('getData');
        $("#signature_capture2").val(data2);
        $("#help").slideDown(300);
    });

    $('#reset2').click(function(e) {
        $('#signature2').jSignature('clear');
        $("#signature_capture2").val('');
        $('.sign1').show();
        $('.nursing-signature').hide();
        $("#nurse-first-name").prop('required', false);
        $("#nurse-last-name").prop('required', false);
        $("#nurse-credential").prop('required', false);
        e.preventDefault();
    });
});


// $('#signature2').jSignature();
// var $sigdiv2 = $('#signature2');
// var datapair = $sigdiv2.jSignature('getData', 'svgbase64');

// $('#signature2').bind('change', function(e) {
//     $('.sign1').hide();
//   var data = $('#signature2').jSignature('getData');
//   $("#signature_capture2").val(data);
//   $("#help").slideDown(300);
// });

// $('#reset2').click(function(e){

//     // $('.sign1').addClass("äctive");
//   $('#signature2').jSignature('clear');
//   $("#signature_capture2").val('');
//   $('.sign1').show();
//   //$("#help").slideUp(300);
//   e.preventDefault();
// });
</script>

    <!-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('patient-form');
            const phoneInput = document.getElementById('patient-phone');
            const errorMessage = document.getElementById('patient-phone-error');

            const validatePhone = () => {
                const phonePattern = /^\(\d{3}\) \d{3}-\d{4}$/; // Pattern for (000) 000-0000 format

                if (phoneInput.value === '') {
                    errorMessage.textContent = 'Phone number is required.';
                    return false;
                } else if (!phonePattern.test(phoneInput.value)) {
                    errorMessage.textContent = 'Please enter a valid phone number in the format (000) 000-0000.';
                    return false;
                } else {
                    errorMessage.textContent = ''; // Clear the error message if valid
                    return true;
                }
            };

            phoneInput.addEventListener('input', validatePhone);

            form.addEventListener('submit', function(event) {
                if (!validatePhone()) {
                    event.preventDefault(); // Prevent form submission if validation fails
                }
            });
        });
    </script> -->
    