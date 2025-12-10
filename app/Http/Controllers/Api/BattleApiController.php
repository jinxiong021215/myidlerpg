<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Services\BattleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BattleApiController extends Controller
{
    protected BattleService $battleService;

    public function __construct(BattleService $battleService)
    {
        $this->battleService = $battleService;
    }

    public function getStatus(): JsonResponse
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return response()->json(['error' => '角色不存在'], 404);
        }

        // 恢复体力
        $this->battleService->restoreStamina($character);
        
        // 执行自动战斗（只在自动战斗开启且有体力时）
        $battle = null;
        if ($character->is_auto_battle && $character->hasStamina(1)) {
            // 检查距离上次战斗是否至少5秒
            $canBattle = true;
            if ($character->last_battle_at) {
                $secondsSinceLastBattle = now()->diffInSeconds($character->last_battle_at);
                if ($secondsSinceLastBattle < 5) {
                    $canBattle = false;
                }
            }
            
            if ($canBattle) {
                $battle = $this->battleService->autoBattle($character);
            }
        }

        // 刷新角色数据以获取最新状态
        $character->refresh();

        return response()->json([
            'character' => [
                'id' => $character->id,
                'name' => $character->name,
                'level' => $character->level,
                'experience' => $character->experience,
                'experience_to_next_level' => $character->experience_to_next_level,
                'attack' => $character->total_attack,
                'defense' => $character->total_defense,
                'current_hp' => $character->current_hp,
                'max_hp' => $character->total_max_hp,
                'stamina' => $character->stamina,
                'max_stamina' => $character->max_stamina,
                'can_quick_restore' => $character->canQuickRestoreStamina(),
                'quick_restore_cooldown' => $character->getQuickRestoreCooldownSeconds(),
                'is_auto_battle' => $character->is_auto_battle,
                'auto_battle_target_level' => $character->auto_battle_target_level,
                'total_battles' => $character->total_battles,
                'total_wins' => $character->total_wins,
                'total_losses' => $character->total_losses,
            ],
            'battle' => $battle ? [
                'id' => $battle->id,
                'is_victory' => $battle->is_victory,
                'enemy_name' => $battle->enemy->name ?? '未知敌人',
                'experience_gained' => $battle->experience_gained,
                'battled_at' => $battle->battled_at->toIso8601String(),
            ] : null,
        ]);
    }

    public function getRecentBattles(): JsonResponse
    {
        $character = Auth::user()->character;
        
        if (!$character) {
            return response()->json(['error' => '角色不存在'], 404);
        }

        $battles = $character->battles()
            ->with('enemy')
            ->orderBy('battled_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($battle) {
                return [
                    'id' => $battle->id,
                    'enemy_name' => $battle->enemy->name,
                    'is_victory' => $battle->is_victory,
                    'experience_gained' => $battle->experience_gained,
                    'battled_at' => $battle->battled_at->toIso8601String(),
                ];
            });

        return response()->json(['battles' => $battles]);
    }
}
