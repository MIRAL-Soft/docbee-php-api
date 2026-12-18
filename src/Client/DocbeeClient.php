<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Client;

use GuzzleHttp\Client as GuzzleClient;
use miralsoft\docbee\api\Config\DocbeeConfig;
use miralsoft\docbee\api\Resource\AgreementCategoryResource;
use miralsoft\docbee\api\Resource\AgreementResource;
use miralsoft\docbee\api\Resource\AgreementTemplateResource;
use miralsoft\docbee\api\Resource\AwayReasonResource;
use miralsoft\docbee\api\Resource\AwayResource;
use miralsoft\docbee\api\Resource\CompanyDataResource;
use miralsoft\docbee\api\Resource\ConfidentialTagResource;
use miralsoft\docbee\api\Resource\ContingentResource;
use miralsoft\docbee\api\Resource\CostEstimationResource;
use miralsoft\docbee\api\Resource\CostEstimationTemplateResource;
use miralsoft\docbee\api\Resource\CustomColorResource;
use miralsoft\docbee\api\Resource\CustomFieldResource;
use miralsoft\docbee\api\Resource\CustomerContactResource;
use miralsoft\docbee\api\Resource\CustomerLocationResource;
use miralsoft\docbee\api\Resource\CustomerObjectResource;
use miralsoft\docbee\api\Resource\CustomerProfileResource;
use miralsoft\docbee\api\Resource\CustomerResource;
use miralsoft\docbee\api\Resource\CustomerStatusResource;
use miralsoft\docbee\api\Resource\CustomerUserResource;
use miralsoft\docbee\api\Resource\DailyClosingConfigResource;
use miralsoft\docbee\api\Resource\DashboardResource;
use miralsoft\docbee\api\Resource\DepartmentProfileResource;
use miralsoft\docbee\api\Resource\DepartmentResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentRecurrenceResource;
use miralsoft\docbee\api\Resource\DocBeeScriptResource;
use miralsoft\docbee\api\Resource\DocumentResource;
use miralsoft\docbee\api\Resource\DocumentTaskResource;
use miralsoft\docbee\api\Resource\DocumentTemplateResource;
use miralsoft\docbee\api\Resource\DueDateColorResource;
use miralsoft\docbee\api\Resource\EnvVariableResource;
use miralsoft\docbee\api\Resource\ErpCompanyResource;
use miralsoft\docbee\api\Resource\ErrorLogResource;
use miralsoft\docbee\api\Resource\ExportProfileResource;
use miralsoft\docbee\api\Resource\FileResource;
use miralsoft\docbee\api\Resource\InvoiceResource;
use miralsoft\docbee\api\Resource\MaterialItemResource;
use miralsoft\docbee\api\Resource\MessageTemplateResource;
use miralsoft\docbee\api\Resource\NoteResource;
use miralsoft\docbee\api\Resource\NotificationResource;
use miralsoft\docbee\api\Resource\ObjectCategoryResource;
use miralsoft\docbee\api\Resource\ObserverCategoryResource;
use miralsoft\docbee\api\Resource\ObserverTypeResource;
use miralsoft\docbee\api\Resource\ObserverUserResource;
use miralsoft\docbee\api\Resource\PaymentProfileResource;
use miralsoft\docbee\api\Resource\PdfLayoutResource;
use miralsoft\docbee\api\Resource\PermissionGroupResource;
use miralsoft\docbee\api\Resource\PresetProfileResource;
use miralsoft\docbee\api\Resource\PriorityResource;
use miralsoft\docbee\api\Resource\ProtocolResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateResource;
use miralsoft\docbee\api\Resource\QueueResource;
use miralsoft\docbee\api\Resource\RequestTypeResource;
use miralsoft\docbee\api\Resource\RuleEngineActionResource;
use miralsoft\docbee\api\Resource\RuleEngineTriggerResource;
use miralsoft\docbee\api\Resource\SelectionCategoryResource;
use miralsoft\docbee\api\Resource\ServiceProviderResource;
use miralsoft\docbee\api\Resource\ServiceProviderUserResource;
use miralsoft\docbee\api\Resource\ServiceTypeProfileResource;
use miralsoft\docbee\api\Resource\ServiceTypeResource;
use miralsoft\docbee\api\Resource\SkillResource;
use miralsoft\docbee\api\Resource\SlaProfileResource;
use miralsoft\docbee\api\Resource\TableConfigStorageResource;
use miralsoft\docbee\api\Resource\TagResource;
use miralsoft\docbee\api\Resource\TaskTemplateResource;
use miralsoft\docbee\api\Resource\TicketBoardProfileResource;
use miralsoft\docbee\api\Resource\TicketBoardResource;
use miralsoft\docbee\api\Resource\TicketCategoryResource;
use miralsoft\docbee\api\Resource\TicketLinkTypeResource;
use miralsoft\docbee\api\Resource\TicketMailParserConfigResource;
use miralsoft\docbee\api\Resource\TicketRecurrenceResource;
use miralsoft\docbee\api\Resource\TicketResource;
use miralsoft\docbee\api\Resource\TicketStatusResource;
use miralsoft\docbee\api\Resource\TicketTemplateResource;
use miralsoft\docbee\api\Resource\TimerResource;
use miralsoft\docbee\api\Resource\TimeRecordResource;
use miralsoft\docbee\api\Resource\TravelTypeResource;
use miralsoft\docbee\api\Resource\UserActivityResource;
use miralsoft\docbee\api\Resource\UserProfileResource;
use miralsoft\docbee\api\Resource\UserResource;
use miralsoft\docbee\api\Resource\WebhookResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentSiteConfigResource;
use miralsoft\docbee\api\Resource\WorkPipeResource;
use miralsoft\docbee\api\Resource\AiAgentFunctionResource;
use miralsoft\docbee\api\Resource\CalendarResource;
use miralsoft\docbee\api\Resource\ModuleResource;
use miralsoft\docbee\api\Resource\OAuthServerResource;
use miralsoft\docbee\api\Resource\OAuthServerClientResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateReactionTypeResource;
use miralsoft\docbee\api\Resource\ServerDataResource;
use miralsoft\docbee\api\Resource\UserOAuthGrantResource;
use miralsoft\docbee\api\Resource\AiResource;
use miralsoft\docbee\api\Resource\AuthResource;
use miralsoft\docbee\api\Resource\CalendarSiteConfigResource;
use miralsoft\docbee\api\Resource\CostEstimationSubTaskResource;
use miralsoft\docbee\api\Resource\CostEstimationSubTaskTemplateResource;
use miralsoft\docbee\api\Resource\CustomerLinkResource;
use miralsoft\docbee\api\Resource\CustomerSettingsResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentMapViewResource;
use miralsoft\docbee\api\Resource\DocBeeDocumentTemplateProfileResource;
use miralsoft\docbee\api\Resource\EmailAddressResource;
use miralsoft\docbee\api\Resource\EntryMappingResource;
use miralsoft\docbee\api\Resource\EntryStyleResource;
use miralsoft\docbee\api\Resource\ExportProfileFieldResource;
use miralsoft\docbee\api\Resource\GroupContainerResource;
use miralsoft\docbee\api\Resource\GroupResource;
use miralsoft\docbee\api\Resource\GroupStyleResource;
use miralsoft\docbee\api\Resource\MailParserConfigResource;
use miralsoft\docbee\api\Resource\MandantSettingsResource;
use miralsoft\docbee\api\Resource\MapViewFilterResource;
use miralsoft\docbee\api\Resource\MessageBucketResource;
use miralsoft\docbee\api\Resource\MisResource;
use miralsoft\docbee\api\Resource\MobileNumberResource;
use miralsoft\docbee\api\Resource\ObjectResource;
use miralsoft\docbee\api\Resource\ObserverCategoryObserverTypeResource;
use miralsoft\docbee\api\Resource\ObserverResource;
use miralsoft\docbee\api\Resource\PriceCalculationBehaviorResource;
use miralsoft\docbee\api\Resource\PriceResource;
use miralsoft\docbee\api\Resource\ProtocolMapViewResource;
use miralsoft\docbee\api\Resource\ProtocolSiteConfigResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateActionResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateConditionCollectionResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateConditionResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateEntryResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateProfileResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateReactionResource;
use miralsoft\docbee\api\Resource\ProtocolTemplateTypeResource;
use miralsoft\docbee\api\Resource\RangePlanningTemplateItemElementResource;
use miralsoft\docbee\api\Resource\RangePlanningTemplateItemResource;
use miralsoft\docbee\api\Resource\RangePlanningTemplateResource;
use miralsoft\docbee\api\Resource\ReportElementResource;
use miralsoft\docbee\api\Resource\ReportParameterResource;
use miralsoft\docbee\api\Resource\ReportResource;
use miralsoft\docbee\api\Resource\ReportTrackerResource;
use miralsoft\docbee\api\Resource\SchedulerSiteConfigResource;
use miralsoft\docbee\api\Resource\SearchResource;
use miralsoft\docbee\api\Resource\SystemStatusResource;
use miralsoft\docbee\api\Resource\TableConfigStorageFieldResource;
use miralsoft\docbee\api\Resource\TableConfigStorageFilterResource;
use miralsoft\docbee\api\Resource\TableConfigStorageSettingResource;
use miralsoft\docbee\api\Resource\TableConfigStorageTypeResource;
use miralsoft\docbee\api\Resource\TaskTemplateMaterialTemplateResource;
use miralsoft\docbee\api\Resource\TaskTemplatePlanningTimeTemplateResource;
use miralsoft\docbee\api\Resource\TaskTemplateProfileResource;
use miralsoft\docbee\api\Resource\TaskTemplateWorkLogTemplateResource;
use miralsoft\docbee\api\Resource\TicketInwardLinkResource;
use miralsoft\docbee\api\Resource\TicketMapViewResource;
use miralsoft\docbee\api\Resource\TicketOutwardLinkResource;
use miralsoft\docbee\api\Resource\TicketReminderResource;
use miralsoft\docbee\api\Resource\TicketSiteConfigResource;
use miralsoft\docbee\api\Resource\TicketTemplateProfileResource;
use miralsoft\docbee\api\Resource\UsageStatisticsResource;
use miralsoft\docbee\api\Resource\UserAccessTokenResource;
use miralsoft\docbee\api\Resource\UserAndQueueResource;
use miralsoft\docbee\api\Resource\WorkingHolidayResource;
use Psr\Log\LoggerInterface;

