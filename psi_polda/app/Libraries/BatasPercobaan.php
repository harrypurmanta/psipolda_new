<?php

namespace App\Libraries;

/**
 * Membatasi percobaan login dan token.
 *
 * Percobaan dihitung sebelum password diperiksa dan filenya dikunci, sehingga
 * permintaan yang dikirim bersamaan tidak bisa melewati batas.
 */
class BatasPercobaan
{
    public const MAKSIMAL = 10;
    public const JENDELA  = 5 * MINUTE;

    /**
     * Mencatat satu percobaan. Mengembalikan 0 jika boleh, atau sisa detik menunggu.
     */
    public function coba(string $kunci): int
    {
        return $this->ubah($kunci, static function (?array $data): array {
            $data ??= ['n' => 0, 'sampai' => time() + self::JENDELA];

            if ($data['n'] >= self::MAKSIMAL) {
                return [$data, max(1, $data['sampai'] - time())];
            }

            $data['n']++;

            return [$data, 0];
        });
    }

    /** Menghapus catatan setelah login berhasil. */
    public function reset(string $kunci): void
    {
        $this->ubah($kunci, static fn (?array $data): array => [null, 0]);
    }

    /** Membatalkan satu percobaan yang berhasil tanpa menghapus kegagalan sebelumnya. */
    public function batalkan(string $kunci): void
    {
        $this->ubah($kunci, static function (?array $data): array {
            if ($data !== null) {
                $data['n'] = max(0, $data['n'] - 1);
            }

            return [$data, 0];
        });
    }

    public static function pesan(int $detik): string
    {
        return 'Terlalu banyak percobaan. Coba lagi dalam ' . (int) ceil($detik / 60) . ' menit.';
    }

    private function ubah(string $kunci, callable $proses): int
    {
        // Dibagi ke 256 file agar jumlah file tetap dan antrean kunci tetap pendek.
        $hash = hash('sha256', $kunci);
        $file = @fopen(WRITEPATH . 'cache/percobaan_' . substr($hash, 0, 2), 'c+');

        if ($file === false || ! flock($file, LOCK_EX)) {
            log_message('error', 'Batas percobaan tidak aktif: writable/cache tidak bisa ditulis.');

            return 0;
        }

        $semua = json_decode((string) stream_get_contents($file), true);
        $semua = array_filter(is_array($semua) ? $semua : [], static fn ($data) => $data['sampai'] > time());

        [$data, $tunggu] = $proses($semua[$hash] ?? null);

        if ($data === null) {
            unset($semua[$hash]);
        } else {
            $semua[$hash] = $data;
        }

        rewind($file);
        ftruncate($file, 0);
        fwrite($file, json_encode($semua));
        fclose($file);

        return $tunggu;
    }
}
