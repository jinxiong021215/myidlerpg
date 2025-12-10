@extends('layouts.app')

@section('title', '主页')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- 角色信息卡片 -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-3">
                            @php
                                $activeSpirit = $character->activeHeroicSpirit();
                            @endphp
                            @if($activeSpirit && $activeSpirit->avatar)
                                <img src="{{ asset($activeSpirit->avatar) }}" alt="{{ $activeSpirit->name }}" class="w-20 h-20 rounded object-cover border-2 border-purple-500">
                            @endif
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $character->name }}</h2>
                                @if($activeSpirit)
                                    <div class="mt-1 text-sm text-purple-600 dark:text-purple-400 font-semibold">
                                        ✨ 附体中：{{ $activeSpirit->name }} ({{ $activeSpirit->title }})
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="text-xl font-bold text-yellow-600 flex items-center gap-2">
                            💰 <span id="character-gold">{{ number_format($character->gold) }}</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">等级</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white" id="character-level">{{ $character->level }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">经验值</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white" id="character-experience">
                                {{ number_format($character->experience) }} / {{ number_format($character->experience_to_next_level) }}
                            </p>
                        </div>
                    </div>

                    <!-- 经验条 -->
                    <div class="mb-6">
                        <div class="w-full bg-gray-200 rounded-full h-4 dark:bg-gray-700">
                            <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" id="experience-bar" data-exp="{{ $character->experience }}" data-exp-max="{{ $character->experience_to_next_level }}"></div>
                        </div>
                    </div>

                    <!-- 主要属性 -->
                    <div class="border-t border-b border-gray-200 dark:border-gray-700 py-4 mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            主要属性
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <!-- 攻击力 -->
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 border-2 border-red-400 dark:border-red-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">攻击力</p>
                                </div>
                                <p class="text-xl font-bold text-red-600 dark:text-red-400">
                                    <span class="text-sm opacity-60" id="character-base-attack">({{ $character->attack }})</span>
                                    <span id="character-attack">{{ $character->total_attack }}</span>
                                </p>
                            </div>
                            
                            <!-- 防御力 -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 border-2 border-blue-400 dark:border-blue-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">防御力</p>
                                </div>
                                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">
                                    <span class="text-sm opacity-60" id="character-base-defense">({{ $character->defense }})</span>
                                    <span id="character-defense">{{ $character->total_defense }}</span>
                                </p>
                            </div>
                            
                            <!-- 生命值 -->
                            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3 border-2 border-green-400 dark:border-green-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">生命值</p>
                                </div>
                                <p class="text-xl font-bold text-green-600 dark:text-green-400">
                                    <span class="text-sm opacity-60">({{ $character->max_hp }})</span>
                                    <span id="character-base-hp">{{ $character->total_max_hp }}</span>
                                </p>
                            </div>
                            
                            <!-- 体力（战斗中使用） -->
                            <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 border-2 border-purple-400 dark:border-purple-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">体力</p>
                                </div>
                                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">
                                    @php
                                        $displayStamina = $activeSpirit ? $activeSpirit->base_max_stamina : $character->max_stamina;
                                        $baseStamina = $activeSpirit ? $activeSpirit->base_max_stamina : $character->max_stamina;
                                    @endphp
                                    <span class="text-sm opacity-60">({{ $baseStamina }})</span>
                                    <span>{{ $displayStamina }}</span>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">每场战斗满值开始</p>
                            </div>

                            <!-- MP（魔法值） -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 border-2 border-blue-400 dark:border-blue-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">MP</p>
                                </div>
                                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">
                                    @php
                                        $displayMp = $activeSpirit ? $activeSpirit->base_max_mp : $character->max_mp;
                                        $baseMp = $activeSpirit ? $activeSpirit->base_max_mp : $character->max_mp;
                                    @endphp
                                    <span class="text-sm opacity-60">({{ $baseMp }})</span>
                                    <span>{{ $displayMp }}</span>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">当前: {{ $character->current_mp }}</p>
                            </div>
                            
                            <!-- 暴击率 -->
                            <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-3 border-2 border-orange-400 dark:border-orange-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 2L3 14h8l-1 8 10-12h-8l1-8z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">暴击率</p>
                                </div>
                                <p class="text-xl font-bold text-orange-600 dark:text-orange-400">
                                    @php
                                        $baseCritRate = $activeSpirit ? ($activeSpirit->base_crit_rate * 100) : ($character->crit_rate ?? 5);
                                    @endphp
                                    <span class="text-sm opacity-60">({{ $baseCritRate }})</span>
                                    <span>{{ $character->total_crit_rate }}%</span>
                                </p>
                            </div>
                            
                            <!-- 暴击伤害 -->
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 border-2 border-red-500 dark:border-red-700">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L3 14h8l-1 8 10-12h-8z"></path>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">暴击伤害</p>
                                </div>
                                <p class="text-xl font-bold text-red-600 dark:text-red-400">
                                    @php
                                        $baseCritDamage = $activeSpirit ? ($activeSpirit->base_crit_damage * 100) : ($character->crit_damage ?? 150);
                                    @endphp
                                    <span class="text-sm opacity-60">({{ $baseCritDamage }})</span>
                                    <span>{{ $character->total_crit_damage }}%</span>
                                </p>
                            </div>
                            
                            <!-- 闪避率 -->
                            <div class="bg-cyan-50 dark:bg-cyan-900/20 rounded-lg p-3 border-2 border-cyan-400 dark:border-cyan-600">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">闪避率</p>
                                </div>
                                <p class="text-xl font-bold text-cyan-600 dark:text-cyan-400">
                                    @php
                                        $baseDodgeRate = $activeSpirit ? ($activeSpirit->base_dodge_rate * 100) : ($character->dodge_rate ?? 5);
                                    @endphp
                                    <span class="text-sm opacity-60">({{ $baseDodgeRate }})</span>
                                    <span>{{ $character->total_dodge_rate }}%</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 基础属性 -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold">基础属性</h3>
                                <span class="text-xs text-gray-500 dark:text-gray-400">影响战斗计算</span>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                                <!-- STR (力量) -->
                                <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4 border-2 border-red-400 dark:border-red-600 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-2">
                                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                        </svg>
                                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">STR</p>
                                    </div>
                                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $character->str ?? 5 }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">力量</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">+{{ ($character->str ?? 5) * 5 }}% 攻击</p>
                                </div>

                                <!-- INT (智力) -->
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border-2 border-blue-400 dark:border-blue-600 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-2">
                                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                                        </svg>
                                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">INT</p>
                                    </div>
                                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $character->int ?? 5 }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">智力</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">+{{ ($character->int ?? 5) * 5 }}% MP</p>
                                </div>

                                <!-- DEX (敏捷) -->
                                <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4 border-2 border-yellow-400 dark:border-yellow-600 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">DEX</p>
                                    </div>
                                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $character->dex ?? 5 }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">敏捷</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">+{{ number_format(($character->dex ?? 5) * 0.35, 1) }} 命中/回避</p>
                                </div>

                                <!-- CON (体质) -->
                                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4 border-2 border-green-400 dark:border-green-600 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-2">
                                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">CON</p>
                                    </div>
                                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $character->con ?? 5 }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">体质</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">+{{ ($character->con ?? 5) * 10 }} HP</p>
                                </div>

                                <!-- VIT (活力) -->
                                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4 border-2 border-purple-400 dark:border-purple-600 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-2">
                                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                                        </svg>
                                        <p class="text-sm font-bold text-gray-700 dark:text-gray-300">VIT</p>
                                    </div>
                                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $character->vit ?? 5 }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">活力</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">+{{ ($character->vit ?? 5) * 5 }}% 防御</p>
                                </div>
                            </div>

                            <!-- 属性说明 -->
                            <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    <span class="font-semibold">提示：</span>
                                    基础属性影响战斗中的各项数值。STR影响攻击力，INT影响魔力，DEX影响命中/回避/暴击，CON影响生命和体力，VIT影响防御力。
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 当前装备（三个槽位） -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                </svg>
                                当前装备
                            </h3>
                            <a href="{{ route('equipment.index') }}" class="text-xs text-purple-600 hover:text-purple-800 underline">
                                管理装备
                            </a>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <!-- 武器槽位 -->
                            <div class="p-3 rounded-lg border-2 {{ $weapon ? 'bg-red-50 dark:bg-red-900/20 border-red-300 dark:border-red-700' : 'bg-gray-50 dark:bg-gray-700/30 border-dashed border-gray-300 dark:border-gray-600' }}">
                                <div class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2 flex items-center gap-1">
                                    <span>🗡️</span> 武器
                                </div>
                                @if($weapon)
                                    <div class="font-bold text-sm text-gray-900 dark:text-white">{{ $weapon->name }}</div>
                                    <div class="text-xs space-y-0.5 mt-1">
                                        @if($weapon->attack_bonus > 0)
                                            <div class="text-red-600">⚔️ +{{ $weapon->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($weapon->defense_bonus > 0)
                                            <div class="text-blue-600">🛡️ +{{ $weapon->defense_bonus }} 防御</div>
                                        @endif
                                        @if($weapon->hp_bonus > 0)
                                            <div class="text-green-600">❤️ +{{ $weapon->hp_bonus }} 生命</div>
                                        @endif
                                        @if($weapon->crit_rate_bonus > 0)
                                            <div class="text-yellow-600">💥 +{{ $weapon->crit_rate_bonus }}%暴击</div>
                                        @endif
                                        @if($weapon->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600">🌀 +{{ $weapon->dodge_rate_bonus }}%闪避</div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-xs text-gray-400 dark:text-gray-500">未装备</div>
                                @endif
                            </div>
                            
                            <!-- 护甲槽位 -->
                            <div class="p-3 rounded-lg border-2 {{ $armor ? 'bg-blue-50 dark:bg-blue-900/20 border-blue-300 dark:border-blue-700' : 'bg-gray-50 dark:bg-gray-700/30 border-dashed border-gray-300 dark:border-gray-600' }}">
                                <div class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2 flex items-center gap-1">
                                    <span>🛡️</span> 护甲
                                </div>
                                @if($armor)
                                    <div class="font-bold text-sm text-gray-900 dark:text-white">{{ $armor->name }}</div>
                                    <div class="text-xs space-y-0.5 mt-1">
                                        @if($armor->attack_bonus > 0)
                                            <div class="text-red-600">⚔️ +{{ $armor->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($armor->defense_bonus > 0)
                                            <div class="text-blue-600">🛡️ +{{ $armor->defense_bonus }} 防御</div>
                                        @endif
                                        @if($armor->hp_bonus > 0)
                                            <div class="text-green-600">❤️ +{{ $armor->hp_bonus }} 生命</div>
                                        @endif
                                        @if($armor->crit_rate_bonus > 0)
                                            <div class="text-yellow-600">💥 +{{ $armor->crit_rate_bonus }}%暴击</div>
                                        @endif
                                        @if($armor->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600">🌀 +{{ $armor->dodge_rate_bonus }}%闪避</div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-xs text-gray-400 dark:text-gray-500">未装备</div>
                                @endif
                            </div>
                            
                            <!-- 首饰槽位 -->
                            <div class="p-3 rounded-lg border-2 {{ $accessory ? 'bg-purple-50 dark:bg-purple-900/20 border-purple-300 dark:border-purple-700' : 'bg-gray-50 dark:bg-gray-700/30 border-dashed border-gray-300 dark:border-gray-600' }}">
                                <div class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2 flex items-center gap-1">
                                    <span>💎</span> 首饰
                                </div>
                                @if($accessory)
                                    <div class="font-bold text-sm text-gray-900 dark:text-white">{{ $accessory->name }}</div>
                                    <div class="text-xs space-y-0.5 mt-1">
                                        @if($accessory->attack_bonus > 0)
                                            <div class="text-red-600">⚔️ +{{ $accessory->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($accessory->defense_bonus > 0)
                                            <div class="text-blue-600">🛡️ +{{ $accessory->defense_bonus }} 防御</div>
                                        @endif
                                        @if($accessory->hp_bonus > 0)
                                            <div class="text-green-600">❤️ +{{ $accessory->hp_bonus }} 生命</div>
                                        @endif
                                        @if($accessory->crit_rate_bonus > 0)
                                            <div class="text-yellow-600">💥 +{{ $accessory->crit_rate_bonus }}%暴击</div>
                                        @endif
                                        @if($accessory->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600">🌀 +{{ $accessory->dodge_rate_bonus }}%闪避</div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-xs text-gray-400 dark:text-gray-500">未装备</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- 当前技能 -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                @if(isset($activeSpirit) && $activeSpirit)
                                    英灵技能（{{ $activeSpirit->name }}）
                                @else
                                    装备技能
                                @endif
                            </h3>
                            @if(!isset($activeSpirit) || !$activeSpirit)
                                <a href="{{ route('skills.index') }}" class="text-xs text-purple-600 hover:text-purple-800 underline">
                                    管理技能
                                </a>
                            @endif
                        </div>
                        
                        @if($equippedSkills->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($equippedSkills as $skill)
                                    <div class="p-3 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-lg border-2 border-indigo-300 dark:border-indigo-700">
                                        <div class="flex items-center justify-between mb-1">
                                            <div class="font-bold text-sm text-gray-900 dark:text-white">{{ $skill->name }}</div>
                                            <span class="px-2 py-0.5 text-xs rounded 
                                                {{ $skill->type === 'attack' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $skill->type === 'buff' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $skill->type === 'heal' ? 'bg-blue-100 text-blue-800' : '' }}">
                                                {{ $skill->type === 'attack' ? '攻击' : ($skill->type === 'buff' ? '增益' : '治疗') }}
                                            </span>
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">{{ $skill->description }}</div>
                                        <div class="flex items-center gap-2 mt-2 text-xs flex-wrap">
                                            @if($skill->stamina_cost > 0)
                                                <span class="text-purple-600 dark:text-purple-400">💫 {{ $skill->stamina_cost }} 体力</span>
                                            @endif
                                            @if($skill->mp_cost > 0)
                                                <span class="text-blue-600 dark:text-blue-400">🔮 {{ $skill->mp_cost }} MP</span>
                                            @endif
                                            @if($skill->damage > 0)
                                                <span class="text-red-600">⚔️ {{ $skill->damage }} 伤害</span>
                                            @endif
                                            @if($skill->healing > 0)
                                                <span class="text-green-600">❤️ {{ $skill->healing }} 治疗</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 text-center">
                                @if(isset($activeSpirit) && $activeSpirit)
                                    <p class="text-sm text-gray-500 dark:text-gray-400">当前英灵没有技能</p>
                                @else
                                    <p class="text-sm text-gray-500 dark:text-gray-400">未装备任何技能</p>
                                    <a href="{{ route('skills.index') }}" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                        前往技能页面
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- 战斗控制 -->
                    <div class="border-t pt-4">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">战斗</h3>
                        
                        <!-- 手动战斗 -->
                        <div class="mb-4">
                            <label for="manual_battle_enemy" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                手动战斗 - 选择敌人
                            </label>
                            <div class="flex gap-2">
                                <select id="manual_battle_enemy" 
                                        class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option value="">选择敌人...</option>
                                    @foreach($availableEnemies as $enemy)
                                        <option value="{{ $enemy->id }}" 
                                                data-level="{{ $enemy->level }}"
                                                data-attack="{{ $enemy->attack }}"
                                                data-defense="{{ $enemy->defense }}"
                                                data-hp="{{ $enemy->hp }}"
                                                data-exp="{{ $enemy->experience_reward }}">
                                            {{ $enemy->name }} (Lv.{{ $enemy->level }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" id="manual-battle-btn" 
                                        class="bg-blue-600 hover:bg-blue-700 !text-white font-bold py-3 px-6 rounded-lg shadow-lg transition-all hover:shadow-xl whitespace-nowrap border-2 border-blue-800"
                                        style="color: white !important;">
                                    <span style="color: white !important;">⚔️ 开始战斗</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 战斗详情 -->
                    <div class="border-t pt-4 mt-4" id="battle-details" style="display: none;">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">最新战斗详情</h3>
                        <div id="battle-details-content" class="bg-gray-50 dark:bg-gray-700 rounded p-4">
                            <!-- 战斗详情将通过JavaScript动态填充 -->
                        </div>
                    </div>

                    <!-- 战斗统计 -->
                    <div class="border-t pt-4 mt-4">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            战斗统计
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <!-- 总战斗数 -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-lg p-4 shadow-sm border border-gray-200 dark:border-gray-600">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">总战斗</p>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white" id="total-battles">{{ number_format($character->total_battles) }}</p>
                            </div>
                            
                            <!-- 胜利 -->
                            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/30 dark:to-green-900/20 rounded-lg p-4 shadow-sm border border-green-200 dark:border-green-800">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">胜利</p>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <p class="text-2xl font-bold text-green-600 dark:text-green-400" id="total-wins">{{ number_format($character->total_wins) }}</p>
                                    @if($character->total_battles > 0)
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            ({{ round(($character->total_wins / $character->total_battles) * 100, 1) }}%)
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- 失败 -->
                            <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/30 dark:to-red-900/20 rounded-lg p-4 shadow-sm border border-red-200 dark:border-red-800">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">失败</p>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <p class="text-2xl font-bold text-red-600 dark:text-red-400" id="total-losses">{{ number_format($character->total_losses) }}</p>
                                    @if($character->total_battles > 0)
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            ({{ round(($character->total_losses / $character->total_battles) * 100, 1) }}%)
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- 胜率 -->
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/30 dark:to-blue-900/20 rounded-lg p-4 shadow-sm border border-blue-200 dark:border-blue-800">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">胜率</p>
                                </div>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    @if($character->total_battles > 0)
                                        {{ round(($character->total_wins / $character->total_battles) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 最近战斗记录 -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        最近战斗
                    </h3>
                    <div class="space-y-3" id="recent-battles">
                        @forelse($recentBattles as $battle)
                            <div class="border-b pb-3 last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-700/50 rounded px-2 py-2 -mx-2 transition-colors cursor-pointer battle-item" data-battle-id="{{ $battle->id }}">
                                <div class="flex justify-between items-start gap-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $battle->enemy->name }}</p>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">
                                                Lv.{{ $battle->enemy->level }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-gray-600 dark:text-gray-400">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $battle->battled_at->diffForHumans() }}
                                            </span>
                                            @if($battle->damage_dealt > 0)
                                                <span class="flex items-center gap-1 text-green-600 dark:text-green-400">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                    </svg>
                                                    {{ $battle->damage_dealt }}
                                                </span>
                                            @endif
                                            @if($battle->damage_taken > 0)
                                                <span class="flex items-center gap-1 text-red-600 dark:text-red-400">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                    {{ $battle->damage_taken }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right flex flex-col items-end gap-1">
                                        @if($battle->is_victory)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                ✓ 胜利
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                ✗ 失败
                                            </span>
                                        @endif
                                        @if($battle->experience_gained > 0)
                                            <span class="text-xs text-blue-600 dark:text-blue-400 font-semibold bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded">
                                                +{{ $battle->experience_gained }} EXP
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                                <p class="text-gray-500 dark:text-gray-400">暂无战斗记录</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">选择敌人开始你的第一场战斗</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 格式化数字
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// 格式化时间（相对时间）
function formatRelativeTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return '刚刚';
    if (diff < 3600) return Math.floor(diff / 60) + '分钟前';
    if (diff < 86400) return Math.floor(diff / 3600) + '小时前';
    return Math.floor(diff / 86400) + '天前';
}

// 更新角色信息
function updateCharacterData(character) {
    // 更新等级
    const levelEl = document.getElementById('character-level');
    if (levelEl && levelEl.textContent != character.level) {
        levelEl.textContent = character.level;
        levelEl.classList.add('animate-pulse');
        setTimeout(() => levelEl.classList.remove('animate-pulse'), 1000);
    }
    
    // 更新经验值
    const expEl = document.getElementById('character-experience');
    if (expEl) {
        expEl.textContent = formatNumber(character.experience) + ' / ' + formatNumber(character.experience_to_next_level);
    }
    
    // 更新经验条
    const expBar = document.getElementById('experience-bar');
    if (expBar) {
        const expPercent = (character.experience / character.experience_to_next_level) * 100;
        expBar.style.width = expPercent + '%';
    }
    
    // 更新属性
    const attackEl = document.getElementById('character-attack');
    if (attackEl) attackEl.textContent = character.attack;
    
    const defenseEl = document.getElementById('character-defense');
    if (defenseEl) defenseEl.textContent = character.defense;
    
    const hpEl = document.getElementById('character-hp');
    if (hpEl) hpEl.textContent = character.current_hp + ' / ' + character.max_hp;
    
    // 更新战斗统计
    const totalBattlesEl = document.getElementById('total-battles');
    if (totalBattlesEl) totalBattlesEl.textContent = formatNumber(character.total_battles);
    
    const totalWinsEl = document.getElementById('total-wins');
    if (totalWinsEl) totalWinsEl.textContent = formatNumber(character.total_wins);
    
    const totalLossesEl = document.getElementById('total-losses');
    if (totalLossesEl) totalLossesEl.textContent = formatNumber(character.total_losses);
}

// 显示战斗详情
function showBattleDetails(battle) {
    const detailsContainer = document.getElementById('battle-details');
    const detailsContent = document.getElementById('battle-details-content');
    
    if (!detailsContainer || !detailsContent) return;
    
    const victoryText = battle.is_victory ? '胜利' : '失败';
    const victoryIcon = battle.is_victory ? '✓' : '✗';
    
    // 解析战斗日志为回合
    let battleLogHtml = '';
    if (battle.battle_log) {
        const logs = battle.battle_log.split('\n').filter(log => log.trim());
        const rounds = {};
        let currentRound = null;
        
        logs.forEach(log => {
            const roundMatch = log.match(/第(\d+)回合/);
            if (roundMatch) {
                currentRound = roundMatch[1];
                if (!rounds[currentRound]) {
                    rounds[currentRound] = [];
                }
                rounds[currentRound].push(log);
            } else if (currentRound !== null) {
                rounds[currentRound].push(log);
            } else {
                if (!rounds['end']) rounds['end'] = [];
                rounds['end'].push(log);
            }
        });
        
        battleLogHtml = '<div class="grid grid-cols-2 gap-2">';
        
        Object.entries(rounds).forEach(([roundNum, roundLogs]) => {
            const isEnd = roundNum === 'end';
            battleLogHtml += `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-2 border border-gray-200 dark:border-gray-600">
                    ${isEnd ? 
                        '<div class="font-bold text-center mb-1.5 text-purple-600 dark:text-purple-400 text-xs">战斗结束</div>' :
                        `<div class="font-bold text-center mb-1.5 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded px-2 py-0.5 text-xs">第 ${roundNum} 回合</div>`
                    }
                    <div class="space-y-1">
            `;
            
            roundLogs.forEach(log => {
                let logClass = 'text-gray-700 dark:text-gray-300';
                let icon = '•';
                let bgClass = 'bg-gray-50 dark:bg-gray-700/50';
                
                if (log.includes('暴击')) {
                    logClass = 'text-red-600 dark:text-red-400 font-bold';
                    icon = '⚡';
                    bgClass = 'bg-red-50 dark:bg-red-900/20 border-l-2 border-red-400';
                } else if (log.includes('闪避')) {
                    logClass = 'text-blue-600 dark:text-blue-400';
                    icon = '💨';
                    bgClass = 'bg-blue-50 dark:bg-blue-900/20 border-l-2 border-blue-400';
                } else if (log.includes('击败')) {
                    logClass = 'text-green-600 dark:text-green-400 font-bold';
                    icon = battle.is_victory ? '✓' : '✗';
                    bgClass = battle.is_victory ? 'bg-green-50 dark:bg-green-900/20 border-l-2 border-green-400' : 'bg-red-50 dark:bg-red-900/20 border-l-2 border-red-400';
                } else if (log.includes('连击')) {
                    logClass = 'text-purple-600 dark:text-purple-400 font-bold';
                    icon = '🔥';
                    bgClass = 'bg-purple-50 dark:bg-purple-900/20 border-l-2 border-purple-400';
                } else if (log.includes(battle.enemy_name) && log.includes('造成')) {
                    logClass = 'text-orange-600 dark:text-orange-400';
                    icon = '⚔️';
                    bgClass = 'bg-orange-50 dark:bg-orange-900/20';
                } else if (log.includes('造成')) {
                    logClass = 'text-green-600 dark:text-green-400';
                    icon = '⚔️';
                    bgClass = 'bg-green-50 dark:bg-green-900/20';
                }
                
                const displayLog = log.replace(/^第\d+回合:\s*/, '');
                battleLogHtml += `
                    <div class="${bgClass} rounded px-2 py-0.5 ${logClass} text-xs transition-all">
                        <span class="mr-1">${icon}</span>${displayLog}
                    </div>
                `;
            });
            
            battleLogHtml += '</div></div>';
        });
        
        battleLogHtml += '</div>';
    }
    
    detailsContent.innerHTML = `
        <div class="space-y-3">
            <div class="flex justify-between items-center pb-3 border-b border-gray-300 dark:border-gray-600">
                <h4 class="font-semibold text-lg text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="text-2xl">${victoryIcon}</span>
                    ${battle.enemy_name}
                </h4>
                <span class="px-3 py-1 rounded-full text-sm font-bold ${battle.is_victory ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'}">
                    ${victoryText}
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-3 text-sm">
                ${battle.damage_dealt ? `
                    <div class="bg-green-50 dark:bg-green-900/20 rounded p-2">
                        <span class="text-gray-600 dark:text-gray-400">造成伤害：</span>
                        <span class="font-bold text-green-600 dark:text-green-400">${battle.damage_dealt}</span>
                    </div>
                ` : ''}
                ${battle.damage_taken ? `
                    <div class="bg-red-50 dark:bg-red-900/20 rounded p-2">
                        <span class="text-gray-600 dark:text-gray-400">受到伤害：</span>
                        <span class="font-bold text-red-600 dark:text-red-400">${battle.damage_taken}</span>
                    </div>
                ` : ''}
                ${battle.experience_gained > 0 ? `
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded p-2">
                        <span class="text-gray-600 dark:text-gray-400">获得经验：</span>
                        <span class="font-bold text-blue-600 dark:text-blue-400">+${battle.experience_gained}</span>
                    </div>
                ` : ''}
            </div>
            
            ${battleLogHtml ? `
                <div>
                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        战斗日志
                    </h5>
                    <div class="space-y-1 max-h-60 overflow-y-auto">
                        ${battleLogHtml}
                    </div>
                </div>
            ` : ''}
            
            <div class="text-xs text-gray-500 dark:text-gray-400 pt-2 border-t border-gray-200 dark:border-gray-600">
                战斗时间：${new Date(battle.battled_at).toLocaleString('zh-CN')}
            </div>
        </div>
    `;
    
    detailsContainer.style.display = 'block';
    
    // 滚动到顶部
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    
    // 15秒后自动隐藏
    setTimeout(() => {
        detailsContainer.style.display = 'none';
    }, 15000);
}

// 添加新战斗记录到列表顶部
function addBattleToList(battle) {
    const battlesContainer = document.getElementById('recent-battles');
    if (!battlesContainer) return;
    
    // 移除"暂无战斗记录"提示
    const emptyDiv = battlesContainer.querySelector('.text-center');
    if (emptyDiv) {
        emptyDiv.remove();
    }
    
    // 创建新战斗记录元素
    const battleDiv = document.createElement('div');
    battleDiv.className = 'border-b pb-3 last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-700/50 rounded px-2 py-2 -mx-2 transition-all cursor-pointer battle-item';
    battleDiv.style.opacity = '0';
    battleDiv.style.transform = 'translateY(-10px)';
    
    const victoryBadge = battle.is_victory 
        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' 
        : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    const victoryIcon = battle.is_victory ? '✓' : '✗';
    const victoryText = battle.is_victory ? '胜利' : '失败';
    
    battleDiv.innerHTML = `
        <div class="flex justify-between items-start gap-3">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <p class="font-semibold text-gray-900 dark:text-white">${battle.enemy_name}</p>
                    ${battle.enemy_level ? `<span class="text-xs text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">Lv.${battle.enemy_level}</span>` : ''}
                </div>
                <div class="flex items-center gap-3 text-xs text-gray-600 dark:text-gray-400">
                    <span class="flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        刚刚
                    </span>
                    ${battle.damage_dealt ? `
                        <span class="flex items-center gap-1 text-green-600 dark:text-green-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            ${battle.damage_dealt}
                        </span>
                    ` : ''}
                    ${battle.damage_taken ? `
                        <span class="flex items-center gap-1 text-red-600 dark:text-red-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                            ${battle.damage_taken}
                        </span>
                    ` : ''}
                </div>
            </div>
            <div class="text-right flex flex-col items-end gap-1">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ${victoryBadge}">
                    ${victoryIcon} ${victoryText}
                </span>
                ${battle.experience_gained > 0 ? `
                    <span class="text-xs text-blue-600 dark:text-blue-400 font-semibold bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded">
                        +${battle.experience_gained} EXP
                    </span>
                ` : ''}
            </div>
        </div>
    `;
    
    // 插入到列表顶部
    battlesContainer.insertBefore(battleDiv, battlesContainer.firstChild);
    
    // 动画显示
    setTimeout(() => {
        battleDiv.style.opacity = '1';
        battleDiv.style.transform = 'translateY(0)';
    }, 10);
    
    // 限制只显示最近10条
    const battleItems = battlesContainer.querySelectorAll('.battle-item');
    if (battleItems.length > 10) {
        battleItems[battleItems.length - 1].remove();
    }
    
    // 添加闪烁效果提示新战斗
    battleDiv.classList.add('animate-pulse');
    setTimeout(() => battleDiv.classList.remove('animate-pulse'), 2000);
}

// 更新战斗记录列表
function updateBattlesList() {
    fetch('{{ route("api.battle.recent") }}')
        .then(response => response.json())
        .then(data => {
            if (data.battles && data.battles.length > 0) {
                const battlesContainer = document.getElementById('recent-battles');
                if (battlesContainer) {
                    // 只更新时间显示，不重新渲染整个列表
                    const battleItems = battlesContainer.querySelectorAll('.battle-item');
                    battleItems.forEach((item, index) => {
                        if (data.battles[index]) {
                            const timeEl = item.querySelector('.text-sm.text-gray-600');
                            if (timeEl) {
                                timeEl.textContent = formatRelativeTime(data.battles[index].battled_at);
                            }
                        }
                    });
                }
            }
        })
        .catch(error => console.error('Error updating battles:', error));
}

// 初始化
document.addEventListener('DOMContentLoaded', function() {
    // 设置初始经验条宽度
    const expBar = document.getElementById('experience-bar');
    if (expBar) {
        const exp = parseInt(expBar.dataset.exp);
        const expMax = parseInt(expBar.dataset.expMax);
        const expPercent = (exp / expMax) * 100;
        expBar.style.width = expPercent + '%';
    }
    
    // 标记所有战斗记录项
    const battleItems = document.querySelectorAll('#recent-battles .battle-item');
    battleItems.forEach(item => {
        // 添加点击事件
        const battleId = item.dataset.battleId;
        if (battleId) {
            item.addEventListener('click', function() {
                window.location.href = '/battles/' + battleId;
            });
        }
    });
    
    // 手动战斗按钮
    const manualBattleBtn = document.getElementById('manual-battle-btn');
    const enemySelect = document.getElementById('manual_battle_enemy');
    
    if (manualBattleBtn && enemySelect) {
        manualBattleBtn.addEventListener('click', function() {
            const enemyId = enemySelect.value;
            if (!enemyId) {
                alert('请先选择敌人！');
                return;
            }
            
            const selectedOption = enemySelect.options[enemySelect.selectedIndex];
            const enemyName = selectedOption.text;
            
            if (confirm(`确定要与 ${enemyName} 战斗吗？`)) {
                performManualBattle(enemyId);
            }
        });
    }
});

// 执行手动战斗
function performManualBattle(enemyId) {
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('enemy_id', enemyId);
    
    const battleBtn = document.getElementById('manual-battle-btn');
    if (battleBtn) {
        battleBtn.disabled = true;
        battleBtn.textContent = '战斗中...';
    }
    
    fetch('{{ route("battles.manual") }}', {
        method: 'POST',
        body: formData,
        redirect: 'follow'
    })
    .then(response => {
        // 如果是重定向，跳转到战斗详情页
        if (response.redirected || response.url) {
            window.location.href = response.url || '{{ route("dashboard") }}';
        } else {
            return response.json();
        }
    })
    .then(data => {
        if (data && data.battle) {
            // 如果有返回数据，更新页面
            addBattleToList(data.battle);
            showBattleDetails(data.battle);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('战斗失败，请重试');
        if (battleBtn) {
            battleBtn.disabled = false;
            battleBtn.textContent = '战斗';
        }
    });
}
</script>
@endsection
