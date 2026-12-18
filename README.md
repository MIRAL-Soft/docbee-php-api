# Docbee PHP API Client

A PHP client library for the [Docbee](https://www.docbee.com) REST API.

Provides typed access to all Docbee resources (tickets, customers, documents, webhooks and more) without having to deal with raw HTTP requests or JSON parsing.

---

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP         | ≥ 8.3   |
| Guzzle      | ^7.19.1 |
| PSR Log     | ^2.0 or ^3.0 |

---

## Installation

```bash
composer require miralsoft/docbee-api:^2.0
```

### Versions

| Version | Status |
|---------|--------|
| 2.x | Current. A complete rewrite with typed resources and DTOs. |
| 1.x | Superseded by 2.x and no longer maintained. Its API is not compatible with 2.x. |

Until 2.0.0 the rewrite was only available as the development branch `dev-DocbeeAPIv2`.
Projects requiring that branch should switch to `^2.0`; the branch will be removed.

### What this library does and does not do

- It talks only to the Docbee tenant you configure, at `https://<tenant>.docbee.com`, with the
  token you give it. It sends no data anywhere else and collects no telemetry.
- It stores nothing: no cache, no files, no database. Logging happens only through the PSR-3
  logger you pass in, and query values in log lines and exception messages are redacted.
- It does not create, change or delete anything in Docbee unless your code calls a method that
  does.

---

## Quick Start

```php
use miralsoft\docbee\api\Client\DocbeeClient;
use miralsoft\docbee\api\Config\DocbeeConfig;

$client = new DocbeeClient(new DocbeeConfig(
    tenant: 'mycompany',   // your Docbee subdomain
    token:  'your-api-token',
));

// List tickets with a specific status
$tickets = $client->tickets()->findByTicketStatus(1);

// Create a new ticket
$ticket = $client->tickets()->create([
    'description' => 'Printer offline',
    'customer'    => 42,
    'priority'    => 1,
]);

echo $ticket->getId();            // e.g. 1234
echo $ticket->getDescription();   // "Printer offline"
```

---

## Configuration

### Direct construction

```php
$config = new DocbeeConfig(
    tenant:         'mycompany',
    token:          'your-api-token',
    timeout:        30,   // request timeout in seconds (default: 30)
    connectTimeout: 10,   // connection timeout in seconds (default: 10)
    maxRetries:     3,    // max retries on 429/5xx (default: 3)
);
```

### From environment variables

```bash
export DOCBEE_TENANT=mycompany
export DOCBEE_TOKEN=your-api-token
```

```php
$config = DocbeeConfig::fromEnv();
$client = new DocbeeClient($config);
```

### From an array (e.g. config file)

```php
$config = DocbeeConfig::fromArray([
    'tenant' => 'mycompany',
    'token'  => 'your-api-token',
]);
```

---

## Resources

### Top-level resources

Access via the `DocbeeClient` instance. All resources support `find()`, `list()`, `listAll()`, `cursor()`, `count()`, `create()`, `update()`, `delete()`, `findModifiedSince()`, and `findCreatedSince()` unless the API endpoint is read-only.

| Method | Description |
|--------|-------------|
| `$client->agreementCategories()` | Agreement categories |
| `$client->agreements()` | Service agreements |
| `$client->agreementTemplates()` | Agreement templates |
| `$client->ai()` | AI text generation for mail messages and task descriptions |
| `$client->aiAgentFunctions()` | Functions an AI agent can be allowed to call (read-only, string keys) |
| `$client->auth()` | Login, logout and password reset |
| `$client->away()` | Away / out-of-office entries |
| `$client->awayReasons()` | Away reason types |
| `$client->calendar()` | Calendar operations (`resolveReferences()`) |
| `$client->calendarSiteConfig()` | Calendar site configuration |
| `$client->companyData()` | Company master data |
| `$client->confidentialTags()` | Confidential tags |
| `$client->contingents()` | Service contingents |
| `$client->costEstimations()` | Cost estimations |
| `$client->costEstimationTemplates()` | Cost estimation templates |
| `$client->customColors()` | Custom UI colours |
| `$client->customerContacts()` | Customer contacts |
| `$client->customerLocations()` | Customer locations |
| `$client->customerObjects()` | Customer objects / assets |
| `$client->customerProfiles()` | Customer profiles |
| `$client->customers()` | Customers |
| `$client->customerSettings()` | Tenant-wide customer settings |
| `$client->customerStatuses()` | Customer status types |
| `$client->customerUsers()` | Customer portal users |
| `$client->customFields()` | Custom field definitions |
| `$client->dailyClosingConfigs()` | Daily closing configurations |
| `$client->dashboards()` | Dashboards |
| `$client->departmentProfiles()` | Department profiles |
| `$client->departments()` | Departments |
| `$client->docBeeScripts()` | Automation scripts |
| `$client->documentMapViews()` | Map views of documents |
| `$client->documentRecurrences()` | Document recurrence rules |
| `$client->documents()` | Documents / protocols |
| `$client->documentTasks()` | Document tasks |
| `$client->documentTemplateProfiles()` | Document template profiles |
| `$client->documentTemplates()` | Document templates |
| `$client->dueDateColors()` | Due-date colour rules |
| `$client->emailAddresses()` | E-mail addresses known to the tenant |
| `$client->envVariables()` | Environment variables |
| `$client->erpCompanies()` | ERP companies of a multi-company ERP |
| `$client->errorLogs()` | Error logs |
| `$client->exportProfiles()` | Export profiles |
| `$client->invoices()` | Invoices |
| `$client->mailParserConfigs()` | Mail parser configurations |
| `$client->mandantSettings()` | Tenant settings and its working days |
| `$client->materialItems()` | Material items / products |
| `$client->messageBuckets()` | Message buckets |
| `$client->messages()` | Outgoing message log (`list()`, `find()`, `failed()`, `resend()`) and `sendMail()` |
| `$client->messageTemplates()` | Message templates |
| `$client->mis()` | Charts of the management information system (MIS) |
| `$client->mobileNumbers()` | Mobile numbers known to the tenant |
| `$client->modules()` | Module settings, and `testAiConnection()` |
| `$client->notes()` | Notes |
| `$client->notifications()` | Notifications |
| `$client->oauthServer()` | Pending OAuth authorization requests (`approve()`, `deny()`) |
| `$client->oauthServerClients()` | Trusted applications of the OAuth authorization server |
| `$client->objectCategories()` | Object categories |
| `$client->objects()` | Objects |
| `$client->observerCategories()` | Observer categories |
| `$client->observers()` | Observers |
| `$client->observerTypes()` | Deprecated, throws: Docbee has no such endpoint. Use `observerCategoryObserverTypes()` |
| `$client->observerUsers()` | Observer (portal) users |
| `$client->paymentProfiles()` | Payment profiles |
| `$client->pdfLayouts()` | PDF layout configurations |
| `$client->permissionGroups()` | Permission groups |
| `$client->presetProfiles()` | Preset profiles |
| `$client->priorities()` | Priority levels |
| `$client->protocolMapViews()` | Map views of protocols |
| `$client->protocols()` | Protocols |
| `$client->protocolSiteConfig()` | Protocol site configuration |
| `$client->protocolTemplateEntries()` | Protocol template entries |
| `$client->protocolTemplateProfiles()` | Protocol template profiles |
| `$client->protocolTemplateReactionTypes()` | Reaction types of protocol template actions (read-only, string keys) |
| `$client->protocolTemplates()` | Protocol templates |
| `$client->protocolTemplateTypes()` | Protocol template types |
| `$client->queues()` | Ticket queues |
| `$client->rangePlanningTemplates()` | Range planning templates |
| `$client->reports()` | Reports |
| `$client->reportTrackers()` | Report trackers |
| `$client->requestTypes()` | Deprecated, throws: Docbee has no such endpoint |
| `$client->ruleEngineActions()` | Rule engine actions |
| `$client->ruleEngineTriggers()` | Rule engine triggers and their reaction types (read-only, string keys) |
| `$client->schedulerSiteConfig()` | Scheduler site configuration |
| `$client->search()` | Full-text search |
| `$client->selectionCategories()` | Selection / dropdown categories |
| `$client->serverData()` | Server version and the job-signing public key |
| `$client->serviceProviders()` | Service providers |
| `$client->serviceProviderUsers()` | Service provider users |
| `$client->serviceTypeProfiles()` | Service type profiles |
| `$client->serviceTypes()` | Service types |
| `$client->skills()` | Technician skills |
| `$client->slaProfiles()` | SLA profiles |
| `$client->systemStatus()` | System status |
| `$client->tableConfigStorages()` | Saved table view configurations |
| `$client->tableConfigStorageSettings()` | Settings of the stored table configurations |
| `$client->tableConfigStorageTypes()` | Types of the stored table configurations |
| `$client->tags()` | Tags |
| `$client->taskTemplateProfiles()` | Task template profiles |
| `$client->taskTemplates()` | Task templates |
| `$client->ticketBoardProfiles()` | Ticket board profiles |
| `$client->ticketBoards()` | Kanban-style ticket boards |
| `$client->ticketCategories()` | Ticket categories |
| `$client->ticketLinkTypes()` | Ticket link type definitions |
| `$client->ticketMailParserConfigs()` | Ticket mail parser rules |
| `$client->ticketMapViews()` | Map views of tickets |
| `$client->ticketRecurrences()` | Ticket recurrence rules |
| `$client->tickets()` | Support tickets |
| `$client->ticketSiteConfig()` | Ticket site configuration |
| `$client->ticketStatuses()` | Ticket status types |
| `$client->ticketTemplateProfiles()` | Ticket template profiles |
| `$client->ticketTemplates()` | Ticket templates |
| `$client->timeRecords()` | Time records |
| `$client->timers()` | Running timers |
| `$client->travelTypes()` | Travel type definitions |
| `$client->usageStatistics()` | Usage statistics |
| `$client->userAccessTokens()` | Access tokens of the current user |
| `$client->userActivities()` | User activity logs |
| `$client->userOAuthGrants()` | Applications the current user connected through OAuth (`revoke()`) |
| `$client->userProfiles()` | User profiles |
| `$client->users()` | System users |
| `$client->usersAndQueues()` | Users and queues in one list, e.g. for an owner selection |
| `$client->webhooks()` | Webhook subscriptions |
| `$client->workingHolidays()` | Holidays of the tenant's working days |
| `$client->workPipes()` | Work pipes |

### Sub-resources

Sub-resources are scoped to a parent record. Each call returns a fresh resource instance bound to the given parent ID.

| Factory method | Endpoint |
|----------------|----------|
| `$client->agreementComponents(int $agreementId)` | `v1/agreement/{id}/component` |
| `$client->agreementContentItems(int $agreementId)` | `v1/agreement/{id}/contentItem` |
| `$client->agreementTemplateContentItems(int $agreementTemplateId)` | `v1/agreementTemplate/{id}/contentItemTemplate` |
| `$client->agreementPeriods(int $agreementId)` | `v1/agreement/{id}/period` |
| `$client->agreementInvoices(int $agreementId)` | `v1/agreement/{id}/invoice` |
| `$client->agreementComponentTemplates(int $agreementTemplateId)` | `v1/agreementTemplate/{id}/componentTemplate` |
| `$client->contingentElements(int $contingentId)` | `v1/contingent/{id}/element` |
| `$client->contingentItems(int $contingentId)` | `v1/contingent/{id}/item` |
| `$client->contingentItemRecurrences(int $contingentId)` | `v1/contingent/{id}/itemRecurrence` |
| `$client->costEstimationTasks(int $costEstimationId)` | `v1/costEstimation/{id}/task` |
| `$client->costEstimationTaskTemplates(int $templateId)` | `v1/costEstimationTemplate/{id}/task` |
| `$client->dashboardWidgets(int $dashboardId)` | `v1/dashboard/{id}/widget` |
| `$client->documentConflicts(int $documentId)` | `v1/docBeeDocument/{id}/conflict` |
| `$client->documentMessages(int $documentId)` | `v1/docBeeDocument/{id}/message` |
| `$client->documentMessageDrafts(int $documentId)` | `v1/docBeeDocument/{id}/messageDraft` |
| `$client->docBeeScriptParameters(int $scriptId)` | `v1/docBeeScript/{id}/param` |
| `$client->paymentProfileMappings()` | `v1/paymentProfileMapping`; filter by `getPaymentProfile()` |
| `$client->presetValues(int $presetProfileId)` | `v1/presetProfile/{id}/value` |
| `$client->protocolEntries(int $protocolId)` | `v1/protocol/{id}/protocolEntry` |
| `$client->protocolGroupData(int $protocolId)` | `v1/protocol/{id}/groupData` |
| `$client->protocolDocumentTemplates()` | `v1/protocolDocumentTemplate`; filter by `getProtocolTemplate()` |
| `$client->ruleEngineConditionCollections(int $actionId)` | `v1/ruleEngineAction/{id}/conditionCollection` |
| `$client->ruleEngineConditions(int $actionId, ?int $conditionCollectionId = null)` | `v1/ruleEngineAction/{id}/conditionCollection/{groupId}/condition`; without a group ID the action's root group |
| `$client->ruleEngineReactions(int $actionId)` | `v1/ruleEngineAction/{id}/reaction` |
| `$client->ruleEngineSettings(int $actionId)` | `v1/ruleEngineAction/{id}/setting` |
| `$client->selectionValues(int $selectionCategoryId)` | `v1/selectionCategory/{id}/selectionValue` |
| `$client->slaProfileSpecializations(int $slaProfileId)` | `v1/slaProfile/{id}/specialization` |
| `$client->slaProfileWorkingHours(int $slaProfileId)` | `v1/slaProfile/{id}/workingHour` |
| `$client->ticketCategoryStatusTransitions(int $ticketCategoryId)` | `v1/ticketCategory/{id}/statusTransition` |
| `$client->ticketBoardColumns(int $boardId)` | `v1/ticketBoard/{id}/column` |
| `$client->ticketBoardFields(int $boardId)` | `v1/ticketBoard/{id}/field` |
| `$client->ticketBoardFilters(int $boardId)` | `v1/ticketBoard/{id}/filter` |
| `$client->ticketLinks(int $ticketId)` | `v1/ticket/{id}/link` |
| `$client->ticketMessages(int $ticketId)` | `v1/ticket/{id}/message` |
| `$client->ticketMessageDrafts(int $ticketId)` | `v1/ticket/{id}/messageDraft` |
| `$client->documentTravelLogs(int $documentId)` | `v1/docBeeDocument/{id}/travelLog` |
| `$client->documentTemplateTaskTemplates(int $documentId)` | `v1/docBeeDocumentTemplate/{id}/taskTemplate` |
| `$client->documentTemplateTaskTemplateMaterials(int $documentId, int $taskTemplateId)` | `v1/docBeeDocumentTemplate/{id}/taskTemplate/{taskTemplateId}/materialTemplate` |
| `$client->documentTemplateTaskTemplatePlanningTimes(int $documentId, int $taskTemplateId)` | `v1/docBeeDocumentTemplate/{id}/taskTemplate/{taskTemplateId}/planningTimeTemplate` |
| `$client->documentTemplateTaskTemplateWorkLogs(int $documentId, int $taskTemplateId)` | `v1/docBeeDocumentTemplate/{id}/taskTemplate/{taskTemplateId}/workLogTemplate` |
| `$client->documentTemplateTravelLogTemplates(int $documentId)` | `v1/docBeeDocumentTemplate/{id}/travelLogTemplate` |
| `$client->docBeeDocumentTasks(int $documentId)` | `v1/docBeeDocument/{id}/task` |
| `$client->docBeeDocumentTaskMaterials(int $documentId, int $taskId)` | `v1/docBeeDocument/{id}/task/{taskId}/material` |
| `$client->docBeeDocumentTaskPlanningTimes(int $documentId, int $taskId)` | `v1/docBeeDocument/{id}/task/{taskId}/planningTime` |
| `$client->docBeeDocumentTaskWorkLogs(int $documentId, int $taskId)` | `v1/docBeeDocument/{id}/task/{taskId}/workLog` |
| `$client->protocolGroupEntries(int $protocolId, int $groupId)` | `v1/protocol/{id}/protocolGroupEntries/{groupId}` |
| `$client->protocolGroup(int $protocolId)` | `v1/protocol/{id}/group/{templateGroupId}/…` |
| `$client->protocolPlanningTimes(int $protocolId)` | `v1/protocol/{id}/planningTime` |
| `$client->protocolTemplateEntryElements(int $entryId)` | `v1/protocolTemplateEntry/{id}/element` |
| `$client->costEstimationSubTasks(int $costEstimationId, int $taskId)` | `v1/costEstimation/{costEstimationId}/task/{taskId}/subTask` |
| `$client->costEstimationTemplateSubTasks(int $costEstimationTemplateId, int $taskId)` | `v1/costEstimationTemplate/{costEstimationId}/task/{taskId}/subTask` |
| `$client->customerLinks(int $customerId)` | `v1/customer/{customerId}/link` |
| `$client->exportProfileFields(int $exportProfileId)` | `v1/exportProfile/{exportProfileId}/field` |
| `$client->mapViewFilters(string $mapViewType, int $mapViewId)` | `v1/{mapViewType}/{mapViewId}/filter` |
| `$client->observerCategoryObserverTypes(int $observerCategoryId)` | `v1/observerCategory/{observerCategoryId}/observerType` |
| `$client->paymentProfilePrices(int $paymentProfileId)` | `v1/paymentProfile/{paymentProfileId}/price` |
| `$client->paymentProfilePriceCalculationBehaviors(int $paymentProfileId, int $priceId)` | `v1/paymentProfile/{paymentProfileId}/price/{priceId}/priceCalculationBehavior` |
| `$client->protocolTemplateActions(int $templateId)` | `v1/protocolTemplate/{templateId}/action` |
| `$client->protocolTemplateConditionCollections(int $templateId, int $actionId)` | `v1/protocolTemplate/{templateId}/action/{actionId}/conditionCollection` |
| `$client->protocolTemplateConditions(int $templateId, int $actionId, int $conditionCollectionId)` | `v1/protocolTemplate/{templateId}/action/{actionId}/conditionCollection/{conditionCollectionId}/condition` |
| `$client->protocolTemplateEntryMappings(int $templateId, int $groupId)` | `v1/protocolTemplate/{templateId}/group/{groupId}/entryMapping` |
| `$client->protocolTemplateEntryStyles(int $templateId)` | `v1/protocolTemplate/{templateId}/entryStyle` |
| `$client->protocolTemplateGroupContainers(int $templateId)` | `v1/protocolTemplate/{templateId}/groupContainer` |
| `$client->protocolTemplateGroups(int $templateId)` | `v1/protocolTemplate/{templateId}/group` |
| `$client->protocolTemplateGroupStyles(int $templateId)` | `v1/protocolTemplate/{templateId}/groupStyle` |
| `$client->protocolTemplateReactions(int $templateId, int $actionId)` | `v1/protocolTemplate/{templateId}/action/{actionId}/reaction` |
| `$client->rangePlanningTemplateItems(int $templateId)` | `v1/rangePlanningTemplate/{templateId}/item` |
| `$client->rangePlanningTemplateItemElements(int $templateId, int $itemId)` | `v1/rangePlanningTemplate/{templateId}/item/{itemId}/element` |
| `$client->reportElements(int $reportId)` | `v1/report/{reportId}/element` |
| `$client->reportParameters(int $reportId)` | `v1/report/{reportId}/parameter` |
| `$client->tableConfigStorageFields(int $storageId)` | `v1/tableConfigStorage/{storageId}/field` |
| `$client->tableConfigStorageFilters(int $storageId)` | `v1/tableConfigStorage/{storageId}/filter` |
| `$client->taskTemplateMaterialTemplates(int $taskTemplateId)` | `v1/taskTemplate/{taskTemplateId}/materialTemplate` |
| `$client->taskTemplatePlanningTimeTemplates(int $taskTemplateId)` | `v1/taskTemplate/{taskTemplateId}/planningTimeTemplate` |
| `$client->taskTemplateWorkLogTemplates(int $taskTemplateId)` | `v1/taskTemplate/{taskTemplateId}/workLogTemplate` |
| `$client->ticketInwardLinks(int $ticketId)` | `v1/ticket/{ticketId}/inwardLink` |
| `$client->ticketOutwardLinks(int $ticketId)` | `v1/ticket/{ticketId}/outwardLink` |
| `$client->ticketReminders(int $ticketId)` | `v1/ticket/{ticketId}/reminder` |

**Example:**

```php
// List all messages for ticket #42
$messages = $client->ticketMessages(42)->listAll();

// List all components of agreement #7
$components = $client->agreementComponents(7)->list();

// Paginate through the conditions of rule engine action #3 (its root condition group)
foreach ($client->ruleEngineConditions(3)->cursor() as $condition) {
    process($condition);
}

// Conditions of a subgroup: groups nest up to three levels and combine with AND or OR
foreach ($client->ruleEngineConditionCollections(3)->listAll() as $group) {
    $conditions = $client->ruleEngineConditions(3, $group->getId())->listAll();
}
```

Conditions and reactions that change a property are written flat, other than the API
specification describes: `domain` and `property` stand next to `comparator` or `data`, not
inside a `data` object. Docbee rejects the nested shape from the specification with HTTP 400
and returns these records flat as well. The DTOs read both shapes, keep `domain`, `property`
and `value` together in `getData()`, and `toArray()` gives the flat shape, so `toArray()` of a
record read with `find()` is a valid body for `create()` and `update()`:

```php
$condition = $client->ruleEngineConditions(3)->find(12);
$condition->getType();     // e.g. "ID"
$condition->getDomain();   // e.g. "status"
$condition->getProperty(); // e.g. "id"
$condition->getValue();    // e.g. [3, 4]

// A condition: comparator, type, domain, property and value side by side
$client->ruleEngineConditions(3)->create([
    'type'       => 'ID',
    'comparator' => 'IN',
    'domain'     => 'tag',
    'property'   => 'id',
    'value'      => [17],
]);

// A reaction that changes a property: domain and property next to data
$client->ruleEngineReactions(3)->create([
    'type'     => 'CHANGE_TICKET',
    'domain'   => 'tag',
    'property' => 'id',
    'data'     => ['value' => [17], 'operation' => 'ADD'],
]);

// A reaction without a property, e.g. a webhook, has everything in data
$client->ruleEngineReactions(3)->create([
    'type' => 'WEBHOOK',
    'data' => ['httpMethod' => 'GET', 'header' => '', 'url' => 'https://example.com/hook'],
]);
```

---

## Common Operations

### Find by ID

```php
$ticket   = $client->tickets()->find(42);
$customer = $client->customers()->find(7);

// Restrict the returned fields to reduce payload size
$ticket = $client->tickets()->find(42, fields: ['id', 'ticketNumber', 'customer']);
```

### List with filters

```php
use miralsoft\docbee\api\Query\QueryBuilder;

$tickets = $client->tickets()->list(
    QueryBuilder::new()
        ->filterEq('customer', 42)
        ->filterEq('priority', 2)
        ->sort('createdAt', 'desc')
        ->limit(20)
);
```

### Count records

```php
$total = $client->tickets()->count(
    QueryBuilder::new()->filterEq('status', 1)
);
```

### Paginate all records (memory-efficient)

```php
foreach ($client->tickets()->cursor() as $ticket) {
    // processes one ticket at a time, no full list loaded into memory
    process($ticket);
}
```

### Load all records at once

```php
$all = $client->customers()->listAll();
```

---

## Delta Synchronisation

Use `findModifiedSince()` and `findCreatedSince()` to efficiently synchronise only changed records:

```php
$since = new DateTimeImmutable('-5 minutes');

// Tickets changed in the last 5 minutes
$changed = $client->tickets()->findModifiedSince($since);

// Customers created today
$new = $client->customers()->findCreatedSince(new DateTimeImmutable('today'));
```

This is the recommended approach for keeping an external system (e.g. ERP, CRM) in sync with Docbee.

### Fully-populated DTOs in list results

Without a `fields` parameter Docbee answers almost every endpoint with little more than `id` and
`name`. Every resource therefore requests the fields its DTO reads, in `find()` and in every
list method, so a DTO is populated without any extra work on the caller side. Documents and
invoices use a curated, somewhat smaller set, described below.

**`DocumentResource`** and **`InvoiceResource`** automatically request a comprehensive field
set in every list/cursor/findModifiedSince call, so the returned DTOs are as fully populated
as those from `find($id)`, without any extra work on the caller side:

```php
// All fields (including modified, ticket, approved, billable, invoiceNumber, etc.)
// are populated automatically. No QueryBuilder::fields() required.
foreach ($client->documents()->findModifiedSince($since) as $doc) {
    if ($doc->getModified() > $lastSync) {        // ✓ never null
        processDocument(
            id:            $doc->getId(),
            ticketId:      $doc->getTicket(),     // ✓ never null
            approved:      $doc->getApproved(),   // ✓ never null
            invoiceNumber: $doc->getInvoiceNumber(),
        );
    }
}
```

> **Background:** The Docbee API list endpoint returns a narrower default field set than the
> single-record endpoint.  Without an explicit `?fields=` parameter, `modified`, `ticket`,
> `approved`, `billable`, `invoiceNumber` etc. are absent from list responses and silently
> return `null`.  Every resource works around this automatically via its `$findFields` and
> `$defaultListFields`; `DocumentResource` and `InvoiceResource` use a curated set.

To request a **slim projection** instead (e.g. for performance-sensitive scans over many
records), pass an explicit field selector, this always overrides the default:

```php
// Only fetch id and modified, skips all other fields for speed
$docs = $client->documents()->findModifiedSince(
    $since,
    QueryBuilder::new()->fields(['id', 'modified']),
);
```

---

## Querying

The `QueryBuilder` provides a fluent, type-safe interface for building API queries:

```php
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Query\FilterOperator;

$query = QueryBuilder::new()
    ->filterEq('status', 1)                 // status == 1
    ->filterGt('priority', 2)               // priority > 2
    ->filterIlike('title', '%printer%')     // title LIKE '%printer%'
    ->filterIn('customer', [1, 2, 3])       // customer IN (1, 2, 3)
    ->modifiedSince(new DateTimeImmutable('-1 hour'))
    ->sort('createdAt', 'desc')
    ->limit(50)
    ->offset(0);

$tickets = $client->tickets()->list($query);
```

### Available filter operators (`FilterOperator`)

| Constant             | Operator              |
|----------------------|-----------------------|
| `FilterOperator::EQ`    | equals (==)        |
| `FilterOperator::NEQ`   | not equals (!=)    |
| `FilterOperator::ILIKE` | case-insensitive LIKE |
| `FilterOperator::GT`    | greater than       |
| `FilterOperator::GTE`   | greater than or equal |
| `FilterOperator::LT`    | less than          |
| `FilterOperator::LTE`   | less than or equal |
| `FilterOperator::IN`    | IN list            |

### Field Selection

Use `QueryBuilder::fields([...])` to restrict which fields the API returns.  This reduces
payload size and is the primary tool for working around the Docbee API's uneven default
field coverage across endpoints:

```php
// Only fetch the fields you actually need
$docs = $client->documents()->list(
    QueryBuilder::new()->fields(['id', 'modified', 'ticket', 'approved', 'billable'])
);
```

#### Default field sets, list vs. find

The Docbee API returns **different default field sets** for list endpoints (`GET /resource`)
and single-record endpoints (`GET /resource/{id}`).  Many fields, such as `modified`,
`ticket`, `approved`, `billable`, `invoiceNumber`: are absent from list responses unless
explicitly requested.  Without them, getter methods silently return `null`.

**`DocumentResource`**, **`InvoiceResource`**, the ticket and document message resources and
`messages()` address this automatically: they define a
`$defaultListFields` set that mirrors their `find()` field set.  Every call to `list()`,
`cursor()`, `listAll()`, `findModifiedSince()`, `findCreatedSince()`, or `search()` includes
these fields automatically, no extra configuration needed.

Every other resource requests all fields its DTO reads. An explicit field selection still takes
precedence, for example to keep a scan over many records small:

```php
// Only what the sync logic depends on
$changed = $client->tickets()->findModifiedSince(
    new DateTimeImmutable('-1 hour'),
    QueryBuilder::new()->fields(['id', 'modified', 'ticketStatus', 'erpReferenceNumber']),
);
```

> **Rule of thumb:** if a getter returns `null` unexpectedly on a list result, add that
> field name to a `QueryBuilder::fields([...])` call, or check whether the resource
> already defines `$defaultListFields` (see class docblock).

### Performance, Page Size (`pageSize()`)

`cursor()` fetches records in pages.  The **default page size is 100** (raised from 50).
For large datasets, request fewer round trips with `QueryBuilder::pageSize(N)`:

```php
// Document cursor: 500/page → 8 requests instead of 80 for 4 000 docs
// (live-measured: 4.4 s vs 8.4 s, pcs tenant 2026-05-23)
foreach ($client->documents()->cursor(QueryBuilder::new()->pageSize(500)) as $doc) { … }

// Invoice batch lookup: ticket-filtered, server-side, no full scan
// (live-measured: 0.16 s vs 13.5 s old scan for 3 documents, pcs tenant 2026-05-23)
$map = $client->invoices()->findByDocuments([$docId1, $docId2, $docId3]);
```

`pageSize()` is separate from `limit()`:
- `limit(N)`: max records returned by a single `list()` call; capped at 100 by `MAX_LIMIT`.
- `pageSize(N)`: chunk size used by `cursor()` for pagination; **not** capped (endpoint-specific).

> **⚠ Endpoint-specific server limits (live-verified 2026-05-23):**
> - `/invoice`: silently returns **0 items** for `limit > 100`. Keep `pageSize ≤ 100` for invoice scans.
> - `/docBeeDocument`: accepts at least 500 per page. `DocumentResource` uses 500 by default.
>
> `DocumentResource` automatically sets `$defaultPageSize = 500`.
> `InvoiceResource` keeps the safe default of 100.

### Benchmarks & realistic expectations

All figures below were measured live against the `pcs` tenant (≈ 3 829 invoice records,
≈ 4 000 documents, PHP 8.3, 2026-05-23).

| Operation | Before | After | Speed-up |
|---|---|---|---|
| `findByDocument($docId)` | ~13.5 s (full scan) | **0.15 s** (ticket filter) | **~90×** |
| `findByDocument($docId, $ticketId)` | - | **0.05 s** | n/a |
| `findByDocuments([3 ids])` | 13.5 s (1 scan) | **0.16 s** (ticket filter) | **~85×** |
| `findByTicket($ticketId)` | - | **0.07 s** | n/a |
| Invoice cursor (full, 3 829 records) | 22.5 s | **9.6 s** (page size 50→100) | 2.3× |
| Document cursor (full, 4 000 records) | 8.4 s | **4.4 s** (page size 50→500) | 1.9× |

**The document → invoice mapping no longer requires a full scan.** The `/invoice` endpoint
has no server-side filter for `docBeeDocument`, but it *does* honour the documented
`ticketIds` filter. Since every Invoice inherits its document's ticket, the library resolves
a document's invoice via its ticket, server-side, instead of scanning all invoices:

```php
// docId → InvoiceDTO map, all server-side filtered (≈ 150 ms regardless of tenant size)
$map = $client->invoices()->findByDocuments($docIds);
foreach ($docsToBill as $doc) {
    $invoice = $map[$doc->getId()] ?? null;
    if ($invoice !== null) {
        $client->invoices()->update($invoice->getId(), ['invoiceNumber' => $doc->getErpRef()]);
    }
}

// Single document, pass the ticket you already have to skip the document fetch (~50 ms)
$invoice = $client->invoices()->findByDocument($docId, $doc->getTicket());

// All invoices on a ticket (e.g. every billable Leistung of a Vorgang)
$invoices = $client->invoices()->findByTicket($ticketId);
```

> **Server-side filters, what works and what doesn't (live-verified):**
> - ✅ `/invoice?ticketIds=<id>` (and comma-separated `t1,t2,…`) → **honoured.** This is the
>   fast path used by `findByDocument()` / `findByDocuments()` / `findByTicket()`.
> - ✅ `/docBeeDocument?ids=<id1,id2,…>` → honoured (used to batch-resolve document tickets).
> - ❌ `/invoice?docBeeDocument-eq=<id>` (and `-in`, `docBeeDocumentId-eq`, plain forms) →
>   silently ignored; returns the full invoice set. Never relied upon.
> - ❌ `/docBeeDocument?customFields.<id>-eq=<value>` → silently ignored; returns all
>   documents. Custom-field-value lookups still require a customer-scoped scan
>   (`findByCustomFieldValue()`); prefer `findByTicket()` on the document side where possible.
>
> **Edge case:** a document with no ticket (a rare standalone Leistung) has no ticket to filter
> by, so `findByDocument()` / `findByDocuments()` fall back to the legacy full scan for those
> documents only, correctness is never sacrificed for speed.

---

## Resource-specific Methods

### Customers

> **Important, customer number vs. internal ID:** The number displayed next to the customer
> name in the Docbee UI (e.g. *"Testfirma 12355"*) is the **customer number**, a sequential
> display counter.  It is **not** the internal database ID used by the REST API.  Use
> `search()` to resolve a customer number to the internal ID.

```php
// Search by name OR customer number (the number shown in the Docbee UI header)
$customers  = $client->customers()->search('12355');     // finds by customer number
$customers  = $client->customers()->search('Testfirma'); // finds by name
$internalId = $customers[0]->getId();                    // e.g. 241957

// Full workflow: customer number → internal ID → contacts and locations
$customers  = $client->customers()->search('12355');
$internalId = $customers[0]->getId();
$contacts   = $client->customerContacts()->findByCustomer($internalId);
$locations  = $client->customerLocations()->findByCustomer($internalId);

// Find by ERP customer ID, throws NotFoundException if absent
$customer = $client->customers()->findByCustomerId('K-1001');

// Existence check during ERP import, returns null instead of throwing
$customer = $client->customers()->findOneByCustomerId('K-1001');
if ($customer !== null) {
    $internalId = $customer->getId(); // already exists in Docbee
}

$active = $client->customers()->findByCustomerStatus(1);

// Filter contacts or locations by a specific customer location
$contacts = $client->customerContacts()->findByCustomerLocation(3);
```

> **Note:** The Docbee API requires plain parameters (without `-eq` suffix) for several
> relation and scalar filters.  Always use the dedicated `findBy…()` methods rather than
> `list(QueryBuilder::new()->filterEq(…))` for the following:
> - `customerContacts` / `customerLocations`: `customer=<id>` (not `customer-eq=<id>`)
> - `customers`: `customerId=<id>` (not `customerId-eq=<id>`)
> - `tickets`: `customerContact=<id>` (not `customerContact-eq=<id>`)


### Tickets

```php
$tickets = $client->tickets()->findByCustomer(42);
$tickets = $client->tickets()->findByCustomer(42, ticketStatusId: 1);
$tickets = $client->tickets()->findByCustomerContact(7);   // all tickets for a contact
$tickets = $client->tickets()->findByCustomerLocation(3);  // all tickets for a location
$tickets = $client->tickets()->findByTicketStatus(1);
$tickets = $client->tickets()->findByReferenceNumber('REF-2024-001');
$tickets = $client->tickets()->findByOwner(5);

// Find tickets by ERP reference number, global search + exact-match filter (~0.8 s).
$tickets = $client->tickets()->findByErpReferenceNumber('WO-12345');

// Batch: resolve many order numbers at once → value => matching tickets
$map = $client->tickets()->findByErpReferenceNumbers(['4993', 'WO-12345']);
$ticket = $map['4993'][0] ?? null;

// Memory-efficient iteration over all non-closed tickets (auto-paginates)
foreach ($client->tickets()->iterateNonClosed($closedStatusId) as $ticket) {
    sync($ticket);
}

// Open tickets of a customer or a contact (status behaviour NORMAL or PAUSED)
$open = $client->tickets()->findOpenByCustomer(42);
$open = $client->tickets()->findOpenByCustomerContact(7);

// Is a single ticket open? NORMAL and PAUSED: true, CLOSED: false
if ($client->tickets()->isOpen($ticketId)) {
    // ...
}
```

> **Relation filters on `/ticket` use the plain parameter form.** `customer=`, `ticketStatus=`
> and `notTicketStatuses=` filter server-side; the operator forms `customer-eq=`,
> `ticketStatus-eq=` and `ticketStatus-neq=` are **silently ignored** and return unfiltered
> tickets (live-verified on 2026-11-05). `findByCustomer()`, `findByTicketStatus()` and
> `iterateNonClosed()` used the ignored forms until this was fixed. `owner-eq=` does filter.

> **Open tickets: `notClosed=true`.** `findOpenByCustomer()` and `findOpenByCustomerContact()`
> use the server-side list parameter `notClosed=true` with the plain `customer=` /
> `customerContact=` parameters, and load only `TicketResource::OPEN_TICKET_FIELDS`
> (`id, ticketNumber, description, ticketStatus, created, modified, customer, customerContact`).
> Live-verified on 2026-11-05 for every status that had tickets: `notClosed=true` keeps tickets
> whose status behaviour is `NORMAL` **or `PAUSED`** and drops `CLOSED` ones, so it agrees with
> `isOpen()`. The operator form `customer-eq=` is ignored by `/ticket` and was not used.
>
> **Tickets without a customer are allowed.** Checked once on 2026-11-05 with a script against
> the live tenant: `tickets()->create()` with only the required fields `description`,
> `priority` and `ticketStatus` (no `customer`) succeeded. The response carried only `id`,
> `ticketNumber` and `link`. Five seconds later status, tags and owner were unchanged and the
> ticket had no messages, so no rule-engine rule had acted on it; no active rule on that
> tenant matches a ticket without tags. Whether Docbee sent any e-mail cannot be seen through
> the API; none was expected, as the ticket had no owner and no customer. The ticket was
> deleted right afterwards.
>
> `isOpen()` makes two requests: the ticket with `fields=id,ticketStatus`, then the status
> with `fields=id,behaviour`. Without the explicit field list a ticket status comes back
> **without** `behaviour`. When the ticket has no status, or the status has an empty or
> unknown behaviour, `isOpen()` throws `UnknownTicketBehaviourException` instead of guessing.

> **Docbee API note, no server-side `erpReferenceNumber` filter exists.** `erpReferenceNumber`,
> `erpReferenceNumber-eq` and the plain form are all silently ignored on `/ticket`, and there is
> no usable `creatorSources=ERP` shortcut (ERP-referenced tickets are not necessarily
> ERP-*sourced*). `findByErpReferenceNumber()` therefore uses the global `GET /search/{value}`
> endpoint (candidate ticket IDs in ~0.7 s) → `GET /ticket?ids=…` → client-side exact match.
> Live-verified: ~0.8 s end-to-end on a 55 952-ticket tenant, versus ~2.5–4.8 s for the older
> `/ticket?search=` approach (~3–4× faster, identical results).

### Custom Fields

Custom fields in Docbee require a three-step provisioning workflow: define the field,
assign it to an entity type, then set values on individual records.

```php
use miralsoft\docbee\api\Resource\CustomFieldResource;

// List all fields by entity type
$leistungsFelder = $client->customFields()->findByParentType(
    CustomFieldResource::PARENT_TYPE_DOCBEE_DOCUMENT
);
$vorgangsFelder = $client->customFields()->findByParentType(
    CustomFieldResource::PARENT_TYPE_TICKET
);

$cf = $client->customFields()->ensureDefinition(
    name:       'weclappOrderItemId',     // label shown in the Docbee UI
    parentType: CustomFieldResource::PARENT_TYPE_DOCBEE_DOCUMENT,
    type:       CustomFieldResource::TYPE_SINGLELINE_TEXT,
);

// Assign to Leistungen global settings (idempotent, merge-safe)
$client->customFields()->ensureAssignedToDocument($cf->getId());

// Set a value on a document
$client->documents()->setCustomFieldValue($docId, $cf->getId(), 'WO-12345');

// Set multiple values at once
$client->documents()->setCustomFieldValues($docId, [
    $cf->getId()    => 'WO-12345',
    $otherCf->getId() => 'extra-value',
]);

// Read all stored values as a fieldId => value map
$values = $client->documents()->getCustomFieldValues($docId);
// e.g. [102 => 123, 104 => 'WO-12345']
$value = $client->documents()->getCustomFieldValue($docId, $cf->getId());

// Lightweight presence check (no values, just which fields are set)
$client->documents()->hasCustomFieldValue($docId, $cf->getId());  // true / false
$client->documents()->getCustomFieldIds($docId);                   // [101, 102, ...]
```

Available parent-type and field-type constants:

| Parent type | Constant |
|---|---|
| Leistung (service document) | `CustomFieldResource::PARENT_TYPE_DOCBEE_DOCUMENT` |
| Vorgang (ticket / process) | `CustomFieldResource::PARENT_TYPE_TICKET` |
| Customer | `CustomFieldResource::PARENT_TYPE_CUSTOMER` |
| Customer contact | `CustomFieldResource::PARENT_TYPE_CUSTOMER_CONTACT` |
| Customer location | `CustomFieldResource::PARENT_TYPE_CUSTOMER_LOCATION` |
| Material item | `CustomFieldResource::PARENT_TYPE_MATERIAL_ITEM` |

| Field type | Constant |
|---|---|
| Single-line text | `CustomFieldResource::TYPE_SINGLELINE_TEXT` |
| Multi-line text | `CustomFieldResource::TYPE_MULTILINE_TEXT` |
| Integer | `CustomFieldResource::TYPE_NUMBER_LONG` |
| Decimal | `CustomFieldResource::TYPE_NUMBER_DECIMAL` |
| Boolean | `CustomFieldResource::TYPE_BOOLEAN` |
| Date | `CustomFieldResource::TYPE_DATE` |
| Selection | `CustomFieldResource::TYPE_SELECTION` |

> **Note:** Custom field values are readable via `getCustomFieldValues()` which uses the
> `?fields=customFields.id,customFields.value` dot-notation.  The plain
> `?fields=customFields` form returns only IDs (used by `getCustomFieldIds()` for lightweight
> presence checks).

> **Document Templates:** `documents()` and `documentTemplates()` share the same CF
> definitions and the same assignment list.  `ensureAssignedToDocument()` covers both,
> see the [Document Templates](#document-templates) section for the full CF workflow.

### Document Tags

Documents carry a `tags` field (array of tag IDs, like tickets). The DTO exposes it via
`getTags()`, and `addTag()` / `removeTag()` manage it with a read-modify-write that
preserves the document's other tags. Both are **idempotent** (no request when there is
nothing to change).

```php
// Read
$tagIds = $client->documents()->find($docId)->getTags();   // e.g. [37, 50] or null

// Add a tag, keeping existing ones (no-op if already present)
$client->documents()->addTag($docId, 42);

// Remove a tag, keeping the rest (no-op if not present)
$client->documents()->removeTag($docId, 37);
```

> **Note:** Tags cannot be **deleted** through the API (`DELETE /tag/{id}` → HTTP 403);
> `removeTag()` only detaches a tag from a document, it does not delete the tag itself.

### Documents, Performance-Optimised Lookups

```php
// Find all documents linked to a specific ticket (uses the correct `ticketIds` param).
// ticket-eq= is silently ignored by the Docbee API and must NOT be used.
// Fast: server-side filter, typically < 1 s regardless of tenant size.
$docs = $client->documents()->findByTicket($ticketId);

// Find documents by ERP reference number (scoped to one customer, fields-only scan).
// No server-side filter exists; this performs a paginated scan with minimal payload.
$docs = $client->documents()->findByErpReferenceNumber($customerId, 'WO-12345');

// Find a document by a custom field value, N+1 eliminated.
// Fetches all docs for the customer with custom fields inline (one HTTP call per page).
// No server-side custom-field filter exists (confirmed, silently ignored).
$docs = $client->documents()->findByCustomFieldValue(
    customerId: 205023,
    fieldId:    104,         // e.g. weclappOrderItemId custom field
    value:      'WO-12345',
);
// With $defaultPageSize = 500: ~8 requests for 4 000 docs (4.4 s) vs 80 requests (8.4 s).

// Generator-based alternative for memory-efficient processing of large datasets:
foreach ($client->documents()->cursorWithCustomFields($customerId) as $doc) {
    $fields = $doc->getCustomFields() ?? [];  // list<CustomFieldValueDTO>
    foreach ($fields as $cf) {
        echo $cf->getId() . ' => ' . $cf->getValue() . "\n";
    }
}
```

> **Docbee API filter limitations (live-verified):**
> - `ticketIds=<id>` works server-side; `ticket-eq=<id>` is silently ignored (returns all docs).
> - `erpReferenceNumber-eq=` is ignored; document full-text search does not cover it, client-side scan only.
> - `customFields.<id>-eq=<value>` is silently ignored, client-side scan only.
> - `/findByExternalId/{val}` does **not** match `externalReferenceNumber`, `erpReferenceNumber`, or
>   `referenceNumber`: it searches an internal integration field.  Use custom fields as a unique key instead.

### Billing / Invoices

```php
// ── Finding the Invoice record for a document ─────────────────────────────────
// Each approved+billable document has exactly one Invoice record.
// Fast: resolves the document's ticket, then a server-side ticketIds filter (~150 ms).
$invoice = $client->invoices()->findByDocument($docId);

// ✓ Fastest single lookup: pass the ticket you already have to skip the document fetch (~50 ms)
$invoice = $client->invoices()->findByDocument($docId, $doc->getTicket());

// ✓ Batch lookup: ONE server-side ticketIds query for many documents
// live-measured: 0.16 s for 3 docs vs 13.5 s with the old full scan (pcs tenant)
$map = $client->invoices()->findByDocuments([$docId1, $docId2, $docId3]);
// $map is array<int, InvoiceDTO> keyed by document ID

// ✓ All invoices on a ticket (e.g. every billable Leistung of a Vorgang)
$invoices = $client->invoices()->findByTicket($ticketId);

// ── Setting the billing number (Abrechnungsnummer) ───────────────────────────
// invoices()->update() sets invoiceNumber AND transitions status OPEN → INVOICED.
$client->invoices()->update($invoice->getId(), ['invoiceNumber' => 'RE-2024-001']);

// ── Exporting billing PDFs ────────────────────────────────────────────────────
// Combined report (overview cover sheet + one detail page per Leistung): for ≥1 documents:
$pdf = $client->invoices()->exportPdfByIds($pdfLayoutId, $invoiceRecordIds);   // Sammelreport
$pdf = $client->invoices()->exportOverviewPdfByIds($pdfLayoutId, [$invoice->getId()]);

// Single Leistung as its "Leistungsnachweis" PDF, detail page only, NO overview cover sheet:
$pdf = $client->documents()->exportPdfById($docId);   // alias of documents()->preview($docId)
file_put_contents('leistungsnachweis.pdf', $pdf);     // %PDF, single page, no layout id needed

// ── Approved & billable documents ────────────────────────────────────────────
$docs = $client->documents()->findApprovedBillable($customerId);
$ids  = array_map(fn($d) => $d->getId(), $docs);
$csv  = $client->documents()->exportByIds($exportProfileId, $ids);
```

> **Single Leistung PDF vs. combined report:**
> - `documents()->exportPdfById($docId)` (= `documents()->preview($docId)`) → **one** document
>   rendered as its "Leistungsnachweis" detail page, **without** the overview cover. Maps to
>   `GET /docBeeDocument/{id}/preview`; no PDF layout id is needed (the endpoint uses the
>   document's own layout, a `pdfLayoutId` has no effect).
> - `invoices()->exportPdfByIds($pdfLayoutId, $invoiceIds)` → **combined** report with the
>   overview cover sheet + one detail page per Leistung. Use this for multi-document reports.
> - There is **no** `docBeeDocument/exportPdfByIds` endpoint (HTTP 404), and document export
>   profiles (`documents()->exportByIds()`) return **CSV**, not PDF.

> **Performance notes for invoice lookups:**
> - `findByDocument()` / `findByDocuments()` / `findByTicket()` use the server-side `ticketIds`
>   filter, no full scan. Resolving 3 documents dropped from ~13.5 s to ~0.16 s (90×, live-verified).
> - There is **no** server-side filter for `docBeeDocument` (all variants silently ignored), so
>   the library goes via the document's **ticket** instead. A document with no ticket falls back
>   to a full scan for that document only.
> - The `/invoice` endpoint silently returns **0 items** for `limit > 100` (live-verified bug).
>   `InvoiceResource` enforces `$defaultPageSize = 100` automatically for any fallback scan.

### Material Items

```php
// Find by number, O(n) full-catalogue scan (no server-side filter available).
// For production use with large catalogues, cache the result or build a number→id
// map at startup from a single listAll() call.
$item = $client->materialItems()->findByNumber('SW-1234');

// List only active (non-deactivated) items
$items = $client->materialItems()->findActive();
```

> **Note:** `GET /materialItem` supports only `deactivated`, `limit`, `offset`, `fields`,
> `changedSince`, `sortings`, and `tableSortings`: no `number`, `name`, or `search` filter
> exists (confirmed against OpenAPI spec 2025.3.0).

### Customer Contacts

```php
$contacts = $client->customerContacts()->findByCustomer($customerId);
$contacts = $client->customerContacts()->findByCustomerLocation($locationId);
$contacts = $client->customerContacts()->findByEmail('user@example.com');

// Exact phone lookup over mobile, telephone and telefax; any notation works
$contacts = $client->customerContacts()->findByPhone('+49 751 123456');
$contacts = $client->customerContacts()->findByPhone('0662 123456', defaultCountryCode: '43');

// Create with all name fields
$client->customerContacts()->create([
    'customer'   => $customerId,
    'name'       => 'Mustermann, Erika',  // display name, set explicitly
    'firstName'  => 'Erika',
    'lastName'   => 'Mustermann',
    'email'      => 'erika@example.com',
    'website'    => 'https://example.com',
]);

// Read firstName/lastName/website, must request explicitly (absent from default response)
$contact = $client->customerContacts()->find($id, fields: [
    'id', 'name', 'firstName', 'lastName', 'email', 'website',
]);
echo $contact->getFirstName();  // 'Erika'
echo $contact->getLastName();   // 'Mustermann'
echo $contact->getWebsite();    // 'https://example.com'
```

> **`name` vs. `firstName` / `lastName`:** These three fields are fully independent,
> Docbee does **not** auto-derive `name` from `firstName`/`lastName`, and updating
> the individual components does not change `name`.  Set all three explicitly.
> Confirmed by live roundtrip test.

> **Fields absent from default response:** `firstName`, `lastName`, and `website`
> are not included unless requested via `fields=`.  `name`, `email`, `customer`,
> and `id` are always present.

#### Finding contacts by phone number

`findByPhone()` returns every contact whose `mobile`, `telephone` or `telefax` is exactly the
given number. Several matches are normal (a switchboard number shared by several contacts).

- **Notation does not matter.** The argument and the stored values are compared after
  `PhoneNumberNormalizer::normalize()`: `(0)` after the country code is removed, `00` is the
  international prefix, a single leading `0` is replaced by `$defaultCountryCode` (default
  `49`), and everything but digits is dropped. `+49 (0) 751 / 12 34-56`, `0049 751 123456`,
  `0751 123456` and `49751123456` are the same number.
- **How it searches.** One full-text `search` with the number as international digits, paged
  with `cursor()`, then an exact client-side comparison, because the search also matches other
  fields. Live-verified on 2026-11-05: the international digits find contacts stored as
  `0751...` as well as `+49751...`; the number without country code and trunk zero finds
  nothing. Stored values containing separators did not occur on the tenant checked, so whether
  the server search finds them is unverified.
- **Second search for `(0)`.** The server compares digits only, so a contact stored as
  `+49 (0) 751 ...` is indexed as `490751...` and not found by `49751...` (live-verified on
  2026-11-06: only the form with the zero found it). When the number starts with the default
  country code, `findByPhone()` therefore runs a second search with the trunk zero kept. A
  German number costs two searches; a contact found by both is returned once.
- **No partial answers.** More than `PHONE_MAX_CANDIDATES` (200) candidates in one search throw
  `TooManyCandidatesException` instead of returning what was found so far. Numbers with
  fewer than 6 digits are rejected with `InvalidArgumentException`.
- **Narrow DTOs.** Results carry only `id, customer, customerLocation, name, mobile,
  telephone, telefax`; load the full record with `find()` if needed.

### Document Templates

```php
// Find by exact name (cursor scan, name-eq= is silently ignored by the Docbee API)
$tpl = $client->documentTemplates()->findByName('Wartungsprotokoll');

// Clone a template to create a new document
$client->documentTemplates()->clone($templateId);
```

#### Custom Fields on Document Templates

Document templates share CF definitions with regular documents, `parentType` is always
`PARENT_TYPE_DOCBEE_DOCUMENT` for both.  **`ensureAssignedToDocument()` is sufficient for
templates as well**: calling `ensureAssignedToDocumentTemplate()` is equivalent (it is an
alias).  Skipping the assignment call causes `setCustomFieldValue()` to return HTTP 200
silently without persisting the value, no error is raised.

```php
// 1. Define (idempotent)
$cf = $client->customFields()->ensureDefinition(
    name:       'weclappOrderItemId',
    parentType: CustomFieldResource::PARENT_TYPE_DOCBEE_DOCUMENT,   // always DOCBEE_DOCUMENT
    type:       CustomFieldResource::TYPE_SINGLELINE_TEXT,
);

// 2. Assign (do this once, covers both documents AND templates)
$client->customFields()->ensureAssignedToDocument($cf->getId());

// 3. Set / read on a specific template
$client->documentTemplates()->setCustomFieldValue($templateId, $cf->getId(), 'WO-12345');
$client->documentTemplates()->setCustomFieldValues($templateId, [
    $cf->getId() => 'WO-12345',
]);

$values = $client->documentTemplates()->getCustomFieldValues($templateId);
// e.g. [107 => 'WO-12345']
$value  = $client->documentTemplates()->getCustomFieldValue($templateId, $cf->getId());

$client->documentTemplates()->hasCustomFieldValue($templateId, $cf->getId()); // true/false
$client->documentTemplates()->getCustomFieldIds($templateId);                  // [107, ...]

// 4. Find templates by CF value (N+1-free cursor scan, inline CF data per page)
$templates = $client->documentTemplates()->findByCustomFieldValue(
    customerId: 205023,
    fieldId:    $cf->getId(),
    value:      'WO-12345',
);

// 5. Iterate all templates of a customer with CF values pre-loaded
foreach ($client->documentTemplates()->cursorWithCustomFields(205023) as $tpl) {
    foreach ($tpl->getCustomFields() ?? [] as $cfVal) {
        // $cfVal is CustomFieldValueDTO
        echo $cfVal->getId() . ' => ' . $cfVal->getValue() . "\n";
    }
}
```

> **Critical:** `setCustomFieldValue()` returns HTTP 200 and silently discards the value
> when the field has not been assigned via `ensureAssignedToDocument()` first.  Always
> call `ensureAssignedToDocument()` during provisioning.

> **Note:** `GET/PUT /docBeeDocumentTemplate/customFields` returns HTTP 400, the
> template-specific assignment endpoint does not exist.  Confirmed by live probe.

### Service Types

```php
// Find by exact name or article number (cursor scan, no server-side filter available)
$type = $client->serviceTypes()->findByName('Vor-Ort-Service');
$type = $client->serviceTypes()->findByNumber('1105');

// Deactivate a service type (use this instead of delete, see note below)
$client->serviceTypes()->update($id, ['deactivated' => true]);
```

> **Note:** `DELETE /serviceType/{id}` returns HTTP 403, service types cannot be
> deleted via the Docbee REST API regardless of token permissions.  Use
> `update($id, ['deactivated' => true])` to remove a type from active use instead.
> Custom field definitions (`customFields()->delete()`) are subject to the same
> restriction.

### Creating Documents from Templates

Two methods exist with different capabilities:

| Method | Ticket linkage | `erpReferenceNumber` | `billable` | Embedded tasks |
|---|---|---|---|---|
| `fromTemplate($tplId, $data)` | ✗ HTTP 400 | ✗ silently ignored | ✗ silently ignored | ✓ |
| `createFromTemplate($tplId, $overrides)` | ✓ | ✓ | ✓ | ✓ |

```php
// Simple case, customer only, no ticket link needed
$doc = $client->documents()->fromTemplate(4109, ['customer' => 205023]);

// Full case, with ticket, ERP reference, billable flag
$doc = $client->documents()->createFromTemplate(
    templateId: 4109,
    overrides: [
        'customer'           => 205023,
        'ticket'             => 261861,
        'erpReferenceNumber' => 'WO-12345',
        'billable'           => true,
    ],
);
```

`createFromTemplate()` fetches the full template payload via
`GET /docBeeDocumentTemplate/{id}/createPayloadForDocBeeDocument` (including embedded
task structure), merges `$overrides` on top, and creates the document in one call.

> **Note:** `fromTemplate()` uses `POST /docBeeDocument/fromTemplate` which only
> accepts `customer` from the payload.  Passing `ticket` to it causes HTTP 400;
> `erpReferenceNumber` and `billable` are silently discarded.

### Document Tasks

```php
$tasks = $client->docBeeDocumentTasks($docId)->list();

// Update description
$task = $client->docBeeDocumentTasks($docId)->updateDescription($taskId, 'New description');

// Check whether a task can be deleted (has no work logs, planning times, or materials)
$check = $client->docBeeDocumentTasks($docId)->canBeDeleted($taskId);
if ($check->canDelete()) {
    $client->docBeeDocumentTasks($docId)->delete($taskId);
} else {
    echo implode(', ', $check->getBlockers()); // e.g. "has 2 work log(s), has 1 material(s)"
}
```

### Document Task Materials

```php
$materials = $client->docBeeDocumentTaskMaterials($docId, $taskId)->list();

// Find a material entry by material item ID
$mat = $client->docBeeDocumentTaskMaterials($docId, $taskId)->findByMaterialItemId(55);

// Add or increment a material (idempotent, increments amount if already present)
$mat = $client->docBeeDocumentTaskMaterials($docId, $taskId)
    ->addOrIncrementByMaterialItemId(materialItemId: 55, quantity: 3.0);
```

### Comments / Messages (Kommentare)

Docbee calls comments "messages" in the REST API; the UI labels them "Kommentare".
Both tickets and documents support a comment thread.

#### Ticket comments

```php
$msgs = $client->ticketMessages($ticketId);

// Check for any activity (fast, fetches totalCount only)
if ($msgs->hasMessages()) {
    echo "Ticket has " . $msgs->countMessages() . " comment(s).";
}

// Iterate all comments
foreach ($msgs->cursor() as $msg) {
    echo $msg->getCreated() . '  ' . $msg->getSender() . ': ' . $msg->getContent();
}

// Add a public comment
$msg = $msgs->add('Will be fixed by Friday.');

// Add an internal note (visible to staff only)
$msg = $msgs->add('Kunde angerufen.', internal: true);

// Add with subject line
$msg = $msgs->add('See below.', subject: 'Update', internal: false);

// Attach uploaded files (IDs from files()->uploadContents() / uploadFromPath())
$file = $client->files()->uploadContents($oggBytes, 'voice-note.ogg', 'audio/ogg');
$msg  = $msgs->add('Voice note', internal: true, attachments: [$file->getId()]);

// Hidden message (left out of the normal message list)
$msg = $msgs->add('Raw import data', internal: true, hidden: true);

// Switch the ticket back to the default status while adding the message
$msg = $msgs->add('Customer replied.', internal: true, reopenTicket: true);

// List including hidden messages
$all = $msgs->listAll(QueryBuilder::new()->param('withHidden', 'true'));
```

`attachments`, `hidden` and `reopenTicket` are optional named arguments; leaving them out
sends exactly the same request as before.

**`reopenTicket`** adds `?reopenTicket=true` to the request. Live-verified on 2026-11-06:

- It switches the ticket to the tenant's **default status from any status**, not only from a
  closed one. Observed: "Geschlossen" (CLOSED), "Warte auf Kunde" and "In Bearbeitung"
  (NORMAL) and "Zurückgestellt" (PAUSED) all became "Offen". So a message with
  `reopenTicket: true` also resets a ticket someone is working on or has put on hold.
  Check `TicketResource::isOpen()` first when only closed tickets should be reopened.
- Without it, adding a message changes nothing, **even on a closed ticket**.
- The API does not say which status is the default; on the tenant checked it was "Offen".
- A status change can trigger rule-engine rules reacting to status changes.

**`hidden`**, live-verified on 2026-11-06: the flag is stored and returned (`find()` with the
field `hidden`). A hidden message is **left out of `list()`, `listAll()` and `cursor()`** and
not counted by `countMessages()` / `hasMessages()`; it is listed only with the query parameter
`withHidden=true`. In the Docbee UI a hidden message behaves like any other message (reply,
forward, attachments); it is shown only when "Versteckte Nachrichten anzeigen" is ticked in
the message thread, marked with a crossed-out eye. That makes it a fit for internal,
low-priority entries such as an import log.

> **Does a public message e-mail the customer? Unverified.** Whether `internal: false`
> sends an e-mail to the customer is decided by the tenant's configuration, presumably by
> the ticket status flag `sendCustomerMail`, and has **not** been tested. On the tenant
> checked on 2026-11-05 every ticket status had `sendCustomerMail=false`. Independently of
> that, rule-engine rules can e-mail people when a message is added (one rule there
> notifies the ticket owner). Use `internal: true` until you have checked your tenant.

#### Files and uploads

```php
$file = $client->files()->uploadContents($bytes, 'scan.pdf', 'application/pdf');
$file = $client->files()->uploadFromPath('/tmp/voice.ogg', mimeType: 'audio/ogg');
$bytes = $client->files()->download($file->getId());
```

Uploads are sent as `multipart/form-data` with a `file` part, as the API requires. The file
name is sanitised (path components, double quotes, backslashes and control characters such
as CR/LF are removed) because it ends up in a multipart header. A rate-limited upload (429)
is retried with the identical body; a 5xx is not retried.

> **Unreferenced uploads disappear.** Per the API specification an upload must be referenced
> (for example as a message attachment) within a reasonable time, otherwise Docbee deletes
> it. The API has **no** endpoint to delete an upload, so a file whose message is deleted is
> left to that clean-up.

Data that already arrives base64-encoded, or text, can be uploaded as JSON instead:

```php
$file = $client->files()->uploadBase64($base64FromWebhook, 'photo.jpg', 'image/jpeg');
$file = $client->files()->writeFile("Call log\n...", 'call-log.txt');   // text/plain by default
```

`uploadBase64()` checks that the data is valid base64 before sending. `writeFile()` accepts
plain text or base64; the API does not say how it tells them apart, so text that happens to be
valid base64 may be decoded. Use `uploadContents()` when the exact bytes matter.

Ticket comments support full CRUD: `list()`, `find()`, `add()`, `update()`, `delete()`. Ticket and
document comments are listed with every field of the record; without a field selection the
server returns only `id`, `subject` and `link`.

#### Document comments

```php
$msgs = $client->documentMessages($documentId);

// Check for any activity
if ($msgs->hasMessages()) {
    echo "Document has " . $msgs->countMessages() . " comment(s).";
}

// Iterate all comments
foreach ($msgs->cursor() as $msg) {
    echo $msg->getCreated() . '  ' . $msg->getSender() . ': ' . $msg->getContent();
}

// Add a comment
$msg = $msgs->add('Erledigt.');

// Add an internal comment
$msg = $msgs->add('Bitte nicht verrechnen.', internal: true);
```

> **API limitation:** `DocBeeDocumentMessage` supports only GET (list/single) and POST (add).
> `update()` and `delete()` inherited from `AbstractResource` are **not available** on this
> endpoint, calling them results in HTTP 404 or 405.  Use `TicketMessageResource` if full
> CRUD is required.

> **Note:** There is no message/comment endpoint for document tasks
> (`/docBeeDocumentTask/{id}/message`). The Docbee API spec does not expose this resource.

#### Originals and plain text

```php
foreach ($client->ticketMessages($ticketId)->cursor() as $msg) {
    $text = $msg->getPlainTextContent();   // content without HTML
    if ($msg->hasOriginal()) {             // e.g. a received e-mail
        $html = $client->ticketMessages($ticketId)->original($msg->getId());
    }
}
```

`original()` exists for ticket and document messages; for a message without an original
Docbee answers 404.

#### Message drafts

```php
// The same for documentMessageDrafts($documentId)
$drafts = $client->ticketMessageDrafts($ticketId);
$draft  = $drafts->create([
    'sendMode' => TicketMessageDraftDTO::SEND_MODE_POKE,   // POKE, RESPOND or FORWARD
    'content'  => '<p>Draft text</p>',
    'internal' => true,
]);
$drafts->update($draft->getId(), ['subject' => 'Update']);
$drafts->delete($draft->getId());
```

A draft is not sent by the API.

#### Outgoing message log

`messages()` lists the e-mails and SMS Docbee sent or tried to send:

```php
foreach ($client->messages()->failed() as $message) {      // delivery status ERROR
    echo $message->getSubject() . ': ' . $message->getComment();
    $client->messages()->resend($message->getId());          // queue it again
}

$recent = $client->messages()->list(QueryBuilder::new()->param('startDate', '2026-12-01'));
```

The log is read-only; `create()`, `update()` and `delete()` throw without sending a request.
`resend()` works only for failed messages. `sendMail()` sends an e-mail as before.

### Users

```php
$user = $client->users()->findByEmail('technician@company.com');
$all  = $client->users()->findActive();
```

---

## Webhooks

Docbee webhooks allow external systems to receive notifications when events occur.

### Available event types

| Constant | Event |
|----------|-------|
| `WebhookResource::TYPE_CREATE_DOCUMENT` | A new document is created |
| `WebhookResource::TYPE_CREATE_TICKET` | A new ticket is created |
| `WebhookResource::TYPE_EDIT_PROTOCOL` | A protocol is edited |
| `WebhookResource::TYPE_CREATE_TICKET_MESSAGE` | A message is added to a ticket |
| `WebhookResource::TYPE_EXECUTE_RULE_ENGINE` | The rule engine is executed |
| `WebhookResource::TYPE_CONTAINER` | Container event |

### Create a webhook

```php
use miralsoft\docbee\api\Resource\WebhookResource;

$webhook = $client->webhooks()->register(
    name:      'New Ticket Alert',
    type:      WebhookResource::TYPE_CREATE_TICKET,
    withEmail: true,
);

echo $webhook->getId();
```

### Generate a personalised link

```php
$link = $client->webhooks()->createLink(
    webhookId:          $webhook->getId(),
    ownerId:            1,   // required: user ID
    customerId:         42,  // optional
    customerLocationId: 3,   // optional
);

echo $link->getLink();
```

### Validate incoming webhook payloads

```php
use miralsoft\docbee\api\Util\WebhookValidator;

$body    = file_get_contents('php://input');
$payload = WebhookValidator::parseAndValidate($body);

WebhookValidator::validateType($payload['type']);

handleWebhook($payload['type'], $payload);
```

> ⚠ **Structure only, NOT authenticity.** Docbee provides no webhook signature/HMAC
> mechanism, so the validator cannot verify that a request actually came from Docbee,
> anyone who knows your receiver URL can submit a valid-looking payload. Mitigations:
> keep the receiver URL secret and unguessable (random token in the path), restrict by
> source IP where possible, and treat payload content as untrusted, re-fetch the
> referenced record via the API instead of trusting embedded data.

---

## Error Handling

All exceptions extend `DocbeeApiException`:

```php
use miralsoft\docbee\api\Exception\DocbeeApiException;
use miralsoft\docbee\api\Exception\AuthenticationException;
use miralsoft\docbee\api\Exception\NotFoundException;
use miralsoft\docbee\api\Exception\RateLimitException;
use miralsoft\docbee\api\Exception\ValidationException;
use miralsoft\docbee\api\Exception\ServerException;

try {
    $ticket = $client->tickets()->find(42);
} catch (NotFoundException $e) {
    echo "Not found: " . $e->getMessage();
} catch (AuthenticationException $e) {
    echo "Invalid token (HTTP " . $e->getStatusCode() . ")";
} catch (RateLimitException $e) {
    echo "Rate limit exceeded";
} catch (ValidationException $e) {
    echo "Bad request: " . $e->getMessage();
} catch (DocbeeApiException $e) {
    echo $e->getMessage();
}
```

> **Logging note:** `DocbeeApiException::getResponseBody()` carries the raw API response,
> which can contain customer data (names, addresses, ticket content). If your application
> logs exceptions verbatim, that content ends up in your logs. Consider logging only
> `getMessage()` + `getStatusCode()` + `getRequestUrl()` in production.
>
> `getRequestUrl()` is **redacted**: every query value except the structural parameters
> `fields`, `limit`, `offset`, `sortings`, `tableSortings` and `withSpecialItems` is replaced
> by `<redacted>` (`...?search=<redacted>&limit=50`), so search terms and filter values such as
> phone numbers or e-mail addresses never travel with an exception. Parameter names stay
> visible. The response body is **not** redacted and may echo submitted input.

### Exception hierarchy

```
DocbeeApiException
├── AuthenticationException          HTTP 401 / 403
├── NotFoundException                HTTP 404
├── RateLimitException               HTTP 429
├── ValidationException              HTTP 400 / 422
├── ServerException                  HTTP 5xx
├── ConnectionException              no response at all: DNS, refused, TLS, timeout
├── TooManyCandidatesException       a client-side verified lookup hit its candidate limit
└── UnknownTicketBehaviourException  isOpen() cannot tell open from closed
```

### Which failures to retry

| Exception | Retry? |
|---|---|
| `ConnectionException` | Yes, the request never reached the server or got no answer. For a POST, check whether the record was created before retrying. |
| `RateLimitException` | Later; the library already retried with back-off. |
| `ServerException` | Only idempotent requests (GET, PUT, DELETE); a POST may have been processed. |
| `TooManyCandidatesException`, `UnknownTicketBehaviourException` | No, the same request gives the same answer. |
| `ValidationException`, `AuthenticationException`, `NotFoundException` | No. |

`ConnectionException` no longer chains the underlying Guzzle exception as `getPrevious()`,
because its message ends with the full request URL including query values; the cURL error
number is part of the message instead.

---

## Logging

Pass any PSR-3 compatible logger to enable request logging:

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('docbee');
$logger->pushHandler(new StreamHandler('docbee.log'));

$client = new DocbeeClient(
    config: DocbeeConfig::fromEnv(),
    logger: $logger,
);
```

Each request is logged at `info` level as method, URL, status and duration. The URL is
redacted the same way as `DocbeeApiException::getRequestUrl()` (see Error Handling), so the
log contains no search terms or filter values.

---

## Working with DTOs

All API responses are returned as typed DTO objects:

```php
$customer = $client->customers()->find(42);
echo $customer->getName();
echo $customer->getCustomerId();

// Update, pass a data array to update()
$updated = $client->customers()->update(42, [
    'info' => 'Updated via API',
]);

// DTOs implement JsonSerializable
echo json_encode($customer); // serialises via toArray()
```

---

## API Compatibility Checking

A built-in tool compares the live Docbee OpenAPI specification against the PHP implementation and reports every discrepancy: missing fields, extra fields, type mismatches, deprecated fields, and unimplemented endpoints.

### Run a compatibility report

```bash
php bin/check-api-compat.php
```

### Save a snapshot (baseline for drift detection)

```bash
php bin/check-api-compat.php --save-snapshot
```

Once a snapshot exists, every subsequent run also shows **what changed in the API itself** since the snapshot was saved (new schemas, removed fields, new endpoints, deprecated operations).

### Save reports to files

```bash
# Human-readable text report
php bin/check-api-compat.php --output=var/api-compat/report.txt

# Machine-readable JSON report (useful for automated processing)
php bin/check-api-compat.php --json-output=var/api-compat/report.json

# Combined: update snapshot and save both formats
php bin/check-api-compat.php --save-snapshot \
    --output=var/api-compat/report.txt \
    --json-output=var/api-compat/report.json
```

### PHPUnit integration

The offline part (configuration and committed snapshot) runs in the unit suite (`ApiCompatibilityTest`). The comparison with the live specification runs in the opt-in integration suite (`ApiCompatibilityIntegrationTest`): if the specification is unreachable the test is **skipped**; if differences are found it is marked **incomplete** (never failed), so a specification drift does not break the build.

### Configuration

The spec URL and all paths are configured in `config/api-compat.php`.  This file is committed to the repository because the Docbee OpenAPI spec is publicly accessible.

---

## Development

**PHP 8.3+ is required** (the library uses typed class constants and `#[\Override]`).
Note that a default XAMPP/PHP 8.2 will refuse to install the dev dependencies, use a
PHP 8.3 or newer binary.

`composer.lock` is committed so that development and CI use the same tool versions; Composer
ignores it for projects that install the library.

```bash
composer install
composer check      # all checks: validate, PSR-12, PHPStan level 8, unit tests, audit
```

The individual checks are `composer cs` (PSR-12, `composer cs:fix` repairs), `composer analyse`
(PHPStan level 8, no baseline), `composer test` (unit suite) and `composer audit`. The rules for
contributions are in `CONTRIBUTING.md`, the release procedure in `RELEASING.md`.

### Continuous Integration

`.github/workflows/ci.yml` runs on every push and pull request: Composer validation, PSR-12,
PHPStan level 8, the unit suite and `composer audit` on **PHP 8.3, 8.4 and 8.5** against the lock
file, and the unit suite again with the newest and with the lowest dependency versions the
constraints allow. Integration tests are **not** run in CI (they need live credentials): run
them locally as described below.

## Testing

### Unit tests

```bash
composer install
composer test
```

### Integration tests (live API)

Integration tests make real HTTP requests to a Docbee tenant and verify that every resource and DTO works correctly against the live API.

**Setup:**

```bash
cp tests/.env.test.example tests/.env.test
# edit tests/.env.test and set DOCBEE_TENANT and DOCBEE_TOKEN
```

**Run:**

```bash
composer test:integration
# or
php vendor/bin/phpunit --testsuite Integration --testdox
```

**Behaviour:**

- If `tests/.env.test` is missing or `DOCBEE_TENANT` / `DOCBEE_TOKEN` are not set, every integration test is **automatically skipped**, the regular unit tests are never affected.
- HTTP 403 responses (feature not licensed or insufficient permissions) are converted to **skipped** tests.
- HTTP 404 responses **fail** the test: a 404 from a list endpoint means the library calls a path Docbee does not serve. Only lookups of a configured ID that may not exist skip on 404.
- Only read-only (GET) calls are made, live data is never modified.
- Optional env vars in `.env.test` unlock additional `find($id)` and sub-resource tests (see `tests/.env.test.example` for the full list).
- `DOCBEE_TEST_PHONE`, `DOCBEE_TEST_PHONE_OTHER_FORMAT` and `DOCBEE_TEST_PHONE_BRACKET_FORMAT` enable the `findByPhone()` tests; set one number stored as `0...`, one stored as `+49...` and one stored as `+49 (0) ...` to cover all three stored formats.

### Write tests (live API, opt-in)

There is no Docbee test system, so a small separate suite writes to the live tenant, guarded:

```bash
composer test:integration-write
```

- Runs only with `DOCBEE_ALLOW_WRITES=1`, `DOCBEE_WRITE_TEST_CUSTOMER_ID` and
  `DOCBEE_WRITE_TEST_TICKET_ID` in `tests/.env.test`; otherwise every test is skipped.
- Before writing, it checks that the test ticket belongs to the test customer, and stops
  otherwise.
- It writes only **internal** messages starting with `[API-TEST]` to the test ticket, and
  deletes every message it created, after checking prefix and customer again. The test ticket
  stays. Uploaded test files cannot be deleted through the API and are removed by Docbee once
  unreferenced.
- The `reopenTicket` test **changes the test ticket's status**: it closes the ticket, reopens
  it with a message and restores the original status afterwards. Rules reacting to status
  changes can fire for the test ticket.
- Use a customer that exists only in Docbee and only for these tests, and make yourself the
  test ticket's owner (a rule may e-mail the owner about new messages).
- Never part of `composer test`, `composer test:integration` or CI.

### Static analysis and coding standard

```bash
composer analyse   # PHPStan level 8
composer cs        # PSR-12
```

---

## License

MIT, see `LICENSE`.

"Docbee" is a trademark of its owner. This library is an independent project and is not made,
endorsed or supported by Docbee.
