<?php

namespace App\Services\Blockchain;

/**
 * Default provider: records the transaction and leaves verification to the
 * administrator. Swapping this class for a live provider (Tatum, TronGrid,
 * BNB APIs, NOWPayments, CoinPayments, BlockBee) requires no other changes
 * in the application.
 */
class ManualProvider implements BlockchainProvider
{
    public function networks(): array
    {
        return ['TRC20', 'BEP20'];
    }

    public function verifyDeposit(string $txid, string $network, string $receivingAddress, string $expectedAmount): bool
    {
        // Manual review: always leave the deposit pending for the admin to approve.
        return false;
    }

    public function send(string $network, string $toAddress, float $amount): bool
    {
        // Manual review: the admin will mark the withdrawal as processed/completed.
        return false;
    }

    public function name(): string
    {
        return 'Manual Review';
    }
}