<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Plugin;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResults;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\RuleInterface;
use Magento\SalesRule\Api\RuleRepositoryInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory;
use Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface;

class RuleRepositoryPlugin
{
    /**
     * @param \Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface $ruleExtendedRepository
     * @param \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory $ruleExtendedFactory
     */
    public function __construct(
        private readonly RuleExtendedRepositoryInterface $ruleExtendedRepository,
        private RuleExtendedDataInterfaceFactory $ruleExtendedFactory
    ) {
    }

    /**
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function afterGetById(
        RuleRepositoryInterface $subject,
        RuleInterface $entity,
        $ruleId,
    ): RuleInterface {

        $ruleExtended = $this->ruleExtendedRepository->getByRuleId((int)$ruleId);
        $extensionAttributes = $entity->getExtensionAttributes();
        $extensionAttributes->setOnMobile($ruleExtended && $ruleExtended->getOnMobile());
        $entity->setExtensionAttributes($extensionAttributes);

        return $entity;
    }

    /**
     * @throws NoSuchEntityException
     * @throws InputException
     * @throws LocalizedException
     */
    public function afterSave(
        RuleRepositoryInterface $subject,
        RuleInterface $result,
        RuleInterface $entity
    ): RuleInterface {

        $extensionAttributes = $entity->getExtensionAttributes();
        $resultAttributes = $result->getExtensionAttributes();
        if (!$extensionAttributes || $extensionAttributes->getOnMobile() === null) {
            if ($resultAttributes) {
                $existing = $this->ruleExtendedRepository
                    ->getByRuleId((int)$result->getRuleId());

                $resultAttributes->setOnMobile($existing && (bool)$existing->getOnMobile());
            }

            return $result;
        }

        $onMobile = (bool)$extensionAttributes->getOnMobile();
        $ruleExtended = $this->ruleExtendedRepository
            ->getByRuleId((int)$result->getRuleId());

        if ($ruleExtended === null) {
            $ruleExtended = $this->ruleExtendedFactory->create();
            $ruleExtended->setRuleId((int)$result->getRuleId());
        }

        $ruleExtended->setOnMobile($onMobile);
        $this->ruleExtendedRepository->save($ruleExtended);

        if ($resultAttributes) {
            $resultAttributes->setOnMobile($onMobile);
        }

        return $result;
    }

    /**
     * @param RuleRepositoryInterface $subject
     * @param SearchResults|SearchCriteriaInterface $searchResults
     * @return SearchResults|SearchCriteriaInterface
     * @throws LocalizedException
     */
    public function afterGetList(
        RuleRepositoryInterface $subject,
        SearchResults|SearchCriteriaInterface $searchResults,
    ) : SearchResults|SearchCriteriaInterface {
        $rules = [];
        foreach ($searchResults->getItems() as $entity) {
            $ruleExtended = $this->ruleExtendedRepository
                ->getByRuleId((int)$entity->getRuleId());

            $extensionAttributes = $entity->getExtensionAttributes();
            $extensionAttributes->setOnMobile(
                $ruleExtended && (bool)$ruleExtended->getOnMobile()
            );
            $entity->setExtensionAttributes($extensionAttributes);

            $rules[] = $entity;
        }
        $searchResults->setItems($rules);
        return $searchResults;
    }
}
