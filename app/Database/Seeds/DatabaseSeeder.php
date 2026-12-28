<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults() === 0) {
            $adminPassword = env('SIPINJAM_ADMIN_PASSWORD');
            if (! $adminPassword && ENVIRONMENT === 'production') {
                throw new \RuntimeException('SIPINJAM_ADMIN_PASSWORD must be configured in production.');
            }

            $this->db->table('users')->insertBatch([
                [
                    'username' => 'admin',
                    'full_name' => 'Administrator Kampus',
                    'password' => password_hash($adminPassword ?: 'sipinjam123', PASSWORD_DEFAULT),
                    'role' => 'admin',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'username' => 'mahasiswa',
                    'full_name' => 'Ayu Pratama',
                    'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                    'role' => 'user',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
            ]);
        }

        $now = date('Y-m-d H:i:s');
        if ($this->db->table('resources')->countAllResults() === 0) {
            $this->db->table('resources')->insertBatch([
                ['name' => 'Ruang Kolaborasi A', 'category' => 'Ruangan', 'location' => 'Gedung Pusat · Lantai 2', 'quantity' => 1, 'description' => 'Ruang rapat berkapasitas 20 orang, dilengkapi proyektor.', 'created_at' => $now],
                ['name' => 'Aula Cendekia', 'category' => 'Ruangan', 'location' => 'Gedung Serbaguna', 'quantity' => 1, 'description' => 'Aula untuk seminar dan kegiatan kemahasiswaan.', 'created_at' => $now],
                ['name' => 'Proyektor Epson', 'category' => 'Inventaris', 'location' => 'Layanan Sarana · Loket 04', 'quantity' => 8, 'description' => 'Proyektor portabel untuk presentasi.', 'created_at' => $now],
                ['name' => 'Paket Mikrofon Nirkabel', 'category' => 'Inventaris', 'location' => 'Layanan Sarana · Loket 04', 'quantity' => 5, 'description' => 'Satu paket berisi dua mikrofon dan receiver.', 'created_at' => $now],
                ['name' => 'Kamera Dokumentasi', 'category' => 'Inventaris', 'location' => 'Studio Media · Lantai 1', 'quantity' => 3, 'description' => 'Kamera mirrorless untuk dokumentasi kegiatan kampus.', 'created_at' => $now],
            ]);
        }
    }
}
