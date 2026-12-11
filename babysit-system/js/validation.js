// js/validation.js - Client-side check on booking dates
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("booking-form");
    if (!form) return;

    form.addEventListener("submit", (e) => {
        const start = document.getElementById("start-time")?.value || "";
        const end   = document.getElementById("end-time")?.value || "";
        if (start && end && new Date(end) <= new Date(start)) {
            e.preventDefault();
            alert("End time must be after start time.");
        }
    });
});