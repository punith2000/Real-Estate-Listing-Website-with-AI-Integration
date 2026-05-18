document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".admin-nav .nav-link").forEach(link => {
    link.addEventListener("click", function () {
      document.querySelectorAll(".admin-nav .nav-link").forEach(el => el.classList.remove("active"));
      this.classList.add("active");
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".admin-nav .nav-link").forEach(link => {
    link.addEventListener("click", function () {
      document.querySelectorAll(".admin-nav .nav-link").forEach(el => el.classList.remove("active"));
      this.classList.add("active");
    });
  });

  const aiForm = document.getElementById("aiForm");
  if (aiForm) {
    aiForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(aiForm);

      const res = await fetch("/admin/ai-generator", {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
          "Accept": "application/json"
        },
        body: formData
      });

      const data = await res.json();

      if (res.ok && data.status) {
        document.getElementById("aiDescription").value = data.description;
      } else {
        document.getElementById("aiAlert").innerHTML = `<div class="alert alert-danger">AI generation failed.</div>`;
      }
    });
  }
});

document.addEventListener("DOMContentLoaded", function () {

  const aiBtn = document.getElementById("generateAiBtn");

  if (aiBtn) {

    aiBtn.addEventListener("click", async function () {

      try {

        const title = document.querySelector('input[name="title"]')?.value || '';
        const typeEl = document.querySelector('select[name="property_type_id"]');
        const city = document.querySelector('input[name="city"]')?.value || '';

        const typeText = typeEl
          ? typeEl.options[typeEl.selectedIndex].text
          : '';

        if (!title || !typeText || !city) {

          alert("Please fill Title, Property Type, and City first.");
          return;
        }

        const formData = new FormData();

        formData.append("title", title);
        formData.append("type", typeText);
        formData.append("city", city);

        const response = await fetch("/admin/ai-generator", {

          method: "POST",

          headers: {
            "X-CSRF-TOKEN": document
              .querySelector('meta[name="csrf-token"]')
              .getAttribute("content"),

            "Accept": "application/json"
          },

          body: formData
        });

        const data = await response.json();

        console.log(data);

        if (response.ok && data.status) {

          document.getElementById("description").value =
            data.description;

        } else {

          alert(data.message || "AI description generation failed.");
        }

      } catch (error) {

        console.error(error);

        alert("Server error occurred.");
      }
    });
  }
});