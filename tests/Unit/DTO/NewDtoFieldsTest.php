<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Tests\Unit\DTO;

use miralsoft\docbee\api\DTO\AbstractDTO;
use miralsoft\docbee\api\DTO\AwayDTO;
use miralsoft\docbee\api\DTO\ContingentDTO;
use miralsoft\docbee\api\DTO\CustomFieldDTO;
use miralsoft\docbee\api\DTO\DashboardWidgetDTO;
use miralsoft\docbee\api\DTO\DocBeeDocumentDTO;
use miralsoft\docbee\api\DTO\ElementDTO;
use miralsoft\docbee\api\DTO\EntryMappingDTO;
use miralsoft\docbee\api\DTO\ErrorLogDTO;
use miralsoft\docbee\api\DTO\GroupDTO;
use miralsoft\docbee\api\DTO\ProtocolTemplateActionDTO;
use miralsoft\docbee\api\DTO\ProtocolTemplateEntryDTO;
use miralsoft\docbee\api\DTO\ProtocolTemplateReactionDTO;
use miralsoft\docbee\api\DTO\SelectionValueDTO;
use miralsoft\docbee\api\DTO\ServiceProviderDTO;
use miralsoft\docbee\api\DTO\UserActivityDTO;
use miralsoft\docbee\api\DTO\UserAndQueueDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Fields Docbee added to existing records. Each is read by fromArray(), returned by its
 * getter, part of toArray() only when it is writable, and an optional constructor
 * parameter, so code that builds the DTO with the former parameter list keeps working.
 */
