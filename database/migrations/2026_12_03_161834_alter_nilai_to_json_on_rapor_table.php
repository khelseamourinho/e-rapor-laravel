<?php

use App\Models\Rapor;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rapor', function (Blueprint $table): void {
            $table->json('nilai')->change();
        });

        // Ubah data nilai lama yang masih berupa angka tunggal menjadi format array mapel.
        DB::table('rapor')->select(['id', 'nilai'])->orderBy('id')->each(function (object $row): void {
            if (is_numeric($row->nilai)) {
                DB::table('rapor')
                    ->where('id', $row->id)
                    ->update(['nilai' => json_encode(Rapor::nilaiDefault((float) $row->nilai))]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('rapor')->select(['id', 'nilai'])->orderBy('id')->each(function (object $row): void {
            $data = json_decode((string) $row->nilai, true);

            if (is_array($data) && $data !== []) {
                $rataRata = round(array_sum(array_map('floatval', $data)) / count($data), 2);
                DB::table('rapor')->where('id', $row->id)->update(['nilai' => $rataRata]);
            }
        });

        Schema::table('rapor', function (Blueprint $table): void {
            $table->float('nilai')->change();
        });
    }
};
