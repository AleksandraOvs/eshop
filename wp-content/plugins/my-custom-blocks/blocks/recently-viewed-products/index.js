wp.blocks.registerBlockType('my-custom-blocks/recently-viewed-products', {
    attributes: {
        limit: { type: 'number', default: 3 }
    },

    edit: function () {
        return wp.element.createElement(
            'div',
            { className: 'recently-viewed-placeholder' },
            'Недавно просмотренные товары (WooCommerce)'
        );
    },

    save: function () {
        return null;
    }
});