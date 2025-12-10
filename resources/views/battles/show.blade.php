@extends('layouts.app')

@section('title', '战斗详情')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="mb-4">
        <a href="{{ route('battles.index') }}" class="text-blue-600 hover:text-blue-800">
            ← 返回战斗记录
        </a>
    </div>
    
    <h2 class="text-2xl font-bold mb-4 text-gray-900">战斗详情</h2>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-sm text-gray-600">敌人</p>
            <p class="text-xl font-bold text-gray-900">
                {{ $battle->enemy->name }} (Lv.{{ $battle->enemy->level }})
            </p>
        </div>
        <div>
            <p class="text-sm text-gray-600">结果</p>
            <p class="text-xl font-bold">
                @if($battle->is_victory)
                    <span class="text-green-600">胜利</span>
                @else
                    <span class="text-red-600">失败</span>
                @endif
            </p>
        </div>
        <div>
            <p class="text-sm text-gray-600">
                @if($battle->is_victory)
                    剩余生命
                @else
                    敌人剩余生命
                @endif
            </p>
            <p class="text-xl font-bold {{ $battle->is_victory ? 'text-gray-900' : 'text-red-600' }}">{{ $battle->winner_remaining_hp ?? 0 }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600">造成伤害</p>
            <p class="text-xl font-bold text-gray-900">{{ $battle->damage_dealt }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600">受到伤害</p>
            <p class="text-xl font-bold text-gray-900">{{ $battle->damage_taken }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600">获得经验</p>
            <p class="text-xl font-bold text-gray-900">{{ $battle->experience_gained }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-600">战斗时间</p>
            <p class="text-xl font-bold text-gray-900">
                {{ $battle->battled_at->format('Y-m-d H:i:s') }}
            </p>
        </div>
    </div>
    
    @if($battle->battle_log)
        <div class="border-t pt-6 mt-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                战斗日志
            </h3>
            <div class="bg-gradient-to-br from-slate-50 via-gray-50 to-slate-100 dark:from-slate-800 dark:via-gray-800 dark:to-slate-900 rounded-xl p-6 shadow-lg border border-gray-200 dark:border-gray-700 max-h-[600px] overflow-y-auto">
                @php
                    $logs = explode("\n", $battle->battle_log);
                    $currentRound = null;
                @endphp
                
                <div class="space-y-2">
                    @foreach($logs as $index => $log)
                        @if(trim($log))
                            @php
                                $logClass = 'text-gray-700 dark:text-gray-300';
                                $icon = '•';
                                $bgClass = 'bg-white dark:bg-gray-700 border-l-2 border-gray-300 dark:border-gray-600';
                                $isRoundMarker = false;
                                
                                // 检测回合标记
                                if (preg_match('/⚔️\s*第\s*(\d+)\s*回合/', $log, $matches)) {
                                    $isRoundMarker = true;
                                    $currentRound = $matches[1];
                                    $logClass = 'text-blue-700 dark:text-blue-300 font-bold text-center';
                                    $bgClass = 'bg-gradient-to-r from-blue-100 via-blue-50 to-blue-100 dark:from-blue-900/40 dark:via-blue-800/30 dark:to-blue-900/40 border-2 border-blue-400 dark:border-blue-600';
                                } elseif (preg_match('/🏆\s*===\s*胜利\s*===/', $log)) {
                                    // 胜利标记
                                    $isRoundMarker = true;
                                    $logClass = 'text-green-700 dark:text-green-300 font-bold text-center text-xl';
                                    $bgClass = 'bg-gradient-to-r from-green-100 via-emerald-50 to-green-100 dark:from-green-900/50 dark:via-emerald-800/40 dark:to-green-900/50 border-2 border-green-500 dark:border-green-600 shadow-xl';
                                } elseif (preg_match('/☠️\s*===\s*败北\s*===/', $log)) {
                                    // 败北标记
                                    $isRoundMarker = true;
                                    $logClass = 'text-red-700 dark:text-red-300 font-bold text-center text-xl';
                                    $bgClass = 'bg-gradient-to-r from-red-100 via-rose-50 to-red-100 dark:from-red-900/50 dark:via-rose-800/40 dark:to-red-900/50 border-2 border-red-500 dark:border-red-600 shadow-xl';
                                } elseif (preg_match('/💰\s*获得\s*(\d+)\s*金币/', $log)) {
                                    // 金币奖励
                                    $isRoundMarker = true;
                                    $logClass = 'text-yellow-700 dark:text-yellow-300 font-bold text-center text-lg';
                                    $bgClass = 'bg-gradient-to-r from-yellow-100 via-amber-50 to-yellow-100 dark:from-yellow-900/50 dark:via-amber-800/40 dark:to-yellow-900/50 border-2 border-yellow-500 dark:border-yellow-600 shadow-lg';
                                } elseif (preg_match('/⭐\s*获得\s*(\d+)\s*经验/', $log)) {
                                    // 经验奖励
                                    $isRoundMarker = true;
                                    $logClass = 'text-blue-700 dark:text-blue-300 font-bold text-center text-lg';
                                    $bgClass = 'bg-gradient-to-r from-sky-100 via-blue-50 to-sky-100 dark:from-sky-900/50 dark:via-blue-800/40 dark:to-sky-900/50 border-2 border-blue-500 dark:border-blue-600 shadow-lg';
                                } elseif (str_contains($log, '使出了技能【(.+?)】！士气') || preg_match('/使出了技能【(.+?)】！.*士气/', $log)) {
                                    // 士气等入场技能
                                    $logClass = 'text-indigo-700 dark:text-indigo-300 font-bold text-base';
                                    $icon = '🎺';
                                    $bgClass = 'bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 dark:from-indigo-900/40 dark:via-purple-800/30 dark:to-pink-900/40 border-l-4 border-indigo-500 dark:border-indigo-600 shadow-lg ring-2 ring-indigo-200 dark:ring-indigo-800';
                                    $log = preg_replace('/^✨\s*/', '', $log);
                                } elseif (preg_match('/☠️.*中毒/', $log) || str_contains($log, '毒素伤害')) {
                                    // 中毒伤害
                                    $logClass = 'text-green-700 dark:text-green-400 font-semibold';
                                    $icon = '☠️';
                                    $bgClass = 'bg-gradient-to-r from-green-50 to-lime-50 dark:from-green-900/30 dark:to-lime-800/20 border-l-4 border-green-500 dark:border-green-600';
                                } elseif (str_contains($log, '护盾吸收') || str_contains($log, '🛡️')) {
                                    // 护盾吸收伤害
                                    $logClass = 'text-blue-700 dark:text-blue-300 font-semibold';
                                    $icon = '🛡️';
                                    $bgClass = 'bg-gradient-to-r from-blue-50 to-sky-50 dark:from-blue-900/30 dark:to-sky-800/20 border-l-4 border-blue-400 dark:border-blue-600';
                                } elseif (str_contains($log, '护盾恢复') || (str_contains($log, '获得') && str_contains($log, '护盾'))) {
                                    // 护盾恢复或获得
                                    $logClass = 'text-blue-700 dark:text-blue-300 font-bold';
                                    $icon = '🛡️';
                                    $bgClass = 'bg-gradient-to-r from-blue-50 to-sky-50 dark:from-blue-900/30 dark:to-sky-800/20 border-l-4 border-blue-500 dark:border-blue-600 shadow-sm';
                                } elseif ((str_contains($log, '恢复') && str_contains($log, '生命')) || str_contains($log, '吸取生命')) {
                                    // 生命恢复/吸血
                                    $logClass = 'text-green-700 dark:text-green-300 font-bold';
                                    $icon = '💚';
                                    $bgClass = 'bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/30 dark:to-emerald-800/20 border-l-4 border-green-500 dark:border-green-600 shadow-sm';
                                } elseif (str_contains($log, '反击') || str_contains($log, '⚡')) {
                                    // 反击
                                    $logClass = 'text-orange-700 dark:text-orange-300 font-bold';
                                    $icon = '⚡';
                                    $bgClass = 'bg-gradient-to-r from-orange-50 to-amber-50 dark:from-orange-900/30 dark:to-amber-800/20 border-l-4 border-orange-500 dark:border-orange-600';
                                } elseif (str_contains($log, '狂暴') || str_contains($log, '🔥')) {
                                    // 狂暴状态
                                    $logClass = 'text-red-700 dark:text-red-300 font-bold';
                                    $icon = '🔥';
                                    $bgClass = 'bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/40 dark:to-orange-800/30 border-l-4 border-red-500 dark:border-red-600 shadow-md';
                                } elseif (preg_match('/(.*?)\s+对\s+(.*?)\s+造成\s+(\d+)\s+点伤害/', $log, $dmgMatches)) {
                                    // 普通攻击伤害 - 区分角色和敌人
                                    $attacker = $dmgMatches[1];
                                    $defender = $dmgMatches[2];
                                    $damage = $dmgMatches[3];
                                    
                                    // 假设角色名字不包含常见敌人关键词
                                    $isCharacterAttack = !preg_match('/(史莱姆|哥布林|骷髅|野猪|兽人|狼|石像鬼|巨魔|食人魔|龙|刺客|恶魔|骑士|魔王)/u', $attacker);
                                    
                                    if ($isCharacterAttack) {
                                        $logClass = 'text-blue-700 dark:text-blue-200 font-semibold';
                                        $icon = '⚔️';
                                        $bgClass = 'bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/30 dark:to-cyan-800/20 border-l-4 border-blue-500 dark:border-blue-600';
                                        $log = "<span class='text-blue-800 dark:text-blue-300 font-bold'>{$attacker}</span> 对 <span class='text-red-600 dark:text-red-400'>{$defender}</span> 造成 <span class='text-red-700 dark:text-red-300 font-bold'>{$damage}</span> 点伤害";
                                    } else {
                                        $logClass = 'text-red-700 dark:text-red-200 font-semibold';
                                        $icon = '🗡️';
                                        $bgClass = 'bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/30 dark:to-orange-800/20 border-l-4 border-red-500 dark:border-red-600';
                                        $log = "<span class='text-red-800 dark:text-red-300 font-bold'>{$attacker}</span> 对 <span class='text-blue-600 dark:text-blue-400'>{$defender}</span> 造成 <span class='text-red-700 dark:text-red-300 font-bold'>{$damage}</span> 点伤害";
                                    }
                                } elseif (str_contains($log, '暴击')) {
                                    $logClass = 'text-red-700 dark:text-red-300 font-bold';
                                    $icon = '💥';
                                    $bgClass = 'bg-gradient-to-r from-red-50 to-rose-100 dark:from-red-900/30 dark:to-rose-800/20 border-l-4 border-red-500 dark:border-red-600 shadow-sm';
                                } elseif (str_contains($log, '闪避')) {
                                    $logClass = 'text-cyan-700 dark:text-cyan-300 font-semibold';
                                    $icon = '💨';
                                    $bgClass = 'bg-gradient-to-r from-cyan-50 to-blue-50 dark:from-cyan-900/30 dark:to-blue-800/20 border-l-4 border-cyan-400 dark:border-cyan-600';
                                } elseif (str_contains($log, '倒下')) {
                                    $logClass = 'text-orange-700 dark:text-orange-300 font-bold text-lg';
                                    $icon = '💥';
                                    $bgClass = 'bg-gradient-to-r from-orange-50 via-orange-100 to-orange-50 dark:from-orange-900/40 dark:via-orange-800/30 dark:to-orange-900/40 border-l-4 border-orange-500 dark:border-orange-600 shadow-md';
                                    $log = preg_replace('/^💥\s*/', '', $log);
                                } elseif (str_contains($log, '击败')) {
                                    $logClass = $battle->is_victory ? 'text-green-700 dark:text-green-300 font-bold text-lg' : 'text-red-700 dark:text-red-300 font-bold text-lg';
                                    $icon = $battle->is_victory ? '🏆' : '☠️';
                                    $bgClass = $battle->is_victory 
                                        ? 'bg-gradient-to-r from-green-50 via-green-100 to-green-50 dark:from-green-900/40 dark:via-green-800/30 dark:to-green-900/40 border-2 border-green-500 dark:border-green-600 shadow-lg' 
                                        : 'bg-gradient-to-r from-red-50 via-red-100 to-red-50 dark:from-red-900/40 dark:via-red-800/30 dark:to-red-900/40 border-2 border-red-500 dark:border-red-600 shadow-lg';
                                    $log = preg_replace('/^(🏆|☠️)\s*/', '', $log);
                                } elseif (str_contains($log, '✨') || str_contains($log, '技能')) {
                                    $logClass = 'text-purple-700 dark:text-purple-300 font-bold';
                                    $icon = '✨';
                                    $bgClass = 'bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/30 dark:to-pink-800/20 border-l-4 border-purple-400 dark:border-purple-600 shadow-sm';
                                    $log = preg_replace('/^✨\s*/', '', $log);
                                } elseif (str_contains($log, '💰')) {
                                    $logClass = 'text-yellow-700 dark:text-yellow-300 font-bold text-lg';
                                    $icon = '💰';
                                    $bgClass = 'bg-gradient-to-r from-yellow-50 via-amber-50 to-yellow-50 dark:from-yellow-900/40 dark:via-amber-800/30 dark:to-yellow-900/40 border-l-4 border-yellow-500 dark:border-yellow-600 shadow-md';
                                    $log = preg_replace('/^💰\s*/', '', $log);
                                } elseif (str_contains($log, '疲')) {
                                    $logClass = 'text-amber-700 dark:text-amber-300 font-semibold italic';
                                    $icon = '😓';
                                    $bgClass = 'bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-800/20 border-l-4 border-amber-400 dark:border-amber-600';
                                } elseif (str_contains($log, '造成')) {
                                    $logClass = 'text-gray-700 dark:text-gray-200';
                                    $icon = '⚔️';
                                    $bgClass = 'bg-white dark:bg-gray-700/50 border-l-2 border-gray-400 dark:border-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700';
                                } elseif (trim($log) === '') {
                                    continue;
                                }
                            @endphp
                            
                            @if($isRoundMarker)
                                <div class="{{ $bgClass }} rounded-lg px-6 py-4 {{ $logClass }} transition-all duration-200 transform hover:scale-[1.02]">
                                    {{ $log }}
                                </div>
                            @else
                                <div class="{{ $bgClass }} rounded-lg px-5 py-2.5 {{ $logClass }} transition-all duration-200 hover:shadow-md hover:translate-x-1 flex items-start gap-2">
                                    <span class="text-xl flex-shrink-0 mt-0.5">{{ $icon }}</span>
                                    <span class="flex-1">{!! $log !!}</span>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection




