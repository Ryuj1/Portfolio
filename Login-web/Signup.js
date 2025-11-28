document.addEventListener('DOMContentLoaded', () => {
    const successMsg = document.getElementById('success-msg');
    const errorMsg = document.getElementById('error-msg');

    const showMessage = (el) => {
        if (!el) return;
        el.classList.add('show');
        setTimeout(() => {
            el.classList.remove('show');
        }, 3000);
    };

    showMessage(successMsg);
    showMessage(errorMsg);

    // Redirect to login page if success exists
    if (successMsg) {
        setTimeout(() => {
            window.location.href = "Login.html"; // change to your login page
        }, 3000); // 3-second delay before redirect
    }
});
