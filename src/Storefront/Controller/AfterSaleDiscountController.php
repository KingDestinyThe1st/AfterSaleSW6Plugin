<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Storefront\Controller;

use AfterSaleSW6Plugin\Storefront\Page\Account\AfterSaleDiscount\AfterSaleDiscountPageLoader;
use Shopware\Core\Framework\Log\Package;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Controller\StorefrontController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(defaults: ['_routeScope' => ['storefront']])]
#[Package('storefront')]
class AfterSaleDiscountController extends StorefrontController
{
    public function __construct(
        private readonly AfterSaleDiscountPageLoader $afterSaleDiscountPageLoader
    ){
    }

    #[Route(path: '/account/after-sale-discounts', name: 'frontend.account.after-sale-discount.page', defaults: ['_loginRequired' => true, '_noStore' => true], methods: ['GET'])]
    public function index(Request $request, SalesChannelContext $context): Response
    {
        $page = $this->afterSaleDiscountPageLoader->load($request, $context);

        $template = '@AfterSaleSW6Plugin/storefront/page/account/after-sale-discounts.html.twig';
        
        if ($request->isXmlHttpRequest()) {
            $template = '@AfterSaleSW6Plugin/storefront/page/account/_discounts-list.html.twig';
        }

        return $this->renderStorefront($template, [
            'page' => $page,
            'discounts' => $page->getDiscounts()?->getEntities(),
            'listing' => $page->getDiscounts()
        ]);
    }
}
