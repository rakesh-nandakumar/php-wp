jQuery(document).ready(function ($) {
  // Initialize testimonials carousel when page loads
  // Using Slick carousel - best jQuery carousel library IMO
  $(".testimonials-carousel").slick({
    dots: true, // Show navigation dots
    infinite: true, // Loop continuously
    speed: 500, // Transition speed in ms
    slidesToShow: 3, // Show 3 testimonials on desktop
    slidesToScroll: 1, // Move one slide at a time
    autoplay: true, // Auto-rotate
    autoplaySpeed: 4000, // 4 seconds between slides - not too fast, not too slow
    pauseOnHover: true, // Pause when user hovers (good UX)
    adaptiveHeight: true, // Adjust height based on content
    // Responsive breakpoints - adjust for different screen sizes
    responsive: [
      {
        breakpoint: 1024, // Tablet landscape
        settings: {
          slidesToShow: 2, // Show 2 on tablets
          slidesToScroll: 1,
          infinite: true,
          dots: true,
        },
      },
      {
        breakpoint: 768, // Mobile devices
        settings: {
          slidesToShow: 1, // Single column on mobile
          slidesToScroll: 1,
          arrows: false, // Remove arrows on mobile (too cramped)
          dots: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows: false,
          dots: true,
          autoplaySpeed: 3000,
        },
      },
    ],
  });

  // Add smooth scroll effect for testimonials section
  // This creates a nice fade-in animation when user scrolls to testimonials
  if ($("#homepage-testimonials-section").length) {
    $(window).on("scroll", function () {
      var scrollTop = $(window).scrollTop();
      var elementOffset = $("#homepage-testimonials-section").offset().top;
      var distance = elementOffset - scrollTop;
      var windowHeight = $(window).height();

      // Check if testimonials section is in viewport
      if (
        distance < windowHeight &&
        distance > -$("#homepage-testimonials-section").height()
      ) {
        $("#homepage-testimonials-section").addClass("animate-in");
      }
    });
  }

  // Add hover effects for testimonial cards
  $(".testimonial-content").hover(
    function () {
      $(this).find(".testimonial-rating .star.filled").addClass("pulse");
    },
    function () {
      $(this).find(".testimonial-rating .star.filled").removeClass("pulse");
    }
  );
});

// Add CSS animations dynamically
jQuery(document).ready(function ($) {
  $("<style>")
    .prop("type", "text/css")
    .html(
      `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
            
            .pulse {
                animation: pulse 0.6s ease-in-out;
            }
            
            #homepage-testimonials-section {
                opacity: 0;
                transform: translateY(50px);
                transition: all 0.8s ease-out;
            }
            
            #homepage-testimonials-section.animate-in {
                opacity: 1;
                transform: translateY(0);
            }
            
            .testimonial-slide {
                opacity: 0;
                animation: slideInUp 0.6s ease-out forwards;
            }
            
            .testimonial-slide:nth-child(1) { animation-delay: 0.1s; }
            .testimonial-slide:nth-child(2) { animation-delay: 0.2s; }
            .testimonial-slide:nth-child(3) { animation-delay: 0.3s; }
            .testimonial-slide:nth-child(4) { animation-delay: 0.4s; }
            
            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `
    )
    .appendTo("head");
});
