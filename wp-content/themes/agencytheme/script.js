document.addEventListener('scroll', function () {
    const navbar = document.querySelector('.sticky-navbar');
    const mainContent = document.querySelector('main');
    const imageHeight = document.querySelector('.image').offsetHeight;

    if (window.scrollY > imageHeight) {
        navbar.classList.add('scrolled'); 
        mainContent.classList.add('scrolled'); 
    } else {
        navbar.classList.remove('scrolled');
        mainContent.classList.remove('scrolled'); 
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const dropdownLinks = document.querySelectorAll('.navbar-nav .dropdown > .nav-link');

    dropdownLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const isMobile = window.innerWidth <= 768;
            const dropdownMenu = this.nextElementSibling;

            if (dropdownMenu && isMobile) {
                if (dropdownMenu.style.display === 'block') {
                    return true;
                } else {
                    e.preventDefault();
                    dropdownMenu.style.display = 'block';
                }
            } else if (!isMobile) {
                return true;
            }
        });
    });
});