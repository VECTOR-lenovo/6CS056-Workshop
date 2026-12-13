console.log("students.js loaded");

const modal = document.getElementById("student-modal");
const modalTitle = modal ? modal.querySelector(".modal-header h2") : null;
const modalBody = modal ? modal.querySelector(".modal-body") : null;
const table = document.getElementById("students-table");
const searchInput = document.getElementById("search");

async function openDeleteModal(button) {
    if (!modal || !modalTitle || !modalBody) return;

    const id = button.dataset.id;
    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");

    try {
        const response = await fetch(`/students/${id}/delete`, {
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
        const response = await fetch(`/students/${id}`, {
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
            .querySelector(`tbody button[data-id="${id}"]`)
            ?.closest("tr")
            ?.remove();

        const tbody = table?.querySelector("tbody");
        if (tbody && tbody.querySelectorAll("tr").length === 0) {
            renderTable([]);
        }

        if (modal) {
            modal.classList.remove("open");
            modal.setAttribute("aria-hidden", "true");
        }
    } catch (error) {
        console.error(error);
        alert("Could not delete the student. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

let controller = null;
let timeoutId;

if (searchInput) {
    searchInput.addEventListener("input", () => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(searchStudentsRequest, 300);
    });
}

async function searchStudentsRequest() {
    if (controller) {
        controller.abort();
    }
    controller = new AbortController();

    const searchTerm = searchInput.value;
    const params = new URLSearchParams({ search: searchTerm });

    const options = {
        headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
        },
        signal: controller.signal,
    };

    try {
        const response = await fetch(`/students?${params}`, options);
        if (!response.ok) {
            throw new Error(`Server responded with: ${response.status}`);
        }
        const students = await response.json();
        renderTable(students);
    } catch (error) {
        if (error.name !== "AbortError") {
            console.error("Search error:", error);
        }
    }
}

function renderTable(students) {
    const tbody = table?.querySelector("tbody");
    if (!tbody) return;

    tbody.innerHTML = "";

    if (students.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No students found</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    students.forEach((student) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td><a href="/students/${student.id}">${escapeHtml(student.name)}</a></td>
            <td>${escapeHtml(student.email)}</td>
            <td>${escapeHtml(student.phone)}</td>
            <td>
                <div class="actions">
                    <a href="/students/${student.id}" class="btn btn-secondary btn-sm">View</a>
                    <a href="/students/${student.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm" data-id="${student.id}" onclick="openDeleteModal(this)">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
