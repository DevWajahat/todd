<link rel="stylesheet" href="https://unpkg.com/antd@4.10.0/dist/antd.css">
<link rel="stylesheet" href="https://cdn.rawgit.com/nizarmah/calendar-javascript-lib/master/calendarorganizer.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css">

<?php
session_start();
include 'header.php'
?>

<main class="new-form-system">
    <section class="become-client-bnner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Tell me how can TeleMate Health helps providers and outpatient clinics
                        </h2>
                        <!-- <p class="inner-sec-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has <br> been the industry's standard dummy text </p> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <form action="#" method="post" id="mainForm">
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
                            <?php endif; ?>
                        </div>

                        <div class="form-title">
                            <h2>Please complete this form if you are interested in Remote Patient Monitoring. A TeleMate Health representative will call you in the next 2-3 business days.</h2>
                        </div>
                        <div class="rpm-form-deatil  rpm-form-deatil-2">
                            <div class="">
                                <div class="petient-title petient-title2 mt-4">
                                    <h2>I would like to learn more about how TeleMate Health can: <span style="color: #DC2626;">*</span></h2>
                                </div>
                                <div class="checkbox-wrapper">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked">
                                                <label class="form-check-label" for="flexCheckChecked">Improve clinical outcomes</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked1">
                                                <label class="form-check-label" for="flexCheckChecked1">Improve patient quality of life</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked2">
                                                <label class="form-check-label" for="flexCheckChecked2">Communicate with acute discharged patients and schedule PCP follow-up</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked3">
                                                <label class="form-check-label" for="flexCheckChecked3">Create new provider billable events that most other RPM/CCM cannot</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked4">
                                                <label class="form-check-label" for="flexCheckChecked4">Reduce nonbillable patient calls</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked5">
                                                <label class="form-check-label" for="flexCheckChecked5">Bridge gaps to improve MIPS</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked6">
                                                <label class="form-check-label" for="flexCheckChecked6">Improve HEDIS outcomes</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked7">
                                                <label class="form-check-label" for="flexCheckChecked7">Avoid an RPM/CCM contract</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked8">
                                                <label class="form-check-label" for="flexCheckChecked8">Not have to submit RPM/CCM claims and reconcile payment with vendor</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input utilizing-radiocheck-health" type="checkbox" value="" id="flexCheckChecked9">
                                                <label class="form-check-label" for="flexCheckChecked9">All of the above</label>
                                            </div>
                                        </div>
                                    </div>
                                    <span id="glucometer-error-health" class="error-message"></span>
                                </div>
                            </div>
                            <div class="pate-det row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>First Name <span style="color: #DC2626;">*</span></h2>
                                        <input id="first-name" name="first_name" type="text">
                                        <div id="first-name-error" class="error-message"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>Last Name <span style="color: #DC2626;">*</span></h2>
                                        <input id="last-name" name="last_name" type="text">
                                        <div id="last-name-error" class="error-message"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>Practice Name</h2>
                                        <input id="practice-name" name="practice_name" type="text">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>Title</h2>
                                        <input id="title-name" name="title_name" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>Patient Phone <span style="color: #DC2626;">*</span></h2>
                                        <input id="phone" name="pateint_phone" type="tel" placeholder="000-000-0000" pattern="\\d{3}\-\d{3}-\d{4}" maxlength="12">
                                        <div id="phone-error" class="error-message"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="petient-title petient-input-1">
                                        <h2>Email <span style="color: #DC2626;">*</span></h2>
                                        <input id="dob" name="date_of_birth" type="text">
                                        <div id="dob-error" class="error-message"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="petient-title petient-title2 mt-4">
                                <h2>Please call me at the following time:</h2>
                            </div>
                            <!--  <div class="calender-wrapper">
                            //     <div class="row row-gap-3">


                            //         <div class="col-md-6">
                            //             <div id="calendar"></div>
                            //         </div>

                            //         <input type="hidden" id="date">
                            //         <input type="hidden" id="year">
                            //         <input type="hidden" id="month">

                            //         <div class="col-md-6">
                            //             <div class="sloting">
                            //                 <span class="select-orgiznize"></span>
                            //                 <div class="slot-wrapper">
                            //                     <label for="time1" class="appointment-slot">
                            //                         <h4>8:00 PM</h4>
                            //                         <input class="d-none" type="radio" id="time1" name="schedule">
                            //                     </label>
                            //                     <label for="time2" class="appointment-slot">
                            //                         <h4>8:00 PM</h4>
                            //                         <input class="d-none" type="radio" id="time2" name="schedule">
                            //                     </label>
                            //                     <label for="time3" class="appointment-slot">
                            //                         <h4>9:00 PM</h4>
                            //                         <input class="d-none" type="radio" id="time3" name="schedule">
                            //                     </label>
                            //                     <label for="time4" class="appointment-slot">
                            //                         <h4>10:00 PM</h4>
                            //                         <input class="d-none" type="radio" id="time4" name="schedule">
                            //                     </label>

                            //                 </div>
                            //                 <div class="d-flex gap-2 align-items-center time-zone-wrap">
                            //                     <i class="fa-regular fa-clock"></i>
                            //                     <select class="js-example-basic-single timezone" name="state"></select>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     </div>
                            //     <div class="row">
                            //         <div class="col-12">
                            //             <div class="appointmentFieldRow forSelectedDate hasFormerly">
                            //                 <div class="forSelectedDateItem"><span class="forSelectedDateTitle" aria-live="polite">Selected Time</span><span aria-live="polite"> <span class="time-slot-select">8:00 PM</span> <span class="select-orgiznize"></span></span></div>
                            //                 <button type="button" class="cancel cancelSelectionBtn">Cancel Selection</button>
                            //             </div>


                            //         </div>
                            //     </div>

                                  </div> -->
                            <div class="radio-wrapper mb-5">
                                <div class="petient-title petient-title2">
                                    <h2>What EMR are you utilizing? <span style="color: #DC2626;">*</span></h2>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-check">
                                            <input class="form-check-input utilizing-radiocheck" type="radio" value="" name="emr" id="radiocheck1" onclick="show2();">
                                            <label class="form-check-label" for="radiocheck1">Athena</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input utilizing-radiocheck" type="radio" value="" name="emr" id="radiocheck2" onclick="show2();">
                                            <label class="form-check-label" for="radiocheck2">Cerner</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input utilizing-radiocheck" type="radio" value="" name="emr" id="radiocheck3" onclick="show2();">
                                            <label class="form-check-label" for="radiocheck3">Epic</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-check">
                                            <input class="form-check-input utilizing-radiocheck" type="radio" value="" name="emr" id="radiocheck4" onclick="show2();">
                                            <label class="form-check-label" for="radiocheck4">Next Gen</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input utilizing-radiocheck" type="radio" value="other" name="emr" id="radiocheck5" onclick="show1();">
                                            <label class="form-check-label" for="radiocheck5">Other</label>
                                        </div>
                                        <div class="hidden-input" id="hidden-input">
                                            <input type="text" name="otherValue" id="" placeholder="Please type another option here">
                                        </div>
                                    </div>
                                </div>
                                <span id="glucometer-error" class="error-message"></span>
                            </div>
                            <div class="checkbox-wrapper">
                                <div class="petient-title petient-title2">
                                    <h2>Our practice serves the following chronic conditions:</h2>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked11">
                                            <label class="form-check-label" for="flexCheckChecked11">Cardiovascular disease</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked12" onclick="show4();">
                                            <label class="form-check-label" for="flexCheckChecked12">CKD/ESRD</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked13" onclick="show4();">
                                            <label class="form-check-label" for="flexCheckChecked13">Diabetes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked14" onclick="show4();">
                                            <label class="form-check-label" for="flexCheckChecked14">Hypertension</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked15" onclick="show4();">
                                            <label class="form-check-label" for="flexCheckChecked15">Obesity - Weight management and nutrition</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked16" onclick="show4();">
                                            <label class="form-check-label" for="flexCheckChecked16">Pulmonary</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked17" onclick="show3();">
                                            <label class="form-check-label" for="flexCheckChecked17">Other</label>
                                        </div>
                                        <div class="hidden-input" id="hidden-input2">
                                            <input type="text" name="" id="" placeholder="Please type another option here">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="note-box">
                                <p>Only patients on a Medicare part B plan finacially qualify for RPM/CCM services</p>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title ">
                                    <h2>Please verify that you are human <span style="color: #DC2626;">*</span></h2>
                                </div>
                            </div>
                            <div class="submit-btn-patient">
                                <button type="submit" id="submit-btn">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
    </form>
