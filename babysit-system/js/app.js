// js/app.js - Async search with debounce + AbortController, sitter selection, and delete confirm
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("sitter-search");
    const confirmBtn  = document.getElementById("confirm-search");
    const resetBtn    = document.getElementById("reset-search");
    const tbody       = document.getElementById("sitters-tbody");
    const sitterSel   = document.getElementById("sitter-select");
    const startInput  = document.getElementById("start-time");
    const endInput    = document.getElementById("end-time");
    const summaryBox  = document.getElementById("booking-summary");

    let timer = null;
    let controller = null;
    let chosenSitter = null;

    function refreshSummary() {
        if (!summaryBox) return;
        if (!chosenSitter) {
            summaryBox.textContent = "No babysitter selected yet.";
            return;
        }
        const rate = Number(chosenSitter.rate || 0);
        let info = `${chosenSitter.name} — $${rate.toFixed(2)}/hr`;
        if (startInput?.value && endInput?.value) {
            const hrs = (new Date(endInput.value) - new Date(startInput.value)) / 3600000;
            if (hrs > 0) {
                info += ` | Est. Total: $${(hrs * rate).toFixed(2)} (${hrs.toFixed(1)} hrs)`;
            }
        }
        summaryBox.textContent = info;
    }

    function drawRows(list) {
        if (!tbody) return;
        tbody.innerHTML = "";

        if (list.length === 0) {
            const tr = document.createElement("tr");
            const td = document.createElement("td");
            td.colSpan = 6;
            td.textContent = "No babysitter available match your search.";
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        list.forEach((item) => {
            const tr = document.createElement("tr");

            const td1 = document.createElement("td");
            td1.textContent = `#${item.sitter_id}`;

            const td2 = document.createElement("td");
            td2.textContent = item.full_name;

            const td3 = document.createElement("td");
            td3.textContent = `$${Number(item.hourly_rate).toFixed(2)}`;

            const td4 = document.createElement("td");
            td4.textContent = `${item.experience_years} yrs`;

            const td5 = document.createElement("td");
            td5.textContent = item.phone;

            const td6 = document.createElement("td");
            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = "btn-green btn-sm select-sitter";
            btn.dataset.id = item.sitter_id;
            btn.dataset.name = item.full_name;
            btn.dataset.rate = item.hourly_rate;
            btn.textContent = "Select";
            td6.appendChild(btn);

            tr.append(td1, td2, td3, td4, td5, td6);
            tbody.appendChild(tr);
        });
    }

    async function runSearch(query) {
        if (controller) {
            controller.abort();
        }
        controller = new AbortController();

        try {
            const resp = await fetch(`api/search_sitters.php?q=${encodeURIComponent(query)}`, {
                signal: controller.signal
            });
            if (!resp.ok) return;
            const rows = await resp.json();
            drawRows(rows);
        } catch (err) {
            if (err.name !== "AbortError") {
                console.error(err);
            }
        }
    }

    confirmBtn?.addEventListener("click", () => runSearch(searchInput?.value.trim() || ""));

    resetBtn?.addEventListener("click", () => {
        if (searchInput) searchInput.value = "";
        chosenSitter = null;
        if (sitterSel) sitterSel.value = "";
        refreshSummary();
        runSearch("");
    });

    searchInput?.addEventListener("input", () => {
        clearTimeout(timer);
        timer = setTimeout(() => runSearch(searchInput.value.trim()), 250);
    });

    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".select-sitter");
        if (!btn) return;
        chosenSitter = { id: btn.dataset.id, name: btn.dataset.name, rate: btn.dataset.rate };
        if (sitterSel) sitterSel.value = chosenSitter.id;
        refreshSummary();
    });

    sitterSel?.addEventListener("change", () => {
        const opt = sitterSel.options[sitterSel.selectedIndex];
        chosenSitter = sitterSel.value
            ? { id: sitterSel.value, name: opt.textContent, rate: opt.dataset.rate || 0 }
            : null;
        refreshSummary();
    });

    startInput?.addEventListener("change", refreshSummary);
    endInput?.addEventListener("change", refreshSummary);

    document.addEventListener("submit", (e) => {
        const form = e.target.closest(".ask-delete");
        if (!form) return;
        const msg = form.querySelector("button[type='submit']")?.dataset.confirm || "Are you sure?";
        if (!confirm(msg)) {
            e.preventDefault();
        }
    });
});

// Modal logic for Add & Edit Babysitter
    const sitterModal = document.getElementById("sitter-modal");
    const openAddBtn = document.getElementById("open-add-sitter-btn");
    const closeModalBtn = document.getElementById("close-sitter-modal");
    const cancelModalBtn = document.getElementById("cancel-sitter-modal");
    const modalTitle = document.getElementById("sitter-modal-title");
    const modalAction = document.getElementById("sitter-form-action");
    const modalSitterId = document.getElementById("sitter-form-id");
    const modalName = document.getElementById("sitter-full-name");
    const modalPhone = document.getElementById("sitter-phone");
    const modalRate = document.getElementById("sitter-rate");
    const modalExp = document.getElementById("sitter-exp");
    const modalAvail = document.getElementById("sitter-available");
    const modalSubmitBtn = document.getElementById("sitter-submit-btn");

    function openSitterModal(mode, data = null) {
        if (!sitterModal) return;

        if (mode === "edit" && data) {
            if (modalTitle) modalTitle.textContent = "Edit Babysitter";
            if (modalAction) modalAction.value = "edit_sitter";
            if (modalSitterId) modalSitterId.value = data.id || "";
            if (modalName) modalName.value = data.name || "";
            if (modalPhone) modalPhone.value = data.phone || "";
            if (modalRate) modalRate.value = data.rate || "";
            if (modalExp) modalExp.value = data.exp ?? "0";
            if (modalAvail) modalAvail.checked = Number(data.available) === 1;
            if (modalSubmitBtn) modalSubmitBtn.textContent = "Update";
        } else {
            if (modalTitle) modalTitle.textContent = "Add Babysitter";
            if (modalAction) modalAction.value = "add_sitter";
            if (modalSitterId) modalSitterId.value = "";
            if (modalName) modalName.value = "";
            if (modalPhone) modalPhone.value = "";
            if (modalRate) modalRate.value = "";
            if (modalExp) modalExp.value = "1";
            if (modalAvail) modalAvail.checked = true;
            if (modalSubmitBtn) modalSubmitBtn.textContent = "Add";
        }

        sitterModal.classList.add("is-open");
        sitterModal.setAttribute("aria-hidden", "false");
        modalName?.focus();
    }

    function closeSitterModal() {
        if (!sitterModal) return;
        sitterModal.classList.remove("is-open");
        sitterModal.setAttribute("aria-hidden", "true");
    }

    openAddBtn?.addEventListener("click", () => openSitterModal("add"));
    closeModalBtn?.addEventListener("click", closeSitterModal);
    cancelModalBtn?.addEventListener("click", closeSitterModal);

    sitterModal?.addEventListener("click", (e) => {
        if (e.target === sitterModal) {
            closeSitterModal();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && sitterModal?.classList.contains("is-open")) {
            closeSitterModal();
        }
    });

    document.addEventListener("click", (e) => {
        const editBtn = e.target.closest(".edit-sitter-btn");
        if (!editBtn) return;

        openSitterModal("edit", {
            id: editBtn.dataset.id,
            name: editBtn.dataset.name,
            phone: editBtn.dataset.phone,
            rate: editBtn.dataset.rate,
            exp: editBtn.dataset.exp,
            available: editBtn.dataset.available
        });
    });