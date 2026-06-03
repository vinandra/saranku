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
    Calendar,
    ChevronDown,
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
            Calendar,
            ChevronDown,
        },
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", renderLucide);
} else {
    renderLucide();
}

window.renderLucide = renderLucide;
