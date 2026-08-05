<?php

namespace App\Http\Controllers;

use App\Models\CarModel;

class CarModelController extends Controller
{
    /**
     * Halaman daftar semua model mobil BYD.
     */
    public function index()
    {
        $models = CarModel::active()
            ->with('variants')
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return view('models.index', compact('models'));
    }

    /**
     * Halaman detail per model (dipakai di Langkah 2).
     */
    public function show(CarModel $model)
    {
        if ($model->status !== 'active') {
            abort(404);
        }

        $model->load('variants');

        $otherModels = CarModel::active()
            ->where('id', '!=', $model->id)
            ->orderBy('order')
            ->take(3)
            ->get();

        return view('models.show', compact('model', 'otherModels'));
    }
}