
const profileLink = document.getElementById("profileLink");
const dashboardLink = document.getElementById("dashboardLink");

const dashboardSection = document.getElementById("dashboardSection");
const profileSection = document.getElementById("profileSection");

const profileForm = document.getElementById("profileForm");
const profileMessage = document.getElementById("profileMessage");
const saveProfileBtn = document.getElementById("saveProfileBtn");

const pageTitle = document.getElementById("pageTitle");
const pageSubtitle = document.getElementById("pageSubtitle");


/* Open My Profile */

profileLink.addEventListener("click", function (event) {
    event.preventDefault();

    dashboardSection.style.display = "none";
    profileSection.style.display = "block";

    profileLink.classList.add("active");
    dashboardLink.classList.remove("active");

    pageTitle.textContent = "My Profile";
    pageSubtitle.textContent = "Update your personal information.";

    profileMessage.textContent = "";

    loadProfile();
});


/* Open Dashboard */

dashboardLink.addEventListener("click", function (event) {
    event.preventDefault();

    profileSection.style.display = "none";
    dashboardSection.style.display = "block";

    dashboardLink.classList.add("active");
    profileLink.classList.remove("active");

    pageTitle.textContent = "Dashboard";
    pageSubtitle.textContent = "Manage your job search activity.";
});


/* Load Existing Profile */

function loadProfile() {

    fetch("../php/get-profile.php", {
        cache: "no-store"
    })
    .then(response => {

        if (response.status === 401) {
            window.location.href = "login.html";
            throw new Error("Please login first.");
        }

        if (!response.ok) {
            throw new Error("Unable to load profile.");
        }

        return response.json();
    })
    .then(data => {

        document.getElementById("fullName").value = data.full_name || "";
        document.getElementById("email").value = data.email || "";
        document.getElementById("phone").value = data.phone || "";
        document.getElementById("education").value = data.education || "";
        document.getElementById("skills").value = data.skills || "";
        document.getElementById("experience").value = data.experience || "";
        document.getElementById("bio").value = data.bio || "";

    })
    .catch(error => {

        console.error(error);

        profileMessage.textContent =
            "Unable to load profile information.";

    });
}


/* Save Profile */

profileForm.addEventListener("submit", function (event) {

    event.preventDefault();

    const fullName = document.getElementById("fullName").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();

    if (fullName === "" || email === "" || phone === "") {
        profileMessage.textContent =
            "Name, email and phone are required.";
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        profileMessage.textContent =
            "Please enter a valid email address.";
        return;
    }

    if (fullName.length > 100 || email.length > 150 || phone.length > 20) {
        profileMessage.textContent =
            "One or more fields are too long.";
        return;
    }

    const formData = new FormData(profileForm);

    saveProfileBtn.disabled = true;
    saveProfileBtn.textContent = "Saving...";
    profileMessage.textContent = "";

    fetch("../php/update-profile.php", {
        method: "POST",
        body: formData
    })
    .then(async response => {

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Unable to update profile.");
        }

        return data;
    })
    .then(data => {

        if (data.success) {

            profileMessage.style.color = "green";
            profileMessage.textContent = data.message;

            document.getElementById("userName").textContent =
                data.full_name;

            document.getElementById("welcomeMessage").textContent =
                "Welcome Back, " + data.full_name + "!";

            document.getElementById("userAvatar").textContent =
                data.full_name.charAt(0).toUpperCase();

            sessionStorage.setItem("userName", data.full_name);

        } else {
            throw new Error(data.message);
        }

    })
    .catch(error => {

        profileMessage.style.color = "red";
        profileMessage.textContent = error.message;

    })
    .finally(() => {

        saveProfileBtn.disabled = false;
        saveProfileBtn.textContent = "Save Changes";

    });

});
