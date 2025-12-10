<?php

namespace App\Http\Controllers;

use App\Models\HeroicSpirit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HeroicSpiritController extends Controller
{
    public function index()
    {
        $character = Auth::user()->character;
        $allSpirits = HeroicSpirit::with('skills')->get();
        $ownedSpiritIds = $character->heroicSpirits()->pluck('heroic_spirits.id')->toArray();
        $activeSpirit = $character->activeHeroicSpirit();
        
        return view('heroic-spirits.index', compact('character', 'allSpirits', 'ownedSpiritIds', 'activeSpirit'));
    }

    public function buy(Request $request, $id)
    {
        $character = Auth::user()->character;
        $spirit = HeroicSpirit::findOrFail($id);

        if ($character->heroicSpirits()->where('heroic_spirit_id', $spirit->id)->exists()) {
            return back()->with('error', '你已经拥有这个英灵了！');
        }

        if ($character->gold < $spirit->price) {
            return back()->with('error', '金币不足！');
        }

        $character->gold -= $spirit->price;
        $character->save();

        $character->heroicSpirits()->attach($spirit->id, ['is_active' => false]);

        return back()->with('success', "成功获得英灵【{$spirit->name}】！");
    }

    public function activate(Request $request, $id)
    {
        $character = Auth::user()->character;
        $spirit = HeroicSpirit::findOrFail($id);

        if (!$character->heroicSpirits()->where('heroic_spirit_id', $spirit->id)->exists()) {
            return back()->with('error', '你还未拥有这个英灵！');
        }

        // 停用所有英灵
        $character->heroicSpirits()->update(['character_heroic_spirit.is_active' => false]);
        
        // 激活选中的英灵
        $character->heroicSpirits()->updateExistingPivot($spirit->id, ['is_active' => true]);

        return back()->with('success', "成功附体英灵【{$spirit->name}】！");
    }

    public function deactivate()
    {
        $character = Auth::user()->character;
        
        // 停用所有英灵
        $character->heroicSpirits()->update(['character_heroic_spirit.is_active' => false]);

        return back()->with('success', '已解除英灵附体状态！');
    }
}
