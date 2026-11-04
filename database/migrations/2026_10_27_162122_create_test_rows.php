<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $resourceId = DB::table('resources')->insertGetId([
            'name' => 'Test Resource',
        ]);

        $userResourceId = DB::table('user_resources')->insertGetId([
            'user_id' => $userId,
            'resource_id' => $resourceId,
        ]);

        DB::table('heroes')->insert([
            'name' => 'Test Hero',
            'rarity' => 0,
            'element' => 0,
            'specialty' => 0,
            'core_skill_resource_A_id' => 1,
            'core_skill_resource_S_id' => 1,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('heroes')->where('name', 'Test Hero')->delete();
        DB::table('user_resources')->where('user_id', $userId ?? 0)->delete();
    }
};
