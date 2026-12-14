const menuBtn = document.querySelector(".menu");
const containerNav = document.querySelector(".container-nav");
const menuIcon = menuBtn.querySelector("i");

menuBtn.addEventListener("click", () => {
  const open = menuBtn.classList.toggle("active");
  menuBtn.setAttribute("aria-expanded", open);
  const openNav = containerNav.classList.toggle("active");
  containerNav.setAttribute("aria-expanded", openNav);

  // Cambia el icono
  if (open) {
    menuIcon.classList.remove("fa-bars");
    menuIcon.classList.add("fa-xmark");
  } else {
    menuIcon.classList.remove("fa-xmark");
    menuIcon.classList.add("fa-bars");
  }
});
