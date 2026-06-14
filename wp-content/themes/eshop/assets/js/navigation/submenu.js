export function initSubmenu() {
    const subMenuItems = document.querySelectorAll(
        ".menu-categories__wrapper .menu-item.level-1"
    );

    const isDesktop = () => window.innerWidth >= 992;
    const isMobile480 = () => window.innerWidth < 480;

    // ======================
    // HELPERS
    // ======================

    function resetSubMenus() {
        document.querySelectorAll(".sub-menu-block")
            .forEach(el => el.style.display = "none");

        document.querySelectorAll(".menu-item.level-1")
            .forEach(el => el.classList.remove("active"));
    }

    function openSubMenu(item) {
        const subMenu = item.querySelector(":scope > .sub-menu-block");
        if (!subMenu) return;

        resetSubMenus();

        subMenu.style.display = "block";
        item.classList.add("active");
    }

    // ======================
    // DEFAULT (desktop)
    // ======================

    function setDefaultActiveSubMenu() {
        if (!isDesktop()) return;

        const firstItem = document.querySelector(
            ".menu-categories__wrapper .menu-item.level-1"
        );

        if (firstItem) openSubMenu(firstItem);
    }

    setDefaultActiveSubMenu();

    // ======================
    // EVENTS
    // ======================

    subMenuItems.forEach(item => {
        const link = item.querySelector(":scope > a");
        const subMenu = item.querySelector(":scope > .sub-menu-block");

        if (!link || !subMenu) return;

        // ---- DESKTOP (hover)
        item.addEventListener("mouseenter", () => {
            if (!isDesktop()) return;
            openSubMenu(item);
        });

        // ---- MOBILE (click)
        link.addEventListener("click", e => {
            if (isDesktop()) return;

            const isOpen = subMenu.style.display === "block";

            e.preventDefault();

            if (!isOpen) {
                openSubMenu(item);
            } else {
                resetSubMenus();
            }
        });
    });

    // ======================
    // BACK BUTTON (mobile < 480)
    // ======================

    document.addEventListener("click", function (e) {
        const backBtn = e.target.closest(".back");
        if (!backBtn) return;

        if (!isMobile480()) return;

        e.preventDefault();
        e.stopPropagation();

        // 👉 1. Если back внутри sub-menu-block → закрываем только его
        const subMenu = backBtn.closest(".sub-menu-block");

        if (subMenu) {
            subMenu.style.display = "none";

            const parentItem = subMenu.closest(".menu-item.level-1");
            if (parentItem) {
                parentItem.classList.remove("active");
            }

            return false;
        }

        // 👉 2. Если back на уровне wrapper → закрываем весь dropdown
        const wrapper = backBtn.closest(".menu-categories__wrapper");

        if (wrapper) {
            wrapper.classList.remove("show");
            return false;
        }
    });

    // ======================
    // CLICK OUTSIDE (mobile)
    // ======================

    document.addEventListener("click", e => {
        if (isDesktop()) return;

        // ❗ игнорируем клик по back
        if (e.target.closest(".back")) return;

        if (!e.target.closest(".menu-categories__wrapper")) {
            resetSubMenus();
        }
    });
}