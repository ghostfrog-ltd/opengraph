<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\Layer\Resolver as LayerResolver;
use Magento\Framework\Registry;
use GhostFrog\OpenGraph\Helper\Data as Config;

class Meta extends Template
{
    public function __construct(
        Template\Context       $context,
        private Config         $config,
        private Registry       $registry,
        private ?LayerResolver $layerResolver = null,
        array                  $data = []
    )
    {
        parent::__construct($context, $data);
    }

    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    public function getDataForTags(): array
    {
        $title = $this->config->defaultTitle();
        $desc = $this->config->defaultDescription();
        $image = $this->config->defaultImageUrl();
        $url = $this->_urlBuilder->getCurrentUrl();
        $site = $this->config->siteName();

        //Category override
        if ($category = $this->registry->registry('current_category')) {
            $t = (string)$category->getData('og_title');
            $d = (string)$category->getData('og_description');
            $raw = $category->getData('og_image'); // can be string or array depending on UI

            if ($t) $title = $t;
            if ($d) $desc = $d;

            // Resolve OG image value
            $candidate = null;
            if (is_string($raw) && $raw !== '') {
                $candidate = $raw;
            } elseif (is_array($raw) && !empty($raw[0]['url'])) {
                // when UI expects preview structure
                $candidate = $raw[0]['url'];
            }

            if ($candidate) {
                if (preg_match('#^https?://#i', $candidate)) {
                    $image = $candidate; // already absolute
                } else {
                    $mediaBase = $this->_storeManager->getStore()
                        ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
                    $image = $mediaBase . 'catalog/category/' . ltrim($candidate, '/');
                }
            }
        }

        return [
            'og:title' => $title,
            'og:description' => $desc,
            'og:image' => $image,
            'og:url' => $url,
            'og:site_name' => $site,
            'og:type' => 'website',
            'twitter:card' => $this->config->twitterCard(),
            'twitter:title' => $title,
            'twitter:description' => $desc,
            'twitter:image' => $image
        ];
    }
}
