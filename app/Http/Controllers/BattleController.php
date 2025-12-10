<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\Enemy;
use App\Models\Region;
use App\Services\BattleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BattleController extends Controller
{
    protected BattleService $battleService;

    public function __construct(BattleService $battleService)
    {
        $this->battleService = $battleService;
    }

    public function index()
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }

        $battles = $character->battles()
            ->with('enemy')
            ->orderBy('battled_at', 'desc')
            ->paginate(20);

        return view('battles.index', compact('battles'));
    }

    public function manualBattle(Request $request)
    {
        $request->validate([
            'enemy_id' => 'required|exists:enemies,id',
        ]);

        $character = Auth::user()->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }

        $enemy = Enemy::findOrFail($request->enemy_id);

        $battle = $this->battleService->performBattle($character, $enemy);

        return redirect()->route('battles.show', $battle->id)
            ->with('success', $battle->is_victory ? '战斗胜利！' : '战斗失败！');
    }

    public function show($id)
    {
        $character = Auth::user()->character;
        
        $battle = $character->battles()
            ->with('enemy')
            ->findOrFail($id);

        return view('battles.show', compact('battle'));
    }

    // 新增：显示地区列表
    public function regions()
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }

        $regions = Region::orderBy('order')->get();

        return view('battle.regions', compact('character', 'regions'));
    }

    // 新增：显示地区内的敌人列表
    public function regionEnemies($regionId)
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }

        $region = Region::findOrFail($regionId);
        $enemies = $region->enemies()->orderBy('level')->get();

        return view('battle.enemies', compact('character', 'region', 'enemies'));
    }

    // 新增：显示战斗准备页面
    public function prepareFight($enemyId)
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return redirect()->route('character.create');
        }

        $enemy = Enemy::with(['skills', 'region'])->findOrFail($enemyId);

        return view('battle.fight', compact('character', 'enemy'));
    }

    // 新增：执行战斗并返回 JSON 结果（用于动画显示）
    public function executeFight(Request $request)
    {
        $request->validate([
            'enemy_id' => 'required|exists:enemies,id',
        ]);

        $character = Auth::user()->character;
        
        if (!$character) {
            return response()->json(['error' => '角色未找到'], 404);
        }

        $enemy = Enemy::findOrFail($request->enemy_id);
        $battle = $this->battleService->performBattle($character, $enemy);

        // 返回战斗日志供前端逐行显示
        // battle_log 是字符串格式，用换行符分隔，需要转换为数组
        $battleLogArray = explode("\n", $battle->battle_log);
        
        return response()->json([
            'success' => true,
            'battle_id' => $battle->id,
            'is_victory' => $battle->is_victory,
            'battle_log' => $battleLogArray,
            'rewards' => [
                'experience' => $battle->experience_gained,
                'gold' => $battle->gold_gained,
            ],
        ]);
    }
}
