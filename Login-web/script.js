let menuIcon = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

menuIcon.onclick = () => {
    navbar.classList.toggle('active');
    // OPTIONAL: toggle icon animation
    menuIcon.classList.toggle('fa-xmark');
};

// Close navbar when clicking any link
document.querySelectorAll('.navbar a').forEach(link => {
    link.addEventListener('click', () => {
        navbar.classList.remove('active');
        menuIcon.classList.remove('fa-xmark'); // reset icon
    });
});
