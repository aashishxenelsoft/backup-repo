document.addEventListener("DOMContentLoaded", function() {
    const btn = document.getElementById("menu-btn");
    const menu = document.getElementById("mobile-menu");

    btn.addEventListener("click", function() {
        menu.classList.toggle("hidden");
    });
});


function toggleFaq(id) {
  const content = document.getElementById("content-" + id);
  const icon = document.getElementById("icon-" + id);

  if (content.style.maxHeight) {
    content.style.maxHeight = null;
    icon.textContent = "+";
  } else {
    content.style.maxHeight = content.scrollHeight + "px";
    icon.textContent = "−";
  }
}