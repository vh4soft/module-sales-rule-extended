<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Test\Unit\Model;

use PHPUnit\Framework\TestCase;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Api\SearchCriteria\FilterGroup;
use Vh4soft\SalesRuleExtended\Model\RuleExtendedRepository;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterfaceFactory;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtended\CollectionFactory as CollectionFactory;
use Vh4soft\SalesRuleExtended\Model\ResourceModel\RuleExtendedData as ResourceModel;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedSearchResultInterface;

class RuleExtendedRepositoryTest extends TestCase
{
    public function testSave_throwsWhenNoRuleId()
    {
        $data = $this->createMock(RuleExtendedDataInterface::class);
        $data->method('getRuleId')->willReturn(null);

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $this->expectException(\Magento\Framework\Exception\NoSuchEntityException::class);
        $repo->save($data);
    }

    public function testSave_callsResourceSaveAndReturnsData()
    {
        $ruleId = 7;
        $data = $this->createMock(RuleExtendedDataInterface::class);
        $data->method('getRuleId')->willReturn($ruleId);

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        // ensure getByRuleId's factory->create returns a model so resource->load gets a model instance
        $existingModel = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $existingModel->method('getId')->willReturn(null);
        $factory->method('create')->willReturn($existingModel);
        $resource->expects($this->once())->method('load')->with($existingModel, $ruleId, 'rule_id');

        // expect resource->save called with a model instance
        $resource->expects($this->once())->method('save')->with($this->isInstanceOf(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class));

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $result = $repo->save($data);

        $this->assertInstanceOf(RuleExtendedDataInterface::class, $result);
    }

    public function testGetByRuleId_returnsNullWhenNotFound()
    {
        $ruleId = 3;

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        $model = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $model->method('getId')->willReturn(null);

        $factory->method('create')->willReturn($model);
        $resource->expects($this->once())->method('load')->with($model, $ruleId, 'rule_id');

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $this->assertNull($repo->getByRuleId($ruleId));
    }

    public function testGetByRuleId_returnsModelWhenFound()
    {
        $ruleId = 4;

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        $model = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $model->method('getId')->willReturn(123);

        $factory->method('create')->willReturn($model);
        $resource->expects($this->once())->method('load')->with($model, $ruleId, 'rule_id');

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $this->assertSame($model, $repo->getByRuleId($ruleId));
    }

    public function testDeleteByRuleId_deletesWhenExists()
    {
        $ruleId = 5;

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        $model = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $model->method('getId')->willReturn(55);

        $factory->method('create')->willReturn($model);
        $resource->expects($this->once())->method('load')->with($model, $ruleId, 'rule_id');
        $resource->expects($this->once())->method('delete')->with($model);

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $this->assertTrue($repo->deleteByRuleId($ruleId));
    }

    public function testDeleteByRuleId_throwsWhenNotExists()
    {
        $ruleId = 6;

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $searchFactory = $this->createMock(RuleExtendedSearchResultInterfaceFactory::class);
        $resource = $this->createMock(ResourceModel::class);

        $model = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $model->method('getId')->willReturn(null);

        $factory->method('create')->willReturn($model);
        $resource->expects($this->once())->method('load')->with($model, $ruleId, 'rule_id');

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $this->expectException(\Magento\Framework\Exception\NoSuchEntityException::class);
        $repo->deleteByRuleId($ruleId);
    }

    public function testGetList_buildsSearchResults()
    {
        $searchCriteria = $this->createMock(SearchCriteriaInterface::class);
        $searchCriteria->method('getFilterGroups')->willReturn([]);
        $searchCriteria->method('getCurrentPage')->willReturn(1);
        $searchCriteria->method('getPageSize')->willReturn(10);

        $ruleExtendedModel = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Model\RuleExtendedData::class)
            ->disableOriginalConstructor()
            ->getMock();
        $ruleExtendedModel->method('getEntityId')->willReturn(1);
        $ruleExtendedModel->method('getRuleId')->willReturn(101);
        $ruleExtendedModel->method('getOnMobile')->willReturn(true);

        $collection = $this->createMock(\Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection::class);
        $collection->method('getItems')->willReturn([
            $ruleExtendedModel,
        ]);
        $collection->method('getSize')->willReturn(1);

        $collectionFactory = $this->createMock(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        $factory = $this->createMock(RuleExtendedDataInterfaceFactory::class);
        // When called in getList, create() returns a data model instance
        $dataModel = $this->createMock(RuleExtendedDataInterface::class);
        $factory->method('create')->willReturn($dataModel);

        $searchFactory = $this->getMockBuilder(RuleExtendedSearchResultInterfaceFactory::class)->disableOriginalConstructor()->getMock();
        $searchResults = $this->createMock(RuleExtendedSearchResultInterface::class);
        $searchFactory->method('create')->willReturn($searchResults);

        $resource = $this->createMock(ResourceModel::class);

        $repo = new RuleExtendedRepository($factory, $collectionFactory, $searchFactory, $resource);

        $res = $repo->getList($searchCriteria);

        $this->assertInstanceOf(RuleExtendedSearchResultInterface::class, $res);
    }
}


