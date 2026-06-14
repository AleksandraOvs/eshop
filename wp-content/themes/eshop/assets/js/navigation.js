import { initMobileMenu } from './navigation/mobile-menu.js';
import { initDropdowns } from './navigation/dropdown.js';
import { initSubmenu } from './navigation/submenu.js';
import { initBurgerAnimation } from './navigation/burger-animation.js';

document.addEventListener("DOMContentLoaded", () => {
    initMobileMenu();
    initDropdowns();
    initSubmenu();
    initBurgerAnimation();
});
