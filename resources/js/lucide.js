import {
    createIcons,
    Navigation,
    Eye,
    EyeOff,
    PencilLine,
    ListChecks,
    ArrowRight,
    ArrowLeft,
    ImagePlus,
    PanelRightClose,
    PanelRightOpen,
} from "lucide/dist/esm/lucide/src/lucide.js";

function renderLucide() {
    createIcons({
        icons: {
            Navigation,
            Eye,
            EyeOff,
            PencilLine,
            ListChecks,
            ArrowRight,
            ArrowLeft,
            ImagePlus,
            PanelRightClose,
            PanelRightOpen,
        },
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", renderLucide);
} else {
    renderLucide();
}

window.renderLucide = renderLucide;
