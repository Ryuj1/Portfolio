const params = new URLSearchParams(window.location.search);

if (params.get('logout') === 'success') {
    const message = document.getElementById("logout-message");
    message.style.display = "block";

    // Redirect to Login.html after 3 seconds
    setTimeout(() => {
        window.location.href = "Login.html";
    }, 1000);
}
