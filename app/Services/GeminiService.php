<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        // Mengambil API Key dari .env
        $this->apiKey = env('GEMINI_API_KEY');
        
        // BINGO! Kita pakai model gemini-2.5-flash yang ada di daftar API Key kamu
        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";
    }

    public function getReply($userMessage)
    {
        if (empty($this->apiKey)) {
            return "⚠️ Error: API Key tidak terbaca oleh sistem.";
        }

        // Identitas bot SmartInventory UMBara
        $systemInstruction = "Kamu adalah SmartInventory Assistant, asisten AI resmi dari Universitas Muhammadiyah Bogor Raya. Tugasmu membantu menjawab pertanyaan seputar peminjaman sarana dan fasilitas kampus. Jawablah dengan ramah, profesional, ringkas, dan gunakan bahasa Indonesia yang baik.";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $systemInstruction . "\n\nPertanyaan User: " . $userMessage]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return $data['candidates'][0]['content']['parts'][0]['text'];
                }
                
                return "Maaf, saya tidak menemukan jawaban yang tepat.";
            }

            $googleError = $response->json('error.message') ?? 'Error tidak diketahui dari server AI.';
            return "⚠️ Kendala Sistem (Status " . $response->status() . "): " . $googleError;

        } catch (\Exception $e) {
            return "⚠️ Gagal terhubung ke internet: " . $e->getMessage();
        }
    }
}