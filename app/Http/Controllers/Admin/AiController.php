<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function index()
    {
        return view('admin.ai.generator');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'city' => 'required|string|max:100',
        ]);

        $prompt = "Write a professional real estate property description for a {$validated['type']} titled '{$validated['title']}' located in {$validated['city']}. Keep it short, attractive, and suitable for a listing website.";

        try {

            $response = Http::timeout(60)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                    'Content-Type' => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 150,
                ]);

            if ($response->failed()) {

                return response()->json([
                    'status' => false,
                    'message' => $response->body()
                ], 500);
            }

            $description = $response->json('choices.0.message.content');

            return response()->json([
                'status' => true,
                'description' => trim($description)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}