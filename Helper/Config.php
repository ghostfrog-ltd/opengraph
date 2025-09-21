<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Config extends AbstractHelper
{
    // new structure: section "ghostfrog_opengraph" / group "gf_hub"
    private const P = 'ghostfrog_opengraph/gf_hub/';

    public function enabled(): bool
    { return $this->flag('enabled'); }

    public function twitterCard(): string
    { return (string) $this->value('twitter_card') ?: 'summary_large_image'; }

    public function defaultImage(): string
    { return (string) $this->value('default_image'); }

    public function enablePdp(): bool
    { return $this->flag('enable_pdp'); }

    public function enableCategory(): bool
    { return $this->flag('enable_category'); }

    public function enableCms(): bool
    { return $this->flag('enable_cms'); }

    private function flag(string $field, $scope = ScopeInterface::SCOPE_STORE): bool
    { return $this->scopeConfig->isSetFlag(self::P . $field, $scope); }

    private function value(string $field, $scope = ScopeInterface::SCOPE_STORE): ?string
    { return $this->scopeConfig->getValue(self::P . $field, $scope) ?: null; }
}
