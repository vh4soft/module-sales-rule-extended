<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class RuleExtendedData extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('salesrule_extension_attributes', 'entity_id');
    }
}
