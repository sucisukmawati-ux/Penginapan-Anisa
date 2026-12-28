<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('floor')->default('atas')->after('capacity');
        });

        $downstairsRooms = collect(range(1, 4))
            ->flatMap(fn (int $number) => [
                sprintf('Kamar AC %02d', $number),
                sprintf('Kamar Kipas Angin %02d', $number),
            ])
            ->all();

        DB::table('rooms')->whereIn('name', $downstairsRooms)->update(['floor' => 'bawah']);
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('floor');
        });
    }
};
