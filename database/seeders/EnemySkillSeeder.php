<?php

namespace Database\Seeders;

use App\Models\Enemy;
use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnemySkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 获取所有技能
        $attackSkill = Skill::where('name', '重击')->first();
        $buffSkill = Skill::where('name', '士气')->first();
        $healSkill = Skill::where('name', '恢复魔法')->first();
        
        // 敌人专属技能
        $poisonSkill = Skill::where('name', '毒液喷射')->first();
        $berserkSkill = Skill::where('name', '狂暴')->first();
        $lifestealSkill = Skill::where('name', '吸血')->first();
        $counterSkill = Skill::where('name', '反击')->first();
        $shieldSkill = Skill::where('name', '石肤')->first();
        $dragonBreathSkill = Skill::where('name', '龙息')->first();
        $comboSkill = Skill::where('name', '暗影突袭')->first();
        $shieldRegenSkill = Skill::where('name', '魔法护盾')->first();
        $debuffSkill = Skill::where('name', '嘲讽')->first();
        $executeSkill = Skill::where('name', '致命一击')->first();
        
        // 为不同敌人分配技能（根据敌人特性和主题）
        $enemySkillMap = [
            // 初级敌人（1-5级）- 简单技能
            '史莱姆' => [$poisonSkill->id], // 史莱姆喷毒液，符合其粘液特性
            '哥布林' => [$attackSkill->id], // 哥布林使用重击
            '骷髅兵' => [$counterSkill->id], // 骷髅会反击
            '野猪' => [$berserkSkill->id, $attackSkill->id], // 野猪狂暴冲锋
            '兽人' => [$buffSkill->id, $attackSkill->id], // 兽人士气高涨
            
            // 中级敌人（6-15级）- 组合技能
            '狼' => [$comboSkill->id, $executeSkill->id], // 狼群连击和致命撕咬
            '石像鬼' => [$shieldSkill->id, $counterSkill->id], // 石像鬼石肤和反击
            '巨魔' => [$berserkSkill->id, $lifestealSkill->id, $healSkill->id], // 巨魔狂暴再生
            '食人魔' => [$buffSkill->id, $lifestealSkill->id, $healSkill->id], // 食人魔吃肉恢复
            '龙' => [$dragonBreathSkill->id, $shieldSkill->id, $buffSkill->id], // 龙息、龙鳞护甲、龙威
            
            // 高级敌人（16-25级）- 强力组合
            '暗影刺客' => [$comboSkill->id, $executeSkill->id, $debuffSkill->id], // 暗影连击、致命一击、削弱
            '恶魔' => [$lifestealSkill->id, $poisonSkill->id, $dragonBreathSkill->id], // 吸血、腐蚀、地狱火焰
            '暗黑骑士' => [$shieldSkill->id, $shieldRegenSkill->id, $counterSkill->id, $buffSkill->id], // 重甲防御反击
            
            // 顶级Boss（26-35级）- 全面技能
            '魔王' => [
                $buffSkill->id,           // 士气（魔王威压）
                $lifestealSkill->id,      // 吸血（灵魂吸取）
                $dragonBreathSkill->id,   // AOE（暗黑风暴）
                $shieldRegenSkill->id,    // 护盾再生（魔法屏障）
                $executeSkill->id,        // 致命一击（处决）
            ],
            '远古巨龙' => [
                $dragonBreathSkill->id,   // 龙息（喷火）
                $shieldSkill->id,         // 护盾（龙鳞）
                $buffSkill->id,           // 士气（龙威）
                $lifestealSkill->id,      // 吸血（生命汲取）
                $berserkSkill->id,        // 狂暴（龙怒）
                $shieldRegenSkill->id,    // 护盾再生（龙鳞再生）
            ],
            
            // 超强敌人（36-50级）- Boss级技能
            '特级咒灵·真人' => [
                Skill::where('name', '无为转变')->first()?->id,
                Skill::where('name', '自闭圆顿裹')->first()?->id,
                Skill::where('name', '身体改造')->first()?->id,
                $lifestealSkill->id,
            ],
            '特级咒灵·漏瑚' => [
                Skill::where('name', '火焰术式')->first()?->id,
                Skill::where('name', '火砾')->first()?->id,
                Skill::where('name', '盖棺铁围山')->first()?->id,
                Skill::where('name', '火山口')->first()?->id,
            ],
            '咒术高专叛徒·夏油杰' => [
                Skill::where('name', '虹龙')->first()?->id,
                Skill::where('name', '百鬼夜行')->first()?->id,
                Skill::where('name', '星之理念')->first()?->id,
                $buffSkill->id,
            ],
            '特级咒灵·花御' => [
                Skill::where('name', '树干重击')->first()?->id,
                Skill::where('name', '树根生长')->first()?->id,
                Skill::where('name', '堪景之独服处')->first()?->id,
                $shieldSkill->id,
            ],
            '诅咒之王·两面宿傩（1指）' => [
                Skill::where('name', '解')->first()?->id,
                Skill::where('name', '捌')->first()?->id,
                Skill::where('name', '伏魔御厨子')->first()?->id,
                $counterSkill->id,
            ],
            '诅咒之王·两面宿傩（5指）' => [
                Skill::where('name', '解')->first()?->id,
                Skill::where('name', '捌')->first()?->id,
                Skill::where('name', '伏魔御厨子')->first()?->id,
                Skill::where('name', '反转术式')->where('price', 0)->first()?->id,
                $berserkSkill->id,
            ],
            '诅咒之王·两面宿傩（完全体）' => [
                Skill::where('name', '解')->first()?->id,
                Skill::where('name', '捌')->first()?->id,
                Skill::where('name', '伏魔御厨子')->first()?->id,
                Skill::where('name', '开')->first()?->id,
                Skill::where('name', '御厨子的支配')->first()?->id,
                Skill::where('name', '王之威压')->first()?->id,
            ],
        ];
        
        foreach ($enemySkillMap as $enemyName => $skillIds) {
            $enemy = Enemy::where('name', $enemyName)->first();
            
            if ($enemy && !empty($skillIds)) {
                // 过滤掉 null 值（如果某个技能不存在）
                $validSkillIds = array_filter($skillIds, function($id) {
                    return $id !== null;
                });
                
                if (!empty($validSkillIds)) {
                    // 使用 sync 方法来关联技能
                    $enemy->skills()->sync($validSkillIds);
                    $this->command->info("已为 {$enemyName} 分配 " . count($validSkillIds) . " 个技能");
                }
            }
        }
        
        $this->command->info('敌人技能分配完成！');
    }
}

