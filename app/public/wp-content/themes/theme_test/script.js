const burger = document.querySelector('.btn-burger');
const navLinks = document.querySelector('.nav-links');

burger.addEventListener('click', function() {
    navLinks.classList.toggle('open');
});

document.addEventListener('click', function(event) {
    if (!burger.contains(event.target) && !navLinks.contains(event.target)) {
        navLinks.classList.remove('open');
    }
});
