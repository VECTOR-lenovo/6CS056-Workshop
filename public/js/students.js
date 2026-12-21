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
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                        <h3 class="text-base font-semibold text-gray-700">Unable to load students.</h3>
                        <p class="mt-1 text-sm text-gray-500">Please try again.</p>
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
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                    <h3 class="text-base font-semibold text-gray-700">No students found.</h3>
                    <p class="mt-1 text-sm text-gray-500">Try a different search term or add a student.</p>
                </td>
            </tr>
        `;
        return studentTableRows;
    }

    data.students.forEach((student) => {
        studentTableRows += `
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(String(student.id))}</td>
                <td class="px-4 py-3 font-medium"><a href="/students/${student.id}" class="text-blue-600 hover:underline">${escapeHtml(student.name)}</a></td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex items-center gap-2">
                        <a href="/students/${student.id}" class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition">View</a>
                        <a href="/students/${student.id}/edit" class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition">Edit</a>
                        <button type="button" class="inline-flex items-center px-2.5 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition cursor-pointer" data-id="${student.id}" onclick="openDeleteModal(this)">Delete</button>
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
