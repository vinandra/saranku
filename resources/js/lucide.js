import { createIcons, Navigation, Eye, EyeOff } from "lucide/dist/esm/lucide/src/lucide.js";

function renderLucide() {
    createIcons({
        icons: { Navigation, Eye, EyeOff },
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", renderLucide);
} else {
    renderLucide();
}

window.renderLucide = renderLucide;
