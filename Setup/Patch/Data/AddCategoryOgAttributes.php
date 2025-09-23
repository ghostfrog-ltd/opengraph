<?php
declare(strict_types=1);

namespace GhostFrog\OpenGraph\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddCategoryOgAttributes implements DataPatchInterface
{
    public function __construct(
        private ModuleDataSetupInterface $moduleDataSetup,
        private CategorySetupFactory $categorySetupFactory,
        private EavConfig $eavConfig
    ) {}

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $categorySetup = $this->categorySetupFactory->create(['setup' => $this->moduleDataSetup]);
        $entityTypeId  = $categorySetup->getEntityTypeId(Category::ENTITY);
        $attrSetId     = $categorySetup->getDefaultAttributeSetId($entityTypeId);

        // Ensure group exists (idempotent)
        $groupName = 'Open Graph';
        $groupId   = $categorySetup->getAttributeGroupId($entityTypeId, $attrSetId, $groupName);
        if (!$groupId) {
            $categorySetup->addAttributeGroup($entityTypeId, $attrSetId, $groupName, 90);
            $groupId = $categorySetup->getAttributeGroupId($entityTypeId, $attrSetId, $groupName);
        }

        // Helper to add+assign
        $add = function (string $code, array $data, int $sort) use ($categorySetup, $entityTypeId, $attrSetId, $groupId) {
            if (!$categorySetup->getAttributeId($entityTypeId, $code)) {
                $categorySetup->addAttribute(Category::ENTITY, $code, $data + [
                        'global'       => 1,
                        'visible'      => true,
                        'required'     => false,
                        'user_defined' => 1,
                        'sort_order'   => $sort,
                        'group'        => $groupId, // safe to pass id
                    ]);
            }
            // Make sure it’s assigned to the group
            $categorySetup->addAttributeToGroup($entityTypeId, $attrSetId, $groupId, $code, $sort);
        };

        $add('og_title', [
            'type'  => 'varchar',
            'label' => 'OG Title',
            'input' => 'text',
        ], 10);

        $add('og_description', [
            'type'  => 'text',
            'label' => 'OG Description',
            'input' => 'textarea',
        ], 20);

        $add('og_image', [
            'type'    => 'varchar',
            'label'   => 'OG Image',
            'input'   => 'image',
            'backend' => \Magento\Catalog\Model\Category\Attribute\Backend\Image::class,
            // optional: 'note' => 'Recommended 1200×630',
        ], 30);

        // Clear EAV config cache so UI form picks them up immediately
        $this->eavConfig->clear();

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies(): array { return []; }
    public function getAliases(): array { return []; }
}
