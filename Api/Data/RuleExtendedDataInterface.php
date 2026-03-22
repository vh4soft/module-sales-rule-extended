<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Api\Data;

/**
 * Interface RuleExtendedDataInterface
 *
 * @api
 * @since 1.0.0
 */
interface RuleExtendedDataInterface
{
    public const string ENTITY_ID = 'entity_id';
    public const string RULE_ID = 'rule_id';
    public const string ON_MOBILE = 'on_mobile';

    /**
     * @return int|null
     */
    public function getEntityId(): ?int;

    /**
     * @param int $entityId
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface
     */
    public function setEntityId(int $entityId): RuleExtendedDataInterface;

    /**
     * @return int|null
     */
    public function getRuleId(): ?int;

    /**
     * @param int|null $ruleId
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface
     */
    public function setRuleId(?int $ruleId): RuleExtendedDataInterface;

    /**
     * @return bool
     */
    public function getOnMobile(): bool;

    /**
     * @param bool $value
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface
     */
    public function setOnMobile(bool $value): RuleExtendedDataInterface;
}
