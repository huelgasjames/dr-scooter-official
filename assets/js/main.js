// Business hours checker
function checkBusinessStatus() {
  const now = new Date();
  const day = now.getDay(); 
  const hour = now.getHours();
  const minute = now.getMinutes();

  let isOpen = false;
  if (day >= 1 && day <= 6) {
    if ((hour > 9 && hour < 18) || (hour === 9 && minute >= 0) || (hour === 18 && minute === 0)) {
      isOpen = true;
    }
  }

  const statusEl = document.getElementById("open-status");
  if (statusEl) {
    if (isOpen) {
      statusEl.textContent = "Open now";
      statusEl.classList.add("open");
    } else {
      statusEl.textContent = "Closed now";
      statusEl.classList.add("closed");
    }
  }
}
checkBusinessStatus();

// Contact form AJAX
document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  let formData = new FormData(this);

  fetch("submit_form.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    let alertBox = document.getElementById("formAlert");
    alertBox.classList.remove("d-none");

    if (data.trim() === "success") {
      alertBox.className = "alert alert-success mt-3";
      alertBox.textContent = "✅ Thank you! Your message has been sent.";
      this.reset();
    } else {
      alertBox.className = "alert alert-danger mt-3";
      alertBox.textContent = "❌ Something went wrong: " + data;
    }
  })
  .catch(error => {
    let alertBox = document.getElementById("formAlert");
    alertBox.classList.remove("d-none");
    alertBox.className = "alert alert-danger mt-3";
    alertBox.textContent = "⚠️ Network error, please try again.";
  });
});
