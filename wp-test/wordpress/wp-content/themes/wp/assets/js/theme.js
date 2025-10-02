/**
 * Main theme JavaScript functionality
 */

(function ($) {
  "use strict";

  // Initialize when document is ready
  $(document).ready(function () {
    initializeTheme();
  });

  function initializeTheme() {
    // Initialize mobile menu
    initMobileMenu();

    // Initialize smooth scrolling
    initSmoothScrolling();

    // Initialize animations
    initAnimations();

    // Initialize contact form
    initContactForm();

    // Initialize portfolio filter
    initPortfolioFilter();

    // Initialize typing animation
    initTypingAnimation();

    // Initialize scroll to top
    initScrollToTop();
  }

  /**
   * Mobile Menu Toggle
   */
  function initMobileMenu() {
    const menuBtn = $("#menuBtn");
    const mobileMenu = $(".popup-mobile-menu");
    const closeBtn = $(".close-button");

    menuBtn.on("click", function () {
      mobileMenu.addClass("menu-open");
      $("body").addClass("menu-open");
    });

    closeBtn.on("click", function () {
      mobileMenu.removeClass("menu-open");
      $("body").removeClass("menu-open");
    });

    // Close menu when clicking outside
    $(document).on("click", function (e) {
      if (!$(e.target).closest(".popup-mobile-menu, #menuBtn").length) {
        mobileMenu.removeClass("menu-open");
        $("body").removeClass("menu-open");
      }
    });
  }

  /**
   * Smooth Scrolling for Anchor Links
   */
  function initSmoothScrolling() {
    $('a[href*="#"]:not([href="#"])').on("click", function () {
      if (
        location.pathname.replace(/^\//, "") ===
          this.pathname.replace(/^\//, "") &&
        location.hostname === this.hostname
      ) {
        let target = $(this.hash);
        target = target.length
          ? target
          : $("[name=" + this.hash.slice(1) + "]");

        if (target.length) {
          $("html, body").animate(
            {
              scrollTop: target.offset().top - 80,
            },
            1000
          );
          return false;
        }
      }
    });
  }

  /**
   * Initialize Animations
   */
  function initAnimations() {
    // Fade in elements on scroll
    const observerOptions = {
      threshold: 0.1,
      rootMargin: "0px 0px -50px 0px",
    };

    const observer = new IntersectionObserver(function (entries) {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("animate-in");
        }
      });
    }, observerOptions);

    // Observe elements with animation classes
    document.querySelectorAll("[data-aos]").forEach((el) => {
      observer.observe(el);
    });
  }

  /**
   * Contact Form Handler
   */
  function initContactForm() {
    const contactForm = $("#contact-form");

    if (contactForm.length) {
      contactForm.on("submit", function (e) {
        e.preventDefault();

        const formData = {
          action: "contact_form_submit",
          nonce: ajax_object.nonce,
          name: $("#contact-name").val(),
          email: $("#contact-email").val(),
          subject: $("#contact-subject").val(),
          message: $("#contact-message").val(),
        };

        // Show loading state
        const submitBtn = contactForm.find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop("disabled", true).text("Sending...");

        $.ajax({
          url: ajax_object.ajax_url,
          type: "POST",
          data: formData,
          success: function (response) {
            if (response.success) {
              showNotification(response.data.message, "success");
              contactForm[0].reset();
            } else {
              showNotification(response.data.message, "error");
            }
          },
          error: function () {
            showNotification("An error occurred. Please try again.", "error");
          },
          complete: function () {
            submitBtn.prop("disabled", false).text(originalText);
          },
        });
      });
    }
  }

  /**
   * Portfolio Filter
   */
  function initPortfolioFilter() {
    const filterButtons = $(".filter-button");
    const portfolioItems = $(".portfolio-item");

    filterButtons.on("click", function () {
      const filter = $(this).data("filter");

      // Update active button
      filterButtons.removeClass("active");
      $(this).addClass("active");

      // Filter items
      if (filter === "*") {
        portfolioItems.fadeIn();
      } else {
        portfolioItems.each(function () {
          if ($(this).hasClass(filter.substring(1))) {
            $(this).fadeIn();
          } else {
            $(this).fadeOut();
          }
        });
      }
    });
  }

  /**
   * Typing Animation for Hero Section
   */
  function initTypingAnimation() {
    const typingElements = $(".cd-words-wrapper b");

    if (typingElements.length > 1) {
      let currentIndex = 0;

      setInterval(function () {
        typingElements.removeClass("is-visible").addClass("is-hidden");

        currentIndex = (currentIndex + 1) % typingElements.length;
        typingElements
          .eq(currentIndex)
          .removeClass("is-hidden")
          .addClass("is-visible");
      }, 3000);
    }
  }

  /**
   * Scroll to Top Button
   */
  function initScrollToTop() {
    // Create scroll to top button if it doesn't exist
    if (!$("#scroll-to-top").length) {
      $("body").append(
        '<button id="scroll-to-top" class="scroll-to-top" title="Back to Top"><i class="feather-arrow-up"></i></button>'
      );
    }

    const scrollBtn = $("#scroll-to-top");

    $(window).on("scroll", function () {
      if ($(this).scrollTop() > 300) {
        scrollBtn.addClass("visible");
      } else {
        scrollBtn.removeClass("visible");
      }
    });

    scrollBtn.on("click", function () {
      $("html, body").animate(
        {
          scrollTop: 0,
        },
        600
      );
    });
  }

  /**
   * Show Notification
   */
  function showNotification(message, type = "info") {
    const notification = $(`
            <div class="notification notification-${type}">
                <div class="notification-content">
                    <span class="notification-message">${message}</span>
                    <button class="notification-close">&times;</button>
                </div>
            </div>
        `);

    $("body").append(notification);

    // Show notification
    setTimeout(() => {
      notification.addClass("show");
    }, 100);

    // Auto hide after 5 seconds
    setTimeout(() => {
      hideNotification(notification);
    }, 5000);

    // Close button handler
    notification.find(".notification-close").on("click", function () {
      hideNotification(notification);
    });
  }

  function hideNotification(notification) {
    notification.removeClass("show");
    setTimeout(() => {
      notification.remove();
    }, 300);
  }

  /**
   * Initialize Progress Bars Animation
   */
  function initProgressBars() {
    const progressBars = $(".progress-bar");

    const progressObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const progressBar = $(entry.target);
            const targetWidth = progressBar.attr("aria-valuenow") + "%";

            progressBar.animate(
              {
                width: targetWidth,
              },
              1500
            );
          }
        });
      },
      { threshold: 0.5 }
    );

    progressBars.each(function () {
      progressObserver.observe(this);
    });
  }

  /**
   * Portfolio Load More
   */
  function initLoadMore() {
    const loadMoreBtn = $("#load-more-portfolio");

    if (loadMoreBtn.length) {
      loadMoreBtn.on("click", function () {
        const button = $(this);
        const page = parseInt(button.data("page")) + 1;
        const category = button.data("category") || "all";

        button.prop("disabled", true).text("Loading...");

        $.ajax({
          url: ajax_object.ajax_url,
          type: "POST",
          data: {
            action: "load_more_portfolio",
            nonce: ajax_object.nonce,
            page: page,
            category: category,
            posts_per_page: 6,
          },
          success: function (response) {
            if (response.trim()) {
              $("#portfolio-grid").append(response);
              button.data("page", page);

              // Re-initialize animations for new items
              initAnimations();
            } else {
              button.hide();
            }
          },
          error: function () {
            showNotification("Failed to load more items.", "error");
          },
          complete: function () {
            button.prop("disabled", false).text("Load More");
          },
        });
      });
    }
  }

  /**
   * Search Functionality
   */
  function initSearch() {
    const searchInput = $("#site-search");
    const searchResults = $("#search-results");
    let searchTimeout;

    if (searchInput.length) {
      searchInput.on("input", function () {
        const searchTerm = $(this).val().trim();

        clearTimeout(searchTimeout);

        if (searchTerm.length >= 2) {
          searchTimeout = setTimeout(function () {
            performSearch(searchTerm);
          }, 300);
        } else {
          searchResults.hide();
        }
      });
    }

    function performSearch(term) {
      $.ajax({
        url: ajax_object.ajax_url,
        type: "POST",
        data: {
          action: "search_suggestions",
          nonce: ajax_object.nonce,
          search_term: term,
        },
        success: function (response) {
          if (response.success && response.data.length > 0) {
            displaySearchResults(response.data);
          } else {
            searchResults.hide();
          }
        },
      });
    }

    function displaySearchResults(results) {
      let html = '<ul class="search-suggestions">';

      results.forEach(function (item) {
        html += `
                    <li class="search-suggestion">
                        <a href="${item.url}">
                            <div class="suggestion-title">${item.title}</div>
                            <div class="suggestion-type">${item.type}</div>
                            <div class="suggestion-excerpt">${item.excerpt}</div>
                        </a>
                    </li>
                `;
      });

      html += "</ul>";

      searchResults.html(html).show();
    }

    // Hide search results when clicking outside
    $(document).on("click", function (e) {
      if (!$(e.target).closest("#site-search, #search-results").length) {
        searchResults.hide();
      }
    });
  }

  // Initialize additional features when DOM is ready
  $(document).ready(function () {
    initProgressBars();
    initLoadMore();
    initSearch();
  });

  // Header scroll effect
  $(window).on("scroll", function () {
    const header = $(".site-header");
    const scrollTop = $(window).scrollTop();

    if (scrollTop > 100) {
      header.addClass("header-scrolled");
    } else {
      header.removeClass("header-scrolled");
    }
  });
})(jQuery);

// Initialize Feather Icons
document.addEventListener("DOMContentLoaded", function () {
  if (typeof feather !== "undefined") {
    feather.replace();
  }
});
