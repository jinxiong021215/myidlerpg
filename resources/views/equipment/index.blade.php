@extends('layouts.app')

@section('title', '装备')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

        <!-- 当前装备 - 三个槽位 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">⚔️ 当前装备</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- 武器槽位 -->
                <div class="border-2 {{ $equippedWeapon ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }} rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">🗡️ 武器</h3>
                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">WEAPON</span>
                    </div>
                    
                    @if($equippedWeapon)
                        <h4 class="font-bold text-gray-900 dark:text-white mb-2">{{ $equippedWeapon->name }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $equippedWeapon->description }}</p>
                        <div class="space-y-1 text-sm mb-3">
                            @if($equippedWeapon->attack_bonus > 0)
                                <div class="text-red-600 dark:text-red-400">⚔️ +{{ $equippedWeapon->attack_bonus }} 攻击</div>
                            @endif
                            @if($equippedWeapon->defense_bonus > 0)
                                <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $equippedWeapon->defense_bonus }} 防御</div>
                            @endif
                            @if($equippedWeapon->hp_bonus > 0)
                                <div class="text-green-600 dark:text-green-400">❤️ +{{ $equippedWeapon->hp_bonus }} 生命</div>
                            @endif
                            @if($equippedWeapon->crit_rate_bonus > 0)
                                <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $equippedWeapon->crit_rate_bonus }}% 暴击率</div>
                            @endif
                            @if($equippedWeapon->crit_damage_bonus > 0)
                                <div class="text-orange-600 dark:text-orange-400">💢 +{{ $equippedWeapon->crit_damage_bonus }}% 暴击伤害</div>
                            @endif
                            @if($equippedWeapon->dodge_rate_bonus > 0)
                                <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $equippedWeapon->dodge_rate_bonus }}% 闪避率</div>
                            @endif
                        </div>
                        <form action="{{ route('equipment.unequip') }}" method="POST">
                            @csrf
                            <input type="hidden" name="slot" value="weapon">
                            <button type="submit" style="background-color: #dc2626; color: white;" class="w-full hover:bg-red-700 font-bold py-2 px-4 rounded text-sm">
                                卸下
                            </button>
                        </form>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <p class="text-sm">未装备</p>
                        </div>
                    @endif
                </div>

                <!-- 护甲槽位 -->
                <div class="border-2 {{ $equippedArmor ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }} rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">🛡️ 护甲</h3>
                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">ARMOR</span>
                    </div>
                    
                    @if($equippedArmor)
                        <h4 class="font-bold text-gray-900 dark:text-white mb-2">{{ $equippedArmor->name }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $equippedArmor->description }}</p>
                        <div class="space-y-1 text-sm mb-3">
                            @if($equippedArmor->attack_bonus > 0)
                                <div class="text-red-600 dark:text-red-400">⚔️ +{{ $equippedArmor->attack_bonus }} 攻击</div>
                            @endif
                            @if($equippedArmor->defense_bonus > 0)
                                <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $equippedArmor->defense_bonus }} 防御</div>
                            @endif
                            @if($equippedArmor->hp_bonus > 0)
                                <div class="text-green-600 dark:text-green-400">❤️ +{{ $equippedArmor->hp_bonus }} 生命</div>
                            @endif
                            @if($equippedArmor->crit_rate_bonus > 0)
                                <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $equippedArmor->crit_rate_bonus }}% 暴击率</div>
                            @endif
                            @if($equippedArmor->crit_damage_bonus > 0)
                                <div class="text-orange-600 dark:text-orange-400">💢 +{{ $equippedArmor->crit_damage_bonus }}% 暴击伤害</div>
                            @endif
                            @if($equippedArmor->dodge_rate_bonus > 0)
                                <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $equippedArmor->dodge_rate_bonus }}% 闪避率</div>
                            @endif
                        </div>
                        <form action="{{ route('equipment.unequip') }}" method="POST">
                            @csrf
                            <input type="hidden" name="slot" value="armor">
                            <button type="submit" style="background-color: #dc2626; color: white;" class="w-full hover:bg-red-700 font-bold py-2 px-4 rounded text-sm">
                                卸下
                            </button>
                        </form>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <p class="text-sm">未装备</p>
                        </div>
                    @endif
                </div>

                <!-- 配饰槽位 -->
                <div class="border-2 {{ $equippedAccessory ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }} rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">💎 配饰</h3>
                        <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-800">ACCESSORY</span>
                    </div>
                    
                    @if($equippedAccessory)
                        <h4 class="font-bold text-gray-900 dark:text-white mb-2">{{ $equippedAccessory->name }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $equippedAccessory->description }}</p>
                        <div class="space-y-1 text-sm mb-3">
                            @if($equippedAccessory->attack_bonus > 0)
                                <div class="text-red-600 dark:text-red-400">⚔️ +{{ $equippedAccessory->attack_bonus }} 攻击</div>
                            @endif
                            @if($equippedAccessory->defense_bonus > 0)
                                <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $equippedAccessory->defense_bonus }} 防御</div>
                            @endif
                            @if($equippedAccessory->hp_bonus > 0)
                                <div class="text-green-600 dark:text-green-400">❤️ +{{ $equippedAccessory->hp_bonus }} 生命</div>
                            @endif
                            @if($equippedAccessory->crit_rate_bonus > 0)
                                <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $equippedAccessory->crit_rate_bonus }}% 暴击率</div>
                            @endif
                            @if($equippedAccessory->crit_damage_bonus > 0)
                                <div class="text-orange-600 dark:text-orange-400">💢 +{{ $equippedAccessory->crit_damage_bonus }}% 暴击伤害</div>
                            @endif
                            @if($equippedAccessory->dodge_rate_bonus > 0)
                                <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $equippedAccessory->dodge_rate_bonus }}% 闪避率</div>
                            @endif
                        </div>
                        <form action="{{ route('equipment.unequip') }}" method="POST">
                            @csrf
                            <input type="hidden" name="slot" value="accessory">
                            <button type="submit" style="background-color: #dc2626; color: white;" class="w-full hover:bg-red-700 font-bold py-2 px-4 rounded text-sm">
                                卸下
                            </button>
                        </form>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <p class="text-sm">未装备</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 背包装备 - 按类型分类 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">🎒 背包装备</h2>

            @php
                $weapons = $inventoryEquipment->where('type', 'weapon')->filter(function($item) use ($equippedWeapon) {
                    return !$equippedWeapon || $item->id !== $equippedWeapon->id;
                });
                $armors = $inventoryEquipment->where('type', 'armor')->filter(function($item) use ($equippedArmor) {
                    return !$equippedArmor || $item->id !== $equippedArmor->id;
                });
                $accessories = $inventoryEquipment->where('type', 'accessory')->filter(function($item) use ($equippedAccessory) {
                    return !$equippedAccessory || $item->id !== $equippedAccessory->id;
                });
            @endphp

            @if($inventoryEquipment->count() === 0)
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <p class="text-lg mb-2">背包中没有装备</p>
                    <p class="text-sm">前往商店购买装备吧！</p>
                    <a href="{{ route('shop.index') }}" 
                       style="background-color: #2563eb; color: white;"
                       class="inline-block mt-4 hover:bg-blue-700 font-bold py-2 px-6 rounded">
                        前往商店
                    </a>
                </div>
            @else
                <!-- 武器分类 -->
                @if($weapons->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                            <span>🗡️ 武器</span>
                            <span class="text-sm font-normal text-gray-500">({{ $weapons->count() }})</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($weapons as $item)
                                <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h4>
                                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">武器</span>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300 mb-3 text-sm">{{ $item->description }}</p>
                                    <div class="space-y-1 mb-3 text-sm">
                                        @if($item->attack_bonus > 0)
                                            <div class="text-red-600 dark:text-red-400">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($item->defense_bonus > 0)
                                            <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                        @endif
                                        @if($item->hp_bonus > 0)
                                            <div class="text-green-600 dark:text-green-400">❤️ +{{ $item->hp_bonus }} 生命</div>
                                        @endif
                                        @if($item->crit_rate_bonus > 0)
                                            <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                        @endif
                                        @if($item->crit_damage_bonus > 0)
                                            <div class="text-orange-600 dark:text-orange-400">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                        @endif
                                        @if($item->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                        @endif
                                    </div>
                                    <form action="{{ route('equipment.equip', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">装备</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 护甲分类 -->
                @if($armors->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                            <span>🛡️ 护甲</span>
                            <span class="text-sm font-normal text-gray-500">({{ $armors->count() }})</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($armors as $item)
                                <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h4>
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">护甲</span>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300 mb-3 text-sm">{{ $item->description }}</p>
                                    <div class="space-y-1 mb-3 text-sm">
                                        @if($item->attack_bonus > 0)
                                            <div class="text-red-600 dark:text-red-400">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($item->defense_bonus > 0)
                                            <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                        @endif
                                        @if($item->hp_bonus > 0)
                                            <div class="text-green-600 dark:text-green-400">❤️ +{{ $item->hp_bonus }} 生命</div>
                                        @endif
                                        @if($item->crit_rate_bonus > 0)
                                            <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                        @endif
                                        @if($item->crit_damage_bonus > 0)
                                            <div class="text-orange-600 dark:text-orange-400">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                        @endif
                                        @if($item->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                        @endif
                                    </div>
                                    <form action="{{ route('equipment.equip', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">装备</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 配饰分类 -->
                @if($accessories->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                            <span>💎 配饰</span>
                            <span class="text-sm font-normal text-gray-500">({{ $accessories->count() }})</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($accessories as $item)
                                <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->name }}</h4>
                                        <span class="px-2 py-1 text-xs rounded bg-purple-100 text-purple-800">配饰</span>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300 mb-3 text-sm">{{ $item->description }}</p>
                                    <div class="space-y-1 mb-3 text-sm">
                                        @if($item->attack_bonus > 0)
                                            <div class="text-red-600 dark:text-red-400">⚔️ +{{ $item->attack_bonus }} 攻击</div>
                                        @endif
                                        @if($item->defense_bonus > 0)
                                            <div class="text-blue-600 dark:text-blue-400">🛡️ +{{ $item->defense_bonus }} 防御</div>
                                        @endif
                                        @if($item->hp_bonus > 0)
                                            <div class="text-green-600 dark:text-green-400">❤️ +{{ $item->hp_bonus }} 生命</div>
                                        @endif
                                        @if($item->crit_rate_bonus > 0)
                                            <div class="text-yellow-600 dark:text-yellow-400">💥 +{{ $item->crit_rate_bonus }}% 暴击率</div>
                                        @endif
                                        @if($item->crit_damage_bonus > 0)
                                            <div class="text-orange-600 dark:text-orange-400">💢 +{{ $item->crit_damage_bonus }}% 暴击伤害</div>
                                        @endif
                                        @if($item->dodge_rate_bonus > 0)
                                            <div class="text-indigo-600 dark:text-indigo-400">🌀 +{{ $item->dodge_rate_bonus }}% 闪避率</div>
                                        @endif
                                    </div>
                                    <form action="{{ route('equipment.equip', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" style="background-color: #16a34a; color: white;" class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded">装备</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
