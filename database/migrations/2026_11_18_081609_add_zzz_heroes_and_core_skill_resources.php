<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $resourceNames = [
            'Murderous Obituary',
            'Ethereal Pursuit',
            'Destructive Advance',
            'Steel Malice',
            'Crimson Awe',
            'Ferocious Grip',
            'Living Drive',
            'Finale Dance Shoes',
        ];

        $resourceIds = [];

        foreach ($resourceNames as $resourceName) {
            $resourceIds[$resourceName] = DB::table('resources')->where('name', $resourceName)->value('id');

            if ($resourceIds[$resourceName] === null) {
                $resourceIds[$resourceName] = DB::table('resources')->insertGetId([
                    'name' => $resourceName,
                    'description' => 'Core Skill enhancement resource for ZZZ agents.',
                ]);
            }
        }

        $heroes = [
            ['Ellen Joe', 3, 3, 0, 'Murderous Obituary', 'Ferocious Grip'],
            ['Zhu Yuan', 3, 6, 0, 'Ethereal Pursuit', 'Living Drive'],
            ['Von Lycaon', 3, 3, 1, 'Ethereal Pursuit', 'Finale Dance Shoes'],
            ['Soldier 11', 3, 2, 0, 'Destructive Advance', 'Finale Dance Shoes'],
            ['Grace Howard', 3, 5, 2, 'Destructive Advance', 'Living Drive'],
            ['Alexandrina Sebastiane', 3, 5, 3, 'Destructive Advance', 'Finale Dance Shoes'],
            ['Koleda Belobog', 3, 2, 1, 'Steel Malice', 'Living Drive'],
            ['Soukaku', 2, 3, 3, 'Murderous Obituary', 'Finale Dance Shoes'],
            ['Nicole Demara', 2, 6, 3, 'Murderous Obituary', 'Ferocious Grip'],
            ['Nekomiya Mana', 2, 0, 0, 'Crimson Awe', 'Ferocious Grip'],
            ['Anton Ivanov', 2, 5, 0, 'Destructive Advance', 'Living Drive'],
            ['Ben Bigger', 2, 2, 4, 'Steel Malice', 'Living Drive'],
            ['Anby Demara', 2, 5, 1, 'Murderous Obituary', 'Ferocious Grip'],
            ['Billy Kid', 2, 0, 0, 'Ethereal Pursuit', 'Ferocious Grip'],
            ['Luciana de Montefio', 3, 2, 3, 'Steel Malice', 'Ferocious Grip'],
        ];

        $now = now();

        foreach ($heroes as [$name, $rarity, $element, $specialty, $resourceA, $resourceS]) {
            $hero = DB::table('heroes')->where('name', $name)->first();

            $values = [
                'rarity' => $rarity,
                'element' => $element,
                'specialty' => $specialty,
                'core_skill_resource_A_id' => $resourceIds[$resourceA],
                'core_skill_resource_S_id' => $resourceIds[$resourceS],
                'updated_at' => $now,
            ];

            if ($hero === null) {
                DB::table('heroes')->insert([
                    ...$values,
                    'name' => $name,
                    'created_at' => $now,
                ]);
            } else {
                DB::table('heroes')->where('name', $name)->update($values);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $heroNames = [
            'Ellen Joe',
            'Zhu Yuan',
            'Von Lycaon',
            'Soldier 11',
            'Grace Howard',
            'Alexandrina Sebastiane',
            'Koleda Belobog',
            'Soukaku',
            'Nicole Demara',
            'Nekomiya Mana',
            'Anton Ivanov',
            'Ben Bigger',
            'Anby Demara',
            'Billy Kid',
            'Luciana de Montefio',
        ];

        $resourceNames = [
            'Basic Attack Chip',
            'Specialized Attack Chip',
            'Basic Stun Chip',
            'Specialized Stun Chip',
            'Basic Anomaly Chip',
            'Specialized Anomaly Chip',
            'Basic Support Chip',
            'Specialized Support Chip',
            'Basic Defense Chip',
            'Specialized Defense Chip',
            'Murderous Obituary',
            'Ethereal Pursuit',
            'Destructive Advance',
            'Steel Malice',
            'Crimson Awe',
            'Ferocious Grip',
            'Living Drive',
            'Finale Dance Shoes',
        ];

        DB::table('heroes')->whereIn('name', $heroNames)->delete();
        DB::table('resources')->whereIn('name', $resourceNames)->delete();
    }
};
