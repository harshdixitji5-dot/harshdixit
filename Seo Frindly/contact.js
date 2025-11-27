document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('contactForm');
  const messageBox = document.getElementById('formMessage');

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(form);

    fetch('sendmail.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(data => {
        messageBox.innerText = data;
        messageBox.style.color = data.includes("Thank you") ? "green" : "red";
        if (data.includes("Thank you")) {
          form.reset();
        }
      })
      .catch(() => {
        messageBox.innerText = "❌ Something went wrong.";
        messageBox.style.color = "red";
      });
  });
});
