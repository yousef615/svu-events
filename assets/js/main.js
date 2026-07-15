// scroll to top button
var scrollToTopBtn = document.getElementById("scrollToTopBtn");

window.onscroll = function () {
  scrollFunction();
};

function scrollFunction() {
  if (
    document.body.scrollTop > 200 ||
    document.documentElement.scrollTop > 200
  ) {
    scrollToTopBtn.style.display = "block";
  } else {
    scrollToTopBtn.style.display = "none";
  }
}

scrollToTopBtn.addEventListener("click", function () {
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
});

//  Change the theme
function toggleTheme() {
  var btn = document.getElementById("theme-toggle-btn");
  var htmlTag = document.getElementById("theme-html");
  if (!htmlTag) return;
  if (htmlTag.getAttribute("data-bs-theme") === "light") {
    htmlTag.setAttribute("data-bs-theme", "dark");
    btn.innerText = "وضع النهار ☀️";
    btn.className = "btn btn-sm m-2 btn-light fw-bold";
    localStorage.setItem("user-theme", "dark");
  } else {
    htmlTag.setAttribute("data-bs-theme", "light");
    btn.innerText = "وضع الليل 🌙";
    btn.className = "btn btn-sm m-2 btn-warning fw-bold";
    localStorage.setItem("user-theme", "light");
  }
}
(function () {
  var savedTheme = localStorage.getItem("user-theme");
  var htmlTag = document.getElementById("theme-html");
  var btn = document.getElementById("theme-toggle-btn");
  if (!htmlTag) return;
  if (savedTheme === "dark") {
    htmlTag.setAttribute("data-bs-theme", "dark");
    if (btn) {
      btn.innerText = "وضع النهار ☀️";
      btn.className = " btn btn-sm m-2 btn-light fw-bold";
    } else {
      htmlTag.setAttribute("data-bs-theme", "light");
      if (btn) {
        btn.innerText = "وضع الليل 🌙";
        btn.className = " btn btn-sm m-2 btn-warning fw-bold";
      }
    }
  }
})();
