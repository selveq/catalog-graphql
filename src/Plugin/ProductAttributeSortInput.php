<?php

/**
 * @category    ScandiPWA
 * @package     ScandiPWA_CatalogGraphQl
 * @copyright   Copyright © Selveq. All rights reserved.
 * @license     OSL-3.0 (Open Software License ("OSL") v. 3.0)
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace ScandiPWA\CatalogGraphQl\Plugin;

use Magento\CatalogGraphQl\Plugin\ProductAttributeSortInput as CoreProductAttributeSortInput;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\GraphQl\Model\Query\ContextInterface;

class ProductAttributeSortInput extends CoreProductAttributeSortInput
{
    /**
     * {@inheritdoc}
     */
    public function beforeResolve(
        ResolverInterface $subject,
        Field $field,
        ContextInterface $context,
        ResolveInfo $info,
        ?array $value = null,
        ?array $args = null
    ): array {
        $arguments = parent::beforeResolve($subject, $field, $context, $info, $value, $args);

        if (isset($args['sort'])) {
            // core empties a sort whose variable is not named exactly sort, and the storefront names it sort_1
            $arguments[4]['sort'] += array_filter($args['sort']);

            if (!empty($args['search'])) {
                // the storefront sends position with every plain search, where relevance has to decide
                unset($arguments[4]['sort']['position']);
            }
        }

        return $arguments;
    }
}
