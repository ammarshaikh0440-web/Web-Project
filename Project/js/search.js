
let searchForm = document.getElementById("searchForm");

function searchJobs() {

    let keyword = document.getElementById("keyword").value.toLowerCase().trim();
    let location = document.getElementById("location").value.toLowerCase().trim();

    let jobs = document.querySelectorAll(".job-card");
    let found = false;

    for (let i = 0; i < jobs.length; i++) {

        let title = jobs[i].querySelector(".job-title").textContent.toLowerCase();
        let jobLocation = jobs[i].querySelector(".job-location").textContent.toLowerCase();

        if (title.includes(keyword) && jobLocation.includes(location)) {
            jobs[i].style.display = "block";
            found = true;
        }
        else {
            jobs[i].style.display = "none";
        }
    }

    if (found == true) {
        document.getElementById("noResults").style.display = "none";
    }
    else {
        document.getElementById("noResults").style.display = "block";
    }
}


// Read search values from the URL

let urlParameters = new URLSearchParams(window.location.search);

let keywordFromURL = urlParameters.get("keyword");
let locationFromURL = urlParameters.get("location");

if (document.getElementById("keyword") != null && keywordFromURL != null) {
    document.getElementById("keyword").value = keywordFromURL;
}

if (document.getElementById("location") != null && locationFromURL != null) {
    document.getElementById("location").value = locationFromURL;
}


// Automatically search when the jobs page opens

if (searchForm != null && (keywordFromURL != null || locationFromURL != null)) {
    searchJobs();
}


// Search when the form is submitted

if (searchForm != null) {

    searchForm.addEventListener("submit", function(event) {

        event.preventDefault();

        searchJobs();

    });

}
