document.addEventListener("DOMContentLoaded", function () {
  const loader = document.getElementById("pageLoader");
  const wrap = document.getElementById("pageWrap");

  setTimeout(() => {
    if (loader) loader.style.display = "none";
    document.body.classList.add("page-ready");
    if (wrap) {
      wrap.classList.remove("hidden-page");
      wrap.style.opacity = "1";
      wrap.style.transform = "translateY(0)";
    }
  }, 3500);

  const form = document.getElementById("enquiryForm");
  const alertBox = document.getElementById("formAlert");
  const counters = document.querySelectorAll(".counter");
  let started = false;

  function showAlert(type, message) {
    if (!alertBox) return;
    alertBox.innerHTML = `<div class="alert alert-${type} mb-3">${message}</div>`;
  }

  function animateCounters() {
    if (started) return;
    started = true;

    counters.forEach(counter => {
      const target = parseInt(counter.dataset.count || "0", 10);
      let current = 0;
      const step = Math.max(1, Math.floor(target / 60));

      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        counter.textContent = current + "+";
      }, 25);
    });
  }

  const aboutSection = document.getElementById("about");
  if (aboutSection) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) animateCounters();
      });
    }, { threshold: 0.4 });

    observer.observe(aboutSection);
  }

  if (form) {
    form.addEventListener("submit", async function (e) {
      e.preventDefault();
      showAlert("info", "Submitting your enquiry...");

      const formData = new FormData(form);
      const name = (formData.get("name") || "").trim();
      const mobile = (formData.get("mobile") || "").trim();
      const email = (formData.get("email") || "").trim();
      const message = (formData.get("message") || "").trim();

      const localErrors = {};
      if (name.length < 3) localErrors.name = "Name must be at least 3 characters.";
      if (mobile.length < 10) localErrors.mobile = "Mobile number must be at least 10 digits.";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) localErrors.email = "Enter a valid email address.";
      if (message.length < 10) localErrors.message = "Message must be at least 10 characters.";

      if (Object.keys(localErrors).length) {
        showAlert("danger", Object.values(localErrors).join("<br>"));
        return;
      }

      try {
        const response = await fetch("/enquiry", {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            "Accept": "application/json"
          },
          body: formData
        });

        const data = await response.json();

        if (response.ok && data.status) {
          showAlert("success", data.message || "Enquiry submitted successfully.");
          form.reset();
        } else if (response.status === 422 && data.errors) {
          showAlert("danger", Object.values(data.errors).flat().join("<br>"));
        } else {
          showAlert("danger", "Something went wrong. Please try again.");
        }
      } catch (error) {
        showAlert("danger", "Server error. Please try again later.");
      }
    });
  }

  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener("click", function (e) {
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });
});