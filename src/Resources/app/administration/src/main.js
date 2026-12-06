import './extensions/sw-product';

const { Module } = Shopware;

Module.register('alpha-ceema-after-sale-routes', {
    routeMiddleware(next, currentRoute) {
        if (currentRoute.name === 'sw.product.detail') {
            currentRoute.children.push({
                name: 'alpha-ceema.after-sale.product',
                path: '/sw/product/detail/:id/alpha-ceema-after-sale-product',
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