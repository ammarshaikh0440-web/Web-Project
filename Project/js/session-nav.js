
const sessionUrl = document.currentScript.dataset.sessionUrl;

fetch(sessionUrl, {
    cache: "no-store"
})
.then(response => response.json())
.then(data => {

    const guestLinks = document.getElementById("guestLinks");
    const userLinks = document.getElementById("userLinks");

    if (!guestLinks || !userLinks) {
        return;
    }

    if (data.loggedIn) {
        guestLinks.style.display = "none";
        userLinks.style.display = "inline";
    } else {
        guestLinks.style.display = "inline";
        userLinks.style.display = "none";
    }

})
.catch(error => {
    console.error("Session check failed:", error);
});