/**
 * Main entry point for the Docbee PHP API library.
 *
 * Instantiate this class with a {@see DocbeeConfig} and access all resources
 * via typed accessor methods. Each accessor lazily creates a resource instance
 * on first call and caches it for the lifetime of the client.
 *
 * ## Quick start
 *
 * ```php
 * use miralsoft\docbee\api\Client\DocbeeClient;
 * use miralsoft\docbee\api\Config\DocbeeConfig;
 *
 * $client = new DocbeeClient(new DocbeeConfig(
 *     tenant: 'mycompany',
 *     token:  'your-api-token',
 * ));
 *
 * // Create a ticket
 * $ticket = $client->tickets()->create([
 *     'title'    => 'Printer not working',
 *     'customer' => 42,
 *     'priority' => 1,
 * ]);
 *
 * // Delta-sync: load everything changed in the last 5 minutes
 * $since   = new DateTimeImmutable('-5 minutes');
 * $tickets = $client->tickets()->findModifiedSince($since);
 * ```
 */
final class DocbeeClient
{
    private readonly HttpClient $http;

    // ── Lazily-initialised resource instances ──────────────────────────────────
    private ?AgreementResource $agreements           = null;
    private ?AgreementCategoryResource $agreementCategories  = null;
    private ?AgreementTemplateResource $agreementTemplates   = null;
    private ?AwayResource $away                 = null;
    private ?AwayReasonResource $awayReasons          = null;
    private ?CompanyDataResource $companyData          = null;
    private ?ConfidentialTagResource $confidentialTags     = null;
    private ?ContingentResource $contingents          = null;
    private ?CostEstimationResource $costEstimations      = null;
    private ?CostEstimationTemplateResource $costEstimationTemplates = null;
    private ?CustomColorResource $customColors         = null;
    private ?CustomFieldResource $customFields         = null;
    private ?CustomerResource $customers            = null;
    private ?CustomerContactResource $customerContacts     = null;
    private ?CustomerLocationResource $customerLocations    = null;
    private ?CustomerObjectResource $customerObjects      = null;
    private ?CustomerProfileResource $customerProfiles     = null;
    private ?CustomerStatusResource $customerStatuses     = null;
    private ?CustomerUserResource $customerUsers        = null;
    private ?DailyClosingConfigResource $dailyClosingConfigs  = null;
    private ?DashboardResource $dashboards           = null;
    private ?DepartmentResource $departments          = null;
    private ?DepartmentProfileResource $departmentProfiles   = null;
    private ?DocBeeDocumentRecurrenceResource $documentRecurrences = null;
    private ?DocBeeScriptResource $docBeeScripts        = null;
    private ?DocumentResource $documents            = null;
    private ?DocumentTaskResource $documentTasks        = null;
    private ?DocumentTemplateResource $documentTemplates    = null;
    private ?DueDateColorResource $dueDateColors        = null;
    private ?EnvVariableResource $envVariables         = null;
    private ?ErpCompanyResource $erpCompanies         = null;
    private ?ErrorLogResource $errorLogs            = null;
    private ?ExportProfileResource $exportProfiles       = null;
    private ?FileResource $files                = null;
    private ?InvoiceResource $invoices             = null;
    private ?MaterialItemResource $materialItems        = null;
    private ?MessageTemplateResource $messageTemplates     = null;
    private ?NoteResource $notes                = null;
    private ?NotificationResource $notifications        = null;
    private ?ObjectCategoryResource $objectCategories     = null;
    private ?ObserverCategoryResource $observerCategories   = null;
    private ?ObserverTypeResource $observerTypes        = null;
    private ?ObserverUserResource $observerUsers        = null;
    private ?PaymentProfileResource $paymentProfiles      = null;
    private ?PdfLayoutResource $pdfLayouts           = null;
    private ?PermissionGroupResource $permissionGroups     = null;
    private ?PresetProfileResource $presetProfiles       = null;
    private ?PriorityResource $priorities           = null;
    private ?ProtocolResource $protocols            = null;
    private ?ProtocolTemplateResource $protocolTemplates    = null;
    private ?QueueResource $queues               = null;
    private ?RequestTypeResource $requestTypes         = null;
    private ?RuleEngineActionResource $ruleEngineActions    = null;
    private ?RuleEngineTriggerResource $ruleEngineTriggers   = null;
    private ?SelectionCategoryResource $selectionCategories  = null;
    private ?ServiceProviderResource $serviceProviders     = null;
    private ?ServiceProviderUserResource $serviceProviderUsers = null;
    private ?ServiceTypeResource $serviceTypes         = null;
    private ?ServiceTypeProfileResource $serviceTypeProfiles  = null;
    private ?SkillResource $skills               = null;
    private ?SlaProfileResource $slaProfiles          = null;
    private ?TableConfigStorageResource $tableConfigStorages  = null;
    private ?TagResource $tags                 = null;
    private ?TaskTemplateResource $taskTemplates        = null;
    private ?TicketResource $tickets              = null;
    private ?TicketBoardResource $ticketBoards         = null;
    private ?TicketBoardProfileResource $ticketBoardProfiles  = null;
    private ?TicketCategoryResource $ticketCategories     = null;
    private ?TicketLinkTypeResource $ticketLinkTypes      = null;
    private ?TicketMailParserConfigResource $ticketMailParserConfigs = null;
    private ?TicketRecurrenceResource $ticketRecurrences    = null;
    private ?TicketStatusResource $ticketStatuses       = null;
    private ?TicketTemplateResource $ticketTemplates      = null;
    private ?TimerResource $timers               = null;
    private ?TimeRecordResource $timeRecords          = null;
    private ?TravelTypeResource $travelTypes          = null;
    private ?UserResource $users                = null;
    private ?UserActivityResource $userActivities       = null;
    private ?UserProfileResource $userProfiles         = null;
    private ?WebhookResource $webhooks             = null;
    private ?WorkPipeResource $workPipes            = null;
    private ?DocBeeDocumentSiteConfigResource $docBeeDocumentSiteConfig = null;
    private ?AiAgentFunctionResource $aiAgentFunctions = null;
    private ?CalendarResource $calendar = null;
    private ?ModuleResource $modules = null;
    private ?OAuthServerResource $oauthServer = null;
    private ?OAuthServerClientResource $oauthServerClients = null;
    private ?ProtocolTemplateReactionTypeResource $protocolTemplateReactionTypes = null;
    private ?ServerDataResource $serverData = null;
    private ?UserOAuthGrantResource $userOAuthGrants = null;
    private ?AiResource $ai = null;
    private ?AuthResource $auth = null;
    private ?CalendarSiteConfigResource $calendarSiteConfig = null;
    private ?CustomerSettingsResource $customerSettings = null;
    private ?DocBeeDocumentMapViewResource $documentMapViews = null;
    private ?DocBeeDocumentTemplateProfileResource $documentTemplateProfiles = null;
    private ?EmailAddressResource $emailAddresses = null;
    private ?MailParserConfigResource $mailParserConfigs = null;
    private ?MandantSettingsResource $mandantSettings = null;
    private ?MessageBucketResource $messageBuckets = null;
    private ?MisResource $mis = null;
    private ?MobileNumberResource $mobileNumbers = null;
    private ?ObjectResource $objects = null;
    private ?ObserverResource $observers = null;
    private ?ProtocolMapViewResource $protocolMapViews = null;
    private ?ProtocolSiteConfigResource $protocolSiteConfig = null;
    private ?ProtocolTemplateEntryResource $protocolTemplateEntries = null;
    private ?ProtocolTemplateProfileResource $protocolTemplateProfiles = null;
    private ?ProtocolTemplateTypeResource $protocolTemplateTypes = null;
    private ?RangePlanningTemplateResource $rangePlanningTemplates = null;
    private ?ReportResource $reports = null;
    private ?ReportTrackerResource $reportTrackers = null;
    private ?SchedulerSiteConfigResource $schedulerSiteConfig = null;
    private ?SearchResource $search = null;
    private ?SystemStatusResource $systemStatus = null;
    private ?TableConfigStorageSettingResource $tableConfigStorageSettings = null;
    private ?TableConfigStorageTypeResource $tableConfigStorageTypes = null;
    private ?TaskTemplateProfileResource $taskTemplateProfiles = null;
    private ?TicketMapViewResource $ticketMapViews = null;
    private ?TicketSiteConfigResource $ticketSiteConfig = null;
    private ?TicketTemplateProfileResource $ticketTemplateProfiles = null;
    private ?UsageStatisticsResource $usageStatistics = null;
    private ?UserAccessTokenResource $userAccessTokens = null;
    private ?UserAndQueueResource $usersAndQueues = null;
    private ?WorkingHolidayResource $workingHolidays = null;

