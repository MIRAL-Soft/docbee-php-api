<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee DocBeeDocument record.
 */
final class DocBeeDocumentDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific protocol */
        private readonly ?int $id,
        /** created date */
        private readonly ?string $created,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** approved */
        private readonly ?bool $approved,
        /** approvedComment */
        private readonly ?string $approvedComment,
        /** approved date */
        private readonly ?string $approvedDate,
        /** User is allowed to change document data */
        private readonly ?bool $canChangeDocument,
        /** canceled */
        private readonly ?bool $canceled,
        /** canceled date */
        private readonly ?string $canceledDate,
        /** documentNumber */
        private readonly ?string $documentNumber,
        /** drafted */
        private readonly ?bool $drafted,
        /** file identifier */
        private readonly ?int $file,
        /** finish pin */
        private readonly ?string $finishPin,
        /** finished */
        private readonly ?bool $finished,
        /** finished date */
        private readonly ?string $finishedDate,
        /** invoiceNumber */
        private readonly ?string $invoiceNumber,
        /** pre finished */
        private readonly ?bool $preFinished,
        /**
         * protocol identifiers
         * @var array<int|string, mixed>|null
         */
        private readonly ?array $protocols,
        /** released date */
        private readonly ?string $releasedDate,
        /** serverModified date */
        private readonly ?string $serverModified,
        /**
         * task identifiers
         * @var array<int|string, mixed>|null
         */
        private readonly ?array $tasks,
        /** total internal price */
        private readonly ?float $totalInternalPrice,
        /** total invoice price */
        private readonly ?float $totalInvoicePrice,
        /** total invoice price with agreement */
        private readonly ?float $totalInvoicePriceWithAgreement,
        /** total price */
        private readonly ?float $totalPrice,
        /** total tasks internal price */
        private readonly ?float $totalTasksInternalPrice,
        /** total tasks invoice price */
        private readonly ?float $totalTasksInvoicePrice,
        /** total tasks invoice price with agreement */
        private readonly ?float $totalTasksInvoicePriceWithAgreement,
        /** total tasks invoice time */
        private readonly ?int $totalTasksInvoiceTime,
        /** total tasks invoice time with agreement */
        private readonly ?int $totalTasksInvoiceTimeWithAgreement,
        /** total tasks price */
        private readonly ?float $totalTasksPrice,
        /** total tasks working time */
        private readonly ?int $totalTasksWorkingTime,
        /** total travel logs distance */
        private readonly ?float $totalTravelLogsDistance,
        /** total travel logs internal price */
        private readonly ?float $totalTravelLogsInternalPrice,
        /** total travel logs invoice price */
        private readonly ?float $totalTravelLogsInvoicePrice,
        /** total travel logs invoice time */
        private readonly ?int $totalTravelLogsInvoiceTime,
        /** total travel logs price */
        private readonly ?float $totalTravelLogsPrice,
        /** total travel logs time */
        private readonly ?int $totalTravelLogsTime,
        /**
         * travelLog identifiers
         * @var array<int|string, mixed>|null
         */
        private readonly ?array $travelLogs,
        /** web link */
        private readonly ?string $webLink,
        /** billable */
        private ?bool $billable,
        /** completedSuccessfully */
        private ?bool $completedSuccessfully,
        /** confidentialTag identifier */
        private ?int $confidentialTag,
        /** @var CustomFieldValueDTO[]|null list of customFieldValues */
        private ?array $customFields,
        /** customer identifier */
        private ?int $customer,
        /** customerContact identifier */
        private ?int $customerContact,
        /** customerLocation identifier */
        private ?int $customerLocation,
        /** erpReferenceNumber */
        private ?string $erpReferenceNumber,
        /** externalReferenceNumber */
        private ?string $externalReferenceNumber,
        /**
         * file identifiers
         * @var array<int|string, mixed>|null
         */
        private ?array $infoFiles,
        /** needFinishPin */
        private ?bool $needFinishPin,
        /** needSignature */
        private ?bool $needSignature,
        /** user or queue identifier */
        private ?int $personInCharge,
        /** posted date */
        private ?string $postedDate,
        /** priority identifier */
        private ?int $priority,
        /** agreement identifier */
        private ?int $project,
        /** allow record travel timer after pre finished */
        private ?bool $recordTravelTimeAfterPreFinished,
        /** referenceNumber */
        private ?string $referenceNumber,
        /** sendMessage */
        private ?bool $sendMessage,
        /** ticket identifier */
        private ?int $ticket,
        /** @var TravelLogDTO[]|null list of travel logs */
        private ?array $travelLog,
        /** drafted */
        private ?bool $type,
        /** @var list<int>|null tag identifiers */
        private ?array $tags = null,
        /** ERP company identifier */
        private readonly ?int $erpCompany = null,
        /**
         * Ids replacing the defaults of the ticket created with the document; only evaluated when
         * a ticket is created and the user has ROLE_TICKET_CREATE, ignored otherwise
         * @var array<int|string, mixed>|null
         */
        private ?array $createTicketData = null
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            created: self::toString($data['created'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            link: self::toString($data['link'] ?? null),
            approved: isset($data['approved']) ? self::toBool($data['approved']) : null,
            approvedComment: self::toString($data['approvedComment'] ?? null),
            approvedDate: self::toString($data['approvedDate'] ?? null),
            canChangeDocument: isset($data['canChangeDocument']) ? self::toBool($data['canChangeDocument']) : null,
            canceled: isset($data['canceled']) ? self::toBool($data['canceled']) : null,
            canceledDate: self::toString($data['canceledDate'] ?? null),
            documentNumber: self::toString($data['documentNumber'] ?? null),
            drafted: isset($data['drafted']) ? self::toBool($data['drafted']) : null,
            file: self::toInt($data['file'] ?? null),
            finishPin: self::toString($data['finishPin'] ?? null),
            finished: isset($data['finished']) ? self::toBool($data['finished']) : null,
            finishedDate: self::toString($data['finishedDate'] ?? null),
            invoiceNumber: self::toString($data['invoiceNumber'] ?? null),
            preFinished: isset($data['preFinished']) ? self::toBool($data['preFinished']) : null,
            protocols: isset($data['protocols']) && is_array($data['protocols']) ? $data['protocols'] : null,
            releasedDate: self::toString($data['releasedDate'] ?? null),
            serverModified: self::toString($data['serverModified'] ?? null),
            tasks: isset($data['tasks']) && is_array($data['tasks']) ? $data['tasks'] : null,
            totalInternalPrice: self::toFloat($data['totalInternalPrice'] ?? null),
            totalInvoicePrice: self::toFloat($data['totalInvoicePrice'] ?? null),
            totalInvoicePriceWithAgreement: self::toFloat($data['totalInvoicePriceWithAgreement'] ?? null),
            totalPrice: self::toFloat($data['totalPrice'] ?? null),
            totalTasksInternalPrice: self::toFloat($data['totalTasksInternalPrice'] ?? null),
            totalTasksInvoicePrice: self::toFloat($data['totalTasksInvoicePrice'] ?? null),
            totalTasksInvoicePriceWithAgreement: self::toFloat($data['totalTasksInvoicePriceWithAgreement'] ?? null),
            totalTasksInvoiceTime: self::toInt($data['totalTasksInvoiceTime'] ?? null),
            totalTasksInvoiceTimeWithAgreement: self::toInt($data['totalTasksInvoiceTimeWithAgreement'] ?? null),
            totalTasksPrice: self::toFloat($data['totalTasksPrice'] ?? null),
            totalTasksWorkingTime: self::toInt($data['totalTasksWorkingTime'] ?? null),
            totalTravelLogsDistance: self::toFloat($data['totalTravelLogsDistance'] ?? null),
            totalTravelLogsInternalPrice: self::toFloat($data['totalTravelLogsInternalPrice'] ?? null),
            totalTravelLogsInvoicePrice: self::toFloat($data['totalTravelLogsInvoicePrice'] ?? null),
            totalTravelLogsInvoiceTime: self::toInt($data['totalTravelLogsInvoiceTime'] ?? null),
            totalTravelLogsPrice: self::toFloat($data['totalTravelLogsPrice'] ?? null),
            totalTravelLogsTime: self::toInt($data['totalTravelLogsTime'] ?? null),
            travelLogs: isset($data['travelLogs']) && is_array($data['travelLogs']) ? $data['travelLogs'] : null,
            webLink: self::toString($data['webLink'] ?? null),
            billable: isset($data['billable']) ? self::toBool($data['billable']) : null,
            completedSuccessfully: isset($data['completedSuccessfully']) ? self::toBool($data['completedSuccessfully']) : null,
            confidentialTag: self::toInt($data['confidentialTag'] ?? null),
            customFields: isset($data['customFields']) && is_array($data['customFields'])
                // The API returns two different shapes depending on the ?fields= parameter:
                //   ?fields=customFields            → [102, 104]             (IDs only, no value)
                //   ?fields=customFields.id,…value  → [{id:102,value:…}, …]  (full objects)
                // Only map to DTOs when the elements are arrays; ignore plain-integer forms.
                ? array_values(array_filter(
                    array_map(
                        fn($x) => is_array($x) ? CustomFieldValueDTO::fromArray($x) : null,
                        $data['customFields']
                    ),
                    fn($v) => $v !== null
                ))
                : null,
            customer: self::toInt($data['customer'] ?? null),
            customerContact: self::toInt($data['customerContact'] ?? null),
            customerLocation: self::toInt($data['customerLocation'] ?? null),
            erpReferenceNumber: self::toString($data['erpReferenceNumber'] ?? null),
            externalReferenceNumber: self::toString($data['externalReferenceNumber'] ?? null),
            infoFiles: isset($data['infoFiles']) && is_array($data['infoFiles']) ? $data['infoFiles'] : null,
            needFinishPin: isset($data['needFinishPin']) ? self::toBool($data['needFinishPin']) : null,
            needSignature: isset($data['needSignature']) ? self::toBool($data['needSignature']) : null,
            personInCharge: self::toInt($data['personInCharge'] ?? null),
            postedDate: self::toString($data['postedDate'] ?? null),
            priority: self::toInt($data['priority'] ?? null),
            project: self::toInt($data['project'] ?? null),
            recordTravelTimeAfterPreFinished: isset($data['recordTravelTimeAfterPreFinished']) ? self::toBool($data['recordTravelTimeAfterPreFinished']) : null,
            referenceNumber: self::toString($data['referenceNumber'] ?? null),
            sendMessage: isset($data['sendMessage']) ? self::toBool($data['sendMessage']) : null,
            ticket: self::toInt($data['ticket'] ?? null),
            travelLog: self::toDtoList($data['travelLog'] ?? null, TravelLogDTO::class),
            type: isset($data['type']) ? self::toBool($data['type']) : null,
            tags: isset($data['tags']) && is_array($data['tags'])
                ? array_values(array_map('intval', $data['tags']))
                : null,
            erpCompany: self::toInt($data['erpCompany'] ?? null),
            createTicketData: isset($data['createTicketData']) && is_array($data['createTicketData'])
                ? $data['createTicketData']
                : null
        );
    }

    /**
     * @return array<string, mixed>
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'billable' => $this->billable,
            'completedSuccessfully' => $this->completedSuccessfully,
            'confidentialTag' => $this->confidentialTag,
            'customFields' => $this->customFields,
            'customer' => $this->customer,
            'customerContact' => $this->customerContact,
            'customerLocation' => $this->customerLocation,
            'erpReferenceNumber' => $this->erpReferenceNumber,
            'externalReferenceNumber' => $this->externalReferenceNumber,
            'infoFiles' => $this->infoFiles,
            'needFinishPin' => $this->needFinishPin,
            'needSignature' => $this->needSignature,
            'personInCharge' => $this->personInCharge,
            'postedDate' => $this->postedDate,
            'priority' => $this->priority,
            'project' => $this->project,
            'recordTravelTimeAfterPreFinished' => $this->recordTravelTimeAfterPreFinished,
            'referenceNumber' => $this->referenceNumber,
            'sendMessage' => $this->sendMessage,
            'ticket' => $this->ticket,
            'travelLog' => $this->travelLog,
            'type' => $this->type,
            'tags' => $this->tags,
            'createTicketData' => $this->createTicketData
        ], fn($v) => $v !== null);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getCreated(): ?string
    {
        return $this->created;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
    public function getLink(): ?string
    {
        return $this->link;
    }
    public function getApproved(): ?bool
    {
        return $this->approved;
    }
    public function getApprovedComment(): ?string
    {
        return $this->approvedComment;
    }
    public function getApprovedDate(): ?string
    {
        return $this->approvedDate;
    }
    public function getCanChangeDocument(): ?bool
    {
        return $this->canChangeDocument;
    }
    public function getCanceled(): ?bool
    {
        return $this->canceled;
    }
    public function getCanceledDate(): ?string
    {
        return $this->canceledDate;
    }
    public function getDocumentNumber(): ?string
    {
        return $this->documentNumber;
    }
    public function getDrafted(): ?bool
    {
        return $this->drafted;
    }
    public function getFile(): ?int
    {
        return $this->file;
    }
    public function getFinishPin(): ?string
    {
        return $this->finishPin;
    }
    public function getFinished(): ?bool
    {
        return $this->finished;
    }
    public function getFinishedDate(): ?string
    {
        return $this->finishedDate;
    }
    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }
    public function getPreFinished(): ?bool
    {
        return $this->preFinished;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getProtocols(): ?array
    {
        return $this->protocols;
    }
    public function getReleasedDate(): ?string
    {
        return $this->releasedDate;
    }
    public function getServerModified(): ?string
    {
        return $this->serverModified;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getTasks(): ?array
    {
        return $this->tasks;
    }
    public function getTotalInternalPrice(): ?float
    {
        return $this->totalInternalPrice;
    }
    public function getTotalInvoicePrice(): ?float
    {
        return $this->totalInvoicePrice;
    }
    public function getTotalInvoicePriceWithAgreement(): ?float
    {
        return $this->totalInvoicePriceWithAgreement;
    }
    public function getTotalPrice(): ?float
    {
        return $this->totalPrice;
    }
    public function getTotalTasksInternalPrice(): ?float
    {
        return $this->totalTasksInternalPrice;
    }
    public function getTotalTasksInvoicePrice(): ?float
    {
        return $this->totalTasksInvoicePrice;
    }
    public function getTotalTasksInvoicePriceWithAgreement(): ?float
    {
        return $this->totalTasksInvoicePriceWithAgreement;
    }
    public function getTotalTasksInvoiceTime(): ?int
    {
        return $this->totalTasksInvoiceTime;
    }
    public function getTotalTasksInvoiceTimeWithAgreement(): ?int
    {
        return $this->totalTasksInvoiceTimeWithAgreement;
    }
    public function getTotalTasksPrice(): ?float
    {
        return $this->totalTasksPrice;
    }
    public function getTotalTasksWorkingTime(): ?int
    {
        return $this->totalTasksWorkingTime;
    }
    public function getTotalTravelLogsDistance(): ?float
    {
        return $this->totalTravelLogsDistance;
    }
    public function getTotalTravelLogsInternalPrice(): ?float
    {
        return $this->totalTravelLogsInternalPrice;
    }
    public function getTotalTravelLogsInvoicePrice(): ?float
    {
        return $this->totalTravelLogsInvoicePrice;
    }
    public function getTotalTravelLogsInvoiceTime(): ?int
    {
        return $this->totalTravelLogsInvoiceTime;
    }
    public function getTotalTravelLogsPrice(): ?float
    {
        return $this->totalTravelLogsPrice;
    }
    public function getTotalTravelLogsTime(): ?int
    {
        return $this->totalTravelLogsTime;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getTravelLogs(): ?array
    {
        return $this->travelLogs;
    }
    public function getWebLink(): ?string
    {
        return $this->webLink;
    }
    public function getBillable(): ?bool
    {
        return $this->billable;
    }
    public function getCompletedSuccessfully(): ?bool
    {
        return $this->completedSuccessfully;
    }
    public function getConfidentialTag(): ?int
    {
        return $this->confidentialTag;
    }
    /**
     * @return array<int, CustomFieldValueDTO>|null
     */
    public function getCustomFields(): ?array
    {
        return $this->customFields;
    }
    public function getCustomer(): ?int
    {
        return $this->customer;
    }
    public function getCustomerContact(): ?int
    {
        return $this->customerContact;
    }
    public function getCustomerLocation(): ?int
    {
        return $this->customerLocation;
    }
    public function getErpReferenceNumber(): ?string
    {
        return $this->erpReferenceNumber;
    }
    public function getExternalReferenceNumber(): ?string
    {
        return $this->externalReferenceNumber;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getInfoFiles(): ?array
    {
        return $this->infoFiles;
    }
    public function getNeedFinishPin(): ?bool
    {
        return $this->needFinishPin;
    }
    public function getNeedSignature(): ?bool
    {
        return $this->needSignature;
    }
    public function getPersonInCharge(): ?int
    {
        return $this->personInCharge;
    }
    public function getPostedDate(): ?string
    {
        return $this->postedDate;
    }
    public function getPriority(): ?int
    {
        return $this->priority;
    }
    public function getProject(): ?int
    {
        return $this->project;
    }
    public function getRecordTravelTimeAfterPreFinished(): ?bool
    {
        return $this->recordTravelTimeAfterPreFinished;
    }
    public function getReferenceNumber(): ?string
    {
        return $this->referenceNumber;
    }
    public function getSendMessage(): ?bool
    {
        return $this->sendMessage;
    }
    public function getTicket(): ?int
    {
        return $this->ticket;
    }
    /**
     * @return list<TravelLogDTO>|null
     */
    public function getTravelLog(): ?array
    {
        return $this->travelLog;
    }
    public function getType(): ?bool
    {
        return $this->type;
    }

    /**
     * Returns the document's tag identifiers, or null when none are set.
     *
     * @return list<int>|null
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }
    public function getErpCompany(): ?int
    {
        return $this->erpCompany;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getCreateTicketData(): ?array
    {
        return $this->createTicketData;
    }
}
