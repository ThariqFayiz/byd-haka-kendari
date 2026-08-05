<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    /**
     * Nomor WhatsApp sales — ganti sesuai nomor asli.
     */
    private const WA_NUMBER = '6285241670847';

    public function create(Request $request): View
    {
        $models = CarModel::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        // Kalau datang dari halaman detail model, model-nya kepilih otomatis
        $selectedModel = $request->query('model');

        return view('kontak', compact('models', 'selectedModel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'car_model_id' => ['nullable', 'exists:car_models,id'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $data['source'] = 'form';
        $data['status'] = 'new';

        $lead = Lead::create($data);

        // Susun pesan WhatsApp
        $modelName = $lead->carModel?->name;

        $text = "Halo BYD Kendari, saya {$lead->name}.";

        if ($modelName) {
            $text .= "\nSaya tertarik dengan {$modelName}.";
        }

        if ($lead->message) {
            $text .= "\n\n{$lead->message}";
        }

        $waUrl = 'https://wa.me/'.self::WA_NUMBER.'?text='.urlencode($text);

        return redirect()->away($waUrl);
    }
}