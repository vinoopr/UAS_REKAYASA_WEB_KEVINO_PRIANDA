<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Admin Ekstrakurikuler', 'password' => Hash::make('admin123'),
        ]);
        $items = [
            ['EKS-001', 'Futsal', 'Senin', '15.00 - 17.00 WIB', 'Bapak Andi Pratama', [40, 104, 78]],
            ['EKS-002', 'Pramuka', 'Jumat', '14.00 - 16.00 WIB', 'Ibu Siti Rahmawati', [158, 104, 56]],
            ['EKS-003', 'Seni Musik', 'Rabu', '15.00 - 17.00 WIB', 'Bapak Budi Santoso', [93, 81, 135]],
            ['EKS-004', 'Robotika', 'Kamis', '15.30 - 17.00 WIB', 'Ibu Dewi Lestari', [46, 101, 144]],
            ['EKS-005', 'Bola Basket', 'Sabtu', '08.00 - 10.00 WIB', 'Bapak Rudi Hartono', [184, 92, 53]],
        ];
        foreach ($items as [$id, $nama, $hari, $waktu, $pembina, $color]) {
            $path = 'ekskul/'.strtolower($id).'.png';
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, $this->placeholder($nama, $id, $color));
            }
            Ekstrakurikuler::firstOrCreate(['id_kegiatan' => $id], [
                'gambar' => $path, 'nama_kegiatan' => $nama, 'hari' => $hari,
                'waktu' => $waktu, 'pembina' => $pembina,
            ]);
        }
    }

    // PNG lokal: dapat dirender browser maupun Dompdf tanpa internet.
    private function placeholder(string $name, string $id, array $rgb): string
    {
        $image = imagecreatetruecolor(900, 540);
        $background = imagecolorallocate($image, ...$rgb);
        imagefill($image, 0, 0, $background);
        $soft = imagecolorallocate($image, min($rgb[0] + 25, 255), min($rgb[1] + 25, 255), min($rgb[2] + 25, 255));
        $white = imagecolorallocate($image, 244, 248, 237);
        imagefilledellipse($image, 790, 80, 500, 500, $soft);
        imagefilledellipse($image, 80, 520, 400, 400, $soft);
        imagesetthickness($image, 5);
        imagerectangle($image, 65, 65, 835, 475, $white);
        // Besarkan font bitmap bawaan GD tanpa dependency font eksternal.
        $label = imagecreatetruecolor(360, 90);
        imagefill($label, 0, 0, imagecolorallocate($label, ...$rgb));
        $ink = imagecolorallocate($label, 244, 248, 237);
        imagestring($label, 5, 15, 12, strtoupper($name), $ink);
        imagestring($label, 3, 15, 47, $id.' / EKSTRAKURIKULER', $ink);
        imagecopyresized($image, $label, 100, 205, 0, 0, 720, 180, 360, 90);
        ob_start();
        imagepng($image);
        $bytes = ob_get_clean();
        imagedestroy($image);
        imagedestroy($label);

        return $bytes;
    }
}
