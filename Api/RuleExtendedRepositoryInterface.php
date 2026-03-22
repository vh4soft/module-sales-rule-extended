<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Api;

use Exception;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterface;

/**
 * Interface RuleExtendedRepositoryInterface
 *
 * @api
 * @since 1.0.0
 */
interface RuleExtendedRepositoryInterface
{
    /**
     * Save sales rule extended attributes.
     *
     * @param \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface $ruleExtendedData
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface
     * @throws InputException If there is a problem with the input
     * @throws NoSuchEntityException If a rule extended ID is sent but the rule does not exist
     * @throws LocalizedException
     */
    public function save(RuleExtendedDataInterface $ruleExtendedData): RuleExtendedDataInterface;

    /**
     * Get rule extended by rule ID.
     *
     * @param int $ruleId
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface|null
     * @throws LocalizedException
     */
    public function getByRuleId(int $ruleId): ?RuleExtendedDataInterface;

    /**
     * Retrieve sales rules extended that match the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterface
     * @throws LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria): RuleExtendedSearchResultInterface;

    /**
     * Delete rule extended by rule Id.
     *
     * @param int $ruleId
     * @return bool true on success
     * @throws NoSuchEntityException
     * @throws LocalizedException
     * @throws Exception
     */
    public function deleteByRuleId(int $ruleId): bool;
}
