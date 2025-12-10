<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Services\CharacterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CharacterController extends Controller
{
    protected CharacterService $characterService;

    public function __construct(CharacterService $characterService)
    {
        $this->characterService = $characterService;
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->character) {
            return redirect()->route('dashboard');
        }
        
        return view('character.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|min:2',
        ]);

        $user = Auth::user();
        
        if ($user->character) {
            return redirect()->route('dashboard');
        }

        $character = $this->characterService->createCharacterForUser(
            $user->id,
            $request->name
        );

        return redirect()->route('dashboard');
    }
}
