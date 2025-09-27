// Scroll to Section
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
      section.scrollIntoView({ behavior: 'smooth' });
    }
  }
  
  // Modal Functions
  function openModal(imgSrc) {
    document.getElementById('modalImage').src = imgSrc;
    document.getElementById('imageModal').style.display = 'block';
  }
  
  function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
  }
  
  // Scroll Reveal
  const scrollReveal = () => {
    const revealElements = document.querySelectorAll('.reveal');
    const revealOptions = { threshold: 0.3 };
  
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, revealOptions);
  
    revealElements.forEach(element => revealObserver.observe(element));
  }
  
  // Navbar Scroll Effect
  window.addEventListener('scroll', () => {
    const nav = document.querySelector('.nav');
    nav.style.backgroundColor = window.scrollY > 50 ? 'rgba(45, 45, 45, 0.95)' : '#555353';
    nav.style.height = window.scrollY > 50 ? '70px' : '80px';
  });
  
  // Initialize on DOM Load
  document.addEventListener('DOMContentLoaded', () => {
    scrollReveal();
  
    // Smooth Scroll for nav links
    document.querySelectorAll('nav a').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href.startsWith('#')) {
          e.preventDefault();
          const sectionId = href.substring(1);
          scrollToSection(sectionId);
        }
      });
    });
  
    const designForm = document.getElementById("designForm");
    const contactForm = document.querySelector(".contact-form");
  
    // Utility: show error messages
    const showError = (elementId, message) => {
      const el = document.getElementById(elementId);
      if (el) el.textContent = message;
    };
  
    // Form Validation and Submit Handling — Design Form
    designForm?.addEventListener("submit", (e) => {
      let valid = true;
  
      const name = document.getElementById("name").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const area = document.getElementById("area").value.trim();
      const propertyType = document.querySelector('input[name="property-type"]:checked');
  
      // Reset previous errors
      showError("name-error", "");
      showError("phone-error", "");
      showError("area-error", "");
      showError("property-error", "");
  
      // Name validation
      if (name === "") {
        showError("name-error", "Name is required");
        valid = false;
      }
  
      // Phone validation (10-digit only)
      if (!/^\d{10}$/.test(phone)) {
        showError("phone-error", "Enter valid 10-digit phone number");
        valid = false;
      }
  
      // Area validation (only number)
      if (!/^\d+$/.test(area)) {
        showError("area-error", "Area must be a number");
        valid = false;
      }
  
      // Property Type validation
      if (!propertyType) {
        showError("property-error", "Select a property type");
        valid = false;
      }
  
      if (!valid) {
        e.preventDefault();
        return;  // stop submit if invalid
      }
  
      // If validation passes → form will submit naturally via POST to submit.php
    });
  
    // Validate Contact Form
    contactForm?.addEventListener("submit", (e) => {
      const name = contactForm.querySelector('input[name="name"]').value.trim();
      const email = contactForm.querySelector('input[name="email"]').value.trim();
      const message = contactForm.querySelector('textarea[name="message"]').value.trim();
  
      if (name === "" || email === "" || message === "") {
        alert("All contact fields are required.");
        e.preventDefault();
      }
    });
  
    // Show/hide checkbox options based on property type
    const residentialRadio = document.querySelector('input[name="property-type"][value="residential"]');
    const commercialRadio = document.querySelector('input[name="property-type"][value="commercial"]');
    const residentialOptions = document.getElementById("residential-options");
    const commercialOptions = document.getElementById("commercial-options");
  
    function toggleDesignOptions() {
      if (residentialRadio.checked) {
        residentialOptions.style.display = "block";
        commercialOptions.style.display = "none";
      } else if (commercialRadio.checked) {
        residentialOptions.style.display = "none";
        commercialOptions.style.display = "block";
      }
    }
  
    residentialRadio?.addEventListener("click", toggleDesignOptions);
    commercialRadio?.addEventListener("click", toggleDesignOptions);
  
    toggleDesignOptions(); // Initial state check
  });
