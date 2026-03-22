<?php

declare(strict_types=1);

namespace Vh4soft\SalesRuleExtended\Plugin;

use Exception;
use Magento\Framework\App\Area as AppArea;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Validator;
use Vh4soft\SalesRuleExtended\Api\OnMobileMetadataInterface;
use Vh4soft\SalesRuleExtended\Api\RuleExtendedRepositoryInterface;

class OnMobileRuleValidator
{
    /**
     * @param RuleExtendedRepositoryInterface $ruleExtendedRepository
     * @param State $appState
     * @param RequestInterface $request
     */
    public function __construct(
        private readonly RuleExtendedRepositoryInterface $ruleExtendedRepository,
        private readonly State $appState,
        private readonly RequestInterface $request
    ) {
    }

    /**
     * @param Validator $subject
     * @param callable $proceed
     * @param AbstractItem $item
     * @param Rule $rule
     * @return Validator
     */
    public function aroundProcess(
        Validator $subject,
        callable $proceed,
        AbstractItem $item,
        Rule $rule
    ): Validator {

        try {
            $ruleId = (int)$rule->getId();
            $ruleOnMobile = $this->ruleIsOnMobile($ruleId);
            $requestOnMobile = $this->getRequestOnMobile();
            $isGraphql = $this->isGraphQl();
            if (!$ruleOnMobile) {
                return $proceed($item, $rule);
            }

            if ($requestOnMobile && $isGraphql) {
                return $proceed($item, $rule);
            }

            return $subject;

        } catch (Exception) {
            return $proceed($item, $rule);
        }
    }

    /**
     * @throws LocalizedException
     */
    private function ruleIsOnMobile(int $ruleId): bool
    {
        return (bool)$this->ruleExtendedRepository->getByRuleId($ruleId)?->getOnMobile();
    }

    /**
     * @return bool
     */
    private function isGraphQl(): bool
    {
        try {
            return $this->appState->getAreaCode() === AppArea::AREA_GRAPHQL;
        } catch (LocalizedException) {
            return false;
        }
    }

    /**
     * @return bool
     */
    public function getRequestOnMobile(): bool
    {
        if ($this->request instanceof Http) {
            $header = $this->request->getHeader(
                OnMobileMetadataInterface::REQUEST_HEADER_ON_MOBILE
            );
        } else {
            $header = null;
        }

        if ($header && $header === OnMobileMetadataInterface::REQUEST_HEADER_ON_MOBILE_VALUE) {
            return true;
        }

        return false;
    }
}