    /**
     * @param DocbeeConfig         $config An immutable configuration object.
     * @param GuzzleClient|null    $guzzle Optional custom Guzzle client (useful for testing).
     * @param LoggerInterface|null $logger Optional PSR-3 logger for request logging.
     */
    public function __construct(
        DocbeeConfig $config,
        ?GuzzleClient $guzzle = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->http = new HttpClient($config, $guzzle, $logger);
    }

    // ── Resource accessors ─────────────────────────────────────────────────────

    /** Returns the read-only catalogue of functions an AI agent can be allowed to call. */
    public function aiAgentFunctions(): AiAgentFunctionResource
    {
        return $this->aiAgentFunctions ??= new AiAgentFunctionResource($this->http);
    }

    /** Returns the calendar operations. */
    public function calendar(): CalendarResource
    {
        return $this->calendar ??= new CalendarResource($this->http);
    }

    /** Returns the module settings resource handler. */
    public function modules(): ModuleResource
    {
        return $this->modules ??= new ModuleResource($this->http);
    }

    /** Returns the pending authorization requests of the OAuth authorization server. */
    public function oauthServer(): OAuthServerResource
    {
        return $this->oauthServer ??= new OAuthServerResource($this->http);
    }

    /** Returns the trusted applications of the OAuth authorization server. */
    public function oauthServerClients(): OAuthServerClientResource
    {
        return $this->oauthServerClients ??= new OAuthServerClientResource($this->http);
    }

    /** Returns the read-only catalogue of protocol template reaction types. */
    public function protocolTemplateReactionTypes(): ProtocolTemplateReactionTypeResource
    {
        return $this->protocolTemplateReactionTypes ??= new ProtocolTemplateReactionTypeResource($this->http);
    }

    /** Returns the version data of the running Docbee server. */
    public function serverData(): ServerDataResource
    {
        return $this->serverData ??= new ServerDataResource($this->http);
    }

    /** Returns the applications the current user connected through OAuth. */
    public function userOAuthGrants(): UserOAuthGrantResource
    {
        return $this->userOAuthGrants ??= new UserOAuthGrantResource($this->http);
    }

    /** Returns the agreement resource handler. */
    public function agreements(): AgreementResource
    {
        return $this->agreements ??= new AgreementResource($this->http);
    }

    /** Returns the agreement category resource handler. */
    public function agreementCategories(): AgreementCategoryResource
    {
        return $this->agreementCategories ??= new AgreementCategoryResource($this->http);
    }

    /** Returns the agreement template resource handler. */
    public function agreementTemplates(): AgreementTemplateResource
    {
        return $this->agreementTemplates ??= new AgreementTemplateResource($this->http);
    }

    /** Returns the away resource handler. */
    public function away(): AwayResource
    {
        return $this->away ??= new AwayResource($this->http);
    }

    /** Returns the away reason resource handler. */
    public function awayReasons(): AwayReasonResource
    {
        return $this->awayReasons ??= new AwayReasonResource($this->http);
    }

    /** Returns the company data resource handler. */
    public function companyData(): CompanyDataResource
    {
        return $this->companyData ??= new CompanyDataResource($this->http);
    }

    /** Returns the confidential tag resource handler. */
    public function confidentialTags(): ConfidentialTagResource
    {
        return $this->confidentialTags ??= new ConfidentialTagResource($this->http);
    }

    /** Returns the contingent resource handler. */
    public function contingents(): ContingentResource
    {
        return $this->contingents ??= new ContingentResource($this->http);
    }

    /** Returns the cost estimation resource handler. */
    public function costEstimations(): CostEstimationResource
    {
        return $this->costEstimations ??= new CostEstimationResource($this->http);
    }

    /** Returns the cost estimation template resource handler. */
    public function costEstimationTemplates(): CostEstimationTemplateResource
    {
        return $this->costEstimationTemplates ??= new CostEstimationTemplateResource($this->http);
    }

    /** Returns the custom color resource handler. */
    public function customColors(): CustomColorResource
    {
        return $this->customColors ??= new CustomColorResource($this->http);
    }

    /** Returns the custom field resource handler. */
    public function customFields(): CustomFieldResource
    {
        return $this->customFields ??= new CustomFieldResource($this->http);
    }

    /** Returns the customer resource handler. */
    public function customers(): CustomerResource
    {
        return $this->customers ??= new CustomerResource($this->http);
    }

    /** Returns the customer contact resource handler. */
    public function customerContacts(): CustomerContactResource
    {
        return $this->customerContacts ??= new CustomerContactResource($this->http);
    }

    /** Returns the customer location resource handler. */
    public function customerLocations(): CustomerLocationResource
    {
        return $this->customerLocations ??= new CustomerLocationResource($this->http);
    }

    /** Returns the customer object resource handler. */
    public function customerObjects(): CustomerObjectResource
    {
        return $this->customerObjects ??= new CustomerObjectResource($this->http);
    }

    /** Returns the customer profile resource handler. */
    public function customerProfiles(): CustomerProfileResource
    {
        return $this->customerProfiles ??= new CustomerProfileResource($this->http);
    }

    /** Returns the customer status resource handler. */
    public function customerStatuses(): CustomerStatusResource
    {
        return $this->customerStatuses ??= new CustomerStatusResource($this->http);
    }

    /** Returns the customer user resource handler. */
    public function customerUsers(): CustomerUserResource
    {
        return $this->customerUsers ??= new CustomerUserResource($this->http);
    }

    /** Returns the daily closing config resource handler. */
    public function dailyClosingConfigs(): DailyClosingConfigResource
    {
        return $this->dailyClosingConfigs ??= new DailyClosingConfigResource($this->http);
    }

    /** Returns the dashboard resource handler. */
    public function dashboards(): DashboardResource
    {
        return $this->dashboards ??= new DashboardResource($this->http);
    }

