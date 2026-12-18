<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents a trusted application that users of the tenant may connect through Docbee's
 * OAuth authorization server.
 *
 * `type` is CIMD (a known application identified by its client metadata document URL) or
 * REGISTERED (an application with a generated client ID and secret). The client secret is
 * only part of the answer that created or regenerated it; see {@see getClientSecret()}.
 */
final class OAuthServerClientDTO extends AbstractDTO
{
    public const string TYPE_CIMD       = 'CIMD';
    public const string TYPE_REGISTERED = 'REGISTERED';

    /**
     * @param array<int, string>|null $redirectUris
     */
    public function __construct(
        private readonly ?int $id,
        private readonly ?string $link,
        /** CIMD or REGISTERED; set when creating */
        private ?string $type,
        private ?string $name,
        /** The OAuth client_id: the metadata document URL (CIMD) or the generated ID (REGISTERED) */
        private ?string $clientId,
        private ?array $redirectUris,
        /** Days after which a user's connection to the application expires */
        private ?int $maxGrantLifetimeDays,
        /** The plain client secret; only in the answer that created or regenerated it */
        private readonly ?string $clientSecret
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            id: self::toInt($data['id'] ?? null),
            link: self::toString($data['link'] ?? null),
            type: self::toString($data['type'] ?? null),
            name: self::toString($data['name'] ?? null),
            clientId: self::toString($data['clientId'] ?? null),
            redirectUris: isset($data['redirectUris']) && is_array($data['redirectUris'])
                ? array_values(array_map('strval', $data['redirectUris']))
                : null,
            maxGrantLifetimeDays: self::toInt($data['maxGrantLifetimeDays'] ?? null),
            clientSecret: self::toString($data['clientSecret'] ?? null)
        );
    }

    /**
     * The fields that are set, for create(). On update Docbee changes only `name`,
     * `redirectUris` and `maxGrantLifetimeDays`. The client secret is never sent.
     */
    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'name' => $this->name,
            'clientId' => $this->clientId,
            'redirectUris' => $this->redirectUris,
            'maxGrantLifetimeDays' => $this->maxGrantLifetimeDays,
        ], fn($v) => $v !== null);
    }

    /**
     * Keeps the client secret out of var_dump(), print_r() and debug output.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        $data = $this->toArray();
        $data['id'] = $this->id;
        if ($this->clientSecret !== null) {
            $data['clientSecret'] = '***';
        }
        return $data;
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
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getClientId(): ?string
    {
        return $this->clientId;
    }
    /** @return array<int, string>|null */
    public function getRedirectUris(): ?array
    {
        return $this->redirectUris;
    }
    public function getMaxGrantLifetimeDays(): ?int
    {
        return $this->maxGrantLifetimeDays;
    }
    /** The plain client secret; only set in the answer that created or regenerated it. */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }
}
