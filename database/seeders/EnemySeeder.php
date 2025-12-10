<?php

namespace Database\Seeders;

use App\Models\Enemy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnemySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $enemies = [
            // 初级敌人 (1-5级) - 体力较低
            ['name' => '史莱姆', 'level' => 1, 'attack' => 5, 'defense' => 2, 'hp' => 30, 'max_stamina' => 50, 'experience_reward' => 10, 'gold_drop_min' => 5, 'gold_drop_max' => 15],
            ['name' => '哥布林', 'level' => 2, 'attack' => 8, 'defense' => 4, 'hp' => 50, 'max_stamina' => 60, 'experience_reward' => 20, 'gold_drop_min' => 10, 'gold_drop_max' => 25],
            ['name' => '骷髅兵', 'level' => 3, 'attack' => 12, 'defense' => 6, 'hp' => 70, 'max_stamina' => 70, 'experience_reward' => 35, 'gold_drop_min' => 15, 'gold_drop_max' => 35],
            ['name' => '野猪', 'level' => 4, 'attack' => 15, 'defense' => 8, 'hp' => 85, 'max_stamina' => 80, 'experience_reward' => 50, 'gold_drop_min' => 20, 'gold_drop_max' => 45],
            ['name' => '兽人', 'level' => 5, 'attack' => 18, 'defense' => 10, 'hp' => 100, 'max_stamina' => 90, 'experience_reward' => 60, 'gold_drop_min' => 25, 'gold_drop_max' => 55],
            
            // 中级敌人 (6-15级) - 体力中等
            ['name' => '狼', 'level' => 7, 'attack' => 25, 'defense' => 12, 'hp' => 130, 'max_stamina' => 100, 'experience_reward' => 90, 'gold_drop_min' => 35, 'gold_drop_max' => 75],
            ['name' => '石像鬼', 'level' => 9, 'attack' => 30, 'defense' => 15, 'hp' => 160, 'max_stamina' => 120, 'experience_reward' => 120, 'gold_drop_min' => 50, 'gold_drop_max' => 100],
            ['name' => '巨魔', 'level' => 10, 'attack' => 35, 'defense' => 18, 'hp' => 200, 'max_stamina' => 130, 'experience_reward' => 150, 'gold_drop_min' => 60, 'gold_drop_max' => 120],
            ['name' => '食人魔', 'level' => 12, 'attack' => 42, 'defense' => 22, 'hp' => 250, 'max_stamina' => 150, 'experience_reward' => 200, 'gold_drop_min' => 80, 'gold_drop_max' => 150],
            ['name' => '龙', 'level' => 15, 'attack' => 50, 'defense' => 25, 'hp' => 300, 'max_stamina' => 180, 'experience_reward' => 250, 'gold_drop_min' => 100, 'gold_drop_max' => 200],
            
            // 高级敌人 (16-25级) - 体力较高
            ['name' => '暗影刺客', 'level' => 18, 'attack' => 60, 'defense' => 30, 'hp' => 350, 'max_stamina' => 200, 'experience_reward' => 320, 'gold_drop_min' => 120, 'gold_drop_max' => 250],
            ['name' => '恶魔', 'level' => 20, 'attack' => 70, 'defense' => 35, 'hp' => 400, 'max_stamina' => 220, 'experience_reward' => 400, 'gold_drop_min' => 150, 'gold_drop_max' => 300],
            ['name' => '暗黑骑士', 'level' => 25, 'attack' => 85, 'defense' => 42, 'hp' => 500, 'max_stamina' => 250, 'experience_reward' => 600, 'gold_drop_min' => 200, 'gold_drop_max' => 400],
            
            // 顶级敌人 (26-35级) - 体力很高
            ['name' => '魔王', 'level' => 30, 'attack' => 100, 'defense' => 50, 'hp' => 600, 'max_stamina' => 300, 'experience_reward' => 800, 'gold_drop_min' => 300, 'gold_drop_max' => 600],
            ['name' => '远古巨龙', 'level' => 35, 'attack' => 120, 'defense' => 60, 'hp' => 750, 'max_stamina' => 350, 'experience_reward' => 1200, 'gold_drop_min' => 500, 'gold_drop_max' => 1000],
            
            // 超强敌人 (36-50级) - Boss级别
            ['name' => '特级咒灵·真人', 'level' => 38, 'attack' => 135, 'defense' => 65, 'hp' => 850, 'max_stamina' => 380, 'experience_reward' => 1500, 'gold_drop_min' => 600, 'gold_drop_max' => 1200],
            ['name' => '特级咒灵·漏瑚', 'level' => 40, 'attack' => 150, 'defense' => 70, 'hp' => 950, 'max_stamina' => 400, 'experience_reward' => 1800, 'gold_drop_min' => 700, 'gold_drop_max' => 1400],
            ['name' => '咒术高专叛徒·夏油杰', 'level' => 42, 'attack' => 165, 'defense' => 75, 'hp' => 1050, 'max_stamina' => 420, 'experience_reward' => 2100, 'gold_drop_min' => 800, 'gold_drop_max' => 1600],
            ['name' => '特级咒灵·花御', 'level' => 44, 'attack' => 180, 'defense' => 80, 'hp' => 1150, 'max_stamina' => 440, 'experience_reward' => 2400, 'gold_drop_min' => 900, 'gold_drop_max' => 1800],
            ['name' => '诅咒之王·两面宿傩（1指）', 'level' => 46, 'attack' => 200, 'defense' => 85, 'hp' => 1300, 'max_stamina' => 460, 'experience_reward' => 2800, 'gold_drop_min' => 1000, 'gold_drop_max' => 2000],
            ['name' => '诅咒之王·两面宿傩（5指）', 'level' => 48, 'attack' => 230, 'defense' => 95, 'hp' => 1500, 'max_stamina' => 500, 'experience_reward' => 3500, 'gold_drop_min' => 1200, 'gold_drop_max' => 2400],
            ['name' => '诅咒之王·两面宿傩（完全体）', 'level' => 50, 'attack' => 280, 'defense' => 110, 'hp' => 2000, 'max_stamina' => 600, 'experience_reward' => 5000, 'gold_drop_min' => 1500, 'gold_drop_max' => 3000],
        ];

        foreach ($enemies as $enemyData) {
            Enemy::updateOrCreate(
                ['name' => $enemyData['name'], 'level' => $enemyData['level']],
                $enemyData
            );
        }
    }
}
