import './extensions/sw-product';

const { Module } = Shopware;

Module.register('after-sale-routes', {
    routeMiddleware(next, currentRoute) {
        if (currentRoute.name === 'sw.product.detail') {
            currentRoute.children.push({
                name: 'after-sale.product',
                path: '/sw/product/detail/:id/after-sale-product',
                component: 'after-sale-product',
                props: {
                    default: (route) => ({ productId: route.params.id })
                },
                meta: {
                    parentPath: 'sw.product.index'
                }
            })
        }
        next(currentRoute);
    }
});