<?php

namespace Database\Seeders;

use App\Models\InformasiUmum;
use App\Models\PerencanaanData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerencanaanDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $informasiUmum = collect([1,2,3,4,5]);
        $informasiUmum->transform(function( int $item , int $key){
            $jenisInformasi = ['sipasti','manual'];
            $selectedRegion = $jenisInformasi[mt_rand(0, 1)];
            return [
                // 'id' => $item ,
                'kode_rup' => "Kode RUP {$item}" ,
                'nama_paket' => "Nama Paket {$item}",
                'nama_ppk' => "Nama PPK {$item}" ,
                'jabatan_ppk' => "Jabatan PPK {$item}" ,
                'nama_balai' => "Nama Balai {$item}" ,
                'tipologi' => "Tipologi {$item}" ,
                'jenis_informasi' => $selectedRegion ,
                // 'created_at' => now(),
                'updated_at' => now() ,
            ];
        });
        InformasiUmum::upsert($informasiUmum->all() , uniqueBy: ['id'], update: ['updated_at']);

        $perencanaanData =  collect([1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17]);
        $regions=['jateng','jatim','jabar'];
        $periodes=[2023,2024,2025];

        $perencanaanData->transform(function(int $item , int $key) use($regions,$periodes){
            $IDS=[1,2,3,4,5];
            
            $selectedRegion = $regions[mt_rand(0, 2)];
            $selectedPeriode = $periodes[mt_rand(0, 2)];
            $selectedInformasiUmumId = $IDS[mt_rand(0, 4)];
            return [
                'id' => $item,
                'informasi_umum_id' => $selectedInformasiUmumId,
                'identifikasi_kebutuhan_id' => 1,
                'shortlist_vendor_id' => 1,
                'team_teknis_balai_id' => 1,
                'pengawas_id' => "{}",
                'petugas_lapangan_id' => "{}",
                'pengolah_data_id' => "{}",
                'doc_berita_acara' => "Document Berita Acara {$item}",
                'doc_berita_acara_validasi' => "Document Berita Acara Validasi {$item}",
                'status' => "Status {$item}",
                'region' => $selectedRegion,
                'periode' => $selectedPeriode,
                'updated_at' => now() ,
            ];
        });

        PerencanaanData::upsert($perencanaanData->all(), uniqueBy: ['id'], update: ['updated_at']);
    }
}
