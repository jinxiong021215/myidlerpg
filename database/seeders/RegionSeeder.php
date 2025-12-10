<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Enemy;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'name' => '新手村',
                'description' => '适合初学者的安全区域，怪物较弱',
                'recommended_level' => 1,
                'image' => 'img/regions/starter.jpg',
                'order' => 1,
            ],
            [
                'name' => '黑暗森林',
                'description' => '充满危险的森林，隐藏着强大的咒灵',
                'recommended_level' => 5,
                'image' => 'img/regions/dark-forest.jpg',
                'order' => 2,
            ],
            [
                'name' => '废弃都市',
                'description' => '被咒灵占领的废弃城市，特级咒灵出没的地方',
                'recommended_level' => 10,
                'image' => 'img/regions/abandoned-city.jpg',
                'order' => 3,
            ],
            [
                'name' => '咒术高专',
                'description' => '咒术师的训练场，强大的对手在此等待',
                'recommended_level' => 15,
                'image' => 'img/regions/jujutsu-high.jpg',
                'order' => 4,
            ],
            [
                'name' => '宿傩领域',
                'description' => '最危险的区域，两面宿傩的领域展开',
                'recommended_level' => 20,
                'image' => 'img/regions/sukuna-domain.jpg',
                'order' => 5,
            ],
        ];

        foreach ($regions as $regionData) {
            Region::create($regionData);
        }

        // 更新现有敌人的 region_id
        $this->assignEnemiestoRegions();
    }

    private function assignEnemiestoRegions(): void
    {
        // 新手村 - 等级 1-3
        Enemy::where('level', '<=', 3)->update(['region_id' => 1]);
        
        // 黑暗森林 - 等级 4-7
        Enemy::whereBetween('level', [4, 7])->update(['region_id' => 2]);
        
        // 废弃都市 - 等级 8-12 (特级咒灵)
        Enemy::whereBetween('level', [8, 12])->update(['region_id' => 3]);
        
        // 咒术高专 - 等级 13-17
        Enemy::whereBetween('level', [13, 17])->update(['region_id' => 4]);
        
        // 宿傩领域 - 等级 18+ (两面宿傩)
        Enemy::where('level', '>=', 18)->update(['region_id' => 5]);
    }
}
