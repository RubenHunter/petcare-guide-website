/*
Template Name: Etours
Author: <a href="http://www.os-templates.com/">OS Templates</a>
Author URI: http://www.os-templates.com/
Licence: Free to use under our free template licence terms
Licence URI: http://www.os-templates.com/template-terms
File: Back to Top JS
*/

jQuery("#backtotop").click(function () {
    jQuery("body,html").animate({
        scrollTop: 0
    }, 600);
});
jQuery(window).scroll(function () {
    if (jQuery(window).scrollTop() > 150) {
        jQuery("#backtotop").addClass("visible");
    } else {
        jQuery("#backtotop").removeClass("visible");
    }
});


document.querySelector('.scroll-arrow a').addEventListener('click', function (event) {
    event.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    target.scrollIntoView({
        behavior: 'smooth'
    });
});
/*
document.addEventListener('DOMContentLoaded', () => {
    const scrollArrow = document.querySelector('.scroll-arrow');

    // Hide the arrow when clicked
    scrollArrow.addEventListener('click', function () {
        scrollArrow.style.display = 'none';
    });

    // Show the arrow again when back at the top
    window.addEventListener('scroll', function () {
        if (window.scrollY === 0) {
            scrollArrow.style.display = 'block';
        }
    });
});
*/
document.addEventListener("DOMContentLoaded", function () {
    const scrollArrow = document.querySelector(".scroll-arrow");

    // Function to toggle arrow visibility based on scroll position
    const toggleArrowVisibility = () => {
        if (window.scrollY > 0) {
            scrollArrow.style.display = "none"; // Hide the arrow
        } else {
            scrollArrow.style.display = "block"; // Show the arrow
        }
    };

    // Initial visibility check
    toggleArrowVisibility();

    // Add event listener for scrolling
    window.addEventListener("scroll", toggleArrowVisibility);

    // Add click event to scroll down and hide the arrow
    scrollArrow.addEventListener("click", function () {
        // Scroll down smoothly to the next section
        const targetSection = document.querySelector("#target-section");
        targetSection.scrollIntoView({ behavior: "smooth" });

        // Hide the arrow after scrolling
        scrollArrow.style.display = "none";
    });
});
