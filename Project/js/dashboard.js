
const applicationsContainer = document.getElementById("applicationsContainer");

fetch("../php/get-my-applications.php")
    .then(response => {
        if (response.status === 401) {
            window.location.href = "login.html";
            return null;
        }

        if (!response.ok) {
            throw new Error("Unable to load applications.");
        }

        return response.json();
    })
    .then(applications => {

        if (applications === null) {
            return;
        }

        applicationsContainer.innerHTML = "";

        if (applications.error) {
            throw new Error(applications.error);
        }

        if (applications.length === 0) {

            applicationsContainer.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">▤</div>
                    <h3>No Applications Yet</h3>
                    <p>You haven't applied for any jobs yet.</p>
                    <a href="jobs.html">Explore Jobs</a>
                </div>
            `;

            return;
        }

        applications.forEach(application => {

            const row = document.createElement("div");
            row.className = "application-row";

            const title = document.createElement("span");
            title.textContent = application.title;

            const company = document.createElement("span");
            company.textContent = application.company_name;

            const date = document.createElement("span");
            date.textContent = application.applied_at;

            const status = document.createElement("span");
            status.textContent = application.status;
            status.className = "application-status";

            row.appendChild(title);
            row.appendChild(company);
            row.appendChild(date);
            row.appendChild(status);

            applicationsContainer.appendChild(row);

        });

    })
    .catch(error => {

        applicationsContainer.innerHTML = `
            <div class="empty-state">
                <h3>Unable to Load Applications</h3>
                <p>Please refresh the page and try again.</p>
            </div>
        `;

        console.error(error);

    });
