<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee Contingent record.
 */
final class ContingentDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific contingent */
        private readonly ?int $id,
        /** created date */
        private readonly ?string $created,
        /** modified date */
        private readonly ?string $modified,
        /** REST API Link */
        private readonly ?string $link,
        /** behavior */
        private readonly ?string $behavior,
        /** customer identifier */
        private readonly ?int $customer,
        /**
         * item identifiers
         * @var array<int|string, mixed>|null
         */
        private readonly ?array $items,
        /** moneyStat */
        private readonly ?float $moneyStat,
        /** timeStat */
        private readonly ?int $timeStat,
        /** type */
        private readonly ?string $type,
        /** deactivated */
        private ?bool $deactivated,
        /**
         * file identifiers
         * @var array<int|string, mixed>|null
         */
        private ?array $files,
        /** moneyThreshold */
        private ?float $moneyThreshold,
        /** name */
        private ?string $name,
        /** showOnInvoice */
        private ?bool $showOnInvoice,
        /** timeThreshold */
        private ?int $timeThreshold,
        /** visibleForCustomer */
        private ?bool $visibleForCustomer,
        /** True if this contingent is managed by an external system */
        private readonly ?bool $external = null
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
            behavior: self::toString($data['behavior'] ?? null),
            customer: self::toInt($data['customer'] ?? null),
            items: isset($data['items']) && is_array($data['items']) ? $data['items'] : null,
            moneyStat: self::toFloat($data['moneyStat'] ?? null),
            timeStat: self::toInt($data['timeStat'] ?? null),
            type: self::toString($data['type'] ?? null),
            deactivated: isset($data['deactivated']) ? self::toBool($data['deactivated']) : null,
            files: isset($data['files']) && is_array($data['files']) ? $data['files'] : null,
            moneyThreshold: self::toFloat($data['moneyThreshold'] ?? null),
            name: self::toString($data['name'] ?? null),
            showOnInvoice: isset($data['showOnInvoice']) ? self::toBool($data['showOnInvoice']) : null,
            timeThreshold: self::toInt($data['timeThreshold'] ?? null),
            visibleForCustomer: isset($data['visibleForCustomer']) ? self::toBool($data['visibleForCustomer']) : null,
            external: isset($data['external']) ? self::toBool($data['external']) : null
        );
    }

    /**
     * @return array<string, mixed>
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'deactivated' => $this->deactivated,
            'files' => $this->files,
            'moneyThreshold' => $this->moneyThreshold,
            'name' => $this->name,
            'showOnInvoice' => $this->showOnInvoice,
            'timeThreshold' => $this->timeThreshold,
            'visibleForCustomer' => $this->visibleForCustomer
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
    public function getBehavior(): ?string
    {
        return $this->behavior;
    }
    public function getCustomer(): ?int
    {
        return $this->customer;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getItems(): ?array
    {
        return $this->items;
    }
    public function getMoneyStat(): ?float
    {
        return $this->moneyStat;
    }
    public function getTimeStat(): ?int
    {
        return $this->timeStat;
    }
    public function getType(): ?string
    {
        return $this->type;
    }
    public function isDeactivated(): ?bool
    {
        return $this->deactivated;
    }
    /**
     * @return array<int|string, mixed>|null
     */
    public function getFiles(): ?array
    {
        return $this->files;
    }
    public function getMoneyThreshold(): ?float
    {
        return $this->moneyThreshold;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getShowOnInvoice(): ?bool
    {
        return $this->showOnInvoice;
    }
    public function getTimeThreshold(): ?int
    {
        return $this->timeThreshold;
    }
    public function getVisibleForCustomer(): ?bool
    {
        return $this->visibleForCustomer;
    }
    public function isExternal(): ?bool
    {
        return $this->external;
    }
}
