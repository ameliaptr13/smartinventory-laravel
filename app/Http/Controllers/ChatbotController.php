<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiService; // Memanggil file AI yang kita pisah tadi

class ChatbotController extends Controller
{
    protected $aiService;

    // Menyuntikkan Service AI ke dalam Controller
    public function __construct(GeminiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function ask(Request $request)
    {
        // Memastikan ada pesan yang dikirim
        $request->validate(['message' => 'required|string']);

        // Melempar pesan ke file khusus AI dan mengambil jawabannya
        $reply = $this->aiService->getReply($request->message);

        // Mengembalikan jawaban ke tampilan Web (dalam bentuk JSON)
        return response()->json(['reply' => $reply]);
    }
}