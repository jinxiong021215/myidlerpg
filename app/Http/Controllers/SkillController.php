<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
    public function index()
    {
        $character = Auth::user()->character;
        $allSkills = $character->skills()->get();
        $equippedSkills = $character->equippedSkills()->get();
        
        return view('skills.index', compact('character', 'allSkills', 'equippedSkills'));
    }

    public function equip($id)
    {
        $character = Auth::user()->character;
        
        // 检查技能是否在背包中
        $skill = $character->skills()->where('skill_id', $id)->first();
        
        if (!$skill) {
            return back()->with('error', '你没有这个技能！');
        }

        // 检查已装备技能数量（最多5个）
        $equippedCount = $character->equippedSkills()->count();
        if ($equippedCount >= 5) {
            return back()->with('error', '最多只能装备5个技能！请先卸下其他技能。');
        }

        // 装备技能
        $character->skills()->updateExistingPivot($id, ['is_equipped' => true]);

        return back()->with('success', '成功装备了 ' . $skill->name . '！');
    }

    public function unequip($id)
    {
        $character = Auth::user()->character;
        
        $skill = $character->equippedSkills()->where('skill_id', $id)->first();
        
        if (!$skill) {
            return back()->with('error', '这个技能未装备！');
        }

        // 卸下技能
        $character->skills()->updateExistingPivot($id, ['is_equipped' => false]);

        return back()->with('success', '成功卸下了 ' . $skill->name . '！');
    }
}
