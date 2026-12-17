
let navLinks = document.querySelectorAll("nav a");

let currentPage = window.location.pathname;

if (currentPage.endsWith("/")) {
    currentPage = currentPage + "index.html";
}

for (let i = 0; i < navLinks.length; i++) {

    let linkPage = new URL(navLinks[i].href).pathname;

    if (linkPage == currentPage) {

        navLinks[i].style.fontWeight = "bold";
        navLinks[i].style.textDecoration = "underline";
        navLinks[i].style.color = "yellow";

    }

}