</main>

<?php include 'footer.php' ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.0-alpha1/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.27.0/moment-with-locales.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.31/moment-timezone-with-data.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

<script src="https://cdn.rawgit.com/nizarmah/calendar-javascript-lib/master/calendarorganizer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>



<script>
    $("#phone").inputmask({
        "mask": "999-999-9999"
    });

    document.addEventListener("DOMContentLoaded", function() {
        // document.getElementById("submit-btn").addEventListener("click", function(event) {
        //     // Call validateForm() function to perform form validations
        //     console.log(validateForm() == true)
        //     if(validateForm() == true) {
        //         event.preventDefault();
        //     } 
        //         // Prevent form submission if validations fail

        // });
    });
    let mainForm = document.querySelector("#mainForm");
    mainForm.addEventListener('submit', function(event) {
        event.preventDefault();
        // console.log('submit')
        if (!validateForm()) {
            mainForm.submit()
        } else {
            console.log('error')
        }
    })



    function validateForm() {
        // Get references to all form fields
        var firstName = document.getElementById("first-name").value;
        var lastName = document.getElementById("last-name").value;
        var email = document.getElementById("dob").value;
        var phone = document.getElementById("phone").value;

        // Initialize error flag
        var error = false;
        var emailError = false;
        var phoneError = false;
        var lastNameError = false;
        var firstNameError = false;
        var anyCheckedaError = false;
        var anyCheckedbError = false;

        // var error = false;


        // Reset error messages
        document.getElementById("first-name-error").innerText = "";
        document.getElementById("last-name-error").innerText = "";
        document.getElementById("dob-error").innerText = "";
        document.getElementById("phone-error").innerText = "";


        // Validation for phone number
        if (phone === "") {
            document.getElementById("phone-error").innerText = "Please enter your phone number.";
            // error = true;
            phoneError = true
        } else if (!phone.match(/^\d{3}\-\d{3}-\d{4}$/)) {
            document.getElementById("phone-error").innerText = "Please enter a valid phone number ___-___-____.";
            phoneError = true

        }

        // Validation for first name
        if (firstName === "") {
            document.getElementById("first-name-error").innerText = "Please enter your first name.";
            firstNameError = true;
        }

        // Validation for last name
        if (lastName === "") {
            document.getElementById("last-name-error").innerText = "Please enter your last name.";
            lastNameError = true;
        }

        // Validation for date of birth
        let emailReg = /[a-z0-9\._%+!$&*=^|~#%'`?{}/\-]+@([a-z0-9\-]+\.){1,}([a-z]{2,16})/
        if (email === "") {
            document.getElementById("dob-error").innerText = "Please enter your Email.";
            emailError = true;
        }
        console.log(emailReg.test(email), "regs")
        if (!emailReg.test(email) && email != "") {
            emailError = true;
            document.getElementById("dob-error").innerText = "Please enter valid Email.";

        }




        var utilizingAll = document.querySelectorAll(".utilizing-radiocheck");
        var glucometerError = document.getElementById("glucometer-error");
        utilizingAll.forEach(item => {
            // Check the initial state of the item on page load
            const anyCheckeda = [...utilizingAll].some(item => item.checked);

            if (anyCheckeda) {
                // error = true;
                anyCheckedaError = false;
                glucometerError.textContent = ""; // Clear error message
            } else {
                anyCheckedaError = true;
                glucometerError.textContent = "Please Select Atleast One Option"; // Show error message
            }
            if (mainForm.emr.value == 'other' && mainForm.otherValue.value == '') {
                anyCheckedaError = true
                glucometerError.textContent = "Please enter what EMR are you utilizing";
            }

            // Listen for changes on each item
            item.addEventListener('change', () => {
                // Check if any item is checked
                const anyChecked = [...utilizingAll].some(item => item.checked);

                if (anyChecked) {
                    anyCheckedaError = false;
                    glucometerError.textContent = ""; // Clear error message
                } else {
                    anyCheckedaError = true;
                    glucometerError.textContent = "Please Select Atleast One Option"; // Show error message
                }
            });
        });

        var healthAll = document.querySelectorAll(".utilizing-radiocheck-health");
        var glucometerErrorhealth = document.getElementById("glucometer-error-health");
        healthAll.forEach(item => {
            const anyCheckedb = [...healthAll].some(item => item.checked);

            if (anyCheckedb) {
                anyCheckedbError = false;
                glucometerErrorhealth.textContent = ""; // Clear error message
            } else {
                anyCheckedbError = true;
                glucometerErrorhealth.textContent = "Please Select Atleast One Option"; // Show error message
            }
            item.addEventListener('change', () => {
                // Check if any item is checked
                const anyChecked = [...healthAll].some(item => item.checked);

                if (anyChecked) {
                    anyCheckedbError = false;
                    glucometerErrorhealth.textContent = ""; // Clear error message
                } else {
                    anyCheckedbError = true;
                    glucometerErrorhealth.textContent = "Please Select Atleast One Option"; // Show error message
                }
            });
        })


        // if (!isValidhealth) {
        //     glucometerErrorhealth.textContent = "Please Select";
        // } else {
        //     glucometerErrorhealth.textContent = "";
        // }



        // // Validation for provider phone number
        // if (providerPhone === "") {
        //     document.getElementById("provider-phone-error").innerText = "Please enter your provider's phone number.";
        //     error = true;
        // } else if (!providerPhone.match(/^\(\d{3}\) \d{3}-\d{4}$/)) {
        //     document.getElementById("provider-phone-error").innerText = "Please enter a valid provider's phone number (___) ___-____.";
        //     error = true;
        // }

        console.log(emailError, firstNameError, phoneError, lastNameError, anyCheckedaError, anyCheckedbError)
        if (emailError || firstNameError || lastNameError || phoneError || anyCheckedaError || anyCheckedbError) {
            error = true
        } else {
            error = false
        }


        // Check if any errors occurred
        // if (error) {
        //     // If errors exist, return false to prevent form submission
        //     return false;
        // }
        console.log(error, 'mainError')
        return error;
    }
</script>
<script>
    document.querySelectorAll('.appointment-slot input').forEach(input => {
        input.addEventListener("change", () => {
            document.querySelectorAll('.appointment-slot').forEach(area => {
                area.classList.remove('active')
            })
            if (input.checked) {
                document.querySelector('.appointmentFieldRow').classList.add("active")
                input.parentElement.classList.add("active");
                const text = input.parentElement.querySelector('h4')
                console.log(text)
                document.querySelector('.time-slot-select').textContent = text.textContent
                console.log(input, "checked");
            }
        });
    });

    document.querySelector('.cancelSelectionBtn').addEventListener("click", () => {
        document.querySelectorAll('.appointment-slot input').forEach(input => {
            input.checked = false
        })
        document.querySelectorAll('.appointment-slot').forEach(area => {
            area.classList.remove('active')
        })
        document.querySelector('.appointmentFieldRow').classList.remove("active")
    })

    // Function to create the calendar
    function createCalendar(id, year, month) {
        const elem = document.getElementById(id);
        const mon = month - 1;
        const d = new Date(year, mon);

        // Calendar header with year and month selection
        const header = `<div class="calendar-header">
        <select onchange="changeYear(this.value)">
          ${Array.from({length: 10}, (_, i) => ` < option value = "${new Date().getFullYear() - 5 + i}"
        $ {
            year === new Date().getFullYear() - 5 + i ? 'selected' : ''
        } > $ {
            new Date().getFullYear() - 5 + i
        } < /option>`)} < /
        select > <
            select onchange = "changeMonth(this.value)" >
            $ {
                Array.from({
                    length: 12
                }, (_, i) => `<option value="${i + 1}" ${month === i + 1 ? 'selected' : ''}>${new Date(0, i).toLocaleString('default', { month: 'long' })}</option>`)
            } <
            /select> < /
        div > < div class = "calendar-body" > <
            div class = "d-flex justify-content-around" >
            <
            p > SUN < /p> <
        p > MON < /p> <
        p > TUE < /p> <
        p > WED < /p> <
        p > THU < /p> <
        p > FRI < /p> <
        p > SAT < /p> < /
        div >
            `;

      let buffer = header;
      for (let i = 0; i < getDay(d); i++) {
        buffer += '<div class="day"></div>';
      }

      // Get today's date to highlight
      const today = new Date();
      const todayDay = today.getDate();
      const todayMonth = today.getMonth();
      const todayYear = today.getFullYear();

      // Loop through each day of the month
      while (d.getMonth() === mon) {
        let day = d.getDate();
        let isPast = d < today && !(d.getDate() === today.getDate() && d.getMonth() === today.getMonth() && d.getFullYear() === today.getFullYear());
        // Check if it's the current date
        const isToday = day === todayDay && d.getMonth() === todayMonth && d.getFullYear() === todayYear;

        buffer += ` < div class = "day${isPast ? ' past' : ''} ${isToday ? 'current-date' : ''}"
        $ {
            isPast ? '' : 'onclick="selectDate(this)"'
        } > $ {
            day
        } < /div>`;
        d.setDate(day + 1);
    }

    // Fill remaining empty slots after the last day of the month
    if (getDay(d) !== 0) {
        for (let i = getDay(d); i < 7; i++) {
            buffer += '<div class="day"></div>';
        }
    }

    elem.innerHTML = buffer + '</div>';

    // Automatically select today's date if it's visible
    if (todayMonth === mon && todayYear === year) {
        const todayElement = document.querySelector('.calendar-body .day.current-date');
        if (todayElement) {
            selectDate(todayElement);
        }
    }


    // Fill remaining empty slots after the last day of the month
    if (getDay(d) !== 0) {
        for (let i = getDay(d); i < 7; i++) {
            buffer += '<div class="day"></div>';
        }
    }

    elem.innerHTML = buffer + '</div>';

    // Automatically select today's date if it's visible
    if (todayMonth === mon && todayYear === year) {
        const todayElement = document.querySelector('.calendar-body .day.current-date');
        if (todayElement) {
            selectDate(todayElement);
        }
    }
    }

    // Function to handle date selection
    function selectDate(elem) {
        // Get the selected day
        const selectedDay = parseInt(elem.innerText);
        const selectedMonth = currentMonth.getMonth(); // Get the month of the current calendar
        const selectedYear = currentMonth.getFullYear(); // Get the year of the current calendar
        document.querySelector('#date').setAttribute('value', selectedDay)
        document.querySelector('#year').setAttribute('value', selectedYear)
        document.querySelector('#month').setAttribute('value', selectedMonth)
        // Format the selected date (e.g., "5th January 2024")
        const selectedDate = new Date(selectedYear, selectedMonth, selectedDay);
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const formattedDate = selectedDate.toLocaleDateString('en-US', options);

        // Update the .select-orgiznize element with the selected date
        document.querySelectorAll('.select-orgiznize').forEach(item => {
            item.innerText = formattedDate;
        })

        // Remove the 'current-date' class from all days
        const allDays = document.querySelectorAll('.calendar-body .day');
        allDays.forEach(day => {
            day.classList.remove('current-date');
        });

        // Add the 'current-date' class to the selected day
        elem.classList.add('current-date');
    }

    // Function to display today's date by default in .select-orgiznize
    function displayCurrentDate() {
        const today = new Date();
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const formattedDate = today.toLocaleDateString('en-US', options);
        document.querySelectorAll('.select-orgiznize').forEach(item => {
            item.innerText = formattedDate;
        })
    }

    // Call the function to display today's date initially
    displayCurrentDate();

    // Function to handle year change
    function changeYear(year) {
        currentMonth.setFullYear(year);
        createCalendar('calendar', currentMonth.getFullYear(), currentMonth.getMonth() + 1);
    }

    // Function to handle month change
    function changeMonth(month) {
        currentMonth.setMonth(month - 1);
        createCalendar('calendar', currentMonth.getFullYear(), currentMonth.getMonth() + 1);
    }

    // Function to get the first day of the month (Sunday is 0)
    function getDay(date) {
        let day = date.getDay();
        if (day === 0) day = 7; // If it's Sunday, consider it as day 7 (for easy calculation)
        return day - 1;
    }

    // Initialize the calendar with the current month
    let currentMonth = new Date();
    createCalendar('calendar', currentMonth.getFullYear(), currentMonth.getMonth() + 1);
</script>



<script>
    let radio_btns = document.querySelectorAll(`input[type='radio']`);

    for (let target of radio_btns) {
        target.addEventListener(`change`, () => {
            // document.querySelector(`#output`).innerHTML = `${target.value} : ${target.checked}`;
        });
    }
</script>

<script>
    function show1() {
        document.getElementById('hidden-input').style.display = 'block';
    }

    function show2() {
        document.getElementById('hidden-input').style.display = 'none';
    }

    function show3() {
        document.getElementById('hidden-input2').style.display = 'block';
    }

    function show4() {
        document.getElementById('hidden-input2').style.display = 'none';
    }


    $('#select').timezones();
</script>



<script>
    const m = moment();

    //Get all zone names and create <select> with select2.js
    var timezone_names = moment.tz.names();
    for (var i = 0; i < timezone_names.length; i++) {
        var timezone_zones = m.tz(timezone_names[i]).format('Z');
        $('.timezone').append('<option value="' + timezone_names[i] + '">' + timezone_names[i] + ' ' + timezone_zones + '</option>');
    }

    // Checking if Cookie exist
    var tz_guess;
    if (getCookie('RTC user timestamp')) {
        // 	Get value from cookie
        tz_guess = getCookie('RTC user timestamp');
    } else {
        // 	Get value from moment
        tz_guess = moment.tz.guess();
    }
    // On ready select language that is related to Cookie value
    $('.timezone').val(tz_guess);

    // Change time function
    function change_time() {
        // Get locale
        var get_locale = moment.tz.zone(tz_guess).countries();
        // Change time in each display format
        $("li span.return-format").each(function(index, el) {
            var $time = $(el).text();
            $(el).prev(".display-format").text(moment.utc($time).tz(tz_guess).locale(get_locale).format('LT'));
        });
    }
    change_time();

    // Set time expire for cookie with moment.js
    var cookieExpDate = new Date(moment().add(1, 'day').toDate());
    $('.timezone').select2({
        templateSelection: function(data, container) {
            // Add custom attributes to the <option> tag for the selected option
            $(data.element).attr('data-custom-attribute', data.id);
            // Get new time zone on select
            tz_guess = data.id;
            select_value = data.id;
            // Call function to change time Globally
            change_time();
            // Set Cookie with new value
            setCookie('RTC user timestamp', select_value, cookieExpDate);

            return data.text;
        }
    });

    // Setup Cookie functions
    function setCookie(key, value, expiry) {
        var expires = new Date();
        expires.setTime(expires.getTime() + (expiry * 24 * 60 * 60 * 1000));
        document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
    }

    function getCookie(key) {
        var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
        return keyValue ? keyValue[2] : null;
    }

    function eraseCookie(key) {
        var keyValue = getCookie(key);
        setCookie(key, keyValue, '-1');
    }






    // Testing purpose
    $('.timezone').on('select2:select', function(e) {
        var data = e.params.data;
        // console.log(data.text);
    });
</script>