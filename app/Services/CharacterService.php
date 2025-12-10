<?php

namespace App\Services;

use App\Models\Character;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class CharacterService
{
    public function createCharacterForUser(int $userId, string $name): Character
    {
        return Character::create([
            'user_id' => $userId,
            'name' => $name,
            'level' => 1,
            'experience' => 0,
            'experience_to_next_level' => 100,
            'attack' => 10,
            'defense' => 10,
            'max_hp' => 100,
            'current_hp' => 100,
            'stamina' => 100,
            'max_stamina' => 100,
            'is_auto_battle' => true,
            'auto_battle_target_level' => 1,
        ]);
    }
    
    public function equipItem(Character $character, Item $item, string $slot): bool
    {
        // 检查等级要求
        if ($character->level < $item->level_requirement) {
            return false;
        }
        
        // 检查是否已拥有该物品
        $characterItem = DB::table('character_items')
            ->where('character_id', $character->id)
            ->where('item_id', $item->id)
            ->first();
        
        if (!$characterItem) {
            // 添加物品到角色
            DB::table('character_items')->insert([
                'character_id' => $character->id,
                'item_id' => $item->id,
                'is_equipped' => true,
                'slot' => $slot,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // 更新装备状态
            DB::table('character_items')
                ->where('character_id', $character->id)
                ->where('item_id', $item->id)
                ->update([
                    'is_equipped' => true,
                    'slot' => $slot,
                    'updated_at' => now(),
                ]);
        }
        
        // 卸下同槽位的其他装备
        DB::table('character_items')
            ->where('character_id', $character->id)
            ->where('slot', $slot)
            ->where('item_id', '!=', $item->id)
            ->update([
                'is_equipped' => false,
                'updated_at' => now(),
            ]);
        
        return true;
    }
    
    public function unequipItem(Character $character, Item $item): void
    {
        DB::table('character_items')
            ->where('character_id', $character->id)
            ->where('item_id', $item->id)
            ->update([
                'is_equipped' => false,
                'updated_at' => now(),
            ]);
    }
}




