<?php

namespace App\Libraries;

/**
 * Mencatat di session kelompok tes yang tokennya sudah divalidasi server.
 */
class IzinUjian
{
    private const KEY = 'izin_ujian';

    /** Cukup panjang agar ujian tidak terputus saat tanggal token berganti. */
    private const MASA_BERLAKU = 12 * HOUR;

    public function beri(int $groupId): void
    {
        $izin           = $this->semua();
        $izin[$groupId] = time() + self::MASA_BERLAKU;

        session()->set(self::KEY, ['user_id' => $this->userId(), 'group' => $izin]);
    }

    public function punya(int $groupId): bool
    {
        return ($this->semua()[$groupId] ?? 0) > time();
    }

    private function semua(): array
    {
        $data = session()->get(self::KEY);

        // Izin tidak berpindah ke user lain yang login di browser yang sama.
        if (! is_array($data) || $this->userId() === 0 || $data['user_id'] !== $this->userId()) {
            return [];
        }

        return $data['group'];
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }
}
