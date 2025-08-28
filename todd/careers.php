<?php
session_start();
include 'header.php';
?>

<main>
    <section class="become-client-bnner about-banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Careers
                        </h2>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 mb-5 mt-5">
                <div id="BambooHR" data-domain="telematehealth.bamboohr.com" data-version="1.0.0" data-departmentId=""></div><script src="https://telematehealth.bamboohr.com/js/embed.js" type="text/javascript" async defer></script>
            </div>
        </div>
    </div>
</main>


<?php
include 'footer.php'
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.tiny.cloud/1/afavn4ymyxhovb2ye9oyj9uxpucfwhvm5c9rkbjaxbr8yof7/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>

$('.team-slider').slick({
    dots: true,
    infinite: true,
    speed: 1500,
    slidesToShow: 4,
    autoplay: true,
    autoplaySpeed: 1500,
    slidesToScroll: 4,
    responsive: [{
            breakpoint: 1203,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2
            }
        },
        {
            breakpoint: 481,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
        // You can unslick at a given breakpoint now by adding:
        // settings: "unslick"
        // instead of a settings object
    ]
});

const bookingPopupWrap = document.querySelector('.booking-pop-up-back')

function bookingPopup(email) {
    bookingPopupWrap.classList.add('active')
    $('#to').empty().val(email);
}

function bookingPopupClose() {
    bookingPopupWrap.classList.remove('active')
}

tinymce.init({
    selector: '#myTextarea'
});

// $('#toEmail').click(function(e){
//     alert(e);
// });

</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("about").addEventListener("submit", function(event) {
        event.preventDefault();

        var recaptcha = document.getElementById("g-recaptcha-response").value;
        var isValid = true;

        if (recaptcha === "") {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                showConfirmButton: false,
                text: 'Please complete the reCAPTCHA to submit the form.',
            });
            isValid = false;
        }

        if (isValid) {
            document.getElementById("about").submit();
        }
    });
});
</script>