export function initBurgerAnimation() {
    const btn = document.querySelector('.cat-menu-toggle');

    const topOpen = document.getElementById('globalnav-anim-menutrigger-bread-top-open');
    const topClose = document.getElementById('globalnav-anim-menutrigger-bread-top-close');

    const bottomOpen = document.getElementById('globalnav-anim-menutrigger-bread-bottom-open');
    const bottomClose = document.getElementById('globalnav-anim-menutrigger-bread-bottom-close');

    if (!btn) return;

    let isOpen = false;

    btn.addEventListener('click', () => {
        if (!isOpen) {
            topOpen?.beginElement();
            bottomOpen?.beginElement();
        } else {
            topClose?.beginElement();
            bottomClose?.beginElement();
        }

        isOpen = !isOpen;
    });
}