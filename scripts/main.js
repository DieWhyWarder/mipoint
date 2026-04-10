document.addEventListener("DOMContentLoaded", function () {
    var burgerButton = document.getElementById("burgerButton");
    var mobileNav = document.getElementById("mobileNav");

    if (burgerButton && mobileNav) {
        burgerButton.addEventListener("click", function () {
            mobileNav.classList.toggle("open");
        });
    }

    var header = document.getElementById("mainHeader");
    var lastScroll = 0;

    window.addEventListener("scroll", function () {
        var currentScroll = window.pageYOffset || document.documentElement.scrollTop;

        if (header && currentScroll > lastScroll && currentScroll > 80) {
            header.classList.add("hide");
        } else if (header) {
            header.classList.remove("hide");
        }

        lastScroll = currentScroll <= 0 ? 0 : currentScroll;
    });

    var sliders = document.querySelectorAll("[data-slider]");

    sliders.forEach(function (slider) {
        var slides = slider.querySelectorAll(".slide");
        var dots = slider.querySelectorAll(".slider-dots button");
        var index = 0;
        var delay = parseInt(slider.getAttribute("data-delay"), 10) || 4500;
        var timer = null;

        if (!slides.length) {
            return;
        }

        function showSlide(newIndex) {
            slides.forEach(function (slide, slideIndex) {
                slide.classList.toggle("active", slideIndex === newIndex);
            });

            dots.forEach(function (dot, dotIndex) {
                dot.classList.toggle("active", dotIndex === newIndex);
            });

            index = newIndex;
        }

        function nextSlide() {
            showSlide((index + 1) % slides.length);
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(nextSlide, delay);
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        dots.forEach(function (dot, dotIndex) {
            dot.addEventListener("click", function () {
                showSlide(dotIndex);
                startAuto();
            });
        });

        slider.addEventListener("mouseenter", stopAuto);
        slider.addEventListener("mouseleave", startAuto);

        showSlide(0);
        startAuto();
    });

    function formatPhoneValue(value) {
        var digits = String(value || "").replace(/\D/g, "");

        if (digits === "") {
            return "";
        }

        if (digits.charAt(0) === "8") {
            digits = "7" + digits.slice(1);
        }

        if (digits.charAt(0) !== "7") {
            digits = "7" + digits;
        }

        digits = digits.slice(0, 11);

        var result = "+7";

        if (digits.length > 1) {
            result += " (" + digits.slice(1, 4);
        }
        if (digits.length >= 4) {
            result += ") " + digits.slice(4, 7);
        }
        if (digits.length >= 7) {
            result += "-" + digits.slice(7, 9);
        }
        if (digits.length >= 9) {
            result += "-" + digits.slice(9, 11);
        }

        return result;
    }

    var phoneInputs = document.querySelectorAll("[data-phone]");

    phoneInputs.forEach(function (input) {
        var initialDigits = input.value.replace(/\D/g, "");
        input.dataset.phoneDigits = initialDigits;
        input.value = formatPhoneValue(input.value);

        input.addEventListener("focus", function () {
            if (input.value.trim() === "") {
                input.value = "+7";
                input.dataset.phoneDigits = "7";
            }
        });

        input.addEventListener("keydown", function (event) {
            var prevDigits = input.dataset.phoneDigits || input.value.replace(/\D/g, "");

            if (event.key === "Backspace" && !event.ctrlKey && !event.metaKey) {
                var start = input.selectionStart;
                var end = input.selectionEnd;

                if (start === end) {
                    event.preventDefault();
                    prevDigits = prevDigits.replace(/\D/g, "");

                    if (prevDigits.length <= 1) {
                        input.value = "";
                        input.dataset.phoneDigits = "";
                    } else {
                        prevDigits = prevDigits.slice(0, -1);
                        input.dataset.phoneDigits = prevDigits;
                        input.value = formatPhoneValue(prevDigits);
                    }
                }
            }
        });

        input.addEventListener("input", function () {
            var digits = input.value.replace(/\D/g, "");

            if (digits === "") {
                input.dataset.phoneDigits = "";
                input.value = "";
                return;
            }

            input.dataset.phoneDigits = digits;
            input.value = formatPhoneValue(digits);
        });
    });

    var previewInputs = document.querySelectorAll(".preview-input");

    previewInputs.forEach(function (input) {
        input.addEventListener("change", function () {
            var preview = document.querySelector(input.getAttribute("data-preview"));
            if (!preview || !input.files || !input.files[0]) {
                return;
            }

            var reader = new FileReader();

            reader.onload = function (event) {
                preview.innerHTML = '<img src="' + event.target.result + '" alt="Предпросмотр">';
            };

            reader.readAsDataURL(input.files[0]);
        });
    });
});
