<?php

namespace App\Services;

use App\Strategies\CommunicationStrategyInterface;
use App\Strategies\VisualCommunicationStrategy;
use App\Strategies\AuditoryCommunicationStrategy;
use App\Strategies\TactileCommunicationStrategy;

class CommunicationStrategyManager
{
    private array $strategies = [];

    public function __construct()
    {
        $this->registerStrategies();
    }

    /**
     * Register all available communication strategies
     */
    private function registerStrategies(): void
    {
        $this->strategies = [
            'visual' => new VisualCommunicationStrategy(),
            'auditory' => new AuditoryCommunicationStrategy(),
            'tactile' => new TactileCommunicationStrategy(),
        ];
    }

    /**
     * Get strategy for specific method
     */
    public function getStrategy(string $method): CommunicationStrategyInterface
    {
        if (!isset($this->strategies[$method])) {
            throw new \InvalidArgumentException("Communication method '{$method}' not supported.");
        }

        return $this->strategies[$method];
    }

    /**
     * Get all available strategies
     */
    public function getAllStrategies(): array
    {
        return $this->strategies;
    }

    /**
     * Get available method names
     */
    public function getAvailableMethods(): array
    {
        return array_keys($this->strategies);
    }

    /**
     * Check if method is supported
     */
    public function supports(string $method): bool
    {
        return isset($this->strategies[$method]);
    }

    /**
     * Process interaction using the appropriate strategy
     */
    public function processInteraction(string $method, $card, array $context = []): array
    {
        $strategy = $this->getStrategy($method);
        return $strategy->processInteraction($card, $context);
    }
}
