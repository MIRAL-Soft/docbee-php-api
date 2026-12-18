<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents an ERP company: one company of a multi-company ERP, to which customers,
 * users, tickets, documents and agreements can be assigned (their `erpCompany` field).
 */
final class ErpCompanyDTO extends AbstractDTO
{
    public function __construct(
        private readonly ?int $id,
        private readonly ?string $link,
        private readonly ?string $created,
        private readonly ?string $modified,
        /** Display name */
        private ?string $name,
        /** Technical identifier, e.g. the database name in a multi-tenant ERP */
        private ?string $technicalIdentifier,
        /** ERP employee ID under which the company's employees are booked */
        private ?string $erpEmployeeId,
        /** ERP business partner code under which the company is registered */
        private ?string $erpCustomerId,
        /** Name of the ERP the company belongs to */
        private ?string $erpName
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            created: self::toString($data['created'] ?? null),
            modified: self::toString($data['modified'] ?? null),
            name: self::toString($data['name'] ?? null),
            technicalIdentifier: self::toString($data['technicalIdentifier'] ?? null),
            erpEmployeeId: self::toString($data['erpEmployeeId'] ?? null),
            erpCustomerId: self::toString($data['erpCustomerId'] ?? null),
            erpName: self::toString($data['erpName'] ?? null)
        );
    }

    /**
     * The writable fields that are set. `erpName` can be set when creating a company only;
     * Docbee treats it as read-only afterwards.
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'technicalIdentifier' => $this->technicalIdentifier,
            'erpEmployeeId' => $this->erpEmployeeId,
            'erpCustomerId' => $this->erpCustomerId,
            'erpName' => $this->erpName,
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
    public function getCreated(): ?string
    {
        return $this->created;
    }
    public function getModified(): ?string
    {
        return $this->modified;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getTechnicalIdentifier(): ?string
    {
        return $this->technicalIdentifier;
    }
    public function getErpEmployeeId(): ?string
    {
        return $this->erpEmployeeId;
    }
    public function getErpCustomerId(): ?string
    {
        return $this->erpCustomerId;
    }
    public function getErpName(): ?string
    {
        return $this->erpName;
    }
}
