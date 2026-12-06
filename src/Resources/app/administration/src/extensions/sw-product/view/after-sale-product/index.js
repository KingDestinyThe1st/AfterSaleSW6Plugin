import template from './after-sale-product.html.twig';
import discountData from './after-sale-discount-type.json';

const { Component } = Shopware;
const { mapPropertyErrors } = Component.getComponentHelper();

Component.register('after-sale-product', {
    inject: ['repositoryFactory'],

    template,
    
    watch: {
        product: {
            handler(newProduct) {
                if (newProduct) {
                    this.initializeExtension();
                }
            },
            immediate: true
        }
    },

    computed: {
        product() {
            return Shopware.Store.get('swProductDetail').product;
        },

        parentProduct() {
            return Shopware.Store.get('swProductDetail').parentProduct;
        },

        isLoading() {
            return Shopware.Store.get('swProductDetail').isLoading;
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

        hasParentAfterSaleProduct() {
            return !!this.product?.parentId;
        },

        discount() {
            return discountData.map(option => {
                return {
                    id: option.id,
                    name: this.$tc(option.name)
                };
            });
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
                return this.afterSaleExtension?.active ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.active = value;
                }
            }
        },

        promotedProductId: {
            get() {
                return this.afterSaleExtension?.promotedProductId ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.promotedProductId = value;
                }
            }
        },
        
        autoAddProductToCart: {
            get() {
                return this.afterSaleExtension?.autoAddProductToCart ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.autoAddProductToCart = value;
                }
            }
        },

        autoAddDiscountToCart: {
            get() {
                return this.afterSaleExtension?.autoAddDiscountToCart ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.autoAddDiscountToCart = value;
                }
            }
        },

        percentageDiscount: {
            get() {
                return this.afterSaleExtension?.percentageDiscount ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    const validatedValue = (Number.isNaN(value) || value === 'NaN' || value === '') ? 0 : value;
                    this.afterSaleExtension.percentageDiscount = validatedValue;
                }
            }
        },

        discountType: {
            get() {
                return this.afterSaleExtension?.discountType ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    this.afterSaleExtension.discountType = value;
                }
            }
        },

        discountExpiration: {
            get() {
                return this.afterSaleExtension?.discountExpiration ?? null;
            },
            set(value) {
                if (this.afterSaleExtension) {
                    const validatedValue = (Number.isNaN(value) || value === 'NaN' || value === '') ? 0 : value;
                    this.afterSaleExtension.discountExpiration = validatedValue;
                }
            }
        }
    },

    methods: {
        initializeExtension() {
            if (!this.product) return;

            if (!this.product.extensions) {
                this.product.extensions = {};
            }

            if (this.product.extensions.afterSaleProduct) {
                return;
            }

            const repository = this.repositoryFactory.create('alpha_ceema_after_sale_product');
            const newEntity = repository.create(Shopware.Context.api);

            newEntity.productId = this.product.id;
            
            this.product.extensions.afterSaleProduct = newEntity;
        },

        getInheritedValue(field) {
            if (!this.product?.parentId) {
                return null;
            }
            return this.parentProduct?.extensions?.afterSaleProduct?.[field] ?? null;
        }
    }
});