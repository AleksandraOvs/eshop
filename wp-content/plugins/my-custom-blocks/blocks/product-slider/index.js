const { registerBlockType } = wp.blocks;
const { useBlockProps, InspectorControls } = wp.blockEditor;
const { PanelBody, TextControl, SelectControl, ToggleControl, Spinner } = wp.components;
const { useState, useEffect, Fragment, createElement } = wp.element;
const apiFetch = wp.apiFetch;

registerBlockType('my-custom-blocks/product-slider', {

    title: 'My Product Slider',
    icon: 'products',
    category: 'widgets',

    supports: {
        html: false
    },

    attributes: {
        productIds: { type: 'string' },
        categories: { type: 'string' },
        tags: { type: 'string' },
        order: { type: 'string', default: 'date' },

        // ✅ новый атрибут
        oneRow: { type: 'boolean', default: false }
    },

    edit: function (props) {

        const { attributes, setAttributes } = props;
        const blockProps = useBlockProps();

        const [products, setProducts] = useState([]);
        const [loading, setLoading] = useState(false);

        useEffect(function () {

            const fetchCategoryIds = async (slugs) => {
                const ids = [];

                for (let slug of slugs) {
                    try {
                        const res = await apiFetch({
                            path: '/wc/v3/products/categories?slug=' + slug
                        });

                        if (res?.length) {
                            ids.push(res[0].id);
                        }
                    } catch (e) { }
                }

                return ids;
            };

            const fetchTagIds = async (slugs) => {
                const ids = [];

                for (let slug of slugs) {
                    try {
                        const res = await apiFetch({
                            path: '/wc/v3/products/tags?slug=' + slug
                        });

                        if (res?.length) {
                            ids.push(res[0].id);
                        }
                    } catch (e) { }
                }

                return ids;
            };

            const run = async () => {

                setLoading(true);

                let params = {
                    per_page: 8,
                    status: 'publish'
                };

                // IDs
                if (attributes.productIds) {
                    params.include = attributes.productIds
                        .split(',')
                        .map(id => parseInt(id.trim(), 10))
                        .filter(Boolean);
                }

                // categories
                if (attributes.categories) {
                    const catSlugs = attributes.categories.split(',')
                        .map(s => s.trim())
                        .filter(Boolean);

                    const catIds = await fetchCategoryIds(catSlugs);

                    if (catIds.length) {
                        params.category = catIds;
                    }
                }

                // tags
                if (attributes.tags) {
                    const tagSlugs = attributes.tags.split(',')
                        .map(s => s.trim())
                        .filter(Boolean);

                    const tagIds = await fetchTagIds(tagSlugs);

                    if (tagIds.length) {
                        params.tag = tagIds;
                    }
                }

                // sorting
                switch (attributes.order) {
                    case 'date-desc':
                        params.orderby = 'date';
                        params.order = 'desc';
                        break;
                    case 'title':
                        params.orderby = 'title';
                        params.order = 'asc';
                        break;
                    case 'price':
                        params.orderby = 'meta_value_num';
                        params.meta_key = '_price';
                        params.order = 'asc';
                        break;
                    case 'price-desc':
                        params.orderby = 'meta_value_num';
                        params.meta_key = '_price';
                        params.order = 'desc';
                        break;
                    default:
                        params.orderby = 'date';
                        params.order = 'asc';
                }

                try {

                    const query = new URLSearchParams();

                    Object.keys(params).forEach(key => {
                        if (Array.isArray(params[key])) {
                            params[key].forEach(val => {
                                query.append(key, val);
                            });
                        } else {
                            query.append(key, params[key]);
                        }
                    });

                    const res = await apiFetch({
                        path: '/wc/v3/products?' + query.toString()
                    });

                    setProducts(res || []);

                } catch (e) {
                    setProducts([]);
                }

                setLoading(false);
            };

            run();

        }, [
            attributes.productIds,
            attributes.categories,
            attributes.tags,
            attributes.order
        ]);

        // UI

        let content;

        if (loading) {
            content = createElement(Spinner);
        } else if (!products.length) {
            content = createElement('p', null, 'Нет товаров');
        } else {
            content = createElement(
                'div',
                {
                    className: 'products-grid ' + (attributes.oneRow ? 'one-row' : 'two-rows')
                },
                products.map(product => {

                    const image = product.images?.length
                        ? createElement('img', {
                            src: product.images[0].src,
                            alt: product.name
                        })
                        : null;

                    return createElement(
                        'div',
                        { key: product.id, className: 'product-card' },

                        createElement('div', { className: 'product-image' }, image),

                        createElement(
                            'div',
                            { className: 'product-content' },

                            createElement('h3', null, product.name),

                            createElement('div', {
                                className: 'price',
                                dangerouslySetInnerHTML: { __html: product.price_html }
                            })
                        )
                    );
                })
            );
        }

        return createElement(
            Fragment,
            null,

            createElement(
                InspectorControls,
                null,
                createElement(
                    PanelBody,
                    { title: 'Настройки', initialOpen: true },

                    createElement(TextControl, {
                        label: 'ID товаров',
                        value: attributes.productIds || '',
                        onChange: val => setAttributes({ productIds: val })
                    }),

                    createElement(TextControl, {
                        label: 'Категории (slug)',
                        value: attributes.categories || '',
                        onChange: val => setAttributes({ categories: val })
                    }),

                    createElement(TextControl, {
                        label: 'Метки (slug)',
                        value: attributes.tags || '',
                        onChange: val => setAttributes({ tags: val })
                    }),

                    createElement(SelectControl, {
                        label: 'Сортировка',
                        value: attributes.order || 'date',
                        options: [
                            { label: 'Новые', value: 'date' },
                            { label: 'Старые', value: 'date-desc' },
                            { label: 'По алфавиту', value: 'title' },
                            { label: 'Цена ↑', value: 'price' },
                            { label: 'Цена ↓', value: 'price-desc' }
                        ],
                        onChange: val => setAttributes({ order: val })
                    }),

                    // ✅ НОВЫЙ ПЕРЕКЛЮЧАТЕЛЬ
                    createElement(ToggleControl, {
                        label: 'Показывать в один ряд',
                        checked: attributes.oneRow || false,
                        onChange: val => setAttributes({ oneRow: val })
                    })
                )
            ),

            createElement('div', blockProps, content)
        );
    },

    save: function () {
        return null;
    }
});