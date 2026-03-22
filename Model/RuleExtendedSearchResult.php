<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Model;

use Magento\Framework\Api\SearchResults;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterface;

class RuleExtendedSearchResult extends SearchResults implements RuleExtendedSearchResultInterface
{   /**
     * @inheritdoc
     */
    public function setItems(?array $items = null)
    {
        return parent::setItems($items);
    }


}
