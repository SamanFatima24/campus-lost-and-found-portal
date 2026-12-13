<?php

namespace App\Services;

use InvalidArgumentException;

class ClaimStatusWorkflow
{
    public const PENDING = 'pending';
    public const UNDER_REVIEW = 'under_review';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    public static function statuses(): array
    {
        return [
            self::PENDING,
            self::UNDER_REVIEW,
            self::APPROVED,
            self::REJECTED,
        ];
    }

    public static function allowedTransitions(): array
    {
        return [
            self::PENDING => [self::UNDER_REVIEW, self::APPROVED, self::REJECTED],
            self::UNDER_REVIEW => [self::APPROVED, self::REJECTED, self::PENDING],
            self::APPROVED => [],
            self::REJECTED => [],
        ];
    }

    public function canTransition(string $from, string $to): bool
    {
        $this->assertKnownStatus($from);
        $this->assertKnownStatus($to);

        return in_array($to, self::allowedTransitions()[$from], true);
    }

    public function transition(string $from, string $to): string
    {
        if (! $this->canTransition($from, $to)) {
            throw new InvalidArgumentException("Claim status transition from '{$from}' to '{$to}' is not allowed.");
        }

        return $to;
    }

    private function assertKnownStatus(string $status): void
    {
        if (! in_array($status, self::statuses(), true)) {
            throw new InvalidArgumentException("Unknown claim status '{$status}'.");
        }
    }
}
