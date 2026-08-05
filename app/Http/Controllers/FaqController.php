<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::active()
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('faq', compact('faqs'));
    }
}