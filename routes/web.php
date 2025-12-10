<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\BattleController;
use App\Http\Controllers\Api\BattleApiController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\HeroicSpiritController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // 游戏主页
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 角色相关
    Route::prefix('character')->group(function () {
        Route::get('/create', [CharacterController::class, 'create'])->name('character.create');
        Route::post('/create', [CharacterController::class, 'store'])->name('character.store');
    });
    
    // 战斗相关
    Route::prefix('battles')->group(function () {
        Route::get('/', [BattleController::class, 'index'])->name('battles.index');
        Route::post('/manual', [BattleController::class, 'manualBattle'])->name('battles.manual');
        Route::get('/{id}', [BattleController::class, 'show'])->name('battles.show');
    });

    // 战斗页面（新）
    Route::prefix('battle')->group(function () {
        Route::get('/regions', [BattleController::class, 'regions'])->name('battle.regions');
        Route::get('/region/{regionId}/enemies', [BattleController::class, 'regionEnemies'])->name('battle.region.enemies');
        Route::get('/fight/{enemyId}', [BattleController::class, 'prepareFight'])->name('battle.fight');
        Route::post('/execute', [BattleController::class, 'executeFight'])->name('battle.execute');
    });
    
    // 商店
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::post('/shop/buy/{id}', [ShopController::class, 'buy'])->name('shop.buy');
    Route::post('/shop/buy-skill/{id}', [ShopController::class, 'buySkill'])->name('shop.buy-skill');
    
    // 装备
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::post('/equipment/equip/{id}', [EquipmentController::class, 'equip'])->name('equipment.equip');
    Route::post('/equipment/unequip', [EquipmentController::class, 'unequip'])->name('equipment.unequip');
    
    // 技能
    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skills/equip/{id}', [SkillController::class, 'equip'])->name('skills.equip');
    Route::post('/skills/unequip/{id}', [SkillController::class, 'unequip'])->name('skills.unequip');
    
    // 英灵
    Route::get('/heroic-spirits', [HeroicSpiritController::class, 'index'])->name('heroic-spirits.index');
    Route::post('/heroic-spirits/buy/{id}', [HeroicSpiritController::class, 'buy'])->name('heroic-spirits.buy');
    Route::post('/heroic-spirits/activate/{id}', [HeroicSpiritController::class, 'activate'])->name('heroic-spirits.activate');
    Route::delete('/heroic-spirits/deactivate', [HeroicSpiritController::class, 'deactivate'])->name('heroic-spirits.deactivate');
    
    // API 路由
    Route::prefix('api')->group(function () {
        Route::get('/battle/status', [BattleApiController::class, 'getStatus'])->name('api.battle.status');
        Route::get('/battle/recent', [BattleApiController::class, 'getRecentBattles'])->name('api.battle.recent');
    });
    
    // 用户资料（Breeze 的）
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
