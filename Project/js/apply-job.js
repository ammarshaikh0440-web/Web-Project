const applicationForm = document.getElementById("applicationForm");
const jobIdInput = document.getElementById("jobId");
const coverLetter = document.getElementById("coverLetter");
const letterError = document.getElementById("letterError");
const formMessage = document.getElementById("formMessage");
const submitButton = document.getElementById("submitButton");
const jobInfo = document.getElementById("jobInfo");

const urlParams = new URLSearchParams(window.location.search);
const jobId = urlParams.get("job_id");

if (!jobId || !/^[0-9]+$/.test(jobId) || Number(jobId) < 1) {
    jobInfo.innerHTML = `
        <h2>No Job Selected</h2>
        <p>Please return to Find Jobs and select a job before applying.</p>
    `;
    submitButton.disabled = true;
    formMessage.textContent = "A valid job was not selected.";
} else {
    jobIdInput.value = jobId;
}

coverLetter.addEventListener("input", function () {
    const letter = coverLetter.value.trim();

    if (letter.length > 0 && letter.length < 30) {
        letterError.textContent = "Please write at least 30 characters.";
    } else {
        letterError.textContent = "";
    }
});

applicationForm.addEventListener("submit", function (event) {
    const letter = coverLetter.value.trim();

    if (!jobIdInput.value) {
        event.preventDefault();
        formMessage.textContent = "Please select a job before applying.";
        return;
    }

    if (letter.length < 30) {
        event.preventDefault();
        letterError.textContent = "Please write at least 30 characters.";
        coverLetter.focus();
        return;
    }

    if (letter.length > 3000) {
        event.preventDefault();
        letterError.textContent = "Your cover letter cannot exceed 3000 characters.";
        coverLetter.focus();
        return;
    }

    coverLetter.value = letter;
    submitButton.disabled = true;
    submitButton.textContent = "Submitting...";
});
