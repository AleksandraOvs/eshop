export function initDropdowns() {
    const body = document.body;
    const menuItems = document.querySelectorAll(".menu-item-has-children");

    const isDesktop = () => window.innerWidth >= 992;

    function closeAllDropdowns() {
        document
            .querySelectorAll(".dropdown-menu.show, .menu-categories__wrapper.show")
            .forEach(el => el.classList.remove("show"));
    }

    menuItems.forEach(item => {
        const link = item.querySelector(":scope > a");

        const dropdown =
            item.querySelector(":scope > .dropdown-menu") ||
            item.querySelector(":scope > .menu-categories__wrapper");

        if (!link || !dropdown) return;

        // mobile
        link.addEventListener("click", e => {
            if (isDesktop()) return;

            const isOpen = dropdown.classList.contains("show");

            if (!isOpen) {
                e.preventDefault();
                closeAllDropdowns();
                dropdown.classList.add("show");
                body.classList.add("fixed");
            }
        });

        // desktop
        item.addEventListener("mouseenter", () => {
            if (!isDesktop()) return;

            closeAllDropdowns();
            dropdown.classList.add("show");
        });

        item.addEventListener("mouseleave", () => {
            if (!isDesktop()) return;

            dropdown.classList.remove("show");
        });
    });

    // click outside
    document.addEventListener("click", e => {
        if (isDesktop()) return;

        menuItems.forEach(item => {
            if (!item.contains(e.target)) {
                const dropdown =
                    item.querySelector(":scope > .dropdown-menu") ||
                    item.querySelector(":scope > .menu-categories__wrapper");

                dropdown?.classList.remove("show");
            }
        });

        if (!document.querySelector(".show")) {
            body.classList.remove("fixed");
        }
    });
}