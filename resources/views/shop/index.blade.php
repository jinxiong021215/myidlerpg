@extends('layouts.app')

@section('title', '商店')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">商店</h2>
                <div class="text-xl font-bold text-yellow-600">
                    💰 金币: {{ number_format($character->gold) }}
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 装备区域 - 按类型分类 -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">⚔️ 装备商店</h3>
                
                @php
                    $weapons = $equipment->where('type', 'weapon');
                    $armors = $equipment->where('type', 'armor');
                    $accessories = $equipment->where('type', 'accessory');
                @endphp

                <!-- 武器分类 -->
                @if($weapons->count() > 0)
                    <div class="mb-8">
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <span>🗡️ 武器</span>
                            <span class="text-sm font-normal text-gray-500">({{ $weapons->count() }}件)</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($weapons as $item)
                            @php
                                $isOwned = in_array($item->id, $ownedEquipmentIds);
                            @endphp
                            <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow {{ $isOwned ? 'opacity-60 bg-gray-100 dark:bg-gray-700' : '' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h3>
                                    <div class="flex flex-col gap-1 items-end">
                                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">武器</span>
                                        @if($isOwned)
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">✓ 已拥有</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $item->description }}</p>
                                <div class="space-y-1 text-sm mb-3">
                                    @if($item->attack_bonus > 0)
                                        <div class="text-red-600">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                    @endif
                                    @if($item->defense_bonus > 0)
                                        <div class="text-blue-600">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                    @endif
                                    @if($item->hp_bonus > 0)
                                        <div class="text-green-600">❤️ +{{ $item->hp_bonus }} 生命</div>
                                    @endif
                                    @if($item->crit_rate_bonus > 0)
                                        <div class="text-yellow-600">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                    @endif
                                    @if($item->crit_damage_bonus > 0)
                                        <div class="text-orange-600">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                    @endif
                                    @if($item->dodge_rate_bonus > 0)
                                        <div class="text-indigo-600">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                    @endif
                                </div>
                                <form action="{{ route('shop.buy', $item->id) }}" method="POST">
                                    @csrf
                                    @if($isOwned)
                                        <button type="button" disabled style="background-color: #6b7280; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">✓ 已拥有</button>
                                    @elseif($character->gold >= $item->price)
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @else
                                        <button type="button" disabled style="background-color: #9ca3af; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @endif
                                </form>
                            </div>
                        @endforeach
                        </div>
                    </div>
                @endif

                <!-- 护甲分类 -->
                @if($armors->count() > 0)
                    <div class="mb-8">
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <span>🛡️ 护甲</span>
                            <span class="text-sm font-normal text-gray-500">({{ $armors->count() }}件)</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($armors as $item)
                            @php
                                $isOwned = in_array($item->id, $ownedEquipmentIds);
                            @endphp
                            <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow {{ $isOwned ? 'opacity-60 bg-gray-100 dark:bg-gray-700' : '' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h3>
                                    <div class="flex flex-col gap-1 items-end">
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">护甲</span>
                                        @if($isOwned)
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">✓ 已拥有</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $item->description }}</p>
                                <div class="space-y-1 text-sm mb-3">
                                    @if($item->attack_bonus > 0)
                                        <div class="text-red-600">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                    @endif
                                    @if($item->defense_bonus > 0)
                                        <div class="text-blue-600">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                    @endif
                                    @if($item->hp_bonus > 0)
                                        <div class="text-green-600">❤️ +{{ $item->hp_bonus }} 生命</div>
                                    @endif
                                    @if($item->crit_rate_bonus > 0)
                                        <div class="text-yellow-600">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                    @endif
                                    @if($item->crit_damage_bonus > 0)
                                        <div class="text-orange-600">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                    @endif
                                    @if($item->dodge_rate_bonus > 0)
                                        <div class="text-indigo-600">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                    @endif
                                </div>
                                <form action="{{ route('shop.buy', $item->id) }}" method="POST">
                                    @csrf
                                    @if($isOwned)
                                        <button type="button" disabled style="background-color: #6b7280; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">✓ 已拥有</button>
                                    @elseif($character->gold >= $item->price)
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @else
                                        <button type="button" disabled style="background-color: #9ca3af; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @endif
                                </form>
                            </div>
                        @endforeach
                        </div>
                    </div>
                @endif

                <!-- 配饰分类 -->
                @if($accessories->count() > 0)
                    <div class="mb-8">
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <span>💎 配饰</span>
                            <span class="text-sm font-normal text-gray-500">({{ $accessories->count() }}件)</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($accessories as $item)
                            @php
                                $isOwned = in_array($item->id, $ownedEquipmentIds);
                            @endphp
                            <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow {{ $isOwned ? 'opacity-60 bg-gray-100 dark:bg-gray-700' : '' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h3>
                                    <div class="flex flex-col gap-1 items-end">
                                        <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-800">配饰</span>
                                        @if($isOwned)
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">✓ 已拥有</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $item->description }}</p>
                                <div class="space-y-1 text-sm mb-3">
                                    @if($item->attack_bonus > 0)
                                        <div class="text-red-600">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                    @endif
                                    @if($item->defense_bonus > 0)
                                        <div class="text-blue-600">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                    @endif
                                    @if($item->hp_bonus > 0)
                                        <div class="text-green-600">❤️ +{{ $item->hp_bonus }} 生命</div>
                                    @endif
                                    @if($item->crit_rate_bonus > 0)
                                        <div class="text-yellow-600">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                    @endif
                                    @if($item->crit_damage_bonus > 0)
                                        <div class="text-orange-600">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                    @endif
                                    @if($item->dodge_rate_bonus > 0)
                                        <div class="text-indigo-600">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                    @endif
                                </div>
                                <form action="{{ route('shop.buy', $item->id) }}" method="POST">
                                    @csrf
                                    @if($isOwned)
                                        <button type="button" disabled style="background-color: #6b7280; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">✓ 已拥有</button>
                                    @elseif($character->gold >= $item->price)
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @else
                                        <button type="button" disabled style="background-color: #9ca3af; color: #e5e7eb;" class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">💰 购买 ({{ number_format($item->price) }} 金币)</button>
                                    @endif
                                </form>
                            </div>
                        @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- 技能石区域 -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">✨ 技能石</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($skills as $skill)
                        @php
                            $isOwned = in_array($skill->id, $ownedSkillIds);
                            $typeColors = [
                                'attack' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => '攻击'],
                                'buff' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => '增益'],
                                'heal' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => '恢复'],
                            ];
                            $typeStyle = $typeColors[$skill->type] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => '未知'];
                        @endphp
                        <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow {{ $isOwned ? 'opacity-60 bg-gray-100 dark:bg-gray-700' : '' }}">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $skill->name }}</h3>
                                <div class="flex flex-col gap-1 items-end">
                                    <span class="px-2 py-1 text-xs rounded {{ $typeStyle['bg'] }} {{ $typeStyle['text'] }}">
                                        {{ $typeStyle['label'] }}
                                    </span>
                                    @if($isOwned)
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                            ✓ 已拥有
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $skill->description }}</p>

                            <div class="space-y-1 text-sm mb-3">
                                <div class="flex items-center gap-1 text-purple-600">
                                    ⚡ 触发率: {{ $skill->trigger_rate }}%
                                </div>
                                @if($skill->stamina_cost > 0)
                                    <div class="flex items-center gap-1 text-orange-600">
                                        💪 体力消耗: {{ $skill->stamina_cost }}
                                    </div>
                                @endif
                                @if($skill->mp_cost > 0)
                                    <div class="flex items-center gap-1 text-blue-600">
                                        🔮 MP消耗: {{ $skill->mp_cost }}
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('shop.buy-skill', $skill->id) }}" method="POST" class="mt-4">
                                @csrf
                                @if($isOwned)
                                    <button type="button" 
                                            disabled
                                            style="background-color: #6b7280; color: #e5e7eb;"
                                            class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">
                                        ✓ 已拥有
                                    </button>
                                @elseif($character->gold >= $skill->price)
                                    <button type="submit" 
                                            style="background-color: #16a34a; color: white;"
                                            class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded transition-colors">
                                        💰 购买 ({{ number_format($skill->price) }} 金币)
                                    </button>
                                @else
                                    <button type="button" 
                                            disabled
                                            style="background-color: #9ca3af; color: #e5e7eb;"
                                            class="w-full font-bold py-2 px-4 rounded cursor-not-allowed">
                                        💰 购买 ({{ number_format($skill->price) }} 金币)
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
