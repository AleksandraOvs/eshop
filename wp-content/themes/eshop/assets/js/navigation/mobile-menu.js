export function initMobileMenu() {
    const body = document.body;
    const menu = document.querySelector(".mobile-menu");
    const burger = document.querySelector(".cat-menu-toggle");

    document.addEventListener("click", function (e) {
        if (burger && e.target.closest(".cat-menu-toggle")) {
            e.stopPropagation();

            burger.classList.toggle("active");
            if (menu) menu.classList.toggle("active");
            body.classList.toggle("_fixed");
            return;
        }

        if (menu && e.target.closest(".mobile-menu .main-navigation a")) {
            burger?.classList.remove("active");
            menu.classList.remove("active");
            body.classList.remove("_fixed");
            return;
        }

        if (menu && !e.target.closest(".mobile-menu")) {
            burger?.classList.remove("active");
            menu.classList.remove("active");
            body.classList.remove("_fixed");
        }
    });
}