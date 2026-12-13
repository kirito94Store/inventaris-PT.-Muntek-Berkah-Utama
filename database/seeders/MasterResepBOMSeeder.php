<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResepTangki;
use App\Models\BahanBaku;

class MasterResepBOMSeeder extends Seeder
{
    public function run()
    {
        $resepData = [
            // ==========================================
            // 1. KELOMPOK AIR RECEIVER & PRESSURE TANK
            // ==========================================
            'Air Receiver Tank 500 Liter' => [
                ['Plat MS / SS400 (T. 4 mm / 5 mm)', 1.5, 'Lembar'],
                ['Topi / Dish Head (D. 600 mm, T. 5 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 1" & 2"', 0.5, 'Batang'],
                ['Flange CS JIS 10K 1" & 2"', 2, 'Pcs'],
                ['Safety Valve 1/2" 10-20 Bar', 1, 'Pcs'],
                ['UNP 80 / Siku 4/4', 1, 'Batang'],
                ['Kawat Las E6013 / E7018', 3, 'Kg'],
                ['Cat Ftalite / Nippe Blue/Red + Thinner', 2, 'Kg'],
            ],
            'Air Receiver Tank 1000 Liter' => [
                ['Plat MS / SS400 (T. 5 mm)', 3, 'Lembar'],
                ['Topi / Dish Head (D. 800 mm, T. 6 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 1.5" & 2"', 1, 'Batang'],
                ['Flange CS JIS 10K 2"', 3, 'Pcs'],
                ['Safety Valve 1/2" 10-20 Bar', 1, 'Pcs'],
                ['UNP 100 / UNP 120', 2, 'Batang'],
                ['Kawat Las E7018', 5, 'Kg'],
                ['Cat Primer & Finish (Blue/Green)', 3, 'Kg'],
            ],
            'Air Receiver Tank 1500 Liter' => [
                ['Plat MS / SS400 (T. 5 mm / 6 mm)', 4, 'Lembar'],
                ['Dish Head (D. 950 mm, T. 6 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 2" & 3"', 2, 'Batang'],
                ['Flange CS JIS 10K 2" & 3"', 4, 'Pcs'],
                ['Safety Valve 1/2" or 3/4" 10-20 Bar', 1, 'Pcs'],
                ['UNP 120 (Kaki)', 2, 'Batang'],
                ['Kawat Las E7018', 7, 'Kg'],
                ['Cat Epodur / Epoxy + Cat Warna', 4, 'Kg'],
            ],
            'Air Receiver Tank 2000 Liter' => [
                ['Plat MS / A516 Gr.70 (T. 6 mm)', 5, 'Lembar'],
                ['Dish Head (D. 1100 mm, T. 6 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 2" & 3"', 2, 'Batang'],
                ['Flange CS JIS 10K 3"', 4, 'Pcs'],
                ['Safety Valve 3/4" 10-20 Bar', 1, 'Pcs'],
                ['UNP 150 (Kaki Base Frame)', 2, 'Batang'],
                ['Kawat Las E7018', 9, 'Kg'],
                ['Cat Epoxy + Top Coat', 5, 'Kg'],
            ],
            'Air Receiver Tank 2500 Liter' => [
                ['Plat A516 Gr.70 / SS400 (T. 6 mm)', 6, 'Lembar'],
                ['Dish Head (D. 1200 mm, T. 6 mm / 8 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 3" & 4"', 2, 'Batang'],
                ['Flange CS JIS 10K 3" & 4"', 4, 'Pcs'],
                ['Safety Valve 1" 10-20 Bar', 1, 'Pcs'],
                ['UNP 150 / H-Beam 150', 2, 'Batang'],
                ['Kawat Las E7018', 12, 'Kg'],
                ['Cat Anti Karat & Epoxy', 6, 'Kg'],
            ],
            'Air Receiver Tank 3000 Liter' => [
                ['Plat SS400 / A516 Gr.70 (T. 6 mm / 8 mm)', 7, 'Lembar'],
                ['Dish Head (D. 1300 mm, T. 8 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 4"', 2, 'Batang'],
                ['Flange CS JIS 10K 4"', 4, 'Pcs'],
                ['Safety Valve 1" 10-20 Bar', 1, 'Pcs'],
                ['UNP 150 (Kaki)', 2, 'Batang'],
                ['Kawat Las E7018', 15, 'Kg'],
                ['Cat Industri Vendo / Amcoat', 7, 'Kg'],
            ],
            'Air Receiver Tank 4000 Liter' => [
                ['Plat SS400 / A516 (T. 8 mm)', 9, 'Lembar'],
                ['Dish Head (D. 1450 mm, T. 8 mm)', 2, 'Pcs'],
                ['Pipa Seamless Sch40 4" & 6"', 2, 'Batang'],
                ['Flange CS JIS 10K 4" & 6"', 6, 'Pcs'],
                ['Safety Valve 1" / Manhole', 1, 'Set'],
                ['UNP 150 / H-Beam 200', 4, 'Batang'],
                ['Kawat Las E7018', 20, 'Kg'],
                ['Cat Primer Epoxy & Thinner', 9, 'Kg'],
            ],
            'Pressure Tank 5000 Liter' => [
                ['Plat SS400 T. 8mm', 10, 'Lembar'],
                ['Dish Head D.1600mm T.8mm', 2, 'Pcs'],
                ['Pipa Sch40 6"', 2, 'Batang'],
                ['Flange CS 6"', 6, 'Pcs'],
                ['Safety Valve 2" & Manhole 18"', 1, 'Set'],
                ['UNP 150', 4, 'Batang'],
                ['Kawat Las', 25, 'Kg'],
                ['Cat Epoxy', 12, 'Kg'],
            ],
            'Pressure Tank 10000 Liter' => [
                ['Plat SS400 T. 8mm / 10mm', 16, 'Lembar'],
                ['Dish Head D.2000mm T.10mm', 2, 'Pcs'],
                ['Pipa Sch40 6" & 8"', 3, 'Batang'],
                ['Flange CS 8" & Manhole 20"', 6, 'Pcs'],
                ['Safety Valve 2" Heavy Duty', 2, 'Pcs'],
                ['H-Beam 200', 4, 'Batang'],
                ['Kawat Las', 45, 'Kg'],
                ['Cat Industri', 20, 'Kg'],
            ],

            // ==========================================
            // 2. KELOMPOK TANGKI AIR PANAS (STAINLESS 304)
            // ==========================================
            'Tangki Air Panas 500 Liter' => [
                ['Plat SS304 (T. 3 mm / 4 mm)', 2, 'Lembar'],
                ['Dish Head SS304 (D. 700 mm)', 2, 'Pcs'],
                ['Pipa & Socket SS304 1.5" & 2"', 1, 'Batang'],
                ['Flange SS304 2"', 2, 'Pcs'],
                ['Safety Valve Brass / SS 1/2"', 1, 'Pcs'],
                ['Kawat Las Stainless SS-309', 3, 'Kg'],
                ['Insulasi Rockwool / Aluminium', 1, 'Roll'],
            ],
            'Tangki Air Panas 1000 Liter' => [
                ['Plat SS304 (T. 4 mm)', 4, 'Lembar'],
                ['Dish Head SS304 (D. 900 mm)', 2, 'Pcs'],
                ['Pipa & Socket SS304 2"', 2, 'Batang'],
                ['Flange SS304 2"', 4, 'Pcs'],
                ['Safety Valve Brass / SS 1/2"', 1, 'Pcs'],
                ['Kawat Las SS-309', 5, 'Kg'],
                ['Insulasi Rockwool + Sheet Stainless', 2, 'Roll'],
            ],
            'Tangki Air Panas 1500 Liter' => [
                ['Plat SS304 (T. 4 mm / 5 mm)', 5, 'Lembar'],
                ['Dish Head SS304 (D. 950 mm)', 2, 'Pcs'],
                ['Pipa & Socket SS304 2"', 2.5, 'Batang'],
                ['Flange SS304 2.5"', 4, 'Pcs'],
                ['Safety Valve SS 3/4"', 1, 'Pcs'],
                ['Kawat Las Stainless SS-309', 7, 'Kg'],
                ['Insulasi Rockwool', 2, 'Roll'],
            ],
            'Tangki Air Panas 2000 Liter' => [
                ['Plat SS304 (T. 5 mm)', 6, 'Lembar'],
                ['Dish Head SS304 (D. 1100 mm)', 2, 'Pcs'],
                ['Pipa & Socket SS304 3"', 3, 'Batang'],
                ['Flange SS304 3"', 4, 'Pcs'],
                ['Safety Valve SS 3/4"', 1, 'Pcs'],
                ['Kawat Las Stainless SS-309', 9, 'Kg'],
                ['Insulasi Rockwool', 2.5, 'Roll'],
            ],
            'Tangki Air Panas 2500 Liter' => [
                ['Plat SS304 (T. 5 mm / 6 mm)', 7, 'Lembar'],
                ['Dish Head SS304 (D. 1200 mm)', 2, 'Pcs'],
                ['Pipa & Socket SS304 3"', 3.5, 'Batang'],
                ['Flange SS304 3"', 6, 'Pcs'],
                ['Safety Valve SS 1"', 1, 'Pcs'],
                ['Kawat Las Stainless SS-309', 12, 'Kg'],
                ['Insulasi Rockwool', 3, 'Roll'],
            ],

            // ==========================================
            // 3. KELOMPOK SAND & CARBON FILTER TANK
            // ==========================================
            'Sand & Carbon Filter Tank 5-12 m3/Jam' => [
                ['Plat MS / SS400 (T. 4 mm / 5 mm)', 4, 'Lembar'],
                ['Dish Head D. 600 - 900 mm', 2, 'Pcs'],
                ['Strainer Jamur 3/4" Slot 0.5', 36, 'Pcs'],
                ['Pipa PVC AW / Steel 2" & Valve Set', 1, 'Set'],
                ['Flange CS 2"', 4, 'Pcs'],
                ['Kawat Las E6013/E7018', 5, 'Kg'],
                ['Cat Foodgrade / Epoxy', 4, 'Kg'],
            ],
            'Sand & Carbon Filter Tank 15-45 m3/Jam' => [
                ['Plat MS / SS400 (T. 5 mm / 6 mm)', 7, 'Lembar'],
                ['Dish Head D. 1000 - 1600 mm', 2, 'Pcs'],
                ['Strainer Jamur 3/4" Slot 0.5', 90, 'Pcs'],
                ['Manhole 18"/20" dengan Flange CS', 2, 'Set'],
                ['Pipa Steel Sch40 3" & 4" + Butterfly Valve', 2, 'Batang'],
                ['Kawat Las E7018', 15, 'Kg'],
                ['Cat Epoxy Inside/Outside', 11, 'Kg'],
            ],
            'Sand & Carbon Filter Tank 50-100 m3/Jam' => [
                ['Plat SS400 / A516 (T. 6 mm / 8 mm)', 14, 'Lembar'],
                ['Dish Head D. 1800 - 2400 mm', 2, 'Pcs'],
                ['Strainer Jamur 3/4" Slot 0.5', 200, 'Pcs'],
                ['Manhole Flange CS 20" & Blind Flange 20"', 2, 'Set'],
                ['Pipa Steel Sch40 6" + Flange 6"', 3, 'Batang'],
                ['Kawat Las E7018', 35, 'Kg'],
                ['Cat Coating Epoxy Heavy Duty', 23, 'Kg'],
            ],

            // ==========================================
            // 4. KELOMPOK TANGKI SOLAR (FUEL STORAGE)
            // ==========================================
            'Tangki Solar 1000 Liter' => [
                ['Plat MS / SS400 (T. 4 mm / 5 mm)', 2.5, 'Lembar'],
                ['Pipa Seamless Sch40 2"', 1, 'Batang'],
                ['Flange CS 2"', 2, 'Pcs'],
                ['UNP 100 (Saddle / Kaki)', 2, 'Batang'],
                ['Kawat Las E6013', 4, 'Kg'],
                ['Cat Ftalite Teak Brown / Red', 3, 'Kg'],
            ],
            'Tangki Solar 20000 Liter' => [
                ['Plat SS400 T. 6mm', 12, 'Lembar'],
                ['Manhole 20"', 1, 'Set'],
                ['Pipa 3" & 4"', 2, 'Batang'],
                ['UNP 150', 4, 'Batang'],
                ['Kawat Las', 30, 'Kg'],
                ['Cat Solar Red', 15, 'Kg'],
            ],
            'Tangki Solar 30000 Liter' => [
                ['Plat SS400 T. 6mm / 8mm', 16, 'Lembar'],
                ['Manhole 20"', 1, 'Set'],
                ['Pipa 4"', 2.5, 'Batang'],
                ['H-Beam 200', 4, 'Batang'],
                ['Kawat Las', 45, 'Kg'],
                ['Cat Red', 20, 'Kg'],
            ],
            'Tangki Solar 40000 - 50000 Liter' => [
                ['Plat SS400 T. 8mm', 24, 'Lembar'],
                ['Manhole 20"', 2, 'Set'],
                ['Pipa 4" & 6"', 3, 'Batang'],
                ['H-Beam 200 Base Saddle', 6, 'Batang'],
                ['Kawat Las', 70, 'Kg'],
                ['Cat Heavy Duty Coating', 35, 'Kg'],
            ],

            // ==========================================
            // 5. KELOMPOK PUMP PACKAGE (HYDRANT PUMP)
            // ==========================================
            'Electric Hydrant Pump 500/750/1000 GPM' => [
                ['Base Frame UNP 120 / 150 / H-Beam', 2, 'Batang'],
                ['Electro Motor + Centrifugal Pump Head', 1, 'Set'],
                ['Coupling Assembly & Safety Guard', 1, 'Set'],
                ['Pressure Gauge & Flexible Joint', 1, 'Set'],
                ['Baut Baja M16 x 60 / M20 x 80', 16, 'Set'],
                ['Cat Red Chilli / Red Ftalite', 2, 'Kg'],
            ],
            'Diesel Hydrant Pump 500/750 GPM' => [
                ['Base Frame H-Beam 200 / UNP 150', 2.5, 'Batang'],
                ['Engine Diesel Drive + Pump Head', 1, 'Set'],
                ['Tangki Solar Harian (100L-200L)', 1, 'Unit'],
                ['Radiator, Mounting Engine & Knalpot', 1, 'Set'],
                ['Panel Kontrol Auto/Manual + Aki', 1, 'Set'],
                ['Baut Baja M16 x 60 & M24 x 80', 24, 'Set'],
                ['Cat Fire Red', 3, 'Kg'],
            ],
        ];

        foreach ($resepData as $jenisTangki => $items) {
            foreach ($items as $item) {
                // 1. Dapatkan atau buat entri bahan baku di tabel bahan_bakus
                $bahan = BahanBaku::firstOrCreate(
                    ['nama_barang' => $item[0]],
                    [
                        'kode_barang' => 'BHN-' . strtoupper(substr(md5($item[0]), 0, 5)),
                        'satuan' => $item[2]
                    ]
                );

                // 2. Simpan resep BOM
                ResepTangki::updateOrCreate(
                    [
                        'jenis_tangki' => $jenisTangki,
                        'bahan_baku_id' => $bahan->id,
                    ],
                    [
                        'jumlah_kebutuhan' => $item[1],
                    ]
                );
            }
        }
    }
}