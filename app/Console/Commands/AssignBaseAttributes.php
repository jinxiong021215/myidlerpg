<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Character;
use App\Models\Enemy;

class AssignBaseAttributes extends Command
{
    protected $signature = 'game:assign-base-attributes';
    protected $description = '为现有角色和敌人分配基础属性值';

    public function handle()
    {
        $this->info('开始分配基础属性...');

        // 为角色分配属性（根据等级平衡分配）
        $characters = Character::all();
        foreach ($characters as $character) {
            if ($character->str == 5 && $character->int == 5) { // 检查是否已分配
                $level = $character->level;
                $totalPoints = 5 * 5 + ($level - 1) * 5; // 25基础点 + 每级5点
                
                // 平衡分配
                $character->str = floor($totalPoints / 5);
                $character->int = floor($totalPoints / 5);
                $character->dex = floor($totalPoints / 5);
                $character->con = floor($totalPoints / 5);
                $character->vit = floor($totalPoints / 5);
                
                $character->base_hit = 100;
                $character->base_evasion = 100;
                
                $character->save();
                $this->info("角色 {$character->name} (Lv.{$level}) 属性已分配");
            }
        }

        // 为敌人分配属性（根据等级和类型）
        $enemies = Enemy::all();
        foreach ($enemies as $enemy) {
            if ($enemy->str == 5 && $enemy->int == 5) { // 检查是否已分配
                $level = $enemy->level;
                $totalPoints = 5 * 5 + ($level - 1) * 4; // 25基础点 + 每级4点
                
                // 根据敌人名称判断类型并分配属性倾向
                $name = $enemy->name;
                
                if (strpos($name, '史莱姆') !== false || strpos($name, '哥布林') !== false) {
                    // 物理系敌人：STR > DEX > VIT > CON > INT
                    $enemy->str = floor($totalPoints * 0.30);
                    $enemy->dex = floor($totalPoints * 0.25);
                    $enemy->vit = floor($totalPoints * 0.20);
                    $enemy->con = floor($totalPoints * 0.15);
                    $enemy->int = floor($totalPoints * 0.10);
                } elseif (strpos($name, '咒灵') !== false) {
                    // 魔法系敌人：INT > DEX > STR > CON > VIT
                    $enemy->int = floor($totalPoints * 0.35);
                    $enemy->dex = floor($totalPoints * 0.25);
                    $enemy->str = floor($totalPoints * 0.15);
                    $enemy->con = floor($totalPoints * 0.15);
                    $enemy->vit = floor($totalPoints * 0.10);
                } elseif (strpos($name, '宿傩') !== false || strpos($name, '两面') !== false) {
                    // Boss：全面强化
                    $enemy->str = floor($totalPoints * 0.25);
                    $enemy->int = floor($totalPoints * 0.25);
                    $enemy->dex = floor($totalPoints * 0.20);
                    $enemy->con = floor($totalPoints * 0.15);
                    $enemy->vit = floor($totalPoints * 0.15);
                } else {
                    // 默认：平衡分配
                    $enemy->str = floor($totalPoints / 5);
                    $enemy->int = floor($totalPoints / 5);
                    $enemy->dex = floor($totalPoints / 5);
                    $enemy->con = floor($totalPoints / 5);
                    $enemy->vit = floor($totalPoints / 5);
                }
                
                $enemy->base_hit = 100 + ($level * 2);
                $enemy->base_evasion = 100 + ($level * 2);
                
                $enemy->save();
                $this->info("敌人 {$enemy->name} (Lv.{$level}) 属性已分配");
            }
        }

        $this->info('基础属性分配完成！');
        return 0;
    }
}
