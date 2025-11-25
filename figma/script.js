document.addEventListener('DOMContentLoaded', () => {
    const track = document.querySelector('.carousel-track');
    const slides = Array.from(track.children);
    const nextButton = document.querySelector('.carousel-next');
    const prevButton = document.querySelector('.carousel-prev');
    const dotsNav = document.querySelector('.carousel-nav');
    const dots = Array.from(dotsNav.children);

    // Check if slides exist
    if (slides.length === 0) return;

    // Get slide width
    // Note: In our CSS we set min-width: 50% for desktop.
    // We need to calculate the scroll amount based on slide width.
    // Simple approach: Move by one slide width at a time.
    
    const getSlideWidth = () => slides[0].getBoundingClientRect().width;

    const setSlidePosition = (slide, index) => {
        // We don't need absolute positioning left, flex handles layout.
        // We just need to translate the track.
    };

    // Arrange slides next to one another
    // slides.forEach(setSlidePosition); 
    // Flexbox does this automatically.

    const moveToSlide = (track, currentSlide, targetSlide, targetIndex) => {
        if (!targetSlide) return; // Guard clause

        const slideWidth = getSlideWidth();
        track.style.transform = 'translateX(-' + (slideWidth * targetIndex) + 'px)';
        
        // Update current slide class
        if (currentSlide) currentSlide.classList.remove('current-slide');
        targetSlide.classList.add('current-slide');
    };

    const updateDots = (currentDot, targetDot) => {
        if (currentDot) currentDot.classList.remove('current-slide');
        if (targetDot) targetDot.classList.add('current-slide'); // Guard clause
    };

    // For infinite-like behavior or simple bounds checking
    // Let's stick to simple bounds first.

    // Initial State
    let currentIndex = 0;

    // Update UI on load/resize
    const updateCarousel = () => {
        const slideWidth = getSlideWidth();
        track.style.transform = 'translateX(-' + (slideWidth * currentIndex) + 'px)';
    };

    window.addEventListener('resize', updateCarousel);


    // Next Button
    nextButton.addEventListener('click', e => {
        const currentSlide = track.querySelector('.current-slide');
        // In our logic, current-slide class might just track index, not visual state perfectly if we rely on index variable
        // Let's rely on index variable.
        
        let nextIndex = currentIndex + 1;
        if (nextIndex >= slides.length) {
            // Optional: loop back to start
            nextIndex = 0; 
        }

        const nextSlide = slides[nextIndex];
        const currentDot = dotsNav.querySelector('.current-slide');
        const nextDot = dots[nextIndex]; 

        moveToSlide(track, currentSlide, nextSlide, nextIndex);
        updateDots(currentDot, nextDot);
        currentIndex = nextIndex;
    });

    // Prev Button
    prevButton.addEventListener('click', e => {
        const currentSlide = track.querySelector('.current-slide');
        let prevIndex = currentIndex - 1;
        if (prevIndex < 0) {
            prevIndex = slides.length - 1;
        }

        const prevSlide = slides[prevIndex];
        const currentDot = dotsNav.querySelector('.current-slide');
        const prevDot = dots[prevIndex];

        moveToSlide(track, currentSlide, prevSlide, prevIndex);
        updateDots(currentDot, prevDot);
        currentIndex = prevIndex;
    });

    // Dots
    dotsNav.addEventListener('click', e => {
        // Find which dot was clicked
        const targetDot = e.target.closest('button');
        if (!targetDot) return;

        const currentSlide = track.querySelector('.current-slide');
        const currentDot = dotsNav.querySelector('.current-slide');
        const targetIndex = dots.findIndex(dot => dot === targetDot);
        
        if (targetIndex === -1) return; // Guard clause if somehow not found

        const targetSlide = slides[targetIndex];

        moveToSlide(track, currentSlide, targetSlide, targetIndex);
        updateDots(currentDot, targetDot);
        currentIndex = targetIndex;
    });

    // Mobile Menu Toggle
    const hamburger = document.querySelector('.hamburger-menu');
    const mobileNav = document.querySelector('.mobile-nav');

    if (hamburger && mobileNav) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent bubbling issues
            console.log('Hamburger clicked'); // Debug log
            hamburger.classList.toggle('active');
            mobileNav.classList.toggle('active');
        });

        // Close menu when a link is clicked
        const mobileLinks = mobileNav.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                mobileNav.classList.remove('active');
            });
        });
        
        // Close menu when clicking outside (optional but good UX)
        document.addEventListener('click', (e) => {
            if (mobileNav.classList.contains('active') && !mobileNav.contains(e.target) && !hamburger.contains(e.target)) {
                hamburger.classList.remove('active');
                mobileNav.classList.remove('active');
            }
        });
    } else {
        console.error('Hamburger menu or mobile nav not found');
    }
});
