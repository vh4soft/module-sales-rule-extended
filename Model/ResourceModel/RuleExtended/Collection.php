<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtended;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtendedData as RuleExtendedDataResource;
use Vh4soft\SalesRuleExtended\Model\RuleExtendedData;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(
            RuleExtendedData::class,
            RuleExtendedDataResource::class
        );
    }
}
