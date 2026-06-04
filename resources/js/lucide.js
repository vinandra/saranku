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
    Menu,
    X,
    Building,
    GraduationCap,
    ChartNoAxesGantt,
    BookOpen,
    Banknote,
    SearchAlert,
    Sparkles,
    ShieldCheck,
    MessageSquare,
    LayoutDashboard,
    Clock,
    CheckCircle,
    LogIn,
    CircleHelp,
    LifeBuoy,
    Users,
    Mail,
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
            Menu,
            X,
            Building,
            GraduationCap,
            ChartNoAxesGantt,
            BookOpen,
            Banknote,
            SearchAlert,
            Sparkles,
            ShieldCheck,
            MessageSquare,
            LayoutDashboard,
            Clock,
            CheckCircle,
            LogIn,
            CircleHelp,
            LifeBuoy,
            Users,
            Mail,
        },
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", renderLucide);
} else {
    renderLucide();
}

window.renderLucide = renderLucide;
