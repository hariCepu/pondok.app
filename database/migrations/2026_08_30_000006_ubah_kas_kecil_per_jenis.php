<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ukp_kas_kecils', function (Blueprint $table) {
            $table->string('jenis', 20)->nullable()->after('unit_ukp_id');
            $table->decimal('nominal', 15, 2)->default(0)->after('jenis');
        });

        // Pindahkan data lama: baris debit/kredit yang digabung dipecah jadi baris per jenis.
        $rows = DB::table('ukp_kas_kecils')->orderBy('id')->get();

        foreach ($rows as $row) {
            $debit = (float) $row->debit;
            $kredit = (float) $row->kredit;

            if ($debit > 0 && $kredit > 0) {
                DB::table('ukp_kas_kecils')->where('id', $row->id)->update([
                    'jenis' => 'kredit',
                    'nominal' => $kredit,
                ]);

                DB::table('ukp_kas_kecils')->insert([
                    'tanggal' => $row->tanggal,
                    'unit_ukp_id' => $row->unit_ukp_id,
                    'jenis' => 'debit',
                    'nominal' => $debit,
                    'keterangan' => ($row->keterangan ?: 'Pemasukan').' (Pemasukan)',
                    'bukti_kwitansi' => null,
                    'catatan' => $row->catatan,
                    'created_by' => $row->created_by,
                    'updated_by' => $row->updated_by,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            } elseif ($kredit > 0) {
                DB::table('ukp_kas_kecils')->where('id', $row->id)->update([
                    'jenis' => 'kredit',
                    'nominal' => $kredit,
                ]);
            } elseif ($debit > 0) {
                DB::table('ukp_kas_kecils')->where('id', $row->id)->update([
                    'jenis' => 'debit',
                    'nominal' => $debit,
                ]);
            } else {
                DB::table('ukp_kas_kecils')->where('id', $row->id)->update([
                    'jenis' => 'kredit',
                    'nominal' => 0,
                ]);
            }
        }

        Schema::table('ukp_kas_kecils', function (Blueprint $table) {
            $table->dropColumn(['debit', 'kredit']);
        });
    }

    public function down(): void
    {
        Schema::table('ukp_kas_kecils', function (Blueprint $table) {
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('kredit', 15, 2)->default(0);
        });

        foreach (DB::table('ukp_kas_kecils')->orderBy('id')->get() as $row) {
            DB::table('ukp_kas_kecils')->where('id', $row->id)->update([
                'debit' => $row->jenis === 'debit' ? $row->nominal : 0,
                'kredit' => $row->jenis === 'kredit' ? $row->nominal : 0,
            ]);
        }

        Schema::table('ukp_kas_kecils', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'nominal']);
        });
    }
};