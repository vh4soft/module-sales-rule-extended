<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;

interface RuleExtendedSearchResultInterface extends SearchResultsInterface
{
    /**
     * Get rules extended.
     *
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface[]
     */
    public function getItems();

    /**
     * Set rules extended.
     *
     * @param \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface[]|null $items
     * @return $this
     */
    public function setItems(?array $items = null);

}
