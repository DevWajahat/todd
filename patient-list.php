<?php
    include 'backend/config.php';
    include 'header.php'
?>
<main>
    <section class="become-client-bnner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Patient RPM/CCM Referral Submission
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="upload-patient-list-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php if ($_SESSION['success_message']): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $_SESSION['success_message']; ?>
                        </div>
                    <?php elseif ($_SESSION['error_message']): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $_SESSION['error_message']; ?>
                        </div>
                    <?php endif;?>
                    <h3 class="inner-pge-sb-title">Upload your patients list securely here</h3>
                    <p class="secure-p">1. You may upload as many patient documents as you wish</p>
                    <p class="secure-p">2. You may also upload multiple patient documents at one time</p>
                    <p class="secure-p">3. Please try to put the demographic page first followed by that specific patients documents</p>
                    <strong class="sugg-p">Suggested documents:</strong>
                    <p class="secure-point">a. Demographic face sheet/cover sheet</p>
                    <p class="secure-point">b. Medication List</p>
                    <p class="secure-point">c. H&P</p>
                    <p class="secure-point">d. Discharge summary in last 90 days as applicable</p>
                     
                </div>
                <div class="col-12">
                    <form action="backend/patient-list.php" method="post" enctype="multipart/form-data" id="patient-form">
                        <div class="row align-items-center">
                            <div class="col-12 col-lg-6">
                                <div class="patient-list-left-area">
                                    <label class="patient-list-name" required>Provider, Group, or Facility Name</label>
                                    <input class="patient-list-type" type="text" name="provider_name" id="" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="patient-list-right-area">
                                    <label class="patient-list-name">Upload Your File</label>
                                </div>
                                <div class="upload-file-main">
                                    <!-- <div class="upload-file-email"> 
                                        <input id="email" name="email-fax" type="radio" value="email" > -->
                                       <!--  <label for="email">
                                            <img class="img-fluid" src="./assets/images/email-icon.png" alt="">
                                            <span class="file-inner-title">Email</span>
                                        </label>
                                    </div> -->
                                    <div class="">
                                        <div class="upload-drag-drop">
                                            <img class="img-fluid" src="./assets/images/drag-drop-icon.png" alt="">
                                            <span class="file-inner-title color">Drag & Drop files here</span>
                                            <span class="or">or</span>
                                            <label class="browse-file" for="drag-file">Browse Files</label>
                                            <input class="d-none" type="file" name="files[]" id="drag-file" onchange="handleFileUpload(this)">
                                        </div>
                                            <span class="file-upl-count"></span>
                                        <label class="file-inner-title">Max Size 100MB</label>
                                    </div>
                                    <!-- <div class="upload-file-email"> 
                                        <input id="fax" type="checkbox" value="1"> 
                                        <label for="fax">
                                            <img class="img-fluid" src="./assets/images/fax-icon.png" alt="">
                                            <span class="file-inner-title">Fax</span>
                                        </label> 
                                    </div> -->
                                    <!-- <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div> -->
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="submit-btn text-center mt-5">
                                    <div class="g-recaptcha" data-sitekey="6Le5QdgpAAAAABCu-jBbO-xuvh1ACBd4CqNBpuZB"></div>
                                    <input type="text" name="spamCheck" style="display:none;">
                                    <button type="submit" class="primary-btn">Submit now</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>







<?php
    include 'footer.php'
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>




<script>
function handleFileUpload(input) {
    const files = input.files;
    const fileCountSpan = document.querySelector('.file-upl-count');
    
    // Clear any existing file names
    fileCountSpan.innerHTML = '';

    for (let i = 0; i < files.length; i++) {
        const fileName = files[i].name;
        const truncatedName = fileName.length > 6 ? fileName.substring(0, 6) + '...' : fileName;

        // Create a span element to display truncated file name
        const fileNameSpan = document.createElement('span');
        fileNameSpan.textContent = truncatedName;

        // Create a button to remove the file
        const removeButton = document.createElement('button');
        removeButton.textContent = '✕';
        removeButton.classList.add('remove-file-btn');
        removeButton.onclick = function() {
            // Remove the file from the list
            input.value = '';
            fileCountSpan.removeChild(fileNameSpan);
            fileCountSpan.removeChild(removeButton);
        };

        // Append the truncated file name and remove button to the file-upl-count span
        fileCountSpan.appendChild(fileNameSpan);
        fileCountSpan.appendChild(removeButton);
    }
}

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("patient-form").addEventListener("submit", function(event) {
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
            document.getElementById("patient-form").submit();
        }
    });
});
</script>