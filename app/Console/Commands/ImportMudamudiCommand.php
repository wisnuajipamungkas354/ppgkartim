<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Insan;
use App\Models\Generus;
use Illuminate\Support\Facades\Log;

class ImportMudamudiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:mudamudi {source : URL API atau path file JSON lokal yang berisi data mudamudi}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrasi data dari project mudamudi lama ke tabel insan dan generus';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $source = $this->argument('source');
        $this->info("Memulai proses migrasi data dari: {$source}");

        // Fetch data
        $data = [];
        if (filter_var($source, FILTER_VALIDATE_URL)) {
            $this->info("Mengunduh data dari URL...");
            $response = Http::get($source);
            if ($response->failed()) {
                $this->error("Gagal mengambil data dari URL. HTTP Status: " . $response->status());
                return;
            }
            $data = $response->json();
        } else {
            if (!file_exists($source)) {
                $this->error("File tidak ditemukan di path: {$source}");
                return;
            }
            $this->info("Membaca data dari file lokal...");
            $jsonString = file_get_contents($source);
            $data = json_decode($jsonString, true);
        }

        // Sometimes API wraps data in 'data' key (e.g. standard Laravel resource)
        if (isset($data['data']) && is_array($data['data'])) {
            $data = $data['data'];
        }

        if (empty($data) || !is_array($data)) {
            $this->error("Data kosong atau format JSON tidak valid.");
            return;
        }

        $count = count($data);
        $this->info("Ditemukan {$count} baris data. Memulai proses insert...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        DB::beginTransaction();

        try {
            $successCount = 0;
            $skippedCount = 0;

            foreach ($data as $row) {
                // Skip if doesn't have minimum required data (like nama)
                if (empty($row['nama'])) {
                    $skippedCount++;
                    $bar->advance();
                    continue;
                }

                // 1. Insert to Insan table
                $insan = Insan::create([
                    // Gunakan ID lama jika belum auto-increment ketat, tapi lebih aman biarkan DB yang buat ID baru 
                    // kecuali ID lama dipakai sebagai relasi di tabel lain yang mau di import juga.
                    // Di sini kita biarkan auto-increment jalan, dan kita ambil ID barunya.
                    'daerah_id' => $row['daerah_id'] ?? null,
                    'desa_id' => $row['desa_id'] ?? null,
                    'kelompok_id' => $row['kelompok_id'] ?? null,
                    'nama' => $row['nama'],
                    'jk' => $row['jk'] ?? null,
                    'kota_lahir' => $row['kota_lahir'] ?? null,
                    'tgl_lahir' => $row['tgl_lahir'] ?? null,
                    'usia' => $row['usia'] ?? null,
                    'siap_nikah' => $row['siap_nikah'] ?? null,
                    'is_mubaligh' => $row['mubaligh'] ?? 0, // mapping mubaligh -> is_mubaligh
                    'created_at' => $row['created_at'] ?? now(),
                    'updated_at' => $row['updated_at'] ?? now(),
                    
                    // Fields not available in old DB, set to null or defaults
                    'gol_dar' => null,
                    'no_hp' => null,
                    'pendidikan_terakhir' => null,
                    'jurusan' => null,
                    'perkawinan' => null,
                    'detail_siap_nikah' => null,
                    'anak_ke' => null,
                    'jml_saudara' => null,
                    'nm_ayah' => null,
                    'nm_ibu' => null,
                    'no_hp_wali' => null,
                    'minat_bakat' => null,
                    'url_foto' => null,
                ]);

                // 2. Insert to Generus table
                Generus::create([
                    'insan_id' => $insan->id, // Relasi ke tabel insan yang baru dibuat
                    
                    // Asumsikan status di DB lama berupa integer (karena di DB baru status_id). 
                    // Jika string, mungkin butuh mapping manual.
                    'status_id' => $row['status'] ?? null, 
                    'detail_status' => $row['detail_status'] ?? null,
                    
                    // Default fields for mudamudi
                    'jenis_data' => 'Muda Mudi', 
                    'kategori' => 'Muda Mudi', 
                    'is_verified' => 1, // Default verified jika ditarik dari DB lama
                    
                    'created_at' => $row['created_at'] ?? now(),
                    'updated_at' => $row['updated_at'] ?? now(),

                    // Fields not available in old DB
                    'nis' => null,
                    'kelas_ppg_id' => null,
                    'aktif_mengajar' => null,
                    'riwayat_update' => null,
                ]);

                $successCount++;
                $bar->advance();
            }

            DB::commit();
            $bar->finish();
            $this->newLine(2);
            $this->info("Migrasi Selesai!");
            $this->info("Berhasil: {$successCount} data.");
            if ($skippedCount > 0) {
                $this->warn("Dilewati (karena nama kosong/tidak valid): {$skippedCount} data.");
            }

        } catch (Exception $e) {
            DB::rollBack();
            $bar->finish();
            $this->newLine(2);
            $this->error("Terjadi kesalahan saat migrasi. Proses dibatalkan (Rollback).");
            $this->error($e->getMessage());
            Log::error("Import Mudamudi Error: " . $e->getMessage());
        }
    }
}