    /** Returns the department resource handler. */
    public function departments(): DepartmentResource
    {
        return $this->departments ??= new DepartmentResource($this->http);
    }

    /** Returns the department profile resource handler. */
    public function departmentProfiles(): DepartmentProfileResource
    {
        return $this->departmentProfiles ??= new DepartmentProfileResource($this->http);
    }

    /** Returns the document recurrence resource handler. */
    public function documentRecurrences(): DocBeeDocumentRecurrenceResource
    {
        return $this->documentRecurrences ??= new DocBeeDocumentRecurrenceResource($this->http);
    }

    /** Returns the DocBee script resource handler. */
    public function docBeeScripts(): DocBeeScriptResource
    {
        return $this->docBeeScripts ??= new DocBeeScriptResource($this->http);
    }

    /** Returns the document (protocol) resource handler. */
    public function documents(): DocumentResource
    {
        return $this->documents ??= new DocumentResource($this->http);
    }

    /** Returns the document task resource handler. */
    public function documentTasks(): DocumentTaskResource
    {
        return $this->documentTasks ??= new DocumentTaskResource($this->http);
    }

    /** Returns the document template resource handler. */
    public function documentTemplates(): DocumentTemplateResource
    {
        return $this->documentTemplates ??= new DocumentTemplateResource($this->http);
    }

    /** Returns the due date color resource handler. */
    public function dueDateColors(): DueDateColorResource
    {
        return $this->dueDateColors ??= new DueDateColorResource($this->http);
    }

    /** Returns the environment variable resource handler. */
    public function envVariables(): EnvVariableResource
    {
        return $this->envVariables ??= new EnvVariableResource($this->http);
    }

    /** Returns the ERP company resource handler. */
    public function erpCompanies(): ErpCompanyResource
    {
        return $this->erpCompanies ??= new ErpCompanyResource($this->http);
    }

    /** Returns the error log resource handler. */
    public function errorLogs(): ErrorLogResource
    {
        return $this->errorLogs ??= new ErrorLogResource($this->http);
    }

    /** Returns the export profile resource handler. */
    public function exportProfiles(): ExportProfileResource
    {
        return $this->exportProfiles ??= new ExportProfileResource($this->http);
    }

    /** Returns the file resource handler (upload, download). */
    public function files(): FileResource
    {
        return $this->files ??= new FileResource($this->http);
    }

    /** Returns the invoice resource handler. */
    public function invoices(): InvoiceResource
    {
        return $this->invoices ??= new InvoiceResource($this->http);
    }

    /** Returns the material item resource handler. */
    public function materialItems(): MaterialItemResource
    {
        return $this->materialItems ??= new MaterialItemResource($this->http);
    }

    /** Returns the message template resource handler. */
    public function messageTemplates(): MessageTemplateResource
    {
        return $this->messageTemplates ??= new MessageTemplateResource($this->http);
    }

    /** Returns the note resource handler. */
    public function notes(): NoteResource
    {
        return $this->notes ??= new NoteResource($this->http);
    }

    /** Returns the notification resource handler. */
    public function notifications(): NotificationResource
    {
        return $this->notifications ??= new NotificationResource($this->http);
    }

    /** Returns the object category resource handler. */
    public function objectCategories(): ObjectCategoryResource
    {
        return $this->objectCategories ??= new ObjectCategoryResource($this->http);
    }

    /** Returns the observer category resource handler. */
    public function observerCategories(): ObserverCategoryResource
    {
        return $this->observerCategories ??= new ObserverCategoryResource($this->http);
    }

    /**
     * @deprecated Docbee has no `observerType` endpoint; this method always throws. Use
     *             {@see observerCategoryObserverTypes()}.
     * @throws \BadMethodCallException always.
     */
    #[\Deprecated(message: 'Docbee has no observerType endpoint; use observerCategoryObserverTypes()', since: '2.1.0')]
    public function observerTypes(): ObserverTypeResource
    {
        return $this->observerTypes ??= new ObserverTypeResource($this->http);
    }

    /** Returns the observer user resource handler. */
    public function observerUsers(): ObserverUserResource
    {
        return $this->observerUsers ??= new ObserverUserResource($this->http);
    }

    /** Returns the payment profile resource handler. */
    public function paymentProfiles(): PaymentProfileResource
    {
        return $this->paymentProfiles ??= new PaymentProfileResource($this->http);
    }

    /** Returns the PDF layout resource handler. */
    public function pdfLayouts(): PdfLayoutResource
    {
        return $this->pdfLayouts ??= new PdfLayoutResource($this->http);
    }

    /** Returns the permission group resource handler. */
    public function permissionGroups(): PermissionGroupResource
    {
        return $this->permissionGroups ??= new PermissionGroupResource($this->http);
    }

    /** Returns the preset profile resource handler. */
    public function presetProfiles(): PresetProfileResource
    {
        return $this->presetProfiles ??= new PresetProfileResource($this->http);
    }

    /** Returns the priority resource handler. */
    public function priorities(): PriorityResource
    {
        return $this->priorities ??= new PriorityResource($this->http);
    }

    /** Returns the protocol resource handler. */
    public function protocols(): ProtocolResource
    {
        return $this->protocols ??= new ProtocolResource($this->http);
    }

    /** Returns the protocol template resource handler. */
    public function protocolTemplates(): ProtocolTemplateResource
    {
        return $this->protocolTemplates ??= new ProtocolTemplateResource($this->http);
    }

    /** Returns the queue resource handler. */
    public function queues(): QueueResource
    {
        return $this->queues ??= new QueueResource($this->http);
    }

    /**
     * @deprecated Docbee has no `requestType` endpoint; this method always throws.
     * @throws \BadMethodCallException always.
     */
    #[\Deprecated(message: 'Docbee has no requestType endpoint', since: '2.1.0')]
    public function requestTypes(): RequestTypeResource
    {
        return $this->requestTypes ??= new RequestTypeResource($this->http);
    }

    /** Returns the rule engine action resource handler. */
    public function ruleEngineActions(): RuleEngineActionResource
    {
        return $this->ruleEngineActions ??= new RuleEngineActionResource($this->http);
    }

    /** Returns the read-only catalogue of rule engine triggers and their reaction types. */
    public function ruleEngineTriggers(): RuleEngineTriggerResource
    {
        return $this->ruleEngineTriggers ??= new RuleEngineTriggerResource($this->http);
    }

    /** Returns the selection category resource handler. */
    public function selectionCategories(): SelectionCategoryResource
    {
        return $this->selectionCategories ??= new SelectionCategoryResource($this->http);
    }

    /** Returns the service provider resource handler. */
    public function serviceProviders(): ServiceProviderResource
    {
        return $this->serviceProviders ??= new ServiceProviderResource($this->http);
    }

    /** Returns the service provider user resource handler. */
    public function serviceProviderUsers(): ServiceProviderUserResource
    {
        return $this->serviceProviderUsers ??= new ServiceProviderUserResource($this->http);
    }

    /** Returns the service type resource handler. */
    public function serviceTypes(): ServiceTypeResource
    {
        return $this->serviceTypes ??= new ServiceTypeResource($this->http);
    }

    /** Returns the service type profile resource handler. */
    public function serviceTypeProfiles(): ServiceTypeProfileResource
    {
        return $this->serviceTypeProfiles ??= new ServiceTypeProfileResource($this->http);
    }

    /** Returns the skill resource handler. */
    public function skills(): SkillResource
    {
        return $this->skills ??= new SkillResource($this->http);
    }

    /** Returns the SLA profile resource handler. */
    public function slaProfiles(): SlaProfileResource
    {
        return $this->slaProfiles ??= new SlaProfileResource($this->http);
    }

    /** Returns the table config storage resource handler. */
    public function tableConfigStorages(): TableConfigStorageResource
    {
        return $this->tableConfigStorages ??= new TableConfigStorageResource($this->http);
    }

    /** Returns the tag resource handler. */
    public function tags(): TagResource
    {
        return $this->tags ??= new TagResource($this->http);
    }

    /** Returns the task template resource handler. */
    public function taskTemplates(): TaskTemplateResource
    {
        return $this->taskTemplates ??= new TaskTemplateResource($this->http);
    }

    /** Returns the ticket resource handler. */
    public function tickets(): TicketResource
    {
        return $this->tickets ??= new TicketResource($this->http);
    }

    /** Returns the ticket board resource handler. */
    public function ticketBoards(): TicketBoardResource
    {
        return $this->ticketBoards ??= new TicketBoardResource($this->http);
    }

    /** Returns the ticket board profile resource handler. */
    public function ticketBoardProfiles(): TicketBoardProfileResource
    {
        return $this->ticketBoardProfiles ??= new TicketBoardProfileResource($this->http);
    }

    /** Returns the ticket category resource handler. */
    public function ticketCategories(): TicketCategoryResource
    {
        return $this->ticketCategories ??= new TicketCategoryResource($this->http);
    }

    /** Returns the ticket link type resource handler. */
    public function ticketLinkTypes(): TicketLinkTypeResource
    {
        return $this->ticketLinkTypes ??= new TicketLinkTypeResource($this->http);
    }

    /** Returns the ticket mail parser config resource handler. */
    public function ticketMailParserConfigs(): TicketMailParserConfigResource
    {
        return $this->ticketMailParserConfigs ??= new TicketMailParserConfigResource($this->http);
    }

    /** Returns the ticket recurrence resource handler. */
    public function ticketRecurrences(): TicketRecurrenceResource
    {
        return $this->ticketRecurrences ??= new TicketRecurrenceResource($this->http);
    }

    /** Returns the ticket status resource handler. */
    public function ticketStatuses(): TicketStatusResource
    {
        return $this->ticketStatuses ??= new TicketStatusResource($this->http);
    }

    /** Returns the ticket template resource handler. */
    public function ticketTemplates(): TicketTemplateResource
    {
        return $this->ticketTemplates ??= new TicketTemplateResource($this->http);
    }

    /** Returns the timer resource handler. */
    public function timers(): TimerResource
    {
        return $this->timers ??= new TimerResource($this->http);
    }

    /** Returns the time record resource handler. */
    public function timeRecords(): TimeRecordResource
    {
        return $this->timeRecords ??= new TimeRecordResource($this->http);
    }

    /** Returns the travel type resource handler. */
    public function travelTypes(): TravelTypeResource
    {
        return $this->travelTypes ??= new TravelTypeResource($this->http);
    }

    /** Returns the user resource handler. */
    public function users(): UserResource
    {
        return $this->users ??= new UserResource($this->http);
    }

    /** Returns the user activity resource handler. */
    public function userActivities(): UserActivityResource
    {
        return $this->userActivities ??= new UserActivityResource($this->http);
    }

    /** Returns the user profile resource handler. */
    public function userProfiles(): UserProfileResource
    {
        return $this->userProfiles ??= new UserProfileResource($this->http);
    }

    /** Returns the webhook resource handler. */
    public function webhooks(): WebhookResource
    {
        return $this->webhooks ??= new WebhookResource($this->http);
    }

    /** Returns the work pipe resource handler. */
    public function workPipes(): WorkPipeResource
    {
        return $this->workPipes ??= new WorkPipeResource($this->http);
    }

    // ── Sub-resource factory methods ───────────────────────────────────────────

    /**
     * Returns the agreement component resource for a specific agreement.
     *
     * @param int $agreementId The agreement's numeric ID.
     */
    public function agreementComponents(int $agreementId): \miralsoft\docbee\api\Resource\AgreementComponentResource
    {
        return new \miralsoft\docbee\api\Resource\AgreementComponentResource($this->http, $agreementId);
    }

    /**
     * Returns the content item resource for a specific agreement.
     */
    public function agreementContentItems(int $agreementId): \miralsoft\docbee\api\Resource\AgreementContentItemResource
    {
        return new \miralsoft\docbee\api\Resource\AgreementContentItemResource($this->http, $agreementId);
    }

    /**
     * Returns the content item template resource for a specific agreement template.
     */
    public function agreementTemplateContentItems(
        int $agreementTemplateId,
    ): \miralsoft\docbee\api\Resource\AgreementContentItemTemplateResource {
        return new \miralsoft\docbee\api\Resource\AgreementContentItemTemplateResource($this->http, $agreementTemplateId);
    }

    /**
     * Returns the agreement period resource for a specific agreement.
     */
    public function agreementPeriods(int $agreementId): \miralsoft\docbee\api\Resource\AgreementPeriodResource
    {
        return new \miralsoft\docbee\api\Resource\AgreementPeriodResource($this->http, $agreementId);
    }

    /**
     * Returns the agreement invoice resource for a specific agreement.
     */
    public function agreementInvoices(int $agreementId): \miralsoft\docbee\api\Resource\AgreementInvoiceResource
    {
        return new \miralsoft\docbee\api\Resource\AgreementInvoiceResource($this->http, $agreementId);
    }

