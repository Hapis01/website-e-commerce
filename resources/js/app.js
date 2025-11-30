import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    document.body.addEventListener("click", (e) => {
        const btn = e.target.closest("button, a.button");
        if (!btn) return;
        if (btn.dataset.loading === "true") {
            const original = btn.innerHTML;
            btn.dataset.original = original;
            btn.innerHTML =
                '<span class="inline-block animate-spin border-2 border-white border-r-transparent rounded-full w-4 h-4 mr-2"></span>Loading...';
            btn.classList.add("opacity-70", "cursor-not-allowed");
            btn.setAttribute("disabled", "disabled");
        }
    });
});
