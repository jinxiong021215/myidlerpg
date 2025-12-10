<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                战斗准备
            </h2>
            <a href="{{ route('battle.region.enemies', $enemy->region_id) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                ← 返回敌人列表
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- 战斗对比区域 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- 左半边：用户数值 -->
                @php
                    // 根据英灵稀有度设置背景色
                    $characterBgClass = 'from-green-500 to-emerald-600'; // 默认绿色
                    if($character->activeSpirit) {
                        $rarity = $character->activeSpirit->rarity ?? 'common';
                        switch($rarity) {
                            case 'legendary':
                                $characterBgClass = 'from-yellow-500 to-orange-500';
                                break;
                            case 'epic':
                                $characterBgClass = 'from-purple-500 to-purple-600';
                                break;
                            case 'rare':
                                $characterBgClass = 'from-blue-500 to-blue-600';
                                break;
                            default:
                                $characterBgClass = 'from-green-500 to-emerald-600';
                        }
                    }
                @endphp
                <div class="bg-gradient-to-br {{ $characterBgClass }} overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="inline-block bg-white bg-opacity-20 px-4 py-2 rounded-full mb-3">
                                <span class="text-sm font-semibold text-white">你的角色</span>
                            </div>
                            <h3 class="text-3xl font-bold text-white">{{ $character->name }}</h3>
                            <p class="text-sm text-white opacity-90 mt-1">等级 {{ $character->level }}</p>
                        </div>

                        <!-- 角色头像区域 -->
                        <div class="flex justify-center mb-6">
                            @if($character->activeSpirit && $character->activeSpirit->avatar)
                                <div class="relative">
                                    <img src="{{ asset($character->activeSpirit->avatar) }}" 
                                         alt="{{ $character->activeSpirit->name }}" 
                                         class="w-32 h-32 rounded-lg border-4 border-white shadow-lg">
                                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 bg-gray-900 bg-opacity-80 px-3 py-1 rounded-full text-xs font-bold text-white whitespace-nowrap">
                                        {{ $character->activeSpirit->name }}
                                    </div>
                                </div>
                            @else
                                <div class="w-32 h-32 bg-white bg-opacity-30 rounded-lg border-4 border-white flex items-center justify-center">
                                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- 属性值 -->
                        <div class="grid grid-cols-2 gap-3">
                            <!-- 攻击力 -->
                            <div class="bg-red-50 dark:bg-red-900/30 rounded-lg p-3 border-2 border-red-400 dark:border-red-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">攻击力</p>
                                </div>
                                <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ $character->total_attack }}</p>
                            </div>
                            
                            <!-- 防御力 -->
                            <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-3 border-2 border-blue-400 dark:border-blue-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">防御力</p>
                                </div>
                                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $character->total_defense }}</p>
                            </div>
                            
                            <!-- 生命值 -->
                            <div class="bg-green-50 dark:bg-green-900/30 rounded-lg p-3 border-2 border-green-400 dark:border-green-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">生命值</p>
                                </div>
                                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ $character->total_max_hp }}</p>
                            </div>
                            
                            <!-- 体力 -->
                            <div class="bg-purple-50 dark:bg-purple-900/30 rounded-lg p-3 border-2 border-purple-400 dark:border-purple-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">体力</p>
                                </div>
                                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">
                                    @if($character->activeSpirit)
                                        {{ $character->activeSpirit->base_max_stamina }}
                                    @else
                                        {{ $character->max_stamina }}
                                    @endif
                                </p>
                            </div>
                            
                            <!-- 暴击率 -->
                            <div class="bg-orange-50 dark:bg-orange-900/30 rounded-lg p-3 border-2 border-orange-400 dark:border-orange-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 2L3 14h8l-1 8 10-12h-8l1-8z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">暴击率</p>
                                </div>
                                <p class="text-xl font-bold text-orange-600 dark:text-orange-400">{{ $character->total_crit_rate }}%</p>
                            </div>
                            
                            <!-- 闪避率 -->
                            <div class="bg-cyan-50 dark:bg-cyan-900/30 rounded-lg p-3 border-2 border-cyan-400 dark:border-cyan-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">闪避率</p>
                                </div>
                                <p class="text-xl font-bold text-cyan-600 dark:text-cyan-400">{{ $character->total_dodge_rate }}%</p>
                            </div>
                        </div>

                        <!-- 基础属性 -->
                        <div class="mt-4 pt-4 border-t-2 border-white border-opacity-20">
                            <h4 class="text-white text-sm font-bold mb-3 text-center opacity-90">基础属性</h4>
                            <div class="grid grid-cols-5 gap-2">
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">STR</p>
                                    <p class="text-sm font-bold text-white">{{ $character->str ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">INT</p>
                                    <p class="text-sm font-bold text-white">{{ $character->int ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">DEX</p>
                                    <p class="text-sm font-bold text-white">{{ $character->dex ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">CON</p>
                                    <p class="text-sm font-bold text-white">{{ $character->con ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">VIT</p>
                                    <p class="text-sm font-bold text-white">{{ $character->vit ?? 5 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 右半边：敌人数值 -->
                <div class="bg-gradient-to-br from-red-600 to-orange-600 overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="inline-block bg-white bg-opacity-20 px-4 py-2 rounded-full mb-3">
                                <span class="text-sm font-semibold text-white">敌人</span>
                            </div>
                            <h3 class="text-3xl font-bold text-white">{{ $enemy->name }}</h3>
                            <p class="text-sm text-white opacity-90 mt-1">等级 {{ $enemy->level }}</p>
                        </div>

                        <!-- 敌人头像区域 -->
                        <div class="flex justify-center mb-6">
                            @if($enemy->image)
                                <img src="{{ asset($enemy->image) }}" 
                                     alt="{{ $enemy->name }}" 
                                     class="w-32 h-32 object-contain rounded-lg border-4 border-white shadow-lg bg-white bg-opacity-20">
                            @else
                                <div class="w-32 h-32 bg-white bg-opacity-30 rounded-lg border-4 border-white flex items-center justify-center">
                                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- 属性值 -->
                        <div class="grid grid-cols-2 gap-3">
                            <!-- 攻击力 -->
                            <div class="bg-red-50 dark:bg-red-900/30 rounded-lg p-3 border-2 border-red-400 dark:border-red-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">攻击力</p>
                                </div>
                                <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ $enemy->attack }}</p>
                            </div>
                            
                            <!-- 防御力 -->
                            <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-3 border-2 border-blue-400 dark:border-blue-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">防御力</p>
                                </div>
                                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $enemy->defense }}</p>
                            </div>
                            
                            <!-- 生命值 -->
                            <div class="bg-green-50 dark:bg-green-900/30 rounded-lg p-3 border-2 border-green-400 dark:border-green-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">生命值</p>
                                </div>
                                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ $enemy->hp }}</p>
                            </div>
                            
                            <!-- 体力 -->
                            <div class="bg-purple-50 dark:bg-purple-900/30 rounded-lg p-3 border-2 border-purple-400 dark:border-purple-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">体力</p>
                                </div>
                                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $enemy->max_stamina }}</p>
                            </div>
                            
                            <!-- 暴击率 -->
                            <div class="bg-orange-50 dark:bg-orange-900/30 rounded-lg p-3 border-2 border-orange-400 dark:border-orange-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 2L3 14h8l-1 8 10-12h-8l1-8z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">暴击率</p>
                                </div>
                                <p class="text-xl font-bold text-orange-600 dark:text-orange-400">{{ $enemy->crit_rate * 100 }}%</p>
                            </div>
                            
                            <!-- 闪避率 -->
                            <div class="bg-cyan-50 dark:bg-cyan-900/30 rounded-lg p-3 border-2 border-cyan-400 dark:border-cyan-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 font-semibold">闪避率</p>
                                </div>
                                <p class="text-xl font-bold text-cyan-600 dark:text-cyan-400">{{ $enemy->dodge_rate * 100 }}%</p>
                            </div>
                        </div>

                        <!-- 基础属性 -->
                        <div class="mt-4 pt-4 border-t-2 border-white border-opacity-20">
                            <h4 class="text-white text-sm font-bold mb-3 text-center opacity-90">基础属性</h4>
                            <div class="grid grid-cols-5 gap-2">
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">STR</p>
                                    <p class="text-sm font-bold text-white">{{ $enemy->str ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">INT</p>
                                    <p class="text-sm font-bold text-white">{{ $enemy->int ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">DEX</p>
                                    <p class="text-sm font-bold text-white">{{ $enemy->dex ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">CON</p>
                                    <p class="text-sm font-bold text-white">{{ $enemy->con ?? 5 }}</p>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded px-2 py-1 text-center">
                                    <p class="text-xs text-white opacity-75 mb-1">VIT</p>
                                    <p class="text-sm font-bold text-white">{{ $enemy->vit ?? 5 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 战斗按钮 -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6" id="battle-control">
                <div class="p-6 text-center">
                    <button id="start-battle-btn" 
                            class="bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-bold py-4 px-8 rounded-lg text-xl shadow-lg transform hover:scale-105 transition-all duration-300">
                        <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        开始战斗！
                    </button>
                </div>
            </div>

            <!-- 战斗日志区域 -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg" id="battle-log-container" style="display: none;">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        战斗记录
                    </h3>
                    <div id="battle-log" class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 max-h-96 overflow-y-auto font-mono text-sm">
                        <!-- 战斗日志将在这里逐行显示 -->
                    </div>

                    <!-- 战斗结果 -->
                    <div id="battle-result" class="mt-6" style="display: none;">
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <div id="result-content" class="text-center">
                                <!-- 结果将通过 JavaScript 插入 -->
                            </div>
                            <div class="mt-4 flex gap-4 justify-center">
                                <a href="{{ route('battle.region.enemies', $enemy->region_id) }}" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                    返回敌人列表
                                </a>
                                <button id="retry-battle-btn" 
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg">
                                    再战一次
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const startBattleBtn = document.getElementById('start-battle-btn');
        const retryBattleBtn = document.getElementById('retry-battle-btn');
        const battleLogContainer = document.getElementById('battle-log-container');
        const battleLog = document.getElementById('battle-log');
        const battleResult = document.getElementById('battle-result');
        const resultContent = document.getElementById('result-content');
        const enemyId = {{ $enemy->id }};
        const csrfToken = '{{ csrf_token() }}';

        let isAnimating = false;

        startBattleBtn.addEventListener('click', startBattle);
        retryBattleBtn.addEventListener('click', startBattle);

        async function startBattle() {
            if (isAnimating) return;
            
            isAnimating = true;
            startBattleBtn.disabled = true;
            startBattleBtn.classList.add('opacity-50', 'cursor-not-allowed');
            
            // 重置界面
            battleLog.innerHTML = '<div class="text-gray-500 dark:text-gray-400 italic">战斗开始...</div>';
            battleLogContainer.style.display = 'block';
            battleResult.style.display = 'none';

            try {
                // 发送战斗请求
                const response = await fetch('{{ route("battle.execute") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ enemy_id: enemyId })
                });

                const data = await response.json();

                if (!data.success) {
                    throw new Error(data.error || '战斗失败');
                }

                // 清空初始消息
                battleLog.innerHTML = '';

                // 检查战斗日志是否存在
                if (data.battle_log && Array.isArray(data.battle_log) && data.battle_log.length > 0) {
                    // 逐行显示战斗日志（每秒一行）
                    await displayBattleLog(data.battle_log);
                } else {
                    battleLog.innerHTML = '<div class="text-yellow-600 dark:text-yellow-400">战斗日志为空</div>';
                }

                // 显示战斗结果
                displayBattleResult(data);

            } catch (error) {
                console.error('战斗错误:', error);
                console.error('错误详情:', error.stack);
                battleLog.innerHTML = `<div class="text-red-600 dark:text-red-400">
                    <p class="font-bold mb-2">战斗发生错误:</p>
                    <p>${error.message}</p>
                    <p class="text-xs mt-2 opacity-75">请查看浏览器控制台获取更多信息</p>
                </div>`;
            } finally {
                isAnimating = false;
                startBattleBtn.disabled = false;
                startBattleBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        async function displayBattleLog(logs) {
            for (let i = 0; i < logs.length; i++) {
                const log = logs[i];
                const logEntry = document.createElement('div');
                logEntry.className = 'mb-2 p-2 rounded animate-fade-in';
                
                // 根据日志内容设置样式
                if (log.includes('暴击') || log.includes('CRITICAL')) {
                    logEntry.classList.add('bg-orange-100', 'dark:bg-orange-900/30', 'text-orange-800', 'dark:text-orange-300', 'font-bold');
                } else if (log.includes('闪避') || log.includes('MISS')) {
                    logEntry.classList.add('bg-cyan-100', 'dark:bg-cyan-900/30', 'text-cyan-800', 'dark:text-cyan-300');
                } else if (log.includes('击败') || log.includes('胜利')) {
                    logEntry.classList.add('bg-green-100', 'dark:bg-green-900/30', 'text-green-800', 'dark:text-green-300', 'font-bold');
                } else if (log.includes('失败') || log.includes('战败')) {
                    logEntry.classList.add('bg-red-100', 'dark:bg-red-900/30', 'text-red-800', 'dark:text-red-300', 'font-bold');
                } else if (log.includes('使用技能')) {
                    logEntry.classList.add('bg-purple-100', 'dark:bg-purple-900/30', 'text-purple-800', 'dark:text-purple-300', 'font-semibold');
                } else {
                    logEntry.classList.add('text-gray-700', 'dark:text-gray-300');
                }
                
                // 使用 innerHTML 来渲染 HTML 标签（如颜色、样式等）
                logEntry.innerHTML = log;
                battleLog.appendChild(logEntry);
                
                // 滚动到底部
                battleLog.scrollTop = battleLog.scrollHeight;
                
                // 等待 1 秒后显示下一行
                await new Promise(resolve => setTimeout(resolve, 1000));
            }
        }

        function displayBattleResult(data) {
            battleResult.style.display = 'block';
            
            if (data.is_victory) {
                resultContent.innerHTML = `
                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-6">
                        <svg class="w-16 h-16 mx-auto text-green-600 dark:text-green-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h4 class="text-2xl font-bold text-green-600 dark:text-green-400 mb-4">战斗胜利！</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="bg-white dark:bg-gray-800 rounded p-3">
                                <p class="text-gray-600 dark:text-gray-400">获得经验</p>
                                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">+${data.rewards.experience}</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 rounded p-3">
                                <p class="text-gray-600 dark:text-gray-400">获得金币</p>
                                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">+${data.rewards.gold}</p>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                resultContent.innerHTML = `
                    <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-6">
                        <svg class="w-16 h-16 mx-auto text-red-600 dark:text-red-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h4 class="text-2xl font-bold text-red-600 dark:text-red-400 mb-4">战斗失败</h4>
                        <p class="text-gray-600 dark:text-gray-400">继续努力，提升实力后再来挑战吧！</p>
                    </div>
                `;
            }

            // 滚动到结果
            battleResult.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }
    </style>
</x-app-layout>
