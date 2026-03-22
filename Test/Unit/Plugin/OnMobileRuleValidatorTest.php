<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Test\Unit\Plugin;

use PHPUnit\Framework\TestCase;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Validator;
use Magento\Framework\App\State;
use Magento\Framework\App\Request\Http as HttpRequest;
use Vh4soft\SalesRuleExtended\Plugin\OnMobileRuleValidator;
use Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface;
use Vh4soft\SalesRuleExtended\Api\OnMobileMetadataInterface;
use Vh4soft\SalesRuleExtended\Api\Data\RuleExtendedDataInterface;

class OnMobileRuleValidatorTest extends TestCase
{
    public function testAroundProcess_whenRuleNotOnMobile_proceeds()
    {
        $ruleId = 10;

        $rule = $this->createMock(Rule::class);
        $rule->method('getId')->willReturn($ruleId);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        // rule not on mobile => repository returns null
        $repo->method('getByRuleId')->with($ruleId)->willReturn(null);

        $state = $this->createMock(State::class);

        $request = $this->createMock(HttpRequest::class);

        $plugin = new OnMobileRuleValidator($repo, $state, $request);

        $subject = $this->createMock(Validator::class);
        $item = $this->createMock(AbstractItem::class);

        $called = false;
        $expectedReturn = $subject;
        $proceed = function ($receivedItem, $receivedRule) use (&$called, $expectedReturn, $item, $rule) {
            $called = true;
            // sanity checks
            TestCase::assertSame($item, $receivedItem);
            TestCase::assertSame($rule, $receivedRule);
            return $expectedReturn;
        };

        $result = $plugin->aroundProcess($subject, $proceed, $item, $rule);

        $this->assertTrue($called, 'Proceed callable should be called when rule is not on_mobile');
        $this->assertSame($expectedReturn, $result);
    }

    public function testAroundProcess_whenRuleOnMobile_andRequestMobileAndGraphql_proceeds()
    {
        $ruleId = 20;

        $rule = $this->createMock(Rule::class);
        $rule->method('getId')->willReturn($ruleId);

        $extended = $this->getMockBuilder(\stdClass::class)
            ->getMockForAbstractClass();
        // create a mock of the DataInterface instead
        $extended = $this->createMock(RuleExtendedDataInterface::class);
        $extended->method('getOnMobile')->willReturn(true);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        $repo->method('getByRuleId')->with($ruleId)->willReturn($extended);

        $state = $this->createMock(State::class);
        $state->method('getAreaCode')->willReturn(\Magento\Framework\App\Area::AREA_GRAPHQL);

        $request = $this->createMock(HttpRequest::class);
        $request->method('getHeader')->with(OnMobileMetadataInterface::REQUEST_HEADER_ON_MOBILE)->willReturn(OnMobileMetadataInterface::REQUEST_HEADER_ON_MOBILE_VALUE);

        $plugin = new OnMobileRuleValidator($repo, $state, $request);

        $subject = $this->createMock(Validator::class);
        $item = $this->createMock(AbstractItem::class);

        $called = false;
        $expectedReturn = $subject;
        $proceed = function ($receivedItem, $receivedRule) use (&$called, $expectedReturn, $item, $rule) {
            $called = true;
            TestCase::assertSame($item, $receivedItem);
            TestCase::assertSame($rule, $receivedRule);
            return $expectedReturn;
        };

        $result = $plugin->aroundProcess($subject, $proceed, $item, $rule);

        $this->assertTrue($called, 'Proceed callable should be called when rule is on_mobile and request is mobile + GraphQL');
        $this->assertSame($expectedReturn, $result);
    }

    public function testAroundProcess_whenRuleOnMobile_andNotMobileOrNotGraphql_returnsSubject()
    {
        $ruleId = 30;

        $rule = $this->createMock(Rule::class);
        $rule->method('getId')->willReturn($ruleId);

        $extended = $this->getMockBuilder(\stdClass::class)
            ->getMockForAbstractClass();
        $extended = $this->createMock(RuleExtendedDataInterface::class);
        $extended->method('getOnMobile')->willReturn(true);

        $repo = $this->createMock(RuleExtendedRepositoryInterface::class);
        $repo->method('getByRuleId')->with($ruleId)->willReturn($extended);

        $state = $this->createMock(State::class);
        // return non-graphQL area
        $state->method('getAreaCode')->willReturn('frontend');

        $request = $this->createMock(HttpRequest::class);
        // header absent or incorrect
        $request->method('getHeader')->with(OnMobileMetadataInterface::REQUEST_HEADER_ON_MOBILE)->willReturn(null);

        $plugin = new OnMobileRuleValidator($repo, $state, $request);

        $subject = $this->createMock(Validator::class);
        $item = $this->createMock(AbstractItem::class);

        $called = false;
        $proceed = function () use (&$called) {
            $called = true;
            return null;
        };

        $result = $plugin->aroundProcess($subject, $proceed, $item, $rule);

        $this->assertFalse($called, 'Proceed callable should NOT be called when rule is on_mobile but request is not mobile/GraphQL');
        $this->assertSame($subject, $result, 'Plugin should return original subject to indicate validation bypass');
    }
}

