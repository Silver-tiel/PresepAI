<?php
return [
    'key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
    'fee' => (float) env('CJ_FEE', 0.0), // aplikasi gratis, tanpa potongan aplikasi
    'takeaway_packaging' => (int) env('CJ_TAKEAWAY_PACKAGING', 1000), // rekomendasi tambahan harga bungkus/kemasan
    'cse_key' => env('GOOGLE_CSE_KEY'),
    'cse_cx' => env('GOOGLE_CSE_CX'),
];