    /**
     * Returns the agreement component template resource for a specific agreement template.
     */
    public function agreementComponentTemplates(int $agreementTemplateId): \miralsoft\docbee\api\Resource\AgreementComponentTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\AgreementComponentTemplateResource($this->http, $agreementTemplateId);
    }

    /**
     * Returns the contingent element resource for a specific contingent.
     */
    public function contingentElements(int $contingentId): \miralsoft\docbee\api\Resource\ContingentElementResource
    {
        return new \miralsoft\docbee\api\Resource\ContingentElementResource($this->http, $contingentId);
    }

    /**
     * Returns the contingent item resource for a specific contingent.
     */
    public function contingentItems(int $contingentId): \miralsoft\docbee\api\Resource\ContingentItemResource
    {
        return new \miralsoft\docbee\api\Resource\ContingentItemResource($this->http, $contingentId);
    }

    /**
     * Returns the contingent item recurrence resource for a specific contingent.
     */
    public function contingentItemRecurrences(int $contingentId): \miralsoft\docbee\api\Resource\ContingentItemRecurrenceResource
    {
        return new \miralsoft\docbee\api\Resource\ContingentItemRecurrenceResource($this->http, $contingentId);
    }

    /**
     * Returns the cost estimation task resource for a specific cost estimation.
     */
    public function costEstimationTasks(int $costEstimationId): \miralsoft\docbee\api\Resource\CostEstimationTaskResource
    {
        return new \miralsoft\docbee\api\Resource\CostEstimationTaskResource($this->http, $costEstimationId);
    }

    /**
     * Returns the cost estimation task template resource for a specific cost estimation template.
     */
    public function costEstimationTaskTemplates(int $costEstimationTemplateId): \miralsoft\docbee\api\Resource\CostEstimationTaskTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\CostEstimationTaskTemplateResource($this->http, $costEstimationTemplateId);
    }

    /**
     * Returns the dashboard widget resource for a specific dashboard.
     */
    public function dashboardWidgets(int $dashboardId): \miralsoft\docbee\api\Resource\DashboardWidgetResource
    {
        return new \miralsoft\docbee\api\Resource\DashboardWidgetResource($this->http, $dashboardId);
    }

    /**
     * Returns the document conflict resource for a specific document.
     */
    public function documentConflicts(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentConflictResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentConflictResource($this->http, $documentId);
    }

    /**
     * Returns the document message resource for a specific document.
     */
    public function documentMessages(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentMessageResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentMessageResource($this->http, $documentId);
    }

    /**
     * Returns the message draft resource for a specific document.
     */
    public function documentMessageDrafts(
        int $documentId,
    ): \miralsoft\docbee\api\Resource\DocBeeDocumentMessageDraftResource {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentMessageDraftResource($this->http, $documentId);
    }

    /**
     * Returns the DocBee script parameter resource for a specific script.
     */
    public function docBeeScriptParameters(int $scriptId): \miralsoft\docbee\api\Resource\DocBeeScriptParameterResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeScriptParameterResource($this->http, $scriptId);
    }

    /**
     * Returns the protocol entry resource for a specific protocol.
     */
    public function protocolEntries(int $protocolId): \miralsoft\docbee\api\Resource\ProtocolEntryResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolEntryResource($this->http, $protocolId);
    }

    /**
     * Returns the protocol group data resource for a specific protocol.
     */
    public function protocolGroupData(int $protocolId): \miralsoft\docbee\api\Resource\ProtocolGroupDataResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolGroupDataResource($this->http, $protocolId);
    }

    /**
     * Returns the protocol document templates (`v1/protocolDocumentTemplate`).
     *
     * @param int|null $protocolTemplateId Must be null: Docbee has no per-template endpoint, so an
     *                                     ID throws. Filter the list by `getProtocolTemplate()`.
     * @throws \InvalidArgumentException when an ID is given.
     */
    public function protocolDocumentTemplates(
        ?int $protocolTemplateId = null
    ): \miralsoft\docbee\api\Resource\ProtocolDocumentTemplateResource {
        return new \miralsoft\docbee\api\Resource\ProtocolDocumentTemplateResource($this->http, $protocolTemplateId);
    }

    /**
     * Returns the condition resource for one condition group of a rule engine action.
     *
     * Docbee keeps the conditions of an action in condition groups. Pass the group ID
     * (see {@see ruleEngineConditionCollections()}). Without it, the resource uses the
     * action's root group and reads its ID with one extra request; that keeps code
     * written for the former flat condition list working for actions without subgroups.
     *
     * @throws \miralsoft\docbee\api\Exception\NotFoundException when no group ID is given
     *         and the action has no root group.
     */
    public function ruleEngineConditions(
        int $actionId,
        ?int $conditionCollectionId = null,
    ): \miralsoft\docbee\api\Resource\RuleEngineConditionResource {
        return new \miralsoft\docbee\api\Resource\RuleEngineConditionResource(
            $this->http,
            $actionId,
            $conditionCollectionId
        );
    }

    /**
     * Returns the condition group resource for a specific rule engine action.
     */
    public function ruleEngineConditionCollections(
        int $actionId,
    ): \miralsoft\docbee\api\Resource\RuleEngineConditionCollectionResource {
        return new \miralsoft\docbee\api\Resource\RuleEngineConditionCollectionResource($this->http, $actionId);
    }

    /**
     * Returns the rule engine reaction resource for a specific rule engine action.
     */
    public function ruleEngineReactions(int $actionId): \miralsoft\docbee\api\Resource\RuleEngineReactionResource
    {
        return new \miralsoft\docbee\api\Resource\RuleEngineReactionResource($this->http, $actionId);
    }

    /**
     * Returns the rule engine setting resource for a specific rule engine action.
     */
    public function ruleEngineSettings(int $actionId): \miralsoft\docbee\api\Resource\RuleEngineSettingResource
    {
        return new \miralsoft\docbee\api\Resource\RuleEngineSettingResource($this->http, $actionId);
    }

    /**
     * Returns the selection value resource for a specific selection category.
     */
    public function selectionValues(int $selectionCategoryId): \miralsoft\docbee\api\Resource\SelectionValueResource
    {
        return new \miralsoft\docbee\api\Resource\SelectionValueResource($this->http, $selectionCategoryId);
    }

    /**
     * Returns the SLA profile specialization resource for a specific SLA profile.
     */
    public function slaProfileSpecializations(int $slaProfileId): \miralsoft\docbee\api\Resource\SlaProfileSpecializationResource
    {
        return new \miralsoft\docbee\api\Resource\SlaProfileSpecializationResource($this->http, $slaProfileId);
    }

    /**
     * Returns the SLA profile working hour resource for a specific SLA profile.
     */
    public function slaProfileWorkingHours(int $slaProfileId): \miralsoft\docbee\api\Resource\SlaProfileWorkingHourResource
    {
        return new \miralsoft\docbee\api\Resource\SlaProfileWorkingHourResource($this->http, $slaProfileId);
    }

    /**
     * Returns the allowed status transitions of a specific ticket category.
     */
    public function ticketCategoryStatusTransitions(
        int $ticketCategoryId,
    ): \miralsoft\docbee\api\Resource\TicketCategoryStatusTransitionResource {
        return new \miralsoft\docbee\api\Resource\TicketCategoryStatusTransitionResource($this->http, $ticketCategoryId);
    }

    /**
     * Returns the ticket board column resource for a specific ticket board.
     */
    public function ticketBoardColumns(int $boardId): \miralsoft\docbee\api\Resource\TicketBoardColumnResource
    {
        return new \miralsoft\docbee\api\Resource\TicketBoardColumnResource($this->http, $boardId);
    }

    /**
     * Returns the ticket board field resource for a specific ticket board.
     */
    public function ticketBoardFields(int $boardId): \miralsoft\docbee\api\Resource\TicketBoardFieldResource
    {
        return new \miralsoft\docbee\api\Resource\TicketBoardFieldResource($this->http, $boardId);
    }

    /**
     * Returns the ticket board filter resource for a specific ticket board.
     */
    public function ticketBoardFilters(int $boardId): \miralsoft\docbee\api\Resource\TicketBoardFilterResource
    {
        return new \miralsoft\docbee\api\Resource\TicketBoardFilterResource($this->http, $boardId);
    }

    /**
     * Returns the ticket link resource for a specific ticket.
     */
    public function ticketLinks(int $ticketId): \miralsoft\docbee\api\Resource\TicketLinkResource
    {
        return new \miralsoft\docbee\api\Resource\TicketLinkResource($this->http, $ticketId);
    }

    /**
     * Returns the ticket message resource for a specific ticket.
     */
    public function ticketMessages(int $ticketId): \miralsoft\docbee\api\Resource\TicketMessageResource
    {
        return new \miralsoft\docbee\api\Resource\TicketMessageResource($this->http, $ticketId);
    }

    /**
     * Returns the message draft resource for a specific ticket.
     */
    public function ticketMessageDrafts(int $ticketId): \miralsoft\docbee\api\Resource\TicketMessageDraftResource
    {
        return new \miralsoft\docbee\api\Resource\TicketMessageDraftResource($this->http, $ticketId);
    }

    /**
     * Returns the payment profile mappings (`v1/paymentProfileMapping`).
     *
     * @param int|null $paymentProfileId Must be null: Docbee has no per-profile endpoint, so an ID
     *                                   throws. Filter the list by `getPaymentProfile()`.
     * @throws \InvalidArgumentException when an ID is given.
     */
    public function paymentProfileMappings(
        ?int $paymentProfileId = null
    ): \miralsoft\docbee\api\Resource\PaymentProfileMappingResource {
        return new \miralsoft\docbee\api\Resource\PaymentProfileMappingResource($this->http, $paymentProfileId);
    }

    /**
     * Returns the preset value resource for a specific preset profile.
     */
    public function presetValues(int $presetProfileId): \miralsoft\docbee\api\Resource\PresetValueResource
    {
        return new \miralsoft\docbee\api\Resource\PresetValueResource($this->http, $presetProfileId);
    }

    // ── Messaging ─────────────────────────────────────────────────────────────

    /** Returns the outgoing message log (list, find, failed, resend) and sendMail(). */
    public function messages(): \miralsoft\docbee\api\Resource\MessageResource
    {
        return new \miralsoft\docbee\api\Resource\MessageResource($this->http);
    }

    // ── Document travel logs ───────────────────────────────────────────────────

    /** Returns the travel-log sub-resource for a specific document. */
    public function documentTravelLogs(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentTravelLogResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTravelLogResource($this->http, $documentId);
    }

    // ── Document-template task templates (and their nested sub-resources) ─────

    /** Returns the task-template sub-resource for a specific document template. */
    public function documentTemplateTaskTemplates(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateResource($this->http, $documentId);
    }

    /** Returns the material-template sub-resource for a task template inside a document template. */
    public function documentTemplateTaskTemplateMaterials(int $documentId, int $taskTemplateId): \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateMaterialTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateMaterialTemplateResource($this->http, $documentId, $taskTemplateId);
    }

    /** Returns the planning-time-template sub-resource for a task template inside a document template. */
    public function documentTemplateTaskTemplatePlanningTimes(int $documentId, int $taskTemplateId): \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplatePlanningTimeTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplatePlanningTimeTemplateResource($this->http, $documentId, $taskTemplateId);
    }

    /** Returns the work-log-template sub-resource for a task template inside a document template. */
    public function documentTemplateTaskTemplateWorkLogs(int $documentId, int $taskTemplateId): \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateWorkLogTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTaskTemplateWorkLogTemplateResource($this->http, $documentId, $taskTemplateId);
    }

    /** Returns the travel-log-template sub-resource for a specific document template. */
    public function documentTemplateTravelLogTemplates(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTravelLogTemplateResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTemplateTravelLogTemplateResource($this->http, $documentId);
    }

    // ── Document tasks (nested under a specific document) ─────────────────────

    /** Returns the task sub-resource for a specific document (nested endpoint). */
    public function docBeeDocumentTasks(int $documentId): \miralsoft\docbee\api\Resource\DocBeeDocumentTaskResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTaskResource($this->http, $documentId);
    }

    /** Returns the material sub-resource for a task inside a document. */
    public function docBeeDocumentTaskMaterials(int $documentId, int $taskId): \miralsoft\docbee\api\Resource\DocBeeDocumentTaskMaterialResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTaskMaterialResource($this->http, $documentId, $taskId);
    }

    /** Returns the planning-time sub-resource for a task inside a document. */
    public function docBeeDocumentTaskPlanningTimes(int $documentId, int $taskId): \miralsoft\docbee\api\Resource\DocBeeDocumentTaskPlanningTimeResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTaskPlanningTimeResource($this->http, $documentId, $taskId);
    }

    /** Returns the work-log sub-resource for a task inside a document. */
    public function docBeeDocumentTaskWorkLogs(int $documentId, int $taskId): \miralsoft\docbee\api\Resource\DocBeeDocumentTaskWorkLogResource
    {
        return new \miralsoft\docbee\api\Resource\DocBeeDocumentTaskWorkLogResource($this->http, $documentId, $taskId);
    }

    // ── Protocol group entries ─────────────────────────────────────────────────

    /**
     * Returns the group-entries resource for a specific protocol + template group.
     *
     * @deprecated Docbee marks the `protocolGroupEntries` endpoints as deprecated in favour of
     *             `protocol/{protocolId}/group/{groupId}/entries`. Use {@see protocolGroup()} instead.
     */
    #[\Deprecated(
        message: 'Docbee deprecated the protocolGroupEntries endpoints; use protocolGroup() instead',
        since: '2.1.0',
    )]
    public function protocolGroupEntries(int $protocolId, int $groupId): \miralsoft\docbee\api\Resource\ProtocolGroupEntriesResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolGroupEntriesResource($this->http, $protocolId, $groupId);
    }

    /** Returns the DocBeeDocument site configuration resource handler. */
    public function docBeeDocumentSiteConfig(): DocBeeDocumentSiteConfigResource
    {
        return $this->docBeeDocumentSiteConfig ??= new DocBeeDocumentSiteConfigResource($this->http);
    }

    /** Returns the standalone group-actions resource for managing entries/mappings across all groups of a protocol. */
    public function protocolGroup(int $protocolId): \miralsoft\docbee\api\Resource\ProtocolGroupResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolGroupResource($this->http, $protocolId);
    }

    /** Returns the planning-time sub-resource for a specific protocol. */
    public function protocolPlanningTimes(int $protocolId): \miralsoft\docbee\api\Resource\ProtocolPlanningTimeResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolPlanningTimeResource($this->http, $protocolId);
    }

    // ── Protocol template entry elements ──────────────────────────────────────

    /** Returns the element sub-resource for a specific protocol template entry. */
    public function protocolTemplateEntryElements(int $entryId): \miralsoft\docbee\api\Resource\ProtocolTemplateEntryElementResource
    {
        return new \miralsoft\docbee\api\Resource\ProtocolTemplateEntryElementResource($this->http, $entryId);
    }

    // ── Further resources ──────────────────────────────────────────────────────

    /** Returns the AI text generation for mail messages and task descriptions. */
    public function ai(): AiResource
    {
        return $this->ai ??= new AiResource($this->http);
    }

    /** Returns login, logout and password reset. */
    public function auth(): AuthResource
    {
        return $this->auth ??= new AuthResource($this->http);
    }

    /** Returns the calendar site configuration. */
    public function calendarSiteConfig(): CalendarSiteConfigResource
    {
        return $this->calendarSiteConfig ??= new CalendarSiteConfigResource($this->http);
    }

    /** Returns the tenant-wide customer settings. */
    public function customerSettings(): CustomerSettingsResource
    {
        return $this->customerSettings ??= new CustomerSettingsResource($this->http);
    }

    /** Returns the map views of documents. */
    public function documentMapViews(): DocBeeDocumentMapViewResource
    {
        return $this->documentMapViews ??= new DocBeeDocumentMapViewResource($this->http);
    }

    /** Returns the document template profiles. */
    public function documentTemplateProfiles(): DocBeeDocumentTemplateProfileResource
    {
        return $this->documentTemplateProfiles ??= new DocBeeDocumentTemplateProfileResource($this->http);
    }

    /** Returns the e-mail addresses known to the tenant. */
    public function emailAddresses(): EmailAddressResource
    {
        return $this->emailAddresses ??= new EmailAddressResource($this->http);
    }

    /** Returns the mail parser configurations. */
    public function mailParserConfigs(): MailParserConfigResource
    {
        return $this->mailParserConfigs ??= new MailParserConfigResource($this->http);
    }

    /** Returns the tenant settings and its working days. */
    public function mandantSettings(): MandantSettingsResource
    {
        return $this->mandantSettings ??= new MandantSettingsResource($this->http);
    }

    /** Returns the message buckets. */
    public function messageBuckets(): MessageBucketResource
    {
        return $this->messageBuckets ??= new MessageBucketResource($this->http);
    }

    /** Returns the charts of the management information system (MIS). */
    public function mis(): MisResource
    {
        return $this->mis ??= new MisResource($this->http);
    }

    /** Returns the mobile numbers known to the tenant. */
    public function mobileNumbers(): MobileNumberResource
    {
        return $this->mobileNumbers ??= new MobileNumberResource($this->http);
    }

    /** Returns the objects. */
    public function objects(): ObjectResource
    {
        return $this->objects ??= new ObjectResource($this->http);
    }

    /** Returns the observers. */
    public function observers(): ObserverResource
    {
        return $this->observers ??= new ObserverResource($this->http);
    }

    /** Returns the map views of protocols. */
    public function protocolMapViews(): ProtocolMapViewResource
    {
        return $this->protocolMapViews ??= new ProtocolMapViewResource($this->http);
    }

    /** Returns the protocol site configuration. */
    public function protocolSiteConfig(): ProtocolSiteConfigResource
    {
        return $this->protocolSiteConfig ??= new ProtocolSiteConfigResource($this->http);
    }

    /** Returns the protocol template entries. */
    public function protocolTemplateEntries(): ProtocolTemplateEntryResource
    {
        return $this->protocolTemplateEntries ??= new ProtocolTemplateEntryResource($this->http);
    }

    /** Returns the protocol template profiles. */
    public function protocolTemplateProfiles(): ProtocolTemplateProfileResource
    {
        return $this->protocolTemplateProfiles ??= new ProtocolTemplateProfileResource($this->http);
    }

    /** Returns the protocol template types. */
    public function protocolTemplateTypes(): ProtocolTemplateTypeResource
    {
        return $this->protocolTemplateTypes ??= new ProtocolTemplateTypeResource($this->http);
    }

    /** Returns the range planning templates. */
    public function rangePlanningTemplates(): RangePlanningTemplateResource
    {
        return $this->rangePlanningTemplates ??= new RangePlanningTemplateResource($this->http);
    }

    /** Returns the reports. */
    public function reports(): ReportResource
    {
        return $this->reports ??= new ReportResource($this->http);
    }

    /** Returns the report trackers. */
    public function reportTrackers(): ReportTrackerResource
    {
        return $this->reportTrackers ??= new ReportTrackerResource($this->http);
    }

    /** Returns the scheduler site configuration. */
    public function schedulerSiteConfig(): SchedulerSiteConfigResource
    {
        return $this->schedulerSiteConfig ??= new SchedulerSiteConfigResource($this->http);
    }

    /** Returns the full-text search. */
    public function search(): SearchResource
    {
        return $this->search ??= new SearchResource($this->http);
    }

    /** Returns the system status. */
    public function systemStatus(): SystemStatusResource
    {
        return $this->systemStatus ??= new SystemStatusResource($this->http);
    }

    /** Returns the settings of the stored table configurations. */
    public function tableConfigStorageSettings(): TableConfigStorageSettingResource
    {
        return $this->tableConfigStorageSettings ??= new TableConfigStorageSettingResource($this->http);
    }

    /** Returns the types of the stored table configurations. */
    public function tableConfigStorageTypes(): TableConfigStorageTypeResource
    {
        return $this->tableConfigStorageTypes ??= new TableConfigStorageTypeResource($this->http);
    }

    /** Returns the task template profiles. */
    public function taskTemplateProfiles(): TaskTemplateProfileResource
    {
        return $this->taskTemplateProfiles ??= new TaskTemplateProfileResource($this->http);
    }

    /** Returns the map views of tickets. */
    public function ticketMapViews(): TicketMapViewResource
    {
        return $this->ticketMapViews ??= new TicketMapViewResource($this->http);
    }

    /** Returns the ticket site configuration. */
    public function ticketSiteConfig(): TicketSiteConfigResource
    {
        return $this->ticketSiteConfig ??= new TicketSiteConfigResource($this->http);
    }

    /** Returns the ticket template profiles. */
    public function ticketTemplateProfiles(): TicketTemplateProfileResource
    {
        return $this->ticketTemplateProfiles ??= new TicketTemplateProfileResource($this->http);
    }

    /** Returns the usage statistics. */
    public function usageStatistics(): UsageStatisticsResource
    {
        return $this->usageStatistics ??= new UsageStatisticsResource($this->http);
    }

    /** Returns the access tokens of the current user. */
    public function userAccessTokens(): UserAccessTokenResource
    {
        return $this->userAccessTokens ??= new UserAccessTokenResource($this->http);
    }

    /** Returns users and queues in one list, e.g. for an owner selection. */
    public function usersAndQueues(): UserAndQueueResource
    {
        return $this->usersAndQueues ??= new UserAndQueueResource($this->http);
    }

    /** Returns the holidays of the tenant's working days. */
    public function workingHolidays(): WorkingHolidayResource
    {
        return $this->workingHolidays ??= new WorkingHolidayResource($this->http);
    }

    /** Returns the subtasks of a task of a cost estimation. */
    public function costEstimationSubTasks(int $costEstimationId, int $taskId): CostEstimationSubTaskResource
    {
        return new CostEstimationSubTaskResource($this->http, $costEstimationId, $taskId);
    }

    /** Returns the subtasks of a task of a cost estimation template. */
    public function costEstimationTemplateSubTasks(
        int $costEstimationTemplateId,
        int $taskId
    ): CostEstimationSubTaskTemplateResource {
        return new CostEstimationSubTaskTemplateResource($this->http, $costEstimationTemplateId, $taskId);
    }

    /** Returns the links of a customer. */
    public function customerLinks(int $customerId): CustomerLinkResource
    {
        return new CustomerLinkResource($this->http, $customerId);
    }

    /** Returns the fields of an export profile. */
    public function exportProfileFields(int $exportProfileId): ExportProfileFieldResource
    {
        return new ExportProfileFieldResource($this->http, $exportProfileId);
    }

    /** Returns the filters of a map view; `$mapViewType` is the map view endpoint, e.g. "ticketMapView". */
    public function mapViewFilters(string $mapViewType, int $mapViewId): MapViewFilterResource
    {
        return new MapViewFilterResource($this->http, $mapViewType, $mapViewId);
    }

    /** Returns the observer types of an observer category. */
    public function observerCategoryObserverTypes(int $observerCategoryId): ObserverCategoryObserverTypeResource
    {
        return new ObserverCategoryObserverTypeResource($this->http, $observerCategoryId);
    }

    /** Returns the prices of a payment profile. */
    public function paymentProfilePrices(int $paymentProfileId): PriceResource
    {
        return new PriceResource($this->http, $paymentProfileId);
    }

    /** Returns the calculation behaviours of a price of a payment profile. */
    public function paymentProfilePriceCalculationBehaviors(
        int $paymentProfileId,
        int $priceId
    ): PriceCalculationBehaviorResource {
        return new PriceCalculationBehaviorResource($this->http, $paymentProfileId, $priceId);
    }

    /** Returns the actions of a protocol template. */
    public function protocolTemplateActions(int $templateId): ProtocolTemplateActionResource
    {
        return new ProtocolTemplateActionResource($this->http, $templateId);
    }

    /** Returns the condition groups of an action of a protocol template. */
    public function protocolTemplateConditionCollections(
        int $templateId,
        int $actionId
    ): ProtocolTemplateConditionCollectionResource {
        return new ProtocolTemplateConditionCollectionResource($this->http, $templateId, $actionId);
    }

    /** Returns the conditions of a condition group of an action of a protocol template. */
    public function protocolTemplateConditions(
        int $templateId,
        int $actionId,
        int $conditionCollectionId
    ): ProtocolTemplateConditionResource {
        return new ProtocolTemplateConditionResource($this->http, $templateId, $actionId, $conditionCollectionId);
    }

    /** Returns the entry mappings of a group of a protocol template. */
    public function protocolTemplateEntryMappings(int $templateId, int $groupId): EntryMappingResource
    {
        return new EntryMappingResource($this->http, $templateId, $groupId);
    }

    /** Returns the entry styles of a protocol template. */
    public function protocolTemplateEntryStyles(int $templateId): EntryStyleResource
    {
        return new EntryStyleResource($this->http, $templateId);
    }

    /** Returns the group containers of a protocol template. */
    public function protocolTemplateGroupContainers(int $templateId): GroupContainerResource
    {
        return new GroupContainerResource($this->http, $templateId);
    }

    /** Returns the groups of a protocol template. */
    public function protocolTemplateGroups(int $templateId): GroupResource
    {
        return new GroupResource($this->http, $templateId);
    }

    /** Returns the group styles of a protocol template. */
    public function protocolTemplateGroupStyles(int $templateId): GroupStyleResource
    {
        return new GroupStyleResource($this->http, $templateId);
    }

    /** Returns the reactions of an action of a protocol template. */
    public function protocolTemplateReactions(int $templateId, int $actionId): ProtocolTemplateReactionResource
    {
        return new ProtocolTemplateReactionResource($this->http, $templateId, $actionId);
    }

    /** Returns the items of a range planning template. */
    public function rangePlanningTemplateItems(int $templateId): RangePlanningTemplateItemResource
    {
        return new RangePlanningTemplateItemResource($this->http, $templateId);
    }

    /** Returns the elements of an item of a range planning template. */
    public function rangePlanningTemplateItemElements(
        int $templateId,
        int $itemId
    ): RangePlanningTemplateItemElementResource {
        return new RangePlanningTemplateItemElementResource($this->http, $templateId, $itemId);
    }

    /** Returns the elements of a report. */
    public function reportElements(int $reportId): ReportElementResource
    {
        return new ReportElementResource($this->http, $reportId);
    }

    /** Returns the parameters of a report. */
    public function reportParameters(int $reportId): ReportParameterResource
    {
        return new ReportParameterResource($this->http, $reportId);
    }

    /** Returns the fields of a stored table configuration. */
    public function tableConfigStorageFields(int $storageId): TableConfigStorageFieldResource
    {
        return new TableConfigStorageFieldResource($this->http, $storageId);
    }

    /** Returns the filters of a stored table configuration. */
    public function tableConfigStorageFilters(int $storageId): TableConfigStorageFilterResource
    {
        return new TableConfigStorageFilterResource($this->http, $storageId);
    }

    /** Returns the material templates of a task template. */
    public function taskTemplateMaterialTemplates(int $taskTemplateId): TaskTemplateMaterialTemplateResource
    {
        return new TaskTemplateMaterialTemplateResource($this->http, $taskTemplateId);
    }

    /** Returns the planning time templates of a task template. */
    public function taskTemplatePlanningTimeTemplates(int $taskTemplateId): TaskTemplatePlanningTimeTemplateResource
    {
        return new TaskTemplatePlanningTimeTemplateResource($this->http, $taskTemplateId);
    }

    /** Returns the work log templates of a task template. */
    public function taskTemplateWorkLogTemplates(int $taskTemplateId): TaskTemplateWorkLogTemplateResource
    {
        return new TaskTemplateWorkLogTemplateResource($this->http, $taskTemplateId);
    }

    /** Returns the links other tickets have to a ticket. */
    public function ticketInwardLinks(int $ticketId): TicketInwardLinkResource
    {
        return new TicketInwardLinkResource($this->http, $ticketId);
    }

    /** Returns the links a ticket has to other tickets. */
    public function ticketOutwardLinks(int $ticketId): TicketOutwardLinkResource
    {
        return new TicketOutwardLinkResource($this->http, $ticketId);
    }

    /** Returns the reminders of a ticket. */
    public function ticketReminders(int $ticketId): TicketReminderResource
    {
        return new TicketReminderResource($this->http, $ticketId);
    }
}
