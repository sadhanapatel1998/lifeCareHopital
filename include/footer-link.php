	<!-- JAVASCRIPT FILES ========================================= -->
	<script src="assets/js/global.min.js"></script>
	<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
	<script src="assets/vendor/imagesloaded/imagesloaded.js"></script>
	<script src="assets/vendor/apexchart/apexchart.js"></script>
	<script src="assets/js/init-apexchart.js"></script>
	<script src="assets/js/dz.carousel.js"></script>
	<script src="assets/js/dz.ajax.js"></script>
	<script src="assets/js/custom.js"></script>
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script> -->
	<script>
$(document).ready(function() {
    $('.gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        gallery: {
            enabled: true
        }
    });
});
	</script>
	<!-- <script>
       new WOW().init();
	</script> -->
	<script>
$(document).ready(function() {
    $('.gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        gallery: {
            enabled: true
        }
    });
});
	</script>
	<script>
window.addEventListener("scroll", function() {
    const header = document.querySelector(".sticky-header");
    if (window.scrollY > 100) {
        if (!header.classList.contains("custom-sticky")) {
            header.classList.add("custom-sticky");
        }
    } else {
        header.classList.remove("custom-sticky");
    }
});
	</script>
	<script>
function animateCounters() {
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
        const target = +counter.getAttribute("data-target");
        let count = 0;

        const speed = target / 50; // lower = faster

        function updateCounter() {
            if (count < target) {
                count += Math.ceil(speed); // increment fast
                counter.innerText = count > target ? target : count;
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target; // ensure exact
            }
        }

        updateCounter();
    });
}

// Run when section is visible
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".content-inner-3");
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(section); // run only once
            }
        });
    }, {
        threshold: 0.5
    });

    observer.observe(section);
});
	</script>
	<script>
$(document).ready(function() {
    $('.testimonial-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: false,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
	</script>

	<!-- Slick Slider JS -->
	<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

	<!--Include jQuery and Magnific Popup JS-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js">
	</script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js">
	    </script>