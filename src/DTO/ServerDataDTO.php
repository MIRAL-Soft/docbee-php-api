<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\DTO;

/**
 * Represents the version data of the running Docbee server and the Ed25519 public key that
 * signs WorkPipeRunner job envelopes (`GET serverData`). Read-only.
 */
final class ServerDataDTO extends AbstractDTO
{
    public function __construct(
        /** Numeric server version */
        private readonly ?int $serverVersion,
        /** Human-readable server version name */
        private readonly ?string $serverVersionName,
        /**
         * Public key: `algorithm`, `value` and `fingerprint`
         * @var array<string, mixed>|null
         */
        private readonly ?array $publicKey
    ) {
    }

    #[\Override]
    public static function fromArray(array $data): static
    {
        return new self(
            serverVersion: self::toInt($data['serverVersion'] ?? null),
            serverVersionName: self::toString($data['serverVersionName'] ?? null),
            publicKey: isset($data['publicKey']) && is_array($data['publicKey']) ? $data['publicKey'] : null
        );
    }

    #[\Override]
    public function toArray(): array
    {
        return array_filter([
            'serverVersion' => $this->serverVersion,
            'serverVersionName' => $this->serverVersionName,
            'publicKey' => $this->publicKey,
        ], fn($v) => $v !== null);
    }

    /** Always null: the record has no ID. */
    public function getId(): ?int
    {
        return null;
    }
    public function getServerVersion(): ?int
    {
        return $this->serverVersion;
    }
    public function getServerVersionName(): ?string
    {
        return $this->serverVersionName;
    }
    /**
     * @return array<string, mixed>|null
     */
    public function getPublicKey(): ?array
    {
        return $this->publicKey;
    }
    /** The fingerprint administrators compare when confirming the key out of band. */
    public function getPublicKeyFingerprint(): ?string
    {
        $fingerprint = $this->publicKey['fingerprint'] ?? null;
        return is_string($fingerprint) ? $fingerprint : null;
    }
}
