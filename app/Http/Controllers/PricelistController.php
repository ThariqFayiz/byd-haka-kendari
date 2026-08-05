<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use Illuminate\View\View;

class PricelistController extends Controller
{
    public function index(): View
    {
        $models = CarModel::active()
            ->with('variants')
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return view('pricelist', compact('models'));
    }
}