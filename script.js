$(document).ready(function () {
  $("#registrationForm").on("submit", function (event) {
    const phone = $("#phone").val().trim();
    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      $("#message").text("Enter a valid 10-digit phone number.");
      $("#phone").focus();
    } else {
      $("#message").text("");
    }
  });

  $("#registrationForm").on("reset", function () {
    $("#message").text("");
  });
});
