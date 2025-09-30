<?php

namespace App\Http\Controllers;

use App\Http\Requests\CardRequest;
use App\Models\Card;
use App\Models\CardUsage;
use App\Repositories\CardRepository;
use App\Services\CardService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CardController extends Controller
{
    public function __construct(
        private CardRepository $cardRepository,
        private CardService $cardService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $cards = $this->cardRepository->getFilteredCards($request->all());
        
        if ($request->expectsJson()) {
            return response()->json($cards);
        }
        
        return view('cards.index', compact('cards'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('cards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CardRequest $request): JsonResponse
    {
        $card = $this->cardService->createCard($request->validated());
        
        return response()->json([
            'message' => 'Card created successfully',
            'card' => $card
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Card $card): View|JsonResponse
    {
        $card = $this->cardRepository->getCardWithTranslations($card);
        
        if (request()->expectsJson()) {
            return response()->json($card);
        }
        
        return view('cards.show', compact('card'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Card $card): View
    {
        return view('cards.edit', compact('card'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CardRequest $request, Card $card): JsonResponse
    {
        $card = $this->cardService->updateCard($card, $request->validated());
        
        return response()->json([
            'message' => 'Card updated successfully',
            'card' => $card
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Card $card): JsonResponse
    {
        $this->cardService->deleteCard($card);
        
        return response()->json([
            'message' => 'Card deleted successfully'
        ]);
    }

    /**
     * Play a card (interactive mode)
     */
    public function play(Card $card): View|JsonResponse
    {
        $card = $this->cardRepository->getCardWithTranslations($card);
        
        if (request()->expectsJson()) {
            return response()->json($card);
        }
        
        return view('cards.play', compact('card'));
    }

    /**
     * Record card usage
     */
    public function use(Request $request, Card $card): JsonResponse
    {
        $this->cardService->recordUsage($card, $request->user(), $request->all());
        
        return response()->json([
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
                'message' => 'Card not found'
            ], 404);
        }
        
        return response()->json($card);
    }
}
