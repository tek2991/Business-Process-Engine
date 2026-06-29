<?php

namespace Tek2991\BusinessProcessEngine\DTOs;

class StepResult
{
    private function __construct(
        public readonly string $status,
        public readonly ?string $reason = null,
        public readonly ?\DateTimeInterface $retryAfter = null,
        public readonly array $metadata = []
    ) {}

    public static function completed(array $metadata = []): self
    {
        return new self('completed', null, null, $metadata);
    }

    public static function failed(string $reason, array $metadata = []): self
    {
        return new self('failed', $reason, null, $metadata);
    }

    public static function skipped(string $reason = null, array $metadata = []): self
    {
        return new self('skipped', $reason, null, $metadata);
    }

    public static function waiting(array $metadata = []): self
    {
        return new self('waiting', null, null, $metadata);
    }

    public static function retryAfter(\DateTimeInterface $time, string $reason = null, array $metadata = []): self
    {
        return new self('retrying', $reason, $time, $metadata);
    }
}
