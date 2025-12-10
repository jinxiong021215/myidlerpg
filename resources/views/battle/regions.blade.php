<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('选择战斗地区') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- 角色信息概览 -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">{{ $character->name }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">等级 {{ $character->level }} | 金币 {{ number_format($character->gold) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600 dark:text-gray-400">攻击力</p>
                            <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ $character->total_attack }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 地区列表 -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($regions as $region)
                    <a href="{{ route('battle.region.enemies', $region->id) }}" 
                       class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-xl transition-shadow duration-300 border-2 
                       @if($character->level >= $region->recommended_level)
                           border-green-500 dark:border-green-600
                       @else
                           border-red-500 dark:border-red-600
                       @endif">
                        <div class="relative">
                            <!-- 地区印象图 -->
                            <div class="h-48 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
                                @if($region->image && file_exists(public_path($region->image)))
                                    <img src="{{ asset($region->image) }}" alt="{{ $region->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center">
                                        <svg class="w-20 h-20 mx-auto text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-gray-400 mt-2">{{ $region->name }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- 推荐等级标签 -->
                            <div class="absolute top-4 right-4 bg-black bg-opacity-70 px-3 py-1 rounded-full">
                                <p class="text-xs font-semibold text-white">
                                    Lv.{{ $region->recommended_level }}+
                                </p>
                            </div>
                        </div>

                        <!-- 地区信息 -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ $region->name }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                {{ $region->description }}
                            </p>

                            <!-- 状态指示 -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    @if($character->level >= $region->recommended_level)
                                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-sm text-green-600 dark:text-green-400 font-semibold">可以挑战</span>
                                    @else
                                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-sm text-red-600 dark:text-red-400 font-semibold">等级不足</span>
                                    @endif
                                </div>

                                <span class="text-sm text-blue-600 dark:text-blue-400 font-semibold">
                                    进入 →
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($regions->isEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-lg">暂无可用地区</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">请联系管理员添加战斗地区</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