final class NewDtoFieldsTest extends TestCase
{
    /**
     * @return array<string, array{class-string<AbstractDTO>, string, string, mixed, bool}>
     */
    public static function fields(): array
    {
        return [
            'AwayDTO::externalAppName' => [AwayDTO::class, 'externalAppName', 'getExternalAppName', 'value', true],
            'AwayDTO::externalId' => [AwayDTO::class, 'externalId', 'getExternalId', 'value', true],
            'ContingentDTO::external' => [ContingentDTO::class, 'external', 'isExternal', true, false],
            'CustomFieldDTO::withTimeSeriesData' => [
                CustomFieldDTO::class, 'withTimeSeriesData', 'isWithTimeSeriesData', true, false,
            ],
            'DashboardWidgetDTO::reportElement' => [
                DashboardWidgetDTO::class, 'reportElement', 'getReportElement', 7, true,
            ],
            'DocBeeDocumentDTO::createTicketData' => [
                DocBeeDocumentDTO::class, 'createTicketData', 'getCreateTicketData', ['key' => 'value'], true,
            ],
            'ElementDTO::icon' => [ElementDTO::class, 'icon', 'getIcon', 'value', true],
            'ElementDTO::color' => [ElementDTO::class, 'color', 'getColor', 'value', true],
            'EntryMappingDTO::width' => [EntryMappingDTO::class, 'width', 'getWidth', 'value', true],
            'ErrorLogDTO::lastOccurred' => [ErrorLogDTO::class, 'lastOccurred', 'getLastOccurred', 'value', false],
            'ErrorLogDTO::persistentError' => [ErrorLogDTO::class, 'persistentError', 'isPersistentError', true, false],
            'GroupDTO::color' => [GroupDTO::class, 'color', 'getColor', 'value', true],
            'GroupDTO::pdfUseGroupColor' => [GroupDTO::class, 'pdfUseGroupColor', 'isPdfUseGroupColor', true, true],
            'ProtocolTemplateActionDTO::position' => [
                ProtocolTemplateActionDTO::class, 'position', 'getPosition', 7, true,
            ],
            'ProtocolTemplateEntryDTO::pdfUseOptionColor' => [
                ProtocolTemplateEntryDTO::class, 'pdfUseOptionColor', 'isPdfUseOptionColor', true, true,
            ],
            'ProtocolTemplateReactionDTO::typeAvailable' => [
                ProtocolTemplateReactionDTO::class, 'typeAvailable', 'isTypeAvailable', true, false,
            ],
            'ProtocolTemplateReactionDTO::typeInactiveModules' => [
                ProtocolTemplateReactionDTO::class, 'typeInactiveModules', 'getTypeInactiveModules', ['A', 'B'], false,
            ],
            'SelectionValueDTO::icon' => [SelectionValueDTO::class, 'icon', 'getIcon', 'value', true],
            'SelectionValueDTO::color' => [SelectionValueDTO::class, 'color', 'getColor', 'value', true],
            'ServiceProviderDTO::permissionGroups' => [
                ServiceProviderDTO::class, 'permissionGroups', 'getPermissionGroups', [3, 4], true,
            ],
            'ServiceProviderDTO::maxUsers' => [ServiceProviderDTO::class, 'maxUsers', 'getMaxUsers', 7, true],
            'ServiceProviderDTO::withQueue' => [ServiceProviderDTO::class, 'withQueue', 'isWithQueue', true, true],
            'ServiceProviderDTO::queues' => [ServiceProviderDTO::class, 'queues', 'getQueues', [3, 4], true],
            'ServiceProviderDTO::assignableUsersAndQueues' => [
                ServiceProviderDTO::class, 'assignableUsersAndQueues', 'getAssignableUsersAndQueues', [3, 4], true,
            ],
            'ServiceProviderDTO::customerProfiles' => [
                ServiceProviderDTO::class, 'customerProfiles', 'getCustomerProfiles', [3, 4], true,
            ],
            'ServiceProviderDTO::ticketTemplateProfiles' => [
                ServiceProviderDTO::class, 'ticketTemplateProfiles', 'getTicketTemplateProfiles', [3, 4], true,
            ],
            'ServiceProviderDTO::docBeeDocumentTemplateProfiles' => [
                ServiceProviderDTO::class,
                'docBeeDocumentTemplateProfiles',
                'getDocBeeDocumentTemplateProfiles',
                [3, 4],
                true,
            ],
            'ServiceProviderDTO::taskTemplateProfiles' => [
                ServiceProviderDTO::class, 'taskTemplateProfiles', 'getTaskTemplateProfiles', [3, 4], true,
            ],
            'ServiceProviderDTO::serviceTypeProfiles' => [
                ServiceProviderDTO::class, 'serviceTypeProfiles', 'getServiceTypeProfiles', [3, 4], true,
            ],
            'ServiceProviderDTO::protocolTemplateProfiles' => [
                ServiceProviderDTO::class, 'protocolTemplateProfiles', 'getProtocolTemplateProfiles', [3, 4], true,
            ],
            'ServiceProviderDTO::calendarRegion' => [
                ServiceProviderDTO::class, 'calendarRegion', 'getCalendarRegion', 'value', true,
            ],
            'UserActivityDTO::ticket' => [UserActivityDTO::class, 'ticket', 'getTicket', 7, false],
            'UserActivityDTO::docBeeDocument' => [
                UserActivityDTO::class, 'docBeeDocument', 'getDocBeeDocument', 7, false,
            ],
            'UserAndQueueDTO::link' => [UserAndQueueDTO::class, 'link', 'getLink', 'value', false],
        ];
    }

    /**
     * @param class-string<AbstractDTO> $class
     */
    #[DataProvider('fields')]
    public function testFieldIsReadAndWrittenAsDeclared(
        string $class,
        string $field,
        string $getter,
        mixed $value,
        bool $writable
    ): void {
        $dto = $class::fromArray(['id' => 1, $field => $value]);

        $this->assertSame($value, $dto->{$getter}());
        $this->assertSame($writable, array_key_exists($field, $dto->toArray()));
        $this->assertNull($class::fromArray(['id' => 1])->{$getter}());

        $parameter = null;
        foreach ((new ReflectionMethod($class, '__construct'))->getParameters() as $candidate) {
            if ($candidate->getName() === $field) {
                $parameter = $candidate;
            }
        }
        $this->assertNotNull($parameter);
        $this->assertTrue($parameter->isOptional());
    }
}
