const modal = document.getElementById("course-modal");
const modalTitle = modal ? modal.querySelector(".modal-header h2") : null;
const modalBody = modal ? modal.querySelector(".modal-body") : null;
const table = document.getElementById("courses-table");
const isAdmin = table ? table.dataset.isAdmin === "1" : false;
const searchInput = document.querySelector("#course-search");
const courseResults = document.querySelector("#course-results");

async function openDeleteModal(button) {
    if (!modal || !modalTitle || !modalBody) return;

    const id = button.dataset.id;
    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");

    try {
        const response = await fetch(`/courses/${id}/delete`, {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
            },
        });
        if (!response.ok) {
            throw new Error("Could not load content");
        }
        const deleteForm = await response.text();
        modalBody.innerHTML = deleteForm;
    } catch {
        modalBody.innerHTML = "<p>Failed to load content.</p>";
    }
}

document.addEventListener("click", (e) => {
    if (
        modal &&
        (e.target.closest(".modal-close, [data-modal-close]") || e.target === modal)
    ) {
        modal.classList.remove("open");
        modal.setAttribute("aria-hidden", "true");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const token =
        form?.querySelector('input[name="_token"]')?.value ||
        csrfMeta?.getAttribute("content") ||
        "";

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/courses/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        document
            .querySelector(`#course-results button[data-id="${id}"]`)
            ?.closest("tr")
            ?.remove();

        if (courseResults && courseResults.querySelectorAll("tr").length === 0) {
            renderCourses([]);
        }

        if (modal) {
            modal.classList.remove("open");
            modal.setAttribute("aria-hidden", "true");
        }
    } catch (error) {
        console.error(error);
        alert("Could not delete the course. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

let courseController = null;
let searchTimeout;

if (searchInput) {
    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimeout);
        const term = this.value;
        searchTimeout = setTimeout(() => {
            searchCourses(term);
        }, 300);
    });
}

async function searchCourses(search) {
    if (courseController) {
        courseController.abort();
    }
    courseController = new AbortController();

    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`/courses/search?${params.toString()}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: courseController.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with: ${response.status}`);
        }

        const courses = await response.json();
        renderCourses(courses);
    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }
        console.error("Course search failed:", error);
        if (courseResults) {
            const colSpan = isAdmin ? 7 : 6;
            courseResults.innerHTML = `
                <tr>
                    <td colspan="${colSpan}">
                        <div class="empty-state">
                            <h3>Unable to load courses.</h3>
                            <p>Please try again.</p>
                        </div>
                    </td>
                </tr>
            `;
        }
    }
}

function renderCourses(courses) {
    if (!courseResults) return;

    const colSpan = isAdmin ? 7 : 6;

    if (courses.length === 0) {
        courseResults.innerHTML = `
            <tr>
                <td colspan="${colSpan}">
                    <div class="empty-state">
                        <h3>No courses found.</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    courseResults.innerHTML = courses.map(buildTableRow).join("");
}

function buildTableRow(course) {
    const fee = Number(course.fee ?? 0).toFixed(2);
    const statusClass = course.is_active ? "badge-active" : "badge-inactive";
    const statusLabel = course.is_active ? "Active" : "Inactive";
    const ownerCell = isAdmin
        ? `<td>${escapeHtml(course.user?.name ?? "N/A")}</td>`
        : "";

    return `
        <tr>
            <td><a href="/courses/${course.id}">${escapeHtml(course.name)}</a></td>
            <td>${escapeHtml(String(course.duration))} weeks</td>
            <td>$${escapeHtml(fee)}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td><span class="badge ${statusClass}">${statusLabel}</span></td>
            ${ownerCell}
            <td>
                <div class="actions">
                    <a href="/courses/${course.id}" class="btn btn-secondary btn-sm">View</a>
                    <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm" data-id="${course.id}" onclick="openDeleteModal(this)">Delete</button>
                </div>
            </td>
        </tr>
    `;
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
