# Vh4soft_SalesRuleExtended

Short description

This module extends Magento 2 sales rules (coupons) with an `on_mobile` attribute — a flag that marks a coupon as usable only by the mobile application. A coupon marked as `on_mobile` cannot be applied via the store frontend checkout, but it can be applied from the mobile application (GraphQL / API) when the client sends a special header.

Key features

- Adds database table `salesrule_extension_attributes` with columns: `entity_id`, `rule_id`, `on_mobile`.
- Extends `Magento\SalesRule\Api\Data\RuleInterface` with `extension_attributes->on_mobile`.
- Plugins automatically integrate the attribute when reading/saving rules and prevent coupon application on the storefront when required.
- Provides a simple REST API for retrieving, listing, creating and deleting mobile-only coupon entries.

REST API endpoints

- GET /V1/salesRules/extended/:ruleId — get extended attribute for a rule
- GET /V1/salesRules/extended/search — list (SearchCriteria)
- POST /V1/salesRules/extended — create/update (JSON body)
- PUT /V1/salesRules/extended/:ruleId — update
- DELETE /V1/salesRules/extended/:ruleId — delete

Example request body (POST)

```json
{
  "ruleExtendedData": {
    "rule_id": 1,
    "on_mobile": true
  }
}
```

Example: fetch rules with on_mobile = 1

You can query the REST search endpoint using SearchCriteria filters. Example URL (replace host if needed):

```
http://magento-luma-backend.local/rest/default/V1/salesRules/extended/search?searchCriteria[filter_groups][0][filters][0][field]=on_mobile&searchCriteria[filter_groups][0][filters][0][value]=1
```

Curl example (no auth header shown — add Authorization: Bearer <token> if required):

```bash
curl -X GET \
  "http://magento-luma-backend.local/rest/default/V1/salesRules/extended/search?searchCriteria[filter_groups][0][filters][0][field]=on_mobile&searchCriteria[filter_groups][0][filters][0][value]=1" \
  -H "Accept: application/json"
```


Mobile application header

To mark a request as coming from the mobile application, include the following HTTP header:

```
X-App-Source: mobile-app
```

(The constant is defined in `Vh4soft\\SalesRuleExtended\\Api\\OnMobileMetadataInterface`.)

Database

The module creates the table `salesrule_extension_attributes` with columns: `entity_id` (PK), `rule_id` (FK -> salesrule.rule_id), and `on_mobile` (tinyint, default 0).

Integration with admin and backend

- `RuleRepositoryPlugin::afterSave` stores the `on_mobile` value into the extension table when a rule is saved in admin.
- `afterGetById` / `afterGetList` plugins attach `extension_attributes->on_mobile` when rules are loaded.
- `OnMobileRuleValidator` prevents applying the coupon on the storefront if the coupon is `on_mobile` and the request does not include the required header or does not come from GraphQL.

Tests

Run unit tests in the container:

```bash
cd /var/www/html
vendor/bin/phpunit --testsuite unit
```

Common issues and debugging tips

- Error "Class \"RuleExtendedDataInterface\" does not exist" — indicates an attempt to inject a factory for an interface. Factories should be generated for models (`Model\\RuleExtendedDataFactory`), not interfaces. Check constructors in `RuleExtendedRepository` and `RuleRepositoryPlugin`.
- `save()` should map the DTO (DataInterface) to a Model (AbstractModel), persist via the ResourceModel, and return an object that adheres to the API (simplest approach: return the model implementing `RuleExtendedDataInterface`).
- If Swagger / REST schema does not show types properly, ensure API interface PHPDocs and `use` statements are correct and re-run `bin/magento setup:di:compile`.

Where to find code

- API: `Api/RuleExtendedRepositoryInterface.php`, `Api/Data/RuleExtendedDataInterface.php`
- Model: `Model/RuleExtendedData.php`, `Model/RuleExtendedRepository.php`, `Model/RuleExtendedSearchResult.php`
- ResourceModel / Collection: `Model/ResourceModel/RuleExtendedData.php`, `Model/ResourceModel/RuleExtended/Collection.php`
- Plugins: `Plugin/RuleRepositoryPlugin.php`, `Plugin/OnMobileRuleValidator.php`
- Config: `etc/db_schema.xml`, `etc/extension_attributes.xml`, `etc/webapi.xml`, `etc/di.xml`

Contact

Author: Łukasz Zabielski <lukasz.zabielski@vh4.pl>
