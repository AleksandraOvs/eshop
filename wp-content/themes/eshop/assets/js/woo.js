document.addEventListener('change', function (e) {
    const select = e.target.closest('.woocommerce-ordering select');
    if (!select) return;

    e.preventDefault();

    const orderby = select.value;
    const container = document.querySelector('.woocommerce-products');

    if (!container) return;

    const formData = new FormData();
    formData.append('action', 'custom_sort_products');
    formData.append('orderby', orderby);

    // ✅ ВОТ ЭТО ВАЖНО (категория)
    formData.append('current_cat', document.body.dataset.category || '');

    container.classList.add('loading');

    fetch(wc_add_to_cart_params.ajax_url, {
        method: 'POST',
        body: formData
    })
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('AJAX error:', error);
        })
        .finally(() => {
            container.classList.remove('loading');
        });
});

