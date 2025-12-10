<?php

namespace App\Services;

/**
 * 属性计算器 - 处理所有属性相关的计算
 */
class AttributeCalculator
{
    // 命中/闪避系统常数
    const K_CONSTANT = 1000;  // 命中/回避差值除数
    const M_CONSTANT = 1500;  // 暴击动态修正除数
    const BASE_HIT_RATE = 0.80; // 基础命中概率 80%
    const MAX_HIT_RATE = 0.95;  // 最大命中概率 95%
    const MIN_HIT_RATE = 0.05;  // 最小命中概率 5%

    /**
     * 计算最终攻击力
     * 攻击力 = (基础攻击 + 装备攻击) * (1 + STR * 0.05) + 英灵被动
     */
    public static function calculateFinalAttack($baseAttack, $equipmentBonus, $str, $spiritBonus = 0)
    {
        return floor(($baseAttack + $equipmentBonus) * (1 + $str * 0.05) + $spiritBonus);
    }

    /**
     * 计算最终防御力
     * 防御力 = (基础防御 + 装备防御) * (1 + VIT * 0.05) + 英灵被动
     */
    public static function calculateFinalDefense($baseDefense, $equipmentBonus, $vit, $spiritBonus = 0)
    {
        return floor(($baseDefense + $equipmentBonus) * (1 + $vit * 0.05) + $spiritBonus);
    }

    /**
     * 计算最终生命值
     * 生命 = 基础HP + CON * 10 + 英灵被动
     */
    public static function calculateFinalHP($baseHP, $con, $spiritBonus = 0)
    {
        return floor($baseHP + $con * 10 + $spiritBonus);
    }

    /**
     * 计算最终体力
     * 体力 = (基础体力 + 装备体力) * (1 + CON * 0.05) + 英灵被动
     */
    public static function calculateFinalStamina($baseStamina, $equipmentBonus, $con, $spiritBonus = 0)
    {
        return floor(($baseStamina + $equipmentBonus) * (1 + $con * 0.05) + $spiritBonus);
    }

    /**
     * 计算最终魔力
     * 魔力 = (基础魔力 + 装备魔力) * (1 + INT * 0.05) + 英灵被动
     */
    public static function calculateFinalMP($baseMP, $equipmentBonus, $int, $spiritBonus = 0)
    {
        return floor(($baseMP + $equipmentBonus) * (1 + $int * 0.05) + $spiritBonus);
    }

    /**
     * 计算最终命中值
     * 命中值 = 基础命中 + 装备命中 + DEX * 0.35 + 英灵被动
     */
    public static function calculateFinalHit($baseHit, $equipmentBonus, $dex, $spiritBonus = 0)
    {
        return floor($baseHit + $equipmentBonus + $dex * 0.35 + $spiritBonus);
    }

    /**
     * 计算最终回避值
     * 回避值 = 基础回避 + 装备回避 + DEX * 0.35 + 英灵被动
     */
    public static function calculateFinalEvasion($baseEvasion, $equipmentBonus, $dex, $spiritBonus = 0)
    {
        return floor($baseEvasion + $equipmentBonus + $dex * 0.35 + $spiritBonus);
    }

    /**
     * 计算基础暴击率
     * 爆率基础值 = 基础暴击率 + 装备暴击率 + DEX * 0.2% + 英灵被动
     */
    public static function calculateFinalBaseCritRate($baseCritRate, $equipmentBonus, $dex, $spiritBonus = 0)
    {
        return $baseCritRate + $equipmentBonus + ($dex * 0.002) + $spiritBonus;
    }

    /**
     * 计算命中概率（动态对抗）
     * 命中概率 = Max(MIN, Min(MAX, BASE - (回避值 - 命中值) / K))
     */
    public static function calculateHitProbability($attackerHit, $defenderEvasion)
    {
        $hitRate = self::BASE_HIT_RATE - (($defenderEvasion - $attackerHit) / self::K_CONSTANT);
        
        return max(self::MIN_HIT_RATE, min(self::MAX_HIT_RATE, $hitRate));
    }

    /**
     * 计算回避概率
     * 回避概率 = 1 - 命中概率
     */
    public static function calculateEvasionProbability($attackerHit, $defenderEvasion)
    {
        return 1 - self::calculateHitProbability($attackerHit, $defenderEvasion);
    }

    /**
     * 计算暴击概率（动态对抗）
     * 暴击概率 = 最终爆率基础值 * (1 + (命中值 - 回避值) / M)
     */
    public static function calculateCritProbability($baseCritRate, $attackerHit, $defenderEvasion)
    {
        $modifier = 1 + (($attackerHit - $defenderEvasion) / self::M_CONSTANT);
        
        return $baseCritRate * $modifier;
    }

    /**
     * 判断是否命中（基于攻击者命中和防御者回避）
     */
    public static function rollHit($attackerHit, $defenderEvasion)
    {
        $hitProbability = self::calculateHitProbability($attackerHit, $defenderEvasion);
        return (mt_rand(1, 10000) / 10000) <= $hitProbability;
    }

    /**
     * 判断是否暴击（基于基础暴击率、攻击者命中和防御者回避）
     */
    public static function rollCrit($baseCritRate, $attackerHit, $defenderEvasion)
    {
        $critProbability = self::calculateCritProbability($baseCritRate, $attackerHit, $defenderEvasion);
        return (mt_rand(1, 10000) / 10000) <= $critProbability;
    }
}
