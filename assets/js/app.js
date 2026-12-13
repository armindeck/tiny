const menuBtn = document.querySelector(".menu");
const sideBar = document.querySelector(".sidebar");
menuBtn.addEventListener("click", () => {
  const open = menuBtn.classList.toggle("active");
  menuBtn.setAttribute("aria-expanded", open);
  const openSidebar = sideBar.classList.toggle("active");
  sideBar.setAttribute("aria-expanded", openSidebar);
});
