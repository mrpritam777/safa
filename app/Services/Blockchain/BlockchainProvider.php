<?php

namespace App\Services\Blockchain;

/**
 * A replaceable blockchain provider.
 *
 * Each provider implements verification for deposits (incoming USDT) and
 * withdrawals (outgoing USDT) for a given network. Providers can be swapped
 * (e.g. NOWPayments, CoinPayments, Tatum, TronGrid, BNB APIs) without
 * changing the rest of the application.
 */
interface BlockchainProvider
{
    /**
     * Networks this provider supports, e.g. ['TRC20', 'BEP20'].
     */
    public function networks(): array;

    /**
     * Verify an incoming USDT deposit by inspecting its transaction hash.
     * Returns true when the transaction is confirmed and matches expectations.
     */
    public function verifyDeposit(string $txid, string $network, string $receivingAddress, string $expectedAmount): bool;

    /**
     * Submit/verify a withdrawal transaction. Returns true when sent.
     */
    public function send(string $network, string $toAddress, float $amount): bool;

    /**
     * Display friendly provider name.
     */
    public function name(): string;
}