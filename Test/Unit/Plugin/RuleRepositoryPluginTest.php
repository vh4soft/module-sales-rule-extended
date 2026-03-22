<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Test\Unit\Plugin;

use Magento\Framework\Api\SearchResults;
use Magento\SalesRule\Api\Data\RuleInterface as RuleDataInterface;
use Magento\SalesRule\Api\RuleRepositoryInterface as CoreRuleRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;
use Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface;
use Vh4soft\SalesRuleExtended\Plugin\RuleRepositoryPlugin;

class RuleRepositoryPluginTest extends TestCase
{
    /** Simple stub to act as extension attributes holder and record setOnMobile calls */
    // ...existing code...

    public function testAfterGetById_attachesOnMobileFalseWhenMissing()
    {
        $ruleId = 11;

        $entity = $this->createMock(RuleDataInterface::class);

        // extension attributes stub: implement Magento\SalesRule\Api\Data\RuleExtensionInterface
        $ext = $this->createMock(\Magento\SalesRule\Api\Data\RuleExtensionInterface::class);
        $ext->method('getOnMobile')->willReturn(null);
        $ext->expects($this->once())->method('setOnMobile')->with(false);

        $entity->method('getExtensionAttributes')->willReturn($ext);
        $entity->expects($this->once())->method('setExtensionAttributes')->with($ext);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        $repo->method('getByRuleId')->with($ruleId)->willReturn(null);

        $plugin = (new \ReflectionClass(RuleRepositoryPlugin::class))->newInstanceWithoutConstructor();
        $rp = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedRepository');
        $rp->setAccessible(true);
        $rp->setValue($plugin, $repo);
        $rf = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedFactory');
        $rf->setAccessible(true);
        $rf->setValue($plugin, $this->createDummyFactory());

        $subject = $this->createMock(CoreRuleRepositoryInterface::class);

        $result = $plugin->afterGetById($subject, $entity, $ruleId);

        $this->assertSame($entity, $result);
        $this->assertFalse((bool)$ext->getOnMobile());
    }

    public function testAfterSave_createsAndSavesExtendedAndSetsResultAttributes()
    {
        $ruleId = 22;

        $entity = $this->createMock(RuleDataInterface::class);
        // entity extension attributes with on_mobile true
        $entityExt = $this->createMock(\Magento\SalesRule\Api\Data\RuleExtensionInterface::class);
        $entityExt->method('getOnMobile')->willReturn(true);
        $entity->method('getExtensionAttributes')->willReturn($entityExt);

        $result = $this->createMock(RuleDataInterface::class);
        // result extension attributes - should receive setOnMobile
        $resultExt = $this->createMock(\Magento\SalesRule\Api\Data\RuleExtensionInterface::class);
        $resultExt->expects($this->once())->method('setOnMobile')->with(true);
        $result->method('getExtensionAttributes')->willReturn($resultExt);
        $result->method('getRuleId')->willReturn($ruleId);

        $savedModel = $this->createMock(RuleExtendedDataInterface::class);
        $savedModel->expects($this->once())->method('setRuleId')->with($ruleId);
        $savedModel->expects($this->once())->method('setOnMobile')->with(true);

        $factory = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory::class)
            ->disableOriginalConstructor()
            ->getMock();
        $factory->method('create')->willReturn($savedModel);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        // no existing extended
        $repo->method('getByRuleId')->with($ruleId)->willReturn(null);
        $repo->expects($this->once())->method('save')->with($savedModel);

        $plugin = (new \ReflectionClass(RuleRepositoryPlugin::class))->newInstanceWithoutConstructor();
        $rp = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedRepository');
        $rp->setAccessible(true);
        $rp->setValue($plugin, $repo);
        $rf = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedFactory');
        $rf->setAccessible(true);
        $rf->setValue($plugin, $factory);

        $subject = $this->createMock(CoreRuleRepositoryInterface::class);

        $ret = $plugin->afterSave($subject, $result, $entity);

        $this->assertSame($result, $ret);
    }

    public function testAfterGetList_setsOnMobileForItems()
    {
        $ruleId = 33;

        $entity = $this->createMock(RuleDataInterface::class);
        $entityExt = $this->createMock(\Magento\SalesRule\Api\Data\RuleExtensionInterface::class);
        $entityExt->method('getOnMobile')->willReturn(null);
        $entityExt->expects($this->once())->method('setOnMobile')->with(true);
        $entity->method('getExtensionAttributes')->willReturn($entityExt);
        $entity->method('getRuleId')->willReturn($ruleId);
        $entity->expects($this->once())->method('setExtensionAttributes')->with($entityExt);

        $searchResults = $this->createMock(SearchResults::class);
        $searchResults->method('getItems')->willReturn([$entity]);
        $searchResults->expects($this->once())->method('setItems');

        $extended = $this->createMock(RuleExtendedDataInterface::class);
        $extended->method('getOnMobile')->willReturn(true);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        $repo->method('getByRuleId')->with($ruleId)->willReturn($extended);

        $plugin = (new \ReflectionClass(RuleRepositoryPlugin::class))->newInstanceWithoutConstructor();
        $rp = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedRepository');
        $rp->setAccessible(true);
        $rp->setValue($plugin, $repo);
        $rf = new \ReflectionProperty(RuleRepositoryPlugin::class, 'ruleExtendedFactory');
        $rf->setAccessible(true);
        $rf->setValue($plugin, $this->createDummyFactory());

        $subject = $this->createMock(CoreRuleRepositoryInterface::class);

        $res = $plugin->afterGetList($subject, $searchResults);

        $this->assertSame($searchResults, $res);
    }

    private function createDummyFactory()
    {
        $factory = $this->getMockBuilder(\Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterfaceFactory::class)
            ->disableOriginalConstructor()
            ->getMock();
        $factory->method('create')->willReturn($this->createMock(RuleExtendedDataInterface::class));
        return $factory;
    }
}
