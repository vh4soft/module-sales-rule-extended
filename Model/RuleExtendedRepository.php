<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Model;

use Exception;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterfaceFactory;
use Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtended\CollectionFactory as RuleExtendedCollectionFactory;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtendedData as RuleExtendedResource;

class RuleExtendedRepository implements RuleExtendedRepositoryInterface
{
    /**
     * @param \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory $ruleExtendedFactory
     * @param \Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtended\CollectionFactory $collectionFactory
     * @param \Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterfaceFactory $searchResultFactory
     * @param \Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtendedData $resource
     */
    public function __construct(
        private RuleExtendedDataInterfaceFactory $ruleExtendedFactory,
        private RuleExtendedCollectionFactory $collectionFactory,
        private RuleExtendedSearchResultInterfaceFactory $searchResultFactory,
        private readonly RuleExtendedResource $resource
    ) {
    }

    /**
     * @inheritdoc
     */
    public function save(RuleExtendedDataInterface $ruleExtendedData): RuleExtendedDataInterface
    {
        if (!$ruleExtendedData->getRuleId()) {
            throw new NoSuchEntityException(__('Rule ID must be provided to save rule extended data.'));
        }

        $existing = $this->getByRuleId($ruleExtendedData->getRuleId());
        $model = $this->ruleExtendedFactory->create();
        if ($existing !== null) {
            $model->setEntityId((int)$existing->getEntityId());
        }

        $model->setRuleId((int)$ruleExtendedData->getRuleId());
        $model->setOnMobile((bool)$ruleExtendedData->getOnMobile());

        try {
            $this->resource->save($model);
        } catch (Exception $e) {
            throw new LocalizedException(
                __('Could not save rule extended data: %1', $e->getMessage()),
                $e
            );
        }

        return $model;
    }

    /**
     * @inheritdoc
     */
    public function getByRuleId(int $ruleId): ?RuleExtendedDataInterface
    {
        $model = $this->ruleExtendedFactory->create();
        $this->resource->load($model, $ruleId, 'rule_id');

        if (!$model->getId()) {
            return null;
        }

        return $model;
    }

    /**
     * @inheritdoc
     */
    public function deleteByRuleId(int $ruleId): bool
    {
        $model = $this->getByRuleId($ruleId);
        if ($model === null) {
            throw new NoSuchEntityException();
        }
        $this->resource->delete($model);
        return true;
    }

    /**
     * @inheritdoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): RuleExtendedSearchResultInterface
    {
        $collection = $this->collectionFactory->create();

        foreach ($searchCriteria->getFilterGroups() as $filterGroup) {
            foreach ($filterGroup->getFilters() as $filter) {
                $field = $filter->getField();
                $value = $filter->getValue();
                $condition = $filter->getConditionType() ?: 'eq';

                if ($field === RuleExtendedDataInterface::ON_MOBILE) {
                    $collection->addFieldToFilter('on_mobile', [$condition => $value]);
                }
            }
        }

        $collection->setCurPage($searchCriteria->getCurrentPage() ?: 1);
        $collection->setPageSize($searchCriteria->getPageSize() ?: 20);

        $items = [];
        foreach ($collection->getItems() as $ruleExtendedModel) {
            /** @var RuleExtendedDataInterface $dataModel */
            $dataModel = $this->ruleExtendedFactory->create();
            $dataModel->setEntityId((int)$ruleExtendedModel->getEntityId());
            $dataModel->setRuleId((int)$ruleExtendedModel->getRuleId());
            $dataModel->setOnMobile((bool)$ruleExtendedModel->getOnMobile());
            $items[] = $dataModel;
        }

        /** @var RuleExtendedSearchResultInterface $searchResults */
        $searchResults = $this->searchResultFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }
}
