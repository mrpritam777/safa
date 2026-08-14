<?php

namespace App\Services\Blockchain;

use InvalidArgumentException;

/**
 * Resolves the active blockchain provider for a given network.
 *
 * Add new providers to the map below and register their credentials/settings
 * in the admin Marketplace/Security settings. The rest of the app uses this
 * manager (and the BlockchainProvider interface) so providers are replaceable.
 */
class BlockchainManager
{
    /** @var array<string, class-string<BlockchainProvider>> */
    protected array $providers = [
        'manual' => ManualProvider::class,
        // 'tatum'    => TatumProvider::class,      // future
        // 'trongrid' => TronGridProvider::class,   // future
        // 'bnbbsc'   => BscBep20Provider::class,   // future
        // 'nowpayments' => NowPaymentsProvider::class, // future
    ];

    protected ?BlockchainProvider $instance = null;

    /**
     * Get the active provider. Fails safely to ManualProvider when the
     * configured provider is unavailable or not configured.
     */
    public function provider(): BlockchainProvider
    {
        $key = setting('blockchain_provider', 'manual');

        if ($this->instance) {
            return $this->instance;
        }

        if (!isset($this->providers[$key])) {
            $key = 'manual';
        }

        return $this->instance = new $this->providers[$key]();
    }

    /**
     * Validate that a network is currently enabled and usable.
     */
    public function assertNetworkEnabled(string $network): void
    {
        $network = strtoupper($network);
        if (!in_array($network, ['TRC20', 'BEP20'])) {
            throw new Exception('Unsupported network.');
        }
        if (!bool_setting('enable_' . strtolower($network), true)) {
            throw new Exception('This network is currently disabled.');
        }
    }

    /**
     * The wallet address the platform receives deposits on for a network.
     */
    public function receivingAddress(string $network): ?string
    {
        $network = strtoupper($network);
        return setting(strtolower($network) . '_address') ?: null;
    }
}