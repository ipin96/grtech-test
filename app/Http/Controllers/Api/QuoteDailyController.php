<?php

namespace App\Http\Controllers\Api;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuoteDailyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json(['message' => 'Token tidak valid atau tabel token bermasalah'], 401);
        }

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized: Admin role required'], 403);
        }

        try {
            $client = new Client();
            $response = $client->get('https://zenquotes.io/api/quotes');

            $quotes = collect(json_decode($response->getBody(), true))
                ->shuffle()
                ->take(50);

            return response()->json([
                'success' => true,
                'quotes' => $quotes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'API External Error'
            ], 502);
        }
    }
}
