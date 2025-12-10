@extends('layouts.app')

@section('title', '技能')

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

        <!-- 已装备技能 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">⚡ 已装备技能 ({{ $equippedSkills->count() }}/5)</h2>

            @if($equippedSkills->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($equippedSkills as $skill)
                        @php
                            $typeColors = [
                                'attack' => ['bg' => 'bg-red-50 dark:bg-red-900/20', 'border' => 'border-red-500', 'badge' => 'bg-red-100 text-red-800', 'label' => '攻击'],
                                'buff' => ['bg' => 'bg-yellow-50 dark:bg-yellow-900/20', 'border' => 'border-yellow-500', 'badge' => 'bg-yellow-100 text-yellow-800', 'label' => '增益'],
                                'heal' => ['bg' => 'bg-green-50 dark:bg-green-900/20', 'border' => 'border-green-500', 'badge' => 'bg-green-100 text-green-800', 'label' => '恢复'],
                            ];
                            $typeStyle = $typeColors[$skill->type] ?? ['bg' => 'bg-gray-50', 'border' => 'border-gray-500', 'badge' => 'bg-gray-100 text-gray-800', 'label' => '未知'];
                        @endphp
                        <div class="border-2 {{ $typeStyle['border'] }} {{ $typeStyle['bg'] }} rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $skill->name }}</h4>
                                <span class="px-2 py-1 text-xs rounded {{ $typeStyle['badge'] }}">
                                    {{ $typeStyle['label'] }}
                                </span>
                            </div>
                            
                            <p class="text-gray-700 dark:text-gray-300 mb-3 text-sm">{{ $skill->description }}</p>
                            
                            <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                                <div class="text-purple-600 dark:text-purple-400">⚡ 触发率: {{ $skill->trigger_rate }}%</div>
                                @if($skill->stamina_cost > 0)
                                    <div class="text-orange-600 dark:text-orange-400">💪 体力: {{ $skill->stamina_cost }}</div>
                                @endif
                            </div>
                            
                            <form action="{{ route('skills.unequip', $skill->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        style="background-color: #dc2626; color: white;"
                                        class="w-full hover:bg-red-700 font-bold py-2 px-4 rounded transition-colors">
                                    卸下技能
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <p class="text-lg">未装备任何技能</p>
                </div>
            @endif
        </div>

        <!-- 背包技能 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">🎒 背包技能</h2>

            @php
                $unequippedSkills = $allSkills->filter(function($skill) use ($equippedSkills) {
                    return !$equippedSkills->contains('id', $skill->id);
                });
            @endphp

            @if($unequippedSkills->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($unequippedSkills as $skill)
                        @php
                            $typeColors = [
                                'attack' => ['badge' => 'bg-red-100 text-red-800', 'label' => '攻击'],
                                'buff' => ['badge' => 'bg-yellow-100 text-yellow-800', 'label' => '增益'],
                                'heal' => ['badge' => 'bg-green-100 text-green-800', 'label' => '恢复'],
                            ];
                            $typeStyle = $typeColors[$skill->type] ?? ['badge' => 'bg-gray-100 text-gray-800', 'label' => '未知'];
                        @endphp
                        <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:shadow-lg transition-shadow">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $skill->name }}</h4>
                                <span class="px-2 py-1 text-xs rounded {{ $typeStyle['badge'] }}">
                                    {{ $typeStyle['label'] }}
                                </span>
                            </div>
                            
                            <p class="text-gray-700 dark:text-gray-300 mb-3 text-sm">{{ $skill->description }}</p>
                            
                            <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                                <div class="text-purple-600 dark:text-purple-400">⚡ 触发率: {{ $skill->trigger_rate }}%</div>
                                @if($skill->stamina_cost > 0)
                                    <div class="text-orange-600 dark:text-orange-400">💪 体力: {{ $skill->stamina_cost }}</div>
                                @endif
                                @if($skill->mp_cost > 0)
                                    <div class="text-blue-600 dark:text-blue-400">🔮 MP: {{ $skill->mp_cost }}</div>
                                @endif
                            </div>
                            
                            <form action="{{ route('skills.equip', $skill->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        style="background-color: #16a34a; color: white;"
                                        class="w-full hover:bg-green-700 font-bold py-2 px-4 rounded transition-colors">
                                    装备
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <p class="text-lg mb-2">背包中没有其他技能</p>
                    <p class="text-sm">前往商店购买技能石吧！</p>
                    <a href="{{ route('shop.index') }}" 
                       style="background-color: #2563eb; color: white;"
                       class="inline-block mt-4 hover:bg-blue-700 font-bold py-2 px-6 rounded">
                        前往商店
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
