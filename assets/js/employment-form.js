$(document).ready(function () {
  // Document ready hone par event listener attach karna
  $("#yes-13, #no-13").change(function () {
    // Event handler function
    if ($("#yes-13").is(":checked")) {
      // Agar yes-13 radio button checked hai
      $("div.employ-form-check").addClass("menuitemshow");
    } else {
      // Agar yes-13 radio button unchecked hai
      $("div.employ-form-check").removeClass("menuitemshow");
    }

    if ($("#no-13").is(":checked")) {
      // Agar no-13 radio button checked hai
      $("div.employ-form-check").removeClass("menuitemshow");
    }
  });
});

// $('#yes-13[type=radio]:checked').change(function(){
//     if($(this).is(":checked")) {
//         $('div.employ-form-check ').addClass("menuitemshow");
//     } else {
//         $('div.employ-form-check ').removeClass("menuitemshow");
//     }
// });

// var canvas = document.getElementById("signature-pad");

// function resizeCanvas() {
//   var ratio = Math.max(window.devicePixelRatio || 1, 1);
//   canvas.width = canvas.offsetWidth * ratio;
//   canvas.height = canvas.offsetHeight * ratio;
//   canvas.getContext("2d").scale(ratio, ratio);
// }
// window.onresize = resizeCanvas;
// resizeCanvas();

// var signaturePad = new SignaturePad(canvas, {
//   backgroundColor: "white",
// });

// document.getElementById("clear").addEventListener("click", function () {
//   signaturePad.clear();
// });

tinymce.init({
  selector: "#myTextarea",
});

// var canvas = document.getElementById("signature-pad4");
// var signaturePad4 = new SignaturePad(canvas, {
//   backgroundColor: "white",
// });

// Resize canvas function
// function resizeCanvas() {
//   var ratio = Math.max(window.devicePixelRatio || 1, 1);
//   canvas.width = canvas.offsetWidth * ratio;
//   canvas.height = canvas.offsetHeight * ratio;
//   canvas.getContext("2d").scale(ratio, ratio);
// }

// Call resizeCanvas() when window is resized
// window.onresize = resizeCanvas;
// resizeCanvas();

// // Event listener to clear signature
// document.getElementById("clear-4").addEventListener("click", function () {
//   signaturePad4.clear();
// });

function nextStep(currentStepId) {
  var currentStep = document.getElementById(currentStepId);
  var nextStep = currentStep.nextElementSibling;
  currentStep.classList.remove("current-step");
  nextStep.classList.add("current-step");

}
  // var canvas = document.getElementById("signature-pad4");

  //   function resizeCanvas() {
  //       var ratio = Math.max(window.devicePixelRatio || 1, 1);
  //       canvas.width = canvas.offsetWidth * ratio;
  //       canvas.height = canvas.offsetHeight * ratio;
  //       canvas.getContext("2d").scale(ratio, ratio);
  //   }
  //   window.onresize = resizeCanvas;
  //   resizeCanvas();

  //   var signaturePad4 = new SignaturePad(canvas, {
  //   backgroundColor: 'white'
  //   });

  //   document.getElementById("clear-4").addEventListener('click', function(){
  //   signaturePad4.clear();
  //   })


  // var canvas = document.getElementById("signature-pad-5");

  // function resizeCanvas() {
  //   var ratio = Math.max(window.devicePixelRatio || 1, 1);
  //   canvas.width = canvas.offsetWidth * ratio;
  //   canvas.height = canvas.offsetHeight * ratio;
  //   canvas.getContext("2d").scale(ratio, ratio);
  // }
  // window.onresize = resizeCanvas;
  // resizeCanvas();

  // var signaturePad5 = new SignaturePad(canvas, {
  //   backgroundColor: "white",
  // });

  // document.getElementById("clear-5").addEventListener("click", function () {
  //   signaturePad5.clear();
  // });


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

(function ($) {
  $.fn.uploader = function (options) {
    var settings = $.extend(
      {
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
          "xlsx",
        ],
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
    $(".file-chooser__input").on("change", function () {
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
          // $(".hidden-inputs").append($(".file-chooser__input"));

          //insert a clone after the hiddens (copy the event handlers too)
          // $(".file-chooser").append(
          //   $(".file-chooser__input").clone({ withDataAndEvents: true })
          // );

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
          $(".removal-button").on("click", function (e) {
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
              .queue(function () {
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

    var checkFile = function (fileName) {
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
$(document).ready(function () {
  console.log("hi");
  $(".fileUploader").uploader({
    MessageAreaText: "No files selected. Please select a file.",
  });
});

// window.onload = function () {
//   var form = document.getElementById('patientform');
//   form.button.onclick = function (){
//     for(var i=0; i < form.elements.length; i++){
//       if(form.elements[i].value === '' && form.elements[i].hasAttribute('required')){
//         alert('There are some required fields!');
//         return false;
//       }
//     }
//     form.submit();
//   };
// };

function validateAndNextStep() {
  var requiredInputs = document.querySelectorAll(".step-one .required-input");
  var allFilled = true;

  requiredInputs.forEach(function (input) {
    if (input.value.trim() === "") {
      allFilled = false;
      input.classList.add("red");
      return;
    }
  });

  if (!allFilled) {
    alert("Please fill in all required fields!");
  } else {
    nextStep("step-1");
  }
}
function capthaValid() {
    var recaptcha = grecaptcha.getResponse();
    var stepSubmit = document.querySelector(".step-submit");
   


    // If reCAPTCHA is empty, show error message and return false
    if (recaptcha === "") {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            showConfirmButton: false,
            text: 'Please complete the reCAPTCHA to submit the form.',
        });
        console.log('ReCAPTCHA not completed');
        return false;
    }
stepSubmit.type = "submit"
    // If reCAPTCHA is not empty, submit the form
   document.querySelector("#patientform").submit();
    console.log('Form submitted');
}


function validateAndSubmit() {
 
   capthaValid()
    var requiredInputs = document.querySelectorAll(".step-two .required-input");
  
  
    var allFilled = true;

    requiredInputs.forEach(function (input) {
        if (input.value.trim() === "" ) {
            allFilled = false;
            input.classList.add("red");
            
            return;
        }
    });

    if (!allFilled) {
        alert("Please fill in all required fields!");
        return;
    }

    nextStep("step-1");
}


    function onSubmit(token) {
      // reCAPTCHA validation success, allow form submission
      document.getElementById("myForm").submit();
    }

    function validateForm() {
      // Add custom form validation here
      // For example, checking other form fields

      // Return true if all validations pass
      // Otherwise, return false to prevent form submission
      return true;
    }
