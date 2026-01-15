/**
 * Mega menu interaction: tab switching + open/close behavior.
 */
document.addEventListener("DOMContentLoaded", () => {
    const dropdown = document.querySelector(".bebek-dropdown");
    const mega = dropdown?.querySelector(".bebek-mega");
    const tabs = dropdown?.querySelectorAll(".bebek-tab");
    const panels = dropdown?.querySelectorAll(".bebek-panel");

    if (!dropdown || !mega || !tabs || !panels) return;

    const activate = (key) => {
        tabs.forEach((tab) =>
            tab.classList.toggle("is-active", tab.dataset.panel === key),
        );
        panels.forEach((panel) =>
            panel.classList.toggle(
                "is-active",
                panel.dataset.panel === key,
            ),
        );
    };

    tabs.forEach((tab) => {
        tab.addEventListener("mouseenter", () => activate(tab.dataset.panel));
        tab.addEventListener("click", () => activate(tab.dataset.panel));
    });

    let closeTimer;

    dropdown.addEventListener("mouseenter", () => {
        clearTimeout(closeTimer);
        dropdown.classList.add("open");
    });

    dropdown.addEventListener("mouseleave", () => {
        closeTimer = setTimeout(() => dropdown.classList.remove("open"), 120);
    });

    mega.addEventListener("mouseenter", () => {
        clearTimeout(closeTimer);
        dropdown.classList.add("open");
    });

    mega.addEventListener("mouseleave", () => {
        closeTimer = setTimeout(() => dropdown.classList.remove("open"), 120);
    });

    activate("kiz");
});
