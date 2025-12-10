<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    public function index()
    {
        $character = Auth::user()->character;
        $inventoryEquipment = $character->inventory()->get();
        
        // 获取三个槽位的装备
        $equippedWeapon = $character->weapon;
        $equippedArmor = $character->armor;
        $equippedAccessory = $character->accessory;
        
        return view('equipment.index', compact(
            'character', 
            'inventoryEquipment', 
            'equippedWeapon',
            'equippedArmor',
            'equippedAccessory'
        ));
    }

    public function equip($id)
    {
        $character = Auth::user()->character;
        
        // 检查装备是否在背包中
        $equipment = $character->inventory()->where('equipment_id', $id)->first();
        
        if (!$equipment) {
            return back()->with('error', '你没有这件装备！');
        }

        // 根据装备类型决定装备到哪个槽位
        $slotField = null;
        switch ($equipment->type) {
            case 'weapon':
                $slotField = 'weapon_id';
                // 卸下当前武器
                if ($character->weapon_id) {
                    $character->inventory()->updateExistingPivot($character->weapon_id, ['is_equipped' => false]);
                }
                break;
            case 'armor':
                $slotField = 'armor_id';
                // 卸下当前护甲
                if ($character->armor_id) {
                    $character->inventory()->updateExistingPivot($character->armor_id, ['is_equipped' => false]);
                }
                break;
            case 'accessory':
                $slotField = 'accessory_id';
                // 卸下当前配饰
                if ($character->accessory_id) {
                    $character->inventory()->updateExistingPivot($character->accessory_id, ['is_equipped' => false]);
                }
                break;
            default:
                return back()->with('error', '无效的装备类型！');
        }

        // 装备新装备
        $character->$slotField = $id;
        $character->save();
        
        $character->inventory()->updateExistingPivot($id, ['is_equipped' => true]);

        return back()->with('success', '成功装备了 ' . $equipment->name . '！');
    }

    public function unequip(Request $request)
    {
        $character = Auth::user()->character;
        $slot = $request->input('slot'); // 'weapon', 'armor', 或 'accessory'
        
        $slotField = $slot . '_id';
        
        if (!$character->$slotField) {
            return back()->with('error', '该槽位没有装备！');
        }

        // 更新背包状态
        $character->inventory()->updateExistingPivot($character->$slotField, ['is_equipped' => false]);

        $character->$slotField = null;
        $character->save();

        return back()->with('success', '成功卸下装备！');
    }
}
