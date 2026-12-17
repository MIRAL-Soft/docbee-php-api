<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a Docbee RuleEngineConditionCollection record: a group of conditions.
 *
 * Every rule-engine action has one root group (`treeLevel` 1, no `superordinate`).
 * A group combines its conditions and its subgroups with `AND` or `OR` (`type`);
 * groups nest at most three levels deep.
 */
final class RuleEngineConditionCollectionDTO extends AbstractDTO
{
    public function __construct(
        /** Unique identifier representing a specific ruleEngineConditionCollection */
        private readonly ?int $id,
        /** REST API Link */
        private readonly ?string $link,
        /** The operator the members of the group are combined with: `AND` or `OR` */
        private ?string $type,
        /** The group this group hangs below, null for the root group */
        private ?int $superordinate,
        /** The 1-based depth of the group, at most 3 */
        private readonly ?int $treeLevel,
        /**
         * IDs of the conditions in this group
         * @var array<int, int>|null
         */
        private readonly ?array $conditions
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            type: self::toString($data['type'] ?? null),
            superordinate: self::toInt($data['superordinate'] ?? null),
            treeLevel: self::toInt($data['treeLevel'] ?? null),
            conditions: isset($data['conditions']) && is_array($data['conditions'])
                ? array_values(array_map('intval', $data['conditions']))
                : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'superordinate' => $this->superordinate,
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
    public function getType(): ?string
    {
        return $this->type;
    }
    public function getSuperordinate(): ?int
    {
        return $this->superordinate;
    }
    public function getTreeLevel(): ?int
    {
        return $this->treeLevel;
    }
    /**
     * @return array<int, int>|null
     */
    public function getConditions(): ?array
    {
        return $this->conditions;
    }
    /** True for the action's root group. */
    public function isRoot(): bool
    {
        return $this->superordinate === null;
    }
}
