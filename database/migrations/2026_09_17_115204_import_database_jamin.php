<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Leest het create-script in en voert het uit (tabellen + testdata).
     */
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('migrations/Database_jamin.sql')));
    }

    /**
     * Reverse the migrations.
     * Verwijdert alle Jamin-tabellen weer.
     */
    public function down(): void
    {
        // Foreign keys even uit, anders mag je tabellen met relaties niet verwijderen
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::statement('DROP TABLE IF EXISTS ProductPerAllergeen');
        DB::statement('DROP TABLE IF EXISTS ProductPerLeverancier');
        DB::statement('DROP TABLE IF EXISTS Magazijn');
        DB::statement('DROP TABLE IF EXISTS Leverancier');
        DB::statement('DROP TABLE IF EXISTS Contact'); // nieuw in opdracht 3
        DB::statement('DROP TABLE IF EXISTS Product');
        DB::statement('DROP TABLE IF EXISTS Allergeen');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};