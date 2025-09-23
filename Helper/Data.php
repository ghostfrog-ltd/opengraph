<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    private const PATH = 'gf_opengraph/general/';

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::PATH . 'enabled', ScopeInterface::SCOPE_STORE);
    }
    public function siteName(): string
    {
        return (string)$this->scopeConfig->getValue(self::PATH . 'site_name', ScopeInterface::SCOPE_STORE);
    }
    public function defaultTitle(): string
    {
        return (string)$this->scopeConfig->getValue(self::PATH . 'default_title', ScopeInterface::SCOPE_STORE);
    }
    public function defaultDescription(): string
    {
        return (string)$this->scopeConfig->getValue(self::PATH . 'default_description', ScopeInterface::SCOPE_STORE);
    }
    public function defaultImageUrl(): ?string
    {
        $file = (string)$this->scopeConfig->getValue(self::PATH . 'default_image', ScopeInterface::SCOPE_STORE);
        if (!$file) return null;
        return rtrim((string)$this->getMediaBaseUrl(), '/') . '/ghostfrog/opengraph/' . ltrim($file, '/');
    }
    private function getMediaBaseUrl(): string
    {
        return (string)$this->_urlBuilder->getBaseUrl(['_type' => \Magento\Framework\UrlInterface::URL_TYPE_MEDIA]);
    }
    public function twitterCard(): string
    {
        return (string)$this->scopeConfig->getValue(self::PATH . 'twitter_card', ScopeInterface::SCOPE_STORE) ?: 'summary_large_image';
    }
}
