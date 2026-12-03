<?php

namespace App\Http\Controllers;

use App\Models\FoodDropPlayer;
use App\Models\FoodDropCharacter;
use App\Models\FoodDropResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FoodDropPlayerController extends Controller
{
    /* ==========================================
       01. MENGAMBIL AKUN PEMAIN
    ========================================== */

    private function player(Request $request)
    {
        $player = FoodDropPlayer::find(
            $request->session()->get('food_drop_player_id')
        );

        abort_unless(
            $player,
            401,
            'Silakan masuk ke akun pemain terlebih dahulu.'
        );

        return $player;
    }

    /* ==========================================
       02. PROFIL PEMAIN
    ========================================== */

    private function profile(FoodDropPlayer $player)
    {
        $player->refresh();

        $siswa = DB::table('siswa')
            ->where('id', $player->siswa_id)
            ->first();

        return [
            'playerCode' => $player->player_code,

            'name' => $siswa->nama_lengkap ?? '',

            'className' => $siswa->kelas ?? '',

            'coins' => (int) $player->coins,

            'bestScore' => (int) $player->best_score,

            'selected' => $player->selected_character
                ?? 'bangau',

            'completedMissions' =>
                (int) $player->completed_missions,

            'tutorialSeen' =>
                (bool) $player->tutorial_seen,

            'owned' => $player->characters()
                ->pluck('food_drop_characters.code')
                ->toArray(),
        ];
    }

    /* ==========================================
       03. PENDAFTARAN AKUN BARU
    ========================================== */

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',

            'className' => 'required|string|max:30',

            'schoolCode' => 'required|string|max:100',

            'pin' => 'required|digits:6',
        ]);

        $name = Str::squish($validated['name']);

        $className = Str::squish(
            $validated['className']
        );

        $schoolCode = Str::upper(
            trim($validated['schoolCode'])
        );

        $sekolah = DB::table('sekolahs')
            ->whereRaw(
                'UPPER(kode_sekolah) = ?',
                [$schoolCode]
            )
            ->first();

        if (!$sekolah) {

            return response()->json([
                'message' =>
                    'Kode sekolah tidak ditemukan. Silakan tanyakan kepada guru.',
            ], 422);
        }

        $player = DB::transaction(function () use (
            $validated,
            $name,
            $className,
            $sekolah
        ) {

            $siswaId = DB::table('siswa')
                ->insertGetId([
                    'nama_lengkap' => $name,

                    'kelas' => $className,

                    'created_at' => now(),

                    'updated_at' => now(),
                ]);

            do {

                $playerCode = 'MSB-' .
                    Str::upper(Str::random(12));

            } while (
                FoodDropPlayer::where(
                    'player_code',
                    $playerCode
                )->exists()
            );

            $player = FoodDropPlayer::create([
                'siswa_id' => $siswaId,

                'sekolah_id' => $sekolah->id,

                'player_code' => $playerCode,

                'pin_hash' => Hash::make(
                    $validated['pin']
                ),

                'coins' => 0,

                'best_score' => 0,

                'completed_missions' => 0,

                'selected_character' => 'bangau',

                'tutorial_seen' => false,
            ]);

            $bangau = FoodDropCharacter::where(
                'code',
                'bangau'
            )
                ->where('active', true)
                ->firstOrFail();

            $player->characters()->attach(
                $bangau->id,
                [
                    'purchase_price' => 0,

                    'unlocked_at' => now(),
                ]
            );

            return $player;
        });

        $request->session()->regenerate();

        $request->session()->put(
            'food_drop_player_id',
            $player->id
        );

        return response()->json([
            'message' =>
                'Akun Sahabat Satwa berhasil dibuat.',

            'player' => $this->profile($player),

        ], 201);
    }

    /* ==========================================
       04. LOGIN NAMA ATAU KODE PEMAIN
    ========================================== */

    public function login(Request $request)
    {
        $request->merge([
            'identifier' => $request->input(
                'identifier',
                $request->input('playerCode')
            ),
        ]);

        $validated = $request->validate([
            'identifier' =>
                'required|string|max:100',

            'pin' =>
                'required|digits:6',
        ]);

        $identifier = Str::squish(
            $validated['identifier']
        );

        $pin = (string) $validated['pin'];

        /*
         * LANGKAH 1
         * Cari akun berdasarkan kode pemain.
         */

        $player = FoodDropPlayer::where(
            'player_code',
            Str::upper($identifier)
        )->first();

        if ($player) {

            if (!Hash::check(
                $pin,
                $player->pin_hash
            )) {

                return response()->json([
                    'message' =>
                        'Nama, kode pemain, atau PIN tidak sesuai.',
                ], 422);
            }

            return $this->loginSuccess(
                $request,
                $player
            );
        }

        /*
         * LANGKAH 2
         * Cari akun berdasarkan nama lengkap.
         */

        $candidates = FoodDropPlayer::query()
            ->join(
                'siswa',
                'siswa.id',
                '=',
                'food_drop_players.siswa_id'
            )
            ->whereRaw(
                'LOWER(TRIM(siswa.nama_lengkap)) = ?',
                [Str::lower($identifier)]
            )
            ->select('food_drop_players.*')
            ->limit(21)
            ->get();

        if ($candidates->count() > 20) {

            return response()->json([
                'message' =>
                    'Silakan gunakan kode pemain untuk masuk.',
            ], 422);
        }

        /*
         * LANGKAH 3
         * Cocokkan PIN pemain.
         */

        $matchedPlayers = $candidates->filter(
            function ($candidate) use ($pin) {

                return Hash::check(
                    $pin,
                    $candidate->pin_hash
                );
            }
        )->values();

        if ($matchedPlayers->isEmpty()) {

            return response()->json([
                'message' =>
                    'Nama, kode pemain, atau PIN tidak sesuai.',
            ], 422);
        }

        if ($matchedPlayers->count() > 1) {

            return response()->json([
                'message' =>
                    'Terdapat beberapa akun dengan nama dan PIN yang sama. Silakan gunakan kode pemain.',
            ], 422);
        }

        return $this->loginSuccess(
            $request,
            $matchedPlayers->first()
        );
    }

    /* ==========================================
       05. LOGIN BERHASIL
    ========================================== */

    private function loginSuccess(
        Request $request,
        FoodDropPlayer $player
    ) {
        $request->session()->regenerate();

        $request->session()->put(
            'food_drop_player_id',
            $player->id
        );

        return response()->json([
            'message' =>
                'Selamat datang kembali, Sahabat Satwa!',

            'player' => $this->profile($player),
        ]);
    }

    /* ==========================================
       06. CEK SESI AKUN
    ========================================== */

    public function me(Request $request)
    {
        $player = $this->player($request);

        return response()->json([
            'player' => $this->profile($player),
        ]);
    }

    /* ==========================================
       07. LOGOUT PEMAIN
    ========================================== */

    public function logout(Request $request)
    {
        $request->session()->forget(
            'food_drop_player_id'
        );

        $request->session()->regenerate();

        return response()->json([
            'message' =>
                'Berhasil keluar dari akun pemain.',
        ]);
    }

    /* ==========================================
       08. DAFTAR KARAKTER
    ========================================== */

    public function characters()
    {
        $characters = FoodDropCharacter::where(
            'active',
            true
        )
            ->orderBy('price')
            ->get();

        return response()->json($characters);
    }

    /* ==========================================
       09. PEMBELIAN KARAKTER
    ========================================== */

    public function buyCharacter(Request $request)
    {
        $player = $this->player($request);

        $validated = $request->validate([
            'character' =>
                'required|string|max:100',
        ]);

        $character = FoodDropCharacter::where(
            'code',
            $validated['character']
        )
            ->where('active', true)
            ->firstOrFail();

        return DB::transaction(function () use (
            $player,
            $character
        ) {

            $player = FoodDropPlayer::where(
                'id',
                $player->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $alreadyOwned = $player->characters()
                ->where(
                    'food_drop_characters.id',
                    $character->id
                )
                ->exists();

            if ($alreadyOwned) {

                return response()->json([
                    'message' =>
                        'Karakter ini sudah kamu miliki.',

                    'player' =>
                        $this->profile($player),
                ]);
            }

            $price = (int) $character->price;

            if ($price < 0) {

                abort(
                    422,
                    'Harga karakter tidak valid.'
                );
            }

            if ($player->coins < $price) {

                return response()->json([
                    'message' =>
                        'Koin belum cukup untuk membeli karakter ini.',
                ], 422);
            }

            if ($price > 0) {

                $updated = FoodDropPlayer::where(
                    'id',
                    $player->id
                )
                    ->where('coins', '>=', $price)
                    ->decrement('coins', $price);

                if (!$updated) {

                    return response()->json([
                        'message' =>
                            'Saldo koin tidak mencukupi.',
                    ], 422);
                }
            }

            $player->characters()->attach(
                $character->id,
                [
                    'purchase_price' => $price,

                    'unlocked_at' => now(),
                ]
            );

            return response()->json([
                'message' =>
                    'Karakter berhasil dibeli!',

                'player' =>
                    $this->profile($player),
            ]);

        }, 3);
    }

    /* ==========================================
       10. MEMILIH KARAKTER
    ========================================== */

    public function selectCharacter(Request $request)
    {
        $player = $this->player($request);

        $validated = $request->validate([
            'character' =>
                'required|string|max:100',
        ]);

        $character = FoodDropCharacter::where(
            'code',
            $validated['character']
        )
            ->where('active', true)
            ->firstOrFail();

        $owned = $player->characters()
            ->where(
                'food_drop_characters.id',
                $character->id
            )
            ->exists();

        if (!$owned) {

            return response()->json([
                'message' =>
                    'Kamu belum memiliki karakter ini.',
            ], 422);
        }

        $player->update([
            'selected_character' => $character->code,
        ]);

        return response()->json([
            'message' =>
                'Karakter berhasil dipilih.',

            'player' => $this->profile($player),
        ]);
    }

    /* ==========================================
       11. MENYIMPAN STATUS TUTORIAL
    ========================================== */

    public function tutorial(Request $request)
    {
        $player = $this->player($request);

        $player->update([
            'tutorial_seen' => true,
        ]);

        return response()->json([
            'message' =>
                'Tutorial berhasil diselesaikan.',

            'player' => $this->profile($player),
        ]);
    }

    /* ==========================================
       12. MENYIMPAN HASIL MISI DAN HADIAH KOIN
    ========================================== */

    public function saveMission(Request $request)
    {
        $player = $this->player($request);

        /*
         * Validasi data hasil permainan.
         */

        $validated = $request->validate([
            'attempt_id' =>
                'required|uuid',

            'mission' =>
                'required|integer|min:1|max:3',

            'character' =>
                'required|string|max:100',

            'score' =>
                'required|integer|min:0|max:10000',

            'coins' =>
                'required|integer|min:0|max:1000|multiple_of:5',

            'food' =>
                'required|integer|min:0|max:20',

            'quiz_correct' =>
                'required|integer|min:0|max:4',

            'quiz_answered' =>
                'required|integer|min:0|max:4',

            'remaining_lives' =>
                'required|integer|min:1|max:3',
        ]);

        /*
         * Mengambil data dalam bentuk integer.
         */

        $mission = (int) $validated['mission'];

        $score = (int) $validated['score'];

        $collectedCoins = (int) $validated['coins'];

        $foodCaught = (int) $validated['food'];

        $quizCorrect = (int) $validated['quiz_correct'];

        $quizAnswered = (int) $validated['quiz_answered'];

        $remainingLives =
            (int) $validated['remaining_lives'];

        /*
         * Target dan bonus setiap misi.
         */

        $rules = [
            1 => [
                'food' => 10,
                'quiz' => 2,
                'bonus' => 20,
            ],

            2 => [
                'food' => 15,
                'quiz' => 3,
                'bonus' => 30,
            ],

            3 => [
                'food' => 20,
                'quiz' => 4,
                'bonus' => 50,
            ],
        ];

        $rule = $rules[$mission];

        /*
         * Memastikan target misi tercapai.
         */

        if (
            $foodCaught < $rule['food'] ||
            $quizAnswered !== $rule['quiz'] ||
            $quizCorrect > $quizAnswered
        ) {

            return response()->json([
                'message' =>
                    'Target misi belum terpenuhi.',
            ], 422);
        }

        /*
         * Memeriksa karakter pemain.
         */

        $character = FoodDropCharacter::where(
            'code',
            $validated['character']
        )
            ->where('active', true)
            ->firstOrFail();

        $owned = $player->characters()
            ->where(
                'food_drop_characters.id',
                $character->id
            )
            ->exists();

        if (!$owned) {

            return response()->json([
                'message' =>
                    'Karakter belum dimiliki.',
            ], 422);
        }

        /*
         * Menyimpan hasil dan saldo dalam
         * satu transaksi database.
         */

        return DB::transaction(function () use (
            $player,
            $validated,
            $mission,
            $score,
            $collectedCoins,
            $foodCaught,
            $quizCorrect,
            $quizAnswered,
            $remainingLives,
            $rule
        ) {

            $player = FoodDropPlayer::where(
                'id',
                $player->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Mencegah hadiah dari percobaan
             * misi yang sama masuk dua kali.
             */

            $existing = FoodDropResult::where(
                'attempt_id',
                $validated['attempt_id']
            )->first();

            if ($existing) {

                abort_unless(
                    (int) $existing->player_id ===
                    (int) $player->id,
                    403
                );

                return response()->json([
                    'message' =>
                        'Hasil misi sudah tersimpan.',

                    'coins_earned' =>
                        (int) $existing->coins_earned,

                    'player' =>
                        $this->profile($player),
                ]);
            }

            /*
             * Menghitung hadiah koin.
             */

            $bonusCoins = $rule['bonus'];

            $earnedCoins =
                $collectedCoins + $bonusCoins;

            /*
             * Menghitung ketepatan jawaban.
             */

            $accuracy =
                $quizCorrect / max(1, $quizAnswered);

            /*
             * Menentukan bintang dan medali.
             */

            if ($accuracy >= 0.8) {

                $stars = 3;

                $medal = 'emas';

            } elseif ($accuracy >= 0.5) {

                $stars = 2;

                $medal = 'perak';

            } else {

                $stars = 1;

                $medal = 'perunggu';
            }

            /*
             * Menyimpan hasil permainan.
             */

            FoodDropResult::create([
                'attempt_id' =>
                    $validated['attempt_id'],

                'player_id' =>
                    $player->id,

                'character' =>
                    $validated['character'],

                'mission' =>
                    $mission,

                'score' =>
                    $score,

                'coins_earned' =>
                    $earnedCoins,

                'food_caught' =>
                    $foodCaught,

                'quiz_correct' =>
                    $quizCorrect,

                'quiz_answered' =>
                    $quizAnswered,

                'remaining_lives' =>
                    $remainingLives,

                'stars' =>
                    $stars,

                'medal' =>
                    $medal,

                'status' =>
                    'completed',
            ]);

            /*
             * Menambahkan hadiah ke saldo
             * database pemain.
             */

            $player->increment(
                'coins',
                $earnedCoins
            );

            $player->refresh();

            /*
             * Memperbarui skor terbaik.
             */

            $player->best_score = max(
                (int) $player->best_score,
                $score
            );

            /*
             * Memperbarui progres misi.
             */

            $player->completed_missions = max(
                (int) $player->completed_missions,
                $mission
            );

            $player->save();

            /*
             * Mengirim hasil ke JavaScript.
             */

            return response()->json([
                'message' =>
                    'Hasil misi berhasil disimpan!',

                'mission' =>
                    $mission,

                'collected_coins' =>
                    $collectedCoins,

                'bonus_coins' =>
                    $bonusCoins,

                'coins_earned' =>
                    $earnedCoins,

                'stars' =>
                    $stars,

                'medal' =>
                    $medal,

                'balance' =>
                    (int) $player->coins,

                'player' =>
                    $this->profile($player),
            ]);

        }, 3);
    }
}