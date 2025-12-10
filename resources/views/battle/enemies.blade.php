<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $region->name }} - 选择敌人
            </h2>
            <a href="{{ route('battle.regions') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                ← 返回地区列表
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- 地区信息 -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <h3 class="text-2xl font-bold mb-2">{{ $region->name }}</h3>
                    <p class="text-sm opacity-90">{{ $region->description }}</p>
                    <div class="mt-4 flex items-center gap-4">
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">
                            推荐等级: {{ $region->recommended_level }}+
                        </span>
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">
                            敌人数量: {{ $enemies->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 角色信息 -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">你的角色</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <p class="text-xs text-gray-600 dark:text-gray-400">等级</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $character->level }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-600 dark:text-gray-400">攻击力</p>
                            <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ $character->total_attack }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-600 dark:text-gray-400">防御力</p>
                            <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $character->total_defense }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-600 dark:text-gray-400">生命值</p>
                            <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ $character->total_max_hp }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 敌人列表 -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($enemies as $enemy)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-xl transition-shadow duration-300 border-2
                        @if($enemy->level <= $character->level + 2)
                            border-gray-300 dark:border-gray-600
                        @elseif($enemy->level <= $character->level + 5)
                            border-yellow-500 dark:border-yellow-600
                        @else
                            border-red-500 dark:border-red-600
                        @endif">
                        
                        <!-- 敌人头像 -->
                        <div class="relative h-48 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
                            @if($enemy->image && file_exists(public_path($enemy->image)))
                                <img src="{{ asset($enemy->image) }}" alt="{{ $enemy->name }}" class="w-32 h-32 object-contain">
                            @else
                                <div class="w-32 h-32 bg-gray-600 rounded-full flex items-center justify-center">
                                    <svg class="w-20 h-20 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                            @endif

                            <!-- 等级标签 -->
                            <div class="absolute top-4 left-4 bg-black bg-opacity-70 px-3 py-1 rounded-full">
                                <p class="text-xs font-semibold text-white">Lv.{{ $enemy->level }}</p>
                            </div>

                            <!-- 难度标签 -->
                            <div class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-bold
                                @if($enemy->level <= $character->level + 2)
                                    bg-green-500 text-white
                                @elseif($enemy->level <= $character->level + 5)
                                    bg-yellow-500 text-black
                                @else
                                    bg-red-500 text-white
                                @endif">
                                @if($enemy->level <= $character->level + 2)
                                    简单
                                @elseif($enemy->level <= $character->level + 5)
                                    中等
                                @else
                                    困难
                                @endif
                            </div>
                        </div>

                        <!-- 敌人信息 -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 text-center">
                                {{ $enemy->name }}
                            </h3>

                            <!-- 敌人属性 -->
                            <div class="grid grid-cols-3 gap-2 mb-4">
                                <div class="text-center bg-red-50 dark:bg-red-900/20 rounded py-2">
                                    <p class="text-xs text-gray-600 dark:text-gray-400">攻击</p>
                                    <p class="text-lg font-bold text-red-600 dark:text-red-400">{{ $enemy->attack }}</p>
                                </div>
                                <div class="text-center bg-blue-50 dark:bg-blue-900/20 rounded py-2">
                                    <p class="text-xs text-gray-600 dark:text-gray-400">防御</p>
                                    <p class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ $enemy->defense }}</p>
                                </div>
                                <div class="text-center bg-green-50 dark:bg-green-900/20 rounded py-2">
                                    <p class="text-xs text-gray-600 dark:text-gray-400">生命</p>
                                    <p class="text-lg font-bold text-green-600 dark:text-green-400">{{ $enemy->hp }}</p>
                                </div>
                            </div>

                            <!-- 奖励信息 -->
                            <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded p-3 mb-4">
                                <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">战利品</p>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-blue-600 dark:text-blue-400 font-semibold">
                                        经验: {{ $enemy->experience_reward }}
                                    </span>
                                    <span class="text-yellow-600 dark:text-yellow-400 font-semibold">
                                        金币: {{ $enemy->gold_drop_min }}-{{ $enemy->gold_drop_max }}
                                    </span>
                                </div>
                            </div>

                            <!-- 挑战按钮 -->
                            <a href="{{ route('battle.fight', $enemy->id) }}" 
                               class="block w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition-all duration-300">
                                挑战
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($enemies->isEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="text-lg">此地区暂无敌人</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">请等待更多敌人出现</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
