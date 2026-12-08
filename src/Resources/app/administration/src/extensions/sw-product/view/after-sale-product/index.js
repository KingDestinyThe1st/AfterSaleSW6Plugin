import template from './after-sale-product.html.twig';
import discountData from './after-sale-discount-type.json';

const { Component } = Shopware;
const { mapPropertyErrors } = Component.getComponentHelper();

Component.register('after-sale-product', {
    inject: ['repositoryFactory'],

    template,

    watch: {
        'product.id': {
            handler(newProductId) {
                if (newProductId) {
                    this.initializeExtension();
                }
            },
            immediate: true,
        },
    },

    computed: {
        productStore() {
            return Shopware.Store.get('swProductDetail');
        },

        product() {
            const { product, parentProduct } = this.productStore;
            if (parentProduct?.id) {
                return parentProduct;
            }

            return product;
        },

        isLoading() {
            return this.productStore.isLoading;
        },

        ...mapPropertyErrors('afterSaleProduct', [
            'active',
            'autoAddProductToCart',
            'autoAddDiscountToCart',
            'promotedProductId',
            'percentageDiscount',
            'discountType',
            'discountExpiration'
        ]),

        discount() {
            return discountData.map((option) => ({
                id: option.id,
                name: this.$tc(option.name),
            }));
        },

        productSelectCriteria() {
            const criteria = new Shopware.Data.Criteria();
            criteria.addAssociation('options.group');
            return criteria;
        },

        afterSaleExtension() {
            return this.product?.extensions?.afterSaleProduct ?? null;
        },

        active: {
            get() {
                return this.afterSaleExtension?.active ?? false;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.active = Boolean(value);
                }
            },
        },

        promotedProductId: {
            get() {
                return this.afterSaleExtension?.promotedProductId ?? null;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.promotedProductId = value;
                }
            },
        },

        autoAddProductToCart: {
            get() {
                return this.afterSaleExtension?.autoAddProductToCart ?? false;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.autoAddProductToCart = Boolean(value);
                }
            },
        },

        autoAddDiscountToCart: {
            get() {
                return this.afterSaleExtension?.autoAddDiscountToCart ?? false;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.autoAddDiscountToCart = Boolean(value);
                }
            },
        },

        percentageDiscount: {
            get() {
                return this.afterSaleExtension?.percentageDiscount ?? 0;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    const num = Number(value);
                    this.afterSaleExtension.percentageDiscount = Number.isNaN(num) ? 0 : num;
                }
            },
        },

        discountType: {
            get() {
                return this.afterSaleExtension?.discountType ?? null;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.discountType = value;
                }
            },
        },

        discountExpiration: {
            get() {
                return this.afterSaleExtension?.discountExpiration ?? 0;
            },
            set(value) {
                this.ensureExtensionInitialized();
                if (this.afterSaleExtension) {
                    const num = Number(value);
                    this.afterSaleExtension.discountExpiration = Number.isNaN(num) ? 0 : num;
                }
            },
        },
    },

    methods: {
        ensureExtensionInitialized() {
            if (!this.afterSaleExtension) {
                this.initializeExtension();
            }
        },

        initializeExtension() {
            if (!this.product?.id) {
                return;
            }

            if (!this.product.extensions) {
                this.product.extensions = {};
            }

            if (this.product.extensions.afterSaleProduct) {
                return;
            }

            const repository = this.repositoryFactory.create('after_sale_product');
            const afterSaleProduct = repository.create(Shopware.Context.api);

            afterSaleProduct.productId = this.product.id;
            afterSaleProduct.active = false;
            afterSaleProduct.autoAddProductToCart = false;
            afterSaleProduct.autoAddDiscountToCart = false;

            this.product.extensions.afterSaleProduct = afterSaleProduct;
        },
    },
});
