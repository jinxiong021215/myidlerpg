<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('英灵殿堂') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">当前状态</h3>
                        @if ($activeSpirit)
                            <p class="text-gray-600 dark:text-gray-400 mt-2">
                                ✨ 已附体：<span class="font-bold text-purple-600">{{ $activeSpirit->name }}</span> ({{ $activeSpirit->title }})
                            </p>
                        @else
                            <p class="text-gray-600 dark:text-gray-400 mt-2">未附体任何英灵</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 dark:text-gray-400">持有金币</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ number_format($character->gold) }} 💰</p>
                    </div>
                </div>

                @if ($activeSpirit)
                    <div class="mt-4">
                        <form action="{{ route('heroic-spirits.deactivate') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded transition">
                                解除附体
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($allSpirits as $spirit)
                    @php
                        $owned = in_array($spirit->id, $ownedSpiritIds);
                        $isActive = $activeSpirit && $activeSpirit->id === $spirit->id;
                        
                        $rarityColors = [
                            'common' => ['bg' => 'bg-gray-100 dark:bg-gray-700', 'border' => 'border-gray-300', 'text' => 'text-gray-600'],
                            'rare' => ['bg' => 'bg-blue-50 dark:bg-blue-900/20', 'border' => 'border-blue-300', 'text' => 'text-blue-600'],
                            'epic' => ['bg' => 'bg-purple-50 dark:bg-purple-900/20', 'border' => 'border-purple-300', 'text' => 'text-purple-600'],
                            'legendary' => ['bg' => 'bg-amber-50 dark:bg-amber-900/20', 'border' => 'border-amber-400', 'text' => 'text-amber-600']
                        ];
                        $colors = $rarityColors[$spirit->rarity] ?? $rarityColors['common'];
                    @endphp

                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border-2 {{ $colors['border'] }} {{ $isActive ? 'ring-4 ring-purple-500' : '' }} overflow-hidden">
                        <div class="{{ $colors['bg'] }} p-4 border-b {{ $colors['border'] }}">
                            <div class="flex items-center gap-3">
                                @if($spirit->avatar)
                                    <img src="{{ asset($spirit->avatar) }}" alt="{{ $spirit->name }}" class="w-20 h-20 rounded-lg object-cover border-2 {{ $colors['border'] }}">
                                @endif
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $spirit->name }}</h3>
                                    <p class="text-sm {{ $colors['text'] }} font-semibold">{{ $spirit->title }}</p>
                                    @if ($isActive)
                                        <span class="inline-block mt-1 px-2 py-1 bg-purple-600 text-white text-xs rounded">附体中</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="p-4">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $spirit->description }}</p>

                            <div class="grid grid-cols-2 gap-2 text-sm mb-4">
                                <div>⚔️ 攻击: <span class="font-bold">{{ $spirit->base_attack }}</span></div>
                                <div>🛡️ 防御: <span class="font-bold">{{ $spirit->base_defense }}</span></div>
                                <div>❤️ 生命: <span class="font-bold">{{ $spirit->base_max_hp }}</span></div>
                                <div>💫 体力: <span class="font-bold">{{ $spirit->base_max_stamina }}</span></div>
                                <div>🔮 魔力: <span class="font-bold">{{ $spirit->base_max_mp }}</span></div>
                                <div>💥 暴击率: <span class="font-bold">{{ $spirit->base_crit_rate * 100 }}%</span></div>
                                <div>🔥 暴击伤: <span class="font-bold">{{ $spirit->base_crit_damage * 100 }}%</span></div>
                                <div>💨 闪避: <span class="font-bold">{{ $spirit->base_dodge_rate * 100 }}%</span></div>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">专属技能 ({{ $spirit->skills->count() }})</h4>
                                <div class="space-y-1 max-h-40 overflow-y-auto">
                                    @foreach ($spirit->skills as $skill)
                                        <div class="text-xs bg-gray-50 dark:bg-gray-700 p-2 rounded">
                                            <div class="font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $skill->name }}
                                                @if ($skill->stamina_cost > 0 || $skill->mp_cost > 0)
                                                    <span class="text-gray-500">
                                                        (
                                                        @if ($skill->stamina_cost > 0)💫{{ $skill->stamina_cost }}@endif
                                                        @if ($skill->mp_cost > 0)🔮{{ $skill->mp_cost }}@endif
                                                        )
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-gray-600 dark:text-gray-400">{{ $skill->description }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @if ($owned)
                                @if (!$isActive)
                                    <form action="{{ route('heroic-spirits.activate', $spirit->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" style="width: 100%; padding: 0.5rem 1rem; background-color: #9333ea; color: #ffffff; border-radius: 0.375rem; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#7e22ce'" onmouseout="this.style.backgroundColor='#9333ea'">
                                            附体
                                        </button>
                                    </form>
                                @else
                                    <div class="text-center text-purple-600 dark:text-purple-400 font-semibold py-2">
                                        当前附体中
                                    </div>
                                @endif
                            @else
                                <form action="{{ route('heroic-spirits.buy', $spirit->id) }}" method="POST">
                                    @csrf
                                    @if ($character->gold >= $spirit->price)
                                        <button type="submit" style="width: 100%; padding: 0.5rem 1rem; background-color: #eab308; color: #1f2937; border-radius: 0.375rem; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#ca8a04'" onmouseout="this.style.backgroundColor='#eab308'">
                                            购买 💰{{ number_format($spirit->price) }}
                                        </button>
                                    @else
                                        <button type="submit" disabled style="width: 100%; padding: 0.5rem 1rem; background-color: #d1d5db; color: #6b7280; border-radius: 0.375rem; font-weight: 600; border: none; cursor: not-allowed;">
                                            购买 💰{{ number_format($spirit->price) }}
                                        </button>
                                    @endif
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
