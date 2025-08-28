<?php
    include 'header.php'
?>
 <script src='https://www.google.com/recaptcha/api.js'></script>
<main>
    <section class="become-client-bnner becomes-client-bnner2">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                           Obtain Services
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
                    <div class="row align-items-center">
                        <?php $becomeClient = getResults("become_clients", ['status' => 1]);?>
                        <?php foreach ($becomeClient as $key => $client): ?>
                        <div class="col-12">
                            <div class="forms-btns-area">
                                <?php if($client->name == "INTERNAL PROGRAM PROVIDER FORM"): ?>
                                <button class="primary-btn" onclick="employ()">INTERNAL PROGRAM PROVIDER FORM</button>
                                
                                <?php else: ?>
                                
                                <a class="primary-btn" href="<?php echo $client->link; ?>"><?php echo $client->name; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>







<?php
    include 'footer.php'
?>
 <div class="employ-pop-up-back d-none">
    <div class="employ-popup">
      <div class="close-btn-reschdule" onclick="employClose()">
        <i class="fa-solid fa-xmark"></i>
      </div>
      <form id="loginForm">
        <div class="login">
          <div class="row">
            <div class="col-12">
              <div class="login-input">
                <i class="fa-solid fa-lock"></i>
                <input id="passwordInput" type="password" placeholder="password">
              </div>
            </div>
            <div class="col-12">
              <div class="login-btn">
                <button type="submit">LOG IN</button>
              </div>
            </div>
            <div id="messageContainer" class="col-12">
              <!-- Message will be displayed here -->
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

<script>
    
    const employWrap = document.querySelector('.employ-pop-up-back')

    function employ() {
      employWrap.classList.add('active')
    }

    function employClose() {
      employWrap.classList.remove('active')
    }
</script>



<script>
document.getElementById("loginForm").addEventListener("submit", function(event) {
  event.preventDefault(); // Prevent the form from submitting normally
  
  var password = document.getElementById("passwordInput").value;
  var messageContainer = document.getElementById("messageContainer");
  
  if (password === "5240") {
    // If password is correct, display success message
    messageContainer.innerHTML = "<p>Login successful! Redirecting...</p>";
    // Redirect to provider-order.php after 2 seconds
    setTimeout(function() {
      window.location.href = "provider-order.php";
    }, 2000);
  } else {
    // If password is incorrect, show error message
    messageContainer.innerHTML = "<p style='color: red;'>Incorrect password. Please try again.</p>";
  }
});
</script>