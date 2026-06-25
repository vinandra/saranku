const MIN_DISPLAY_MS = 650;
const FADE_MS = 500;

const tasks = new Set();
const startedAt = Date.now();
let dismissed = false;

function hold(id) {
    tasks.add(id);

    return () => {
        tasks.delete(id);
    };
}

function track(promise) {
    const id = Symbol("page-loader-task");
    tasks.add(id);

    return Promise.resolve(promise).finally(() => {
        tasks.delete(id);
    });
}

function waitForWindowLoad() {
    if (document.readyState === "complete") {
        return Promise.resolve();
    }

    return new Promise((resolve) => {
        window.addEventListener("load", resolve, { once: true });
    });
}

function waitForFonts() {
    return document.fonts?.ready ?? Promise.resolve();
}

async function waitForIdleTasks() {
    while (tasks.size > 0) {
        await new Promise((resolve) => requestAnimationFrame(resolve));
    }
}

async function waitForMinimumDisplay() {
    const remaining = MIN_DISPLAY_MS - (Date.now() - startedAt);

    if (remaining > 0) {
        await new Promise((resolve) => setTimeout(resolve, remaining));
    }
}

async function dismissPreloader() {
    if (dismissed) {
        return;
    }

    const preloader = document.getElementById("page-preloader");

    if (!preloader) {
        return;
    }

    dismissed = true;
    preloader.classList.add("preloader--hidden");
    document.body.classList.remove("page-loading");

    await new Promise((resolve) => {
        const finish = () => resolve();

        preloader.addEventListener("transitionend", finish, { once: true });
        setTimeout(finish, FADE_MS + 100);
    });

    preloader.remove();
}

export async function startPageLoader() {
    const preloader = document.getElementById("page-preloader");

    if (!preloader) {
        return;
    }

    document.body.classList.add("page-loading");

    await Promise.all([waitForWindowLoad(), waitForFonts()]);
    await new Promise((resolve) => requestAnimationFrame(resolve));
    await waitForIdleTasks();
    window.renderLucide?.();
    await waitForMinimumDisplay();
    await dismissPreloader();
}

export const pageLoader = {
    hold,
    track,
};

window.pageLoader = pageLoader;
