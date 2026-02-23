<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PokemonController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $pokemons = Pokemon::where('user_id', $request->user()->id)->get();

        return response()->json([
            'success' => true,
            'data' => $pokemons,
            'message' => 'Pokémons listados com sucesso'
        ]);
    }


    public function show(Request $request, Pokemon $pokemon): JsonResponse
    {
        
        if ($pokemon->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado. Este pokémon não pertence a você.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $pokemon,
            'message' => 'Pokémon obtido com sucesso'
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:pokemons',
            'type' => 'required|string',
            'image_url' => 'nullable|url',
        ]);

        $pokemon = Pokemon::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'data' => $pokemon,
            'message' => 'Pokémon criado com sucesso'
        ], 201);
    }


    public function update(Request $request, Pokemon $pokemon): JsonResponse
    {

        if ($pokemon->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado. Este pokémon não pertence a você.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'string|unique:pokemons,name,' . $pokemon->id,
            'type' => 'string',
            'image_url' => 'nullable|url',
        ]);

        $pokemon->update($validated);

        return response()->json([
            'success' => true,
            'data' => $pokemon,
            'message' => 'Pokémon atualizado com sucesso'
        ]);
    }


    public function destroy(Request $request, Pokemon $pokemon): JsonResponse
    {

        if ($pokemon->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado. Este pokémon não pertence a você.'
            ], 403);
        }

        $pokemon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pokémon deletado com sucesso'
        ]);
    }
}
