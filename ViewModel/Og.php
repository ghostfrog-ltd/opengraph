<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Registry;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Cms\Api\PageRepositoryInterface;
use GhostFrog\OpenGraph\Helper\Config;

class Og implements ArgumentInterface
{
    public function __construct(
        private RequestInterface $request,
        private UrlInterface $url,
        private Escaper $escaper,
        private Registry $registry,
        private ProductRepositoryInterface $productRepo,
        private CategoryRepositoryInterface $categoryRepo,
        private PageRepositoryInterface $pageRepo,
        private ImageHelper $imageHelper,
        private Config $config
    ) {}

    public function isEnabled(): bool { return $this->config->enabled(); }
    public function twitterCard(): string { return $this->config->twitterCard(); }

    public function context(): array
    {
        $fullAction = $this->request->getFullActionName() ?: '';
        $ctx = [
            'type'  => 'website',
            'title' => '',
            'desc'  => '',
            'image' => $this->config->defaultImage(),
            'url'   => $this->url->getCurrentUrl(),
            'sku'   => '',
        ];

        try {
            if ($fullAction === 'catalog_product_view' && $this->config->enablePdp()) {
                $id = (int) $this->request->getParam('id');
                $p = $id ? $this->productRepo->getById($id, false, null, true) : null;
                if ($p) {
                    $ctx['type']  = 'product';
                    $ctx['title'] = (string) $p->getName();
                    $ctx['desc']  = mb_substr((string)($p->getMetaDescription() ?: $p->getShortDescription()), 0, 297);
                    $ctx['image'] = $this->imageHelper->init($p, 'product_page_image_large')->getUrl();
                    $ctx['sku']   = (string) $p->getSku();
                }
            } elseif ($fullAction === 'catalog_category_view' && $this->config->enableCategory()) {
                // Use registry first (works with SEO URLs), fall back to ?id=
                $cat = $this->registry->registry('current_category');
                if (!$cat) {
                    $cid = (int) $this->request->getParam('id');
                    if ($cid) $cat = $this->categoryRepo->get($cid);
                }
                if ($cat) {
                    $ctx['title'] = (string) $cat->getName();
                    $ctx['desc']  = mb_substr((string)($cat->getMetaDescription() ?: ''), 0, 297);
                    // Optional: if you want a category image by default
                    // if ($cat->getImageUrl()) $ctx['image'] = $cat->getImageUrl();
                }
            } elseif (str_starts_with($fullAction, 'cms_page_view') && $this->config->enableCms()) {
                $pageId = (int) ($this->request->getParam('page_id') ?? 0);
                $page   = $pageId ? $this->pageRepo->getById($pageId) : ($this->registry->registry('cms_page') ?: null);
                if ($page) {
                    $ctx['title'] = (string) $page->getTitle();
                    $ctx['desc']  = mb_substr((string)($page->getMetaDescription() ?: ''), 0, 297);
                }
            }
        } catch (\Throwable $e) {
            // swallow errors; you can log via Hub if you want
        }

        // escape title/desc to be safe in attributes
        $ctx['title'] = $this->escaper->escapeHtml($ctx['title']);
        $ctx['desc']  = $this->escaper->escapeHtml($ctx['desc']);
        return $ctx;
    }
}
