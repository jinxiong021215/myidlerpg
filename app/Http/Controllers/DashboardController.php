<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Services\BattleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected BattleService $battleService;

    public function __construct(BattleService $battleService)
    {
        $this->battleService = $battleService;
    }

    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        $character = $user->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }
        
        // 获取最近的战斗记录
        $recentBattles = $character->battles()
            ->with('enemy')
            ->orderBy('battled_at', 'desc')
            ->limit(10)
            ->get();
        
        // 获取三个装备槽位
        $weapon = $character->weapon;
        $armor = $character->armor;
        $accessory = $character->accessory;
        
        // 获取技能：如果附体了英灵，显示英灵技能；否则显示装备的技能
        $activeSpirit = $character->activeHeroicSpirit();
        if ($activeSpirit) {
            $equippedSkills = $activeSpirit->skills;
        } else {
            $equippedSkills = $character->skills;
        }
        
        // 获取可用敌人列表（用于手动战斗）
        $availableEnemies = \App\Models\Enemy::orderBy('level', 'asc')->get();
        
        return view('dashboard', compact('character', 'recentBattles', 'weapon', 'armor', 'accessory', 'equippedSkills', 'availableEnemies', 'activeSpirit'));
    }
}
