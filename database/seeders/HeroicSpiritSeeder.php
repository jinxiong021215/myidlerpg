<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HeroicSpirit;
use App\Models\HeroicSpiritSkill;

class HeroicSpiritSeeder extends Seeder
{
    public function run(): void
    {
        // 伏黑甚尔 - 术师杀手
        $toji = HeroicSpirit::updateOrCreate(
            ['name' => '伏黑甚尔'],
            [
                'title' => '术师杀手',
                'description' => '拥有天与咒缚的极致非术师，彻底剥夺咒力但获得超人体能。免疫咒术，极高物理输出和闪避能力。',
                'avatar' => 'img/toji-avatar.png',
                'base_attack' => 85,
                'base_defense' => 30,
                'base_max_hp' => 180,
                'base_max_stamina' => 150,
                'base_max_mp' => 0,
                'base_crit_rate' => 0.20,
                'base_crit_damage' => 2.50,
                'base_dodge_rate' => 0.25,
                'rarity' => 'legendary',
                'price' => 10000,
            ]
        );

        $tojiSkills = [
            [
                'name' => '天与咒缚',
                'type' => 'passive',
                'description' => '免疫所有咒术类负面状态，每回合额外获得2点体力',
                'trigger_rate' => 100,
                'trigger_timing' => 'passive',
                'effect_value' => 2,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '反侦察',
                'type' => 'passive',
                'description' => '闪避率额外提升40%',
                'trigger_rate' => 100,
                'trigger_timing' => 'passive',
                'effect_value' => 40,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '术师杀手',
                'type' => 'passive',
                'description' => '攻击魔法型敌人时，暴击伤害额外提升20%',
                'trigger_rate' => 100,
                'trigger_timing' => 'passive',
                'effect_value' => 20,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '无间格斗',
                'type' => 'combo',
                'description' => '快速连击2次，每次造成60%伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 60,
                'stamina_cost' => 3,
                'mp_cost' => 0,
            ],
            [
                'name' => '天逆鉾',
                'type' => 'attack',
                'description' => '造成250%物理伤害，无视护盾',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 250,
                'stamina_cost' => 6,
                'mp_cost' => 0,
            ],
            [
                'name' => '缠绕之链',
                'type' => 'attack',
                'description' => '造成120%伤害并束缚目标',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 120,
                'stamina_cost' => 4,
                'mp_cost' => 0,
            ],
            [
                'name' => '残忍的微笑',
                'type' => 'counter',
                'description' => '受到伤害时40%概率反击造成100%伤害',
                'trigger_rate' => 40,
                'trigger_timing' => 'on_hit',
                'effect_value' => 100,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '神速追击',
                'type' => 'execute',
                'description' => '对生命值低于40%的敌人造成400%伤害',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 400,
                'stamina_cost' => 10,
                'mp_cost' => 0,
            ],
        ];

        foreach ($tojiSkills as $skillData) {
            HeroicSpiritSkill::updateOrCreate(
                [
                    'heroic_spirit_id' => $toji->id,
                    'name' => $skillData['name']
                ],
                $skillData
            );
        }

        // 五条悟 - 最强咒术师
        $gojo = HeroicSpirit::updateOrCreate(
            ['name' => '五条悟'],
            [
                'title' => '最强咒术师',
                'description' => '拥有六眼和无下限术式的最强咒术师。超高魔法输出和控制能力，但MP消耗极大。',
                'base_attack' => 45,
                'base_defense' => 35,
                'base_max_hp' => 200,
                'base_max_stamina' => 80,
                'base_max_mp' => 200,
                'base_crit_rate' => 0.25,
                'base_crit_damage' => 2.80,
                'base_dodge_rate' => 0.30,
                'rarity' => 'legendary',
                'price' => 15000,
            ]
        );

        $gojoSkills = [
            [
                'name' => '六眼',
                'type' => 'passive',
                'description' => 'MP消耗减半，命中率提升至100%',
                'trigger_rate' => 100,
                'trigger_timing' => 'passive',
                'effect_value' => 50,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '无下限',
                'type' => 'passive',
                'description' => '战斗开始时获得护盾，受到伤害减免80%',
                'trigger_rate' => 100,
                'trigger_timing' => 'start_battle',
                'effect_value' => 80,
                'stamina_cost' => 0,
                'mp_cost' => 0,
            ],
            [
                'name' => '术式顺转·苍',
                'type' => 'attack',
                'description' => '造成180%魔法伤害，70%概率使目标下回合无法行动',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 180,
                'stamina_cost' => 3,
                'mp_cost' => 15,
            ],
            [
                'name' => '术式反转·赫',
                'type' => 'attack',
                'description' => '造成220%魔法伤害，击退目标降低其20%防御',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 220,
                'stamina_cost' => 4,
                'mp_cost' => 25,
            ],
            [
                'name' => '虚式·茈',
                'type' => 'attack',
                'description' => '造成400%毁灭性魔法伤害，无视60%防御',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 400,
                'stamina_cost' => 6,
                'mp_cost' => 50,
            ],
            [
                'name' => '反转术式',
                'type' => 'heal',
                'description' => '恢复80%最大生命值',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 80,
                'stamina_cost' => 5,
                'mp_cost' => 40,
            ],
            [
                'name' => '瞬移',
                'type' => 'buff',
                'description' => '获得先攻权，下次攻击必定命中且无视护盾',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 100,
                'stamina_cost' => 2,
                'mp_cost' => 10,
            ],
            [
                'name' => '领域展开·无量空处',
                'type' => 'debuff',
                'description' => '使敌人晕眩，受到伤害提升50%，但自身MP归零并降低50%防御1回合',
                'trigger_rate' => 100,
                'trigger_timing' => 'each_turn',
                'effect_value' => 50,
                'stamina_cost' => 10,
                'mp_cost' => 100,
            ],
        ];

        foreach ($gojoSkills as $skillData) {
            HeroicSpiritSkill::updateOrCreate(
                [
                    'heroic_spirit_id' => $gojo->id,
                    'name' => $skillData['name']
                ],
                $skillData
            );
        }
    }
}
