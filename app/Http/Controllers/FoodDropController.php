<?php

namespace App\Http\Controllers;

class FoodDropController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | VIDEO TUTORIAL DAN MISI
        |--------------------------------------------------------------------------
        */

        $videos = [];

        $videoNames = [
            'tutorial',
            'misi-1',
            'misi-2',
            'misi-3',
        ];

        foreach ($videoNames as $name) {

            $path = 'videos/food-drop/' . $name . '.mp4';

            $videos[$name] = file_exists(public_path($path))
                ? asset($path)
                : null;
        }

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI MIDTRANS SANDBOX
        |--------------------------------------------------------------------------
        */

        $midtransClientKey = config('midtrans.client_key');

        $midtransSnapUrl =
            'https://app.sandbox.midtrans.com/snap/snap.js';

        $midtransReady = filled($midtransClientKey)
            && filled(config('midtrans.server_key'));

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI API GAME
        |--------------------------------------------------------------------------
        */

        $foodDropConfig = [

            'assetBase' => asset('assets/food-drop'),

            'videos' => $videos,

            'csrfToken' => csrf_token(),

            'apiBase' => url('misi-satwa-banua/api'),

            'midtrans' => [
                'clientKey' => $midtransClientKey,
                'snapUrl' => $midtransSnapUrl,
                'ready' => $midtransReady,
                'sandbox' => true,
            ],

            'support' => [
                'whatsapp' => config(
                    'midtrans.support_whatsapp'
                ),
            ],

            'endpoints' => [

                'register' => url(
                    'misi-satwa-banua/api/register'
                ),

                'login' => url(
                    'misi-satwa-banua/api/login'
                ),

                'me' => url(
                    'misi-satwa-banua/api/me'
                ),

                'logout' => url(
                    'misi-satwa-banua/api/logout'
                ),

                'characters' => url(
                    'misi-satwa-banua/api/characters'
                ),

                'buyCharacter' => url(
                    'misi-satwa-banua/api/characters/buy'
                ),

                'selectCharacter' => url(
                    'misi-satwa-banua/api/characters/select'
                ),

                'tutorial' => url(
                    'misi-satwa-banua/api/tutorial'
                ),

                'packages' => url(
                    'misi-satwa-banua/api/packages'
                ),

                'checkout' => url(
                    'misi-satwa-banua/api/checkout'
                ),

                'history' => url(
                    'misi-satwa-banua/api/payment/history'
                ),

                'paymentBase' => url(
                    'misi-satwa-banua/api/payment'
                ),

            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | MENAMPILKAN HALAMAN GAME
        |--------------------------------------------------------------------------
        */

        return view('game-food-drop', [

            'videos' => $videos,

            'midtransClientKey' => $midtransClientKey,

            'midtransSnapUrl' => $midtransSnapUrl,

            'midtransReady' => $midtransReady,

            'foodDropConfig' => $foodDropConfig,

        ]);
    }
}