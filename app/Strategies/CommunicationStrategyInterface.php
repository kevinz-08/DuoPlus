<?php

namespace App\Strategies;

use App\Models\Card;

interface CommunicationStrategyInterface
{
    /**
     * Process card interaction based on communication method
     */
    public function processInteraction(Card $card, array $context = []): array;

    /**
     * Get the method name
     */
    public function getMethodName(): string;

    /**
     * Check if this strategy supports the given method
     */
    public function supports(string $method): bool;
}
