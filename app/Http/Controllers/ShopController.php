<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Skill;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index()
    {
        $character = Auth::user()->character;
        $equipment = Equipment::all();
        // 只显示可购买的技能（price > 0）
        $skills = Skill::where('price', '>', 0)->get();
        
        // 获取角色已拥有的装备ID列表
        $ownedEquipmentIds = $character->inventory()->pluck('equipment.id')->toArray();
        // 获取角色已拥有的技能ID列表
        $ownedSkillIds = $character->skills()->pluck('skills.id')->toArray();
        
        return view('shop.index', compact('character', 'equipment', 'skills', 'ownedEquipmentIds', 'ownedSkillIds'));
    }

    public function buy(Request $request, $id)
    {
        $character = Auth::user()->character;
        $equipment = Equipment::findOrFail($id);

        // 检查是否已拥有
        if ($character->inventory()->where('equipment_id', $equipment->id)->exists()) {
            return back()->with('error', '你已经拥有这件装备了！');
        }

        if ($character->gold < $equipment->price) {
            return back()->with('error', '金币不足！');
        }

        // 扣除金币
        $character->gold -= $equipment->price;
        $character->save();

        // 添加到背包
        $character->inventory()->attach($equipment->id, ['is_equipped' => false]);

        return back()->with('success', "成功购买了 {$equipment->name}！请到装备页面装备它。");
    }

    public function buySkill(Request $request, $id)
    {
        $character = Auth::user()->character;
        $skill = Skill::findOrFail($id);

        // 检查是否已拥有
        if ($character->skills()->where('skill_id', $skill->id)->exists()) {
            return back()->with('error', '你已经拥有这个技能了！');
        }

        if ($character->gold < $skill->price) {
            return back()->with('error', '金币不足！');
        }

        // 扣除金币
        $character->gold -= $skill->price;
        $character->save();

        // 添加到技能列表
        $character->skills()->attach($skill->id, ['is_equipped' => false]);

        return back()->with('success', "成功购买了 {$skill->name}！请到技能页面装备它。");
    }
}
