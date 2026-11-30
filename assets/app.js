"use strict";
document.documentElement.classList.add("js");

// Progressive enhancement: regular links and server forms work without JavaScript.
(() => {
    const dialog = document.getElementById("confirm-dialog");
    const approved = new WeakSet();
    let pending = null;

    document.querySelectorAll("form[data-confirm]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            if (approved.has(form)) {
                approved.delete(form);
                return;
            }
            if (!dialog || typeof dialog.showModal !== "function") {
                if (!window.confirm(form.dataset.confirm)) event.preventDefault();
                return;
            }
            event.preventDefault();
            pending = { form, submitter: event.submitter };
            dialog.querySelector("#confirm-message").textContent = form.dataset.confirm;
            const accept = dialog.querySelector("#confirm-accept");
            const destructive = Boolean(event.submitter?.classList.contains("danger"));
            accept.classList.toggle("destructive", destructive);
            accept.textContent = event.submitter?.textContent.trim() || "Confirm";
            dialog.returnValue = "cancel";
            dialog.showModal();
        });
    });
    dialog?.addEventListener("close", () => {
        const request = pending;
        pending = null;
        if (dialog.returnValue !== "confirm" || !request) return;
        approved.add(request.form);
        request.form.requestSubmit(request.submitter || undefined);
    });
})();

// Password visibility remains explicit and announced to assistive technology.
document.querySelectorAll(".show-password").forEach((button) => {
    button.addEventListener("click", () => {
        const input = document.getElementById(button.getAttribute("aria-controls"));
        if (!input) return;
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        button.textContent = show ? "Hide" : "Show";
        button.setAttribute("aria-label", `${show ? "Hide" : "Show"} password`);
        button.setAttribute("aria-pressed", String(show));
    });
});

// Mobile navigation: close on Escape/backdrop, contain focus, restore the opener.
(() => {
    const toggle = document.querySelector(".mobile-toggle");
    const sidebar = document.getElementById("navigation");
    const backdrop = document.querySelector(".nav-backdrop");
    const workspace = document.querySelector(".workspace");
    if (!toggle || !sidebar || !backdrop || !workspace) return;
    const mobile = window.matchMedia("(max-width: 980px)");
    const setOpen = (open, restoreFocus = true) => {
        document.body.classList.toggle("nav-open", open);
        toggle.setAttribute("aria-expanded", String(open));
        backdrop.hidden = !open;
        workspace.inert = open;
        if (open) sidebar.querySelector(".nav-close").focus();
        else if (restoreFocus) toggle.focus();
    };
    toggle.addEventListener("click", () => setOpen(true));
    sidebar.querySelector(".nav-close").addEventListener("click", () => setOpen(false));
    backdrop.addEventListener("click", () => setOpen(false));
    document.addEventListener("keydown", (event) => {
        if (!document.body.classList.contains("nav-open")) return;
        if (event.key === "Escape") setOpen(false);
        if (event.key !== "Tab") return;
        const items = [...sidebar.querySelectorAll("a[href], button:not([disabled])")].filter(
            (item) => item.getClientRects().length,
        );
        const first = items[0],
            last = items[items.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
    mobile.addEventListener("change", () => {
        if (!mobile.matches) setOpen(false, false);
    });
})();

// Keep unit totals correct on first render, restored pages and every selection change.
const selection = document.getElementById("subject-selection");
if (selection) {
    const error = document.getElementById("selection-error");
    const updateSelection = () => {
        let units = 0;
        selection.querySelectorAll(".subject-check").forEach((input) => {
            if (input.checked) units += Number(input.dataset.units) || 0;
            input.closest("tr").classList.toggle("is-selected", input.checked);
        });
        document.getElementById("unit-count").textContent = String(units);
        if (error && selection.querySelector(".subject-check:checked")) error.hidden = true;
    };
    updateSelection();
    selection.addEventListener("change", updateSelection);
    window.addEventListener("pageshow", updateSelection);
    selection.addEventListener("submit", (event) => {
        if (selection.querySelector(".subject-check:checked")) return;
        event.preventDefault();
        if (error) error.hidden = false;
        selection.querySelector(".subject-check")?.focus();
    });
}

// Filter only the records already shown; server access rules and limits are unchanged.
const directory = document.querySelector("[data-enrollment-directory]");
if (directory) {
    const controls = directory.querySelector("[data-enrollment-filters]");
    const rows = [...directory.querySelectorAll("tr[data-request-status]")];
    if (controls) {
        controls.hidden = false;
        const search = controls.querySelector("#request-search");
        const status = controls.querySelector("#request-status");
        const update = () => {
            const query = search.value.trim().toLocaleLowerCase();
            let visible = 0;
            rows.forEach((row) => {
                row.hidden =
                    (status.value !== "" && row.dataset.requestStatus !== status.value) ||
                    !row.textContent.toLocaleLowerCase().includes(query);
                if (!row.hidden) visible++;
            });
            directory.querySelector("#request-count").textContent =
                `${visible} of ${rows.length} shown`;
            directory.querySelector("#request-empty").hidden = visible !== 0;
        };
        search.addEventListener("input", update);
        status.addEventListener("change", update);
        update();
    }
}

// Allow keyboard users to scroll wide data tables; captions provide their names.
document.querySelectorAll(".table-scroll").forEach((container) => {
    container.tabIndex = 0;
    container.setAttribute("role", "region");
    container.setAttribute(
        "aria-label",
        container.querySelector("caption")?.textContent.trim() || "Scrollable records",
    );
});
document
    .querySelectorAll("[data-print]")
    .forEach((button) => button.addEventListener("click", () => window.print()));
