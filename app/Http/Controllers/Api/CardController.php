<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CardRequest;
use App\Models\Card;
use App\Repositories\CardRepository;
use App\Services\CardService;
use App\Services\CommunicationStrategyManager;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CardController extends Controller
{
    public function __construct(
        private CardRepository $cardRepository,
        private CardService $cardService,
        private CommunicationStrategyManager $strategyManager
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $cards = $this->cardRepository->getFilteredCards($request->all());
        
        return response()->json([
            'success' => true,
            'data' => $cards,
            'message' => 'Cards retrieved successfully'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CardRequest $request): JsonResponse
    {
        $card = $this->cardService->createCard($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $card,
            'message' => 'Card created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Card $card): JsonResponse
    {
        $card = $this->cardRepository->getCardWithTranslations($card);
        
        return response()->json([
            'success' => true,
            'data' => $card,
            'message' => 'Card retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CardRequest $request, Card $card): JsonResponse
    {
        $card = $this->cardService->updateCard($card, $request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $card,
            'message' => 'Card updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Card $card): JsonResponse
    {
        $this->cardService->deleteCard($card);
        
        return response()->json([
            'success' => true,
            'message' => 'Card deleted successfully'
        ]);
    }

    /**
     * Use a card (record interaction)
     */
    public function use(Request $request, Card $card): JsonResponse
    {
        $context = $request->only(['interaction_method', 'language', 'context_data']);
        $this->cardService->recordUsage($card, $request->user(), $context);
        
        return response()->json([
            'success' => true,
            'message' => 'Card usage recorded successfully'
        ]);
    }

    /**
     * Search card by RFID code
     */
    public function searchByCode(string $code): JsonResponse
    {
        $card = $this->cardRepository->findByRfidCode($code);
        
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Card not found'
            ], 404);
        }
        
        $card = $this->cardRepository->getCardWithTranslations($card);
        
        return response()->json([
            'success' => true,
            'data' => $card,
            'message' => 'Card found successfully'
        ]);
    }

    /**
     * Process card interaction with specific communication method
     */
    public function interact(Request $request, Card $card): JsonResponse
    {
        $method = $request->input('method', $card->interaction_method);
        $language = $request->input('language', auth()->user()->preferred_language ?? 'es');
        
        try {
            $interaction = $this->strategyManager->processInteraction($method, $card, [
                'language' => $language,
                'user_id' => auth()->id(),
                'context_data' => $request->all(),
            ]);
            
            // Record the usage
            $this->cardService->recordUsage($card, auth()->user(), [
                'interaction_method' => $method,
                'language' => $language,
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $interaction,
                'message' => 'Card interaction processed successfully'
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get card statistics
     */
    public function statistics(Card $card): JsonResponse
    {
        $statistics = $this->cardService->getCardStatistics($card);
        
        return response()->json([
            'success' => true,
            'data' => $statistics,
            'message' => 'Card statistics retrieved successfully'
        ]);
    }

    /**
     * Get cards by category
     */
    public function byCategory(string $category): JsonResponse
    {
        $cards = $this->cardRepository->getCardsByCategory($category);
        
        return response()->json([
            'success' => true,
            'data' => $cards,
            'message' => 'Cards retrieved by category successfully'
        ]);
    }

    /**
     * Get cards by interaction method
     */
    public function byMethod(string $method): JsonResponse
    {
        $cards = $this->cardRepository->getCardsByMethod($method);
        
        return response()->json([
            'success' => true,
            'data' => $cards,
            'message' => 'Cards retrieved by method successfully'
        ]);
    }

    /**
     * Get cards by difficulty level
     */
    public function byDifficulty(int $level): JsonResponse
    {
        $cards = $this->cardRepository->getCardsByDifficulty($level);

        return response()->json([
            'success' => true,
            'data' => $cards,
            'message' => 'Cards retrieved by difficulty successfully'
        ]);
    }

    /**
     * Add a card to user's favorites
     */
    public function addToFavorites(Request $request, Card $card): JsonResponse
    {
        $user = $request->user();

        if ($user->favorites()->where('card_id', $card->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Card already in favorites'
            ], 409);
        }

        $user->favorites()->attach($card->id);

        return response()->json([
            'success' => true,
            'message' => 'Card added to favorites successfully'
        ]);
    }

    /**
     * List all favorite cards of the user
     */
    public function listFavorites(Request $request): JsonResponse
    {
        $user = $request->user();
        $favorites = $user->favorites()->get();

        return response()->json([
            'success' => true,
            'data' => $favorites,
            'message' => 'Favorite cards retrieved successfully'
        ]);
    }
}
