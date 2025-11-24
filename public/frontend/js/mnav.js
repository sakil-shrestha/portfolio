
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  const icon = menuBtn.querySelector("i");

  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");

    // Toggle between bars and close icons
    if (icon.classList.contains("fa-bars")) {
      icon.classList.replace("fa-bars", "fa-xmark");
    } else {
      icon.classList.replace("fa-xmark", "fa-bars");
    }
  });

  // Optional: highlight active link on click
  const links = document.querySelectorAll(".nav-link");
  links.forEach(link => {
    link.addEventListener("click", () => {
      links.forEach(l => l.classList.remove("active"));
      link.classList.add("active");
      mobileMenu.classList.add("hidden");
      icon.classList.replace("fa-xmark", "fa-bars");
    });
  });

