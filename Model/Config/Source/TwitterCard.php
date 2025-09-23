<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class TwitterCard implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'summary', 'label' => __('summary')],
            ['value' => 'summary_large_image', 'label' => __('summary_large_image')],
        ];
    }
}
