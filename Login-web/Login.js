// Hardcoded credentials
const correctUsername = "admin";
const correctPassword = "12345";

// Select the form and inputs
const loginForm = document.getElementById("LoginForm");
const usernameInput = loginForm.querySelector('input[type="text"]');
const passwordInput = loginForm.querySelector('input[type="password"]');
const errorMsg = document.getElementById("error-msg");

loginForm.addEventListener("submit", function (e) {
  e.preventDefault(); // Prevent form from submitting

  const username = usernameInput.value.trim();
  const password = passwordInput.value;

  if (username === correctUsername && password === correctPassword) {
    // Credentials are correct, redirect
    window.location.href = "index.html";
  } else {
    // Show error message with animation
    errorMsg.textContent = "Incorrect username or password!";
    errorMsg.classList.add("show");

    // Remove the class after 3 seconds so it can re-animate
    setTimeout(() => {
      errorMsg.classList.remove("show");
    }, 3000);
  }
});
