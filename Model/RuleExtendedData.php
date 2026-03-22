<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtendedData as RuleExtendedResource;

class RuleExtendedData extends AbstractModel implements RuleExtendedDataInterface
{
    /**
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(RuleExtendedResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId(): ?int
    {
        return $this->getData(self::ENTITY_ID) ? (int)$this->getData(self::ENTITY_ID) : null;
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId): RuleExtendedDataInterface
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getRuleId(): ?int
    {
        return $this->getData(self::RULE_ID) ? (int)$this->getData(self::RULE_ID) : null;
    }

    /**
     * @inheritDoc
     */
    public function setRuleId($ruleId): RuleExtendedDataInterface
    {
        return $this->setData(self::RULE_ID, $ruleId);
    }

    /**
     * @inheritDoc
     */
    public function getOnMobile(): bool
    {
        return (bool)$this->getData(self::ON_MOBILE);
    }

    /**
     * @inheritDoc
     */
    public function setOnMobile(bool $value): RuleExtendedDataInterface
    {
        return $this->setData(self::ON_MOBILE, $value ? 1 : 0);
    }
}
