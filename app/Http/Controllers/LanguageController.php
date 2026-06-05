<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LanguageController extends Controller
{
    public function index()
    {
        return view('translate');
    }

    public function translate(Request $request)
{
    $request->validate([
        'text_to_translate' => 'required',
        'target_lang' => 'required'
    ]);

    $text = $request->input('text_to_translate');
    $targetLang = $request->input('target_lang');

    try {
        $response = Http::get('https://translate.googleapis.com/translate_a/single', [
            'client' => 'gtx',
            'sl' => 'auto',
            'tl' => $targetLang,
            'dt' => 't',
            'q' => $text,
        ]);

        if ($response->successful()) {
            $result = $response->json();
            $translatedText = '';
            foreach ($result[0] as $sentence) {
                $translatedText .= $sentence[0];
            }

            // ★ ဒီနေရာကို JSON Response ပြန်ဖို့ ပြင်လိုက်တာပါ ★
            return response()->json([
                'success' => true,
                'translated_text' => $translatedText
            ]);
        } 

        return response()->json(['success' => false, 'message' => 'ဘာသာပြန်စနစ် တုံ့ပြန်မှု မရှိပါ။'], 500);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
}