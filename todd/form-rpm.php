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
                        Order Form
                        </h2>
                        <!-- <p class="inner-sec-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has <br> been the industry's standard dummy text </p> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <form action="backend/form-rpm.php" method="post" onsubmit="return validateForm()">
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
                        
                        <div class="form-title">
                            <h2>Please complete this form if you are interested in Remote Patient Monitoring. A TeleMate Health representative will call you in the next 2-3 business days.</h2>
                        </div>
                        <div class="rpm-form-deatil">
                            <div class="pate-det">
                                <div class="petient-title">
                                    <h2>Patient Name*</h2>
                                </div>
                                <div class="pet-input">
                                    <div class="petient-input-1">
                                        <input id="first-name" name="first_name" type="text">
                                        <p>First Name</p>
                                        <div id="first-name-error" class="error-message"></div>
                                    </div>
                                    <div class="petient-input-1">
                                        <input id="last-name" name="last_name" type="text">
                                        <p>Last Name</p>
                                        <div id="last-name-error" class="error-message"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title petient-input-1">
                                    <h2>Patient Date Of Birth*</h2>
                                    <input id="dob" name="date_of_birth" type="date">
                                    <div id="dob-error" class="error-message"></div>
                                </div>
                                <div class="petient-title petient-input-1">
                                    <h2>Patient Phone*</h2>
                                    <input id="phone" name="pateint_phone" type="tel" placeholder="000-000-0000" pattern="\\d{3}\-\d{3}-\d{4}" maxlength="12">
                                    <div id="phone-error" class="error-message"></div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title petient-input-1">
                                    <h2>Your Doctor or Provider's Name*</h2>
                                    <input id="provider-name" name="provider_name" type="text">
                                    <div id="provider-name-error" class="error-message"></div>
                                </div>
                                <div class="petient-title petient-input-1">
                                    <h2>Provider Phone Number</h2>
                                    <input id="provider-phone" name="provider_phone" type="tel" placeholder="000-000-0000" pattern="\\d{3}\-\d{3}-\d{4}" maxlength="12">
                                    <div id="provider-phone-error" class="error-message"></div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title petient-input-1">
                                    <h2>Date*</h2>
                                    <input id="appointment-date" name="appointment_date" type="date">
                                    <div id="appointment-date-error" class="error-message"></div>
                                </div>
                            </div>
                            <div class="pate-det">
                                <div class="petient-title ">
                                    <h2>Please verify that you are human*</h2>
                                </div>
                            </div>
                            <div class="submit-btn-patient">
                                <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                <button type="submit" id="submit-btn">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</main>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>

<script>
$("#phone").inputmask({"mask": "999-999-9999"});
$("#provider-phone").inputmask({"mask": "999-999-9999"});

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("submit-btn").addEventListener("click", function(event) {
        // Call validateForm() function to perform form validations
        if (!validateForm()) {
            // Prevent form submission if validations fail
            event.preventDefault();
        }
    });
});

function validateForm() {
    // Get references to all form fields
    var firstName = document.getElementById("first-name").value;
    var lastName = document.getElementById("last-name").value;
    var dob = document.getElementById("dob").value;
    var phone = document.getElementById("phone").value;
    var providerName = document.getElementById("provider-name").value;
    // var providerPhone = document.getElementById("provider-phone").value;
    var appointmentDate = document.getElementById("appointment-date").value;
    var recaptcha = document.getElementById("g-recaptcha-response").value;

    // Initialize error flag
    var error = false;

    // Reset error messages
    document.getElementById("first-name-error").innerText = "";
    document.getElementById("last-name-error").innerText = "";
    document.getElementById("dob-error").innerText = "";
    document.getElementById("phone-error").innerText = "";
    // document.getElementById("provider-name-error").innerText = "";
    document.getElementById("provider-phone-error").innerText = "";
    document.getElementById("appointment-date-error").innerText = "";

    // Validation for captcha
    if (recaptcha === "") {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            showConfirmButton: false,
            text: 'Please complete the reCAPTCHA to submit the form.',
        });
        error = true;;
    }

    // Validation for first name
    if (firstName === "") {
        document.getElementById("first-name-error").innerText = "Please enter your first name.";
        error = true;
    }

    // Validation for last name
    if (lastName === "") {
        document.getElementById("last-name-error").innerText = "Please enter your last name.";
        error = true;
    }

    // Validation for date of birth
    if (dob === "") {
        document.getElementById("dob-error").innerText = "Please enter your date of birth.";
        error = true;
    }

    // Validation for phone number
    if (phone === "") {
        document.getElementById("phone-error").innerText = "Please enter your phone number.";
        error = true;
    } else if (!phone.match(/^\d{3}\-\d{3}-\d{4}$/)) {
        document.getElementById("phone-error").innerText = "Please enter a valid phone number ___-___-____.";
        error = true;
    }

    // Validation for provider name
    if (providerName === "") {
        document.getElementById("provider-name-error").innerText = "Please enter your provider's name.";
        error = true;
    }

    // // Validation for provider phone number
    // if (providerPhone === "") {
    //     document.getElementById("provider-phone-error").innerText = "Please enter your provider's phone number.";
    //     error = true;
    // } else if (!providerPhone.match(/^\(\d{3}\) \d{3}-\d{4}$/)) {
    //     document.getElementById("provider-phone-error").innerText = "Please enter a valid provider's phone number (___) ___-____.";
    //     error = true;
    // }

    // Validation for appointment date
    if (appointmentDate === "") {
        document.getElementById("appointment-date-error").innerText = "Please enter the appointment date.";
        error = true;
    }

    // Check if any errors occurred
    if (error) {
        // If errors exist, return false to prevent form submission
        return false;
    }

    // If no errors, return true to allow form submission
    return true;
}
</script>
