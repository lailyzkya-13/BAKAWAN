
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. DATA PEMAIN
        |--------------------------------------------------------------------------
        */

        Schema::create('food_drop_players', function (Blueprint $table) {

            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();

            $table->foreignId('sekolah_id')
                ->constrained('sekolahs')
                ->restrictOnDelete();

            $table->string('player_code')->unique();

            $table->string('pin_hash');

            $table->unsignedInteger('coins')->default(0);

            $table->unsignedInteger('best_score')->default(0);

            $table->unsignedInteger('completed_missions')->default(0);

            $table->string('selected_character')->default('bangau');

            $table->boolean('tutorial_seen')->default(false);

            $table->timestamps();

            $table->unique(['siswa_id', 'sekolah_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 2. DATA KARAKTER
        |--------------------------------------------------------------------------
        */

        Schema::create('food_drop_characters', function (Blueprint $table) {

            $table->id();

            $table->string('code')->unique();

            $table->string('name');

            $table->unsignedInteger('price')->default(0);

            $table->string('image');

            $table->string('eating_image');

            $table->text('description')->nullable();

            $table->text('habitat')->nullable();

            $table->string('role')->nullable();

            $table->json('foods');

            $table->json('hazards');

            $table->boolean('active')->default(true);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 3. KEPEMILIKAN KARAKTER SISWA
        |--------------------------------------------------------------------------
        */

        Schema::create('food_drop_player_characters', function (Blueprint $table) {

            $table->id();

            $table->foreignId('player_id')
                ->constrained('food_drop_players')
                ->cascadeOnDelete();

            $table->foreignId('character_id')
                ->constrained('food_drop_characters')
                ->restrictOnDelete();

            $table->unsignedInteger('purchase_price')->default(0);

            $table->timestamp('unlocked_at')->nullable();

            $table->timestamps();

            $table->unique(['player_id', 'character_id']);
        });


        /*
        |--------------------------------------------------------------------------
        | 4. RIWAYAT HASIL PERMAINAN
        |--------------------------------------------------------------------------
        */

        Schema::create('food_drop_results', function (Blueprint $table) {

            $table->id();

            $table->uuid('attempt_id')->unique();

            $table->foreignId('player_id')
                ->constrained('food_drop_players')
                ->cascadeOnDelete();

            $table->string('character');

            $table->unsignedInteger('mission');

            $table->unsignedInteger('score')->default(0);

            $table->unsignedInteger('coins_earned')->default(0);

            $table->unsignedInteger('food_caught')->default(0);

            $table->unsignedInteger('quiz_correct')->default(0);

            $table->unsignedInteger('quiz_answered')->default(0);

            $table->unsignedInteger('remaining_lives')->default(3);

            $table->unsignedInteger('stars')->default(0);

            $table->string('medal')->nullable();

            $table->string('status')->default('completed');

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 5. PAKET TOP UP KOIN
        |--------------------------------------------------------------------------
        */

        Schema::create('coin_packages', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->unsignedInteger('coins');

            $table->unsignedInteger('bonus_coins')->default(0);

            $table->unsignedInteger('price');

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('active')->default(true);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 6. TRANSAKSI PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        Schema::create('coin_transactions', function (Blueprint $table) {

            $table->id();

            $table->string('order_id')->unique();

            $table->foreignId('player_id')
                ->constrained('food_drop_players')
                ->restrictOnDelete();

            $table->foreignId('package_id')
                ->constrained('coin_packages')
                ->restrictOnDelete();

            $table->unsignedInteger('coins');

            $table->unsignedInteger('bonus_coins')->default(0);

            $table->unsignedInteger('amount');

            $table->unsignedInteger('balance_before')->nullable();

            $table->unsignedInteger('balance_after')->nullable();

            $table->string('payment_type')->nullable();

            $table->string('transaction_id')->nullable()->unique();

            $table->string('snap_token')->nullable();

            $table->text('redirect_url')->nullable();

            $table->string('status')->default('pending');

            $table->boolean('is_sandbox')->default(true);

            $table->boolean('coins_added')->default(false);

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('credited_at')->nullable();

            $table->timestamps();

            $table->index(['player_id', 'status']);
        });


        /*
        |--------------------------------------------------------------------------
        | 7. DATA AWAL KARAKTER
        |--------------------------------------------------------------------------
        */

        $hazards = json_encode([
            'batu',
            'botol-plastik',
            'kantong-plastik',
            'kaleng',
            'pecahan-kaca',
            'sampah'
        ]);

        $characters = [

            [
                'code' => 'bangau',
                'name' => 'Bangau',
                'price' => 0,
                'image' => 'bangau.png',
                'eating_image' => 'bangau-makan.png',
                'description' => 'Burung berkaki panjang yang mencari makanan di sekitar perairan.',
                'habitat' => 'Sungai, rawa, sawah dan perairan dangkal.',
                'role' => 'Konsumen pemakan hewan',
                'foods' => json_encode([
                    'ikan-kecil',
                    'udang',
                    'katak-kecil'
                ])
            ],

            [
                'code' => 'katak',
                'name' => 'Katak',
                'price' => 150,
                'image' => 'katak.png',
                'eating_image' => 'katak-makan.png',
                'description' => 'Hewan amfibi yang membantu mengendalikan populasi serangga.',
                'habitat' => 'Rawa, kolam, sawah dan tepian sungai.',
                'role' => 'Konsumen pemakan serangga',
                'foods' => json_encode([
                    'nyamuk',
                    'lalat',
                    'jangkrik',
                    'capung'
                ])
            ],

            [
                'code' => 'ikan',
                'name' => 'Ikan',
                'price' => 300,
                'image' => 'ikan.png',
                'eating_image' => 'ikan-makan.png',
                'description' => 'Hewan air yang dalam permainan memakan organisme kecil.',
                'habitat' => 'Sungai, rawa dan kolam.',
                'role' => 'Konsumen ekosistem air',
                'foods' => json_encode([
                    'plankton',
                    'larva'
                ])
            ],

            [
                'code' => 'bebek',
                'name' => 'Bebek',
                'price' => 500,
                'image' => 'bebek.png',
                'eating_image' => 'bebek-makan.png',
                'description' => 'Unggas yang dapat memakan tumbuhan dan hewan kecil.',
                'habitat' => 'Rawa, sawah, kolam dan tepian sungai.',
                'role' => 'Konsumen omnivora',
                'foods' => json_encode([
                    'biji-bijian',
                    'tumbuhan-air',
                    'larva'
                ])
            ],

            [
                'code' => 'biawak',
                'name' => 'Biawak',
                'price' => 750,
                'image' => 'biawak.png',
                'eating_image' => 'biawak-makan.png',
                'description' => 'Reptil yang memangsa berbagai hewan kecil.',
                'habitat' => 'Tepian sungai, rawa dan kawasan lahan basah.',
                'role' => 'Predator dalam ekosistem',
                'foods' => json_encode([
                    'ikan-kecil',
                    'katak-kecil',
                    'udang'
                ])
            ]

        ];

        foreach ($characters as $character) {

            DB::table('food_drop_characters')->insert(
                array_merge($character, [
                    'hazards' => $hazards,
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );

        }


        /*
        |--------------------------------------------------------------------------
        | 8. DATA AWAL PAKET KOIN
        |--------------------------------------------------------------------------
        */

        $packages = [

            [
                'name' => '100 Koin',
                'coins' => 100,
                'price' => 2000
            ],

            [
                'name' => '250 Koin',
                'coins' => 250,
                'price' => 4000
            ],

            [
                'name' => '500 Koin',
                'coins' => 500,
                'price' => 7500
            ],

            [
                'name' => '1.000 Koin',
                'coins' => 1000,
                'price' => 12000
            ],

            [
                'name' => '1.500 Koin',
                'coins' => 1500,
                'price' => 17000
            ],

            [
                'name' => '2.500 Koin',
                'coins' => 2500,
                'price' => 25000
            ]

        ];

        foreach ($packages as $index => $package) {

            DB::table('coin_packages')->insert(
                array_merge($package, [
                    'bonus_coins' => 0,
                    'sort_order' => $index + 1,
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );

        }

    }


    public function down(): void
    {
        Schema::dropIfExists('coin_transactions');

        Schema::dropIfExists('coin_packages');

        Schema::dropIfExists('food_drop_results');

        Schema::dropIfExists('food_drop_player_characters');

        Schema::dropIfExists('food_drop_characters');

        Schema::dropIfExists('food_drop_players');
    }
};
