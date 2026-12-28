<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class ApiController extends BaseController
{
    private function json(array $data, int $status = 200): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }

    private function payload(): array
    {
        if (str_contains($this->request->getHeaderLine('Content-Type'), 'application/json')) {
            $json = $this->request->getJSON(true);

            return is_array($json) ? $json : [];
        }

        return $this->request->getPost();
    }

    private function isAdmin(): bool
    {
        return session()->get('role') === 'admin';
    }

    public function dashboard(): ResponseInterface
    {
        $db = db_connect();
        $bookings = $db->table('bookings');
        if (! $this->isAdmin()) {
            $bookings->where('user_id', session()->get('user_id'));
        }

        return $this->json([
            'user' => [
                'name' => session()->get('full_name'),
                'role' => session()->get('role'),
            ],
            'stats' => [
                'resources' => $db->table('resources')->countAllResults(),
                'rooms' => $db->table('resources')->where('category', 'Ruangan')->countAllResults(),
                'inventory' => $db->table('resources')->where('category', 'Inventaris')->countAllResults(),
                'pending' => $bookings->where('status', 'Menunggu')->countAllResults(),
            ],
        ]);
    }

    public function resources(): ResponseInterface
    {
        $resources = db_connect()->table('resources')->orderBy('category')->orderBy('name')->get()->getResultArray();

        return $this->json(['data' => $resources]);
    }

    public function createResource(): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->json(['message' => 'Hanya admin yang dapat mengelola fasilitas.'], 403);
        }

        $data = $this->validatedResource($this->payload());
        if (isset($data['errors'])) {
            return $this->json(['message' => 'Periksa kembali data fasilitas.', 'errors' => $data['errors']], 422);
        }

        $db = db_connect();
        $db->table('resources')->insert($data);
        $id = $db->insertID();

        return $this->json(['message' => 'Fasilitas berhasil ditambahkan.', 'id' => $id], 201);
    }

    public function updateResource(int $id): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->json(['message' => 'Hanya admin yang dapat mengelola fasilitas.'], 403);
        }

        $data = $this->validatedResource($this->payload());
        if (isset($data['errors'])) {
            return $this->json(['message' => 'Periksa kembali data fasilitas.', 'errors' => $data['errors']], 422);
        }

        $db = db_connect();
        $resource = $db->table('resources')->where('id', $id)->get()->getRowArray();
        if (! $resource) {
            return $this->json(['message' => 'Fasilitas tidak ditemukan.'], 404);
        }
        $hasBookings = $db->table('bookings')->where('resource_id', $id)->countAllResults() > 0;
        if ($hasBookings && $resource['category'] !== $data['category']) {
            return $this->json(['message' => 'Kategori tidak dapat diubah setelah fasilitas memiliki riwayat peminjaman.'], 409);
        }
        if ($data['quantity'] < $this->maxConcurrentQuantity($id)) {
            return $this->json(['message' => 'Jumlah tersedia tidak boleh lebih kecil dari peminjaman aktif pada tanggal yang sama.'], 409);
        }

        $db->table('resources')->where('id', $id)->update($data);

        return $this->json(['message' => 'Fasilitas berhasil diperbarui.']);
    }

    public function deleteResource(int $id): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->json(['message' => 'Hanya admin yang dapat mengelola fasilitas.'], 403);
        }

        $db = db_connect();
        if (! $db->table('resources')->where('id', $id)->countAllResults()) {
            return $this->json(['message' => 'Fasilitas tidak ditemukan.'], 404);
        }
        if ($db->table('bookings')->where('resource_id', $id)->countAllResults()) {
            return $this->json(['message' => 'Fasilitas sudah tercatat dalam peminjaman dan tidak dapat dihapus.'], 409);
        }

        $db->table('resources')->where('id', $id)->delete();

        return $this->json(['message' => 'Fasilitas berhasil dihapus.']);
    }

    public function bookings(): ResponseInterface
    {
        $query = db_connect()->table('bookings b')
            ->select('b.*, r.name AS resource_name, r.category, u.full_name')
            ->join('resources r', 'r.id = b.resource_id')
            ->join('users u', 'u.id = b.user_id')
            ->orderBy('b.created_at', 'DESC');
        if (! $this->isAdmin()) {
            $query->where('b.user_id', session()->get('user_id'));
        }

        return $this->json(['data' => $query->get()->getResultArray()]);
    }

    public function createBooking(): ResponseInterface
    {
        $input = $this->payload();
        $errors = $this->validateBooking($input);
        if ($errors !== []) {
            return $this->json(['message' => 'Data peminjaman belum valid.', 'errors' => $errors], 422);
        }

        $db = db_connect();
        $resource = $db->table('resources')->where('id', (int) $input['resource_id'])->get()->getRowArray();
        if (! $resource) {
            return $this->json(['message' => 'Fasilitas tidak ditemukan.'], 404);
        }

        $quantity = (int) $input['quantity'];
        if ($resource['category'] === 'Ruangan') {
            $quantity = 1;
        }
        if ($quantity > (int) $resource['quantity']) {
            return $this->json(['message' => 'Jumlah peminjaman melebihi stok yang tersedia.'], 422);
        }
        $overlappingBookings = $db->table('bookings')
            ->where('resource_id', (int) $resource['id'])
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->where('start_date <=', $input['end_date'])
            ->where('end_date >=', $input['start_date'])
            ->selectSum('quantity', 'reserved')
            ->get()->getRowArray();
        $reserved = (int) ($overlappingBookings['reserved'] ?? 0);
        if ($reserved + $quantity > (int) $resource['quantity']) {
            if ($resource['category'] === 'Ruangan') {
                return $this->json(['message' => 'Ruangan sudah memiliki peminjaman pada rentang tanggal tersebut.'], 409);
            }
            return $this->json(['message' => 'Jumlah inventaris yang tersedia tidak mencukupi pada tanggal tersebut.'], 409);
        }
        $db->table('bookings')->insert([
            'resource_id' => (int) $resource['id'],
            'user_id' => (int) session()->get('user_id'),
            'purpose' => trim($input['purpose']),
            'start_date' => $input['start_date'],
            'end_date' => $input['end_date'],
            'quantity' => $quantity,
            'status' => 'Menunggu',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->json(['message' => 'Permintaan peminjaman berhasil dikirim.'], 201);
    }

    public function updateBooking(int $id): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->json(['message' => 'Hanya admin yang dapat memperbarui status peminjaman.'], 403);
        }

        $status = $this->payload()['status'] ?? '';
        if (! in_array($status, ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'], true)) {
            return $this->json(['message' => 'Status peminjaman tidak valid.'], 422);
        }

        $db = db_connect();
        if (! $db->table('bookings')->where('id', $id)->countAllResults()) {
            return $this->json(['message' => 'Peminjaman tidak ditemukan.'], 404);
        }
        $db->table('bookings')->where('id', $id)->update(['status' => $status]);

        return $this->json(['message' => 'Status peminjaman berhasil diperbarui.']);
    }

    public function deleteBooking(int $id): ResponseInterface
    {
        $db = db_connect();
        $booking = $db->table('bookings')->where('id', $id)->get()->getRowArray();
        if (! $booking) {
            return $this->json(['message' => 'Peminjaman tidak ditemukan.'], 404);
        }
        if (! $this->isAdmin() && ((int) $booking['user_id'] !== (int) session()->get('user_id') || $booking['status'] !== 'Menunggu')) {
            return $this->json(['message' => 'Anda hanya dapat membatalkan permintaan milik sendiri yang masih menunggu.'], 403);
        }

        $db->table('bookings')->where('id', $id)->delete();

        return $this->json(['message' => 'Peminjaman berhasil dibatalkan.']);
    }

    private function validatedResource(array $input): array
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'category' => 'required|in_list[Ruangan,Inventaris]',
            'location' => 'required|max_length[120]',
            'quantity' => 'required|integer|greater_than[0]',
            'description' => 'permit_empty|max_length[500]',
        ];
        if (! $this->validateData($input, $rules)) {
            return ['errors' => $this->validator->getErrors()];
        }

        return [
            'name' => trim($input['name']),
            'category' => $input['category'],
            'location' => trim($input['location']),
            'quantity' => $input['category'] === 'Ruangan' ? 1 : (int) $input['quantity'],
            'description' => trim((string) ($input['description'] ?? '')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function maxConcurrentQuantity(int $resourceId): int
    {
        $bookings = db_connect()->table('bookings')
            ->select('start_date, end_date, quantity')
            ->where('resource_id', $resourceId)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->get()->getResultArray();
        $maximum = 0;

        foreach ($bookings as $anchor) {
            $reserved = 0;
            foreach ($bookings as $booking) {
                if ($booking['start_date'] <= $anchor['start_date'] && $booking['end_date'] >= $anchor['start_date']) {
                    $reserved += (int) $booking['quantity'];
                }
            }
            $maximum = max($maximum, $reserved);
        }

        return $maximum;
    }

    private function validateBooking(array $input): array
    {
        $rules = [
            'resource_id' => 'required|integer|greater_than[0]',
            'purpose' => 'required|min_length[5]|max_length[250]',
            'start_date' => 'required|valid_date[Y-m-d]',
            'end_date' => 'required|valid_date[Y-m-d]',
            'quantity' => 'required|integer|greater_than[0]',
        ];
        if (! $this->validateData($input, $rules)) {
            return $this->validator->getErrors();
        }
        if ($input['start_date'] < date('Y-m-d')) {
            return ['start_date' => 'Tanggal mulai tidak boleh sebelum hari ini.'];
        }
        if ($input['end_date'] < $input['start_date']) {
            return ['end_date' => 'Tanggal selesai harus sama atau setelah tanggal mulai.'];
        }

        return [];
    }
}
