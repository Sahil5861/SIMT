
        

// document.addEventListener("DOMContentLoaded", function () {

//     const cards = document.querySelectorAll('.home-feature-card');

//     const observer = new IntersectionObserver((entries) => {
//         entries.forEach(entry => {
//             if (entry.isIntersecting) {

//                 const index = Array.from(cards).indexOf(entry.target);

//                 // 🔥 stagger delay apply
//                 entry.target.style.transitionDelay = (index * 0.3) + "s";

//                 entry.target.classList.add('show');

//                 observer.unobserve(entry.target); // run only once
//             }
//         });
//     }, {
//         threshold: 0.2
//     });

//     cards.forEach(card => observer.observe(card));

// });





document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter");

    const startCounter = (counter) => {

        const updateCount = () => {
            const target = +counter.getAttribute("data-target");
            const count = +counter.innerText.replace(/\D/g, '');

            const increment = target / 80; // speed thodi smooth

            if (count < target) {
                counter.innerText =
                    Math.ceil(count + increment) +
                    (counter.dataset.suffix || "");
                setTimeout(updateCount, 25);
            } else {
                counter.innerText = target + (counter.dataset.suffix || "");
            }
        };

        updateCount();
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {

                const counter = entry.target;

                if (!counter.classList.contains("started")) {
                    counter.classList.add("started");
                    startCounter(counter);
                }

            }
        });
    }, {
        threshold: 0.6
    });

    counters.forEach(counter => {
        observer.observe(counter);
    });

});