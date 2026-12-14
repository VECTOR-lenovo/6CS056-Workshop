let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

const modal = document.getElementById("student-modal");
const modalTitle = modal ? modal.querySelector(".modal-header h2") : null;
const modalBody = modal ? modal.querySelector(".modal-body") : null;
const studentTableBody = document.querySelector("#student-table-body");
const studentSearchInput = document.querySelector("#student-search");

async function loadStudents(page = 1) {
    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    const search = studentSearchInput ? studentSearchInput.value : "";
    const params = new URLSearchParams({
        page: String(page),
    });

    if (search !== "") {
        params.set("search", search);
    }

    try {
        const response = await fetch(`/students/data?${params.toString()}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: studentController.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with ${response.status}`);
        }

        const data = await response.json();

        if (studentTableBody) {
            studentTableBody.innerHTML = renderStudents(data);
        }

        currentStudentPage = data.current_page ?? 1;
        lastStudentPage = data.last_page ?? 1;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }
        console.error("Failed to load students:", error);
        if (studentTableBody) {
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <h3>Unable to load students.</h3>
                            <p>Please try again.</p>
                        </div>
                    </td>
                </tr>
            `;
        }
    }
}

function renderStudents(data) {
    let studentTableRows = "";

    if (!data.students || data.students.length === 0) {
        studentTableRows = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <h3>No students found.</h3>
                        <p>Try a different search term or add a student.</p>
                    </div>
                </td>
            </tr>
        `;
        return studentTableRows;
    }

    data.students.forEach((student) => {
        studentTableRows += `
            <tr>
                <td>${escapeHtml(String(student.id))}</td>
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
            </tr>
        `;
    });

    return studentTableRows;
}

function updateStudentPagination(currentPage, lastPage) {
    const previousButton = document.querySelector("#student-previous");
    const nextButton = document.querySelector("#student-next");
    const pageLabel = document.querySelector("#student-page");

    if (previousButton) {
        previousButton.disabled = currentPage <= 1;
    }
    if (nextButton) {
        nextButton.disabled = currentPage >= lastPage;
    }
    if (pageLabel) {
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }
}

document.addEventListener("DOMContentLoaded", function () {
    loadStudents(1);
});

const nextButton = document.querySelector("#student-next");
if (nextButton) {
    nextButton.addEventListener("click", function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });
}

const previousButton = document.querySelector("#student-previous");
if (previousButton) {
    previousButton.addEventListener("click", function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });
}

if (studentSearchInput) {
    studentSearchInput.addEventListener("input", function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
}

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

        if (modal) {
            modal.classList.remove("open");
            modal.setAttribute("aria-hidden", "true");
        }

        await loadStudents(currentStudentPage);
    } catch (error) {
        console.error(error);
        alert("Could not delete the student. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
