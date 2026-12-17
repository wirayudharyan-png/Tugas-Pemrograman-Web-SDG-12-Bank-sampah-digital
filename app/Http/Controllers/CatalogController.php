<?php

namespace App\Http\Controllers;

use App\Models\RewardItem;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('catalog.index', [
            'items' => RewardItem::active()->orderBy('points_cost')->get(),
        ]);
    }
}
