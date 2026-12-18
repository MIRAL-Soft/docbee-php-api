<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee ServiceProvider record.
 */
final class ServiceProviderDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific serviceProvider */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** deactivated */
        private ?bool $deactivated,
        /** email */
        private ?string $email,
        /** number */
        private ?string $number,
        /** shortName */
        private ?string $shortName,
        /** @var CustomFieldValueDTO[]|null list of customFieldValues */
        private ?array $customFields,
        /** name */
        private ?string $name,
        /**
         * PermissionGroup identifiers which are assignable to service provider users
         * @var array<int, int>|null
         */
        private ?array $permissionGroups = null,
        /** MaxUsers */
        private ?int $maxUsers = null,
        /** Creates an automatic queue containing all service provider users */
        private ?bool $withQueue = null,
        /**
         * Queue identifiers to define accessible queues for service provider users
         * @var array<int, int>|null
         */
        private ?array $queues = null,
        /**
         * Queue identifiers to define additionally assignable queues for service provider users
         * @var array<int, int>|null
         */
        private ?array $assignableUsersAndQueues = null,
        /**
         * CustomerProfile identifiers to define accessible customers for service provider users
         * @var array<int, int>|null
         */
        private ?array $customerProfiles = null,
        /**
         * TicketTemplateProfile identifiers to limit ticketTemplate access for service provider
         * users
         * @var array<int, int>|null
         */
        private ?array $ticketTemplateProfiles = null,
        /**
         * DocBeeDocumentTemplateProfile identifiers to limit docBeeDocumentTemplate access for
         * service provider users
         * @var array<int, int>|null
         */
        private ?array $docBeeDocumentTemplateProfiles = null,
        /**
         * TaskTemplateProfile identifiers to limit taskTemplate access for service provider users
         * @var array<int, int>|null
         */
        private ?array $taskTemplateProfiles = null,
        /**
         * ServiceTypeProfile identifiers to define selectable serviceTypes for service provider
         * users
         * @var array<int, int>|null
         */
        private ?array $serviceTypeProfiles = null,
        /**
         * ProtocolTemplateProfile identifiers to define selectable protocolTemplates for service
         * provider users
         * @var array<int, int>|null
         */
        private ?array $protocolTemplateProfiles = null,
        /** CalendarRegion */
        private ?string $calendarRegion = null
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            deactivated: isset($data['deactivated']) ? self::toBool($data['deactivated']) : null,
            email: self::toString($data['email'] ?? null),
            number: self::toString($data['number'] ?? null),
            shortName: self::toString($data['shortName'] ?? null),
            customFields: self::toDtoList($data['customFields'] ?? null, CustomFieldValueDTO::class),
            name: self::toString($data['name'] ?? null),
            permissionGroups: isset($data['permissionGroups']) && is_array($data['permissionGroups'])
                ? array_values(array_map('intval', $data['permissionGroups']))
                : null,
            maxUsers: self::toInt($data['maxUsers'] ?? null),
            withQueue: isset($data['withQueue']) ? self::toBool($data['withQueue']) : null,
            queues: isset($data['queues']) && is_array($data['queues'])
                ? array_values(array_map('intval', $data['queues']))
                : null,
            assignableUsersAndQueues: isset($data['assignableUsersAndQueues'])
                && is_array($data['assignableUsersAndQueues'])
                ? array_values(array_map('intval', $data['assignableUsersAndQueues']))
                : null,
            customerProfiles: isset($data['customerProfiles']) && is_array($data['customerProfiles'])
                ? array_values(array_map('intval', $data['customerProfiles']))
                : null,
            ticketTemplateProfiles: isset($data['ticketTemplateProfiles']) && is_array($data['ticketTemplateProfiles'])
                ? array_values(array_map('intval', $data['ticketTemplateProfiles']))
                : null,
            docBeeDocumentTemplateProfiles: isset($data['docBeeDocumentTemplateProfiles'])
                && is_array($data['docBeeDocumentTemplateProfiles'])
                ? array_values(array_map('intval', $data['docBeeDocumentTemplateProfiles']))
                : null,
            taskTemplateProfiles: isset($data['taskTemplateProfiles']) && is_array($data['taskTemplateProfiles'])
                ? array_values(array_map('intval', $data['taskTemplateProfiles']))
                : null,
            serviceTypeProfiles: isset($data['serviceTypeProfiles']) && is_array($data['serviceTypeProfiles'])
                ? array_values(array_map('intval', $data['serviceTypeProfiles']))
                : null,
            protocolTemplateProfiles: isset($data['protocolTemplateProfiles'])
                && is_array($data['protocolTemplateProfiles'])
                ? array_values(array_map('intval', $data['protocolTemplateProfiles']))
                : null,
            calendarRegion: self::toString($data['calendarRegion'] ?? null)
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'customFields' => $this->customFields,
            'name' => $this->name,
            'permissionGroups' => $this->permissionGroups,
            'maxUsers' => $this->maxUsers,
            'withQueue' => $this->withQueue,
            'queues' => $this->queues,
            'assignableUsersAndQueues' => $this->assignableUsersAndQueues,
            'customerProfiles' => $this->customerProfiles,
            'ticketTemplateProfiles' => $this->ticketTemplateProfiles,
            'docBeeDocumentTemplateProfiles' => $this->docBeeDocumentTemplateProfiles,
            'taskTemplateProfiles' => $this->taskTemplateProfiles,
            'serviceTypeProfiles' => $this->serviceTypeProfiles,
            'protocolTemplateProfiles' => $this->protocolTemplateProfiles,
            'calendarRegion' => $this->calendarRegion,
            'deactivated' => $this->deactivated,
            'email' => $this->email,
            'number' => $this->number,
            'shortName' => $this->shortName,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function isDeactivated(): ?bool
    {
        return $this->deactivated;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getNumber(): ?string
    {
        return $this->number;
    }
    public function getShortName(): ?string
    {
        return $this->shortName;
    }
    /** @return list<CustomFieldValueDTO>|null */
    public function getCustomFields(): ?array
    {
        return $this->customFields;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * @return array<int, int>|null
     */
    public function getPermissionGroups(): ?array
    {
        return $this->permissionGroups;
    }
    public function getMaxUsers(): ?int
    {
        return $this->maxUsers;
    }
    public function isWithQueue(): ?bool
    {
        return $this->withQueue;
    }
    /**
     * @return array<int, int>|null
     */
    public function getQueues(): ?array
    {
        return $this->queues;
    }
    /**
     * @return array<int, int>|null
     */
    public function getAssignableUsersAndQueues(): ?array
    {
        return $this->assignableUsersAndQueues;
    }
    /**
     * @return array<int, int>|null
     */
    public function getCustomerProfiles(): ?array
    {
        return $this->customerProfiles;
    }
    /**
     * @return array<int, int>|null
     */
    public function getTicketTemplateProfiles(): ?array
    {
        return $this->ticketTemplateProfiles;
    }
    /**
     * @return array<int, int>|null
     */
    public function getDocBeeDocumentTemplateProfiles(): ?array
    {
        return $this->docBeeDocumentTemplateProfiles;
    }
    /**
     * @return array<int, int>|null
     */
    public function getTaskTemplateProfiles(): ?array
    {
        return $this->taskTemplateProfiles;
    }
    /**
     * @return array<int, int>|null
     */
    public function getServiceTypeProfiles(): ?array
    {
        return $this->serviceTypeProfiles;
    }
    /**
     * @return array<int, int>|null
     */
    public function getProtocolTemplateProfiles(): ?array
    {
        return $this->protocolTemplateProfiles;
    }
    public function getCalendarRegion(): ?string
    {
        return $this->calendarRegion;
    }
}
