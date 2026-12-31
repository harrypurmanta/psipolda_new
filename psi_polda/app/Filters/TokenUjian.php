<?php

namespace App\Filters;

use App\Libraries\IzinUjian;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Mewajibkan login dan token yang sudah divalidasi untuk halaman dan endpoint ujian.
 *
 * Seperti AdminAuth, pemeriksaan memakai controller hasil routing karena
 * auto-routing membuat satu method bisa diakses lewat beberapa URL.
 */
class TokenUjian implements FilterInterface
{
    private const NAMESPACE_UJIAN = 'app\\controllers\\';

    /** Kelompok tes tiap controller. */
    private const GROUP = [
        'kreplin'    => 3,
        'dass'       => 4,
        'tiu5'       => 5,
        'papi'       => 6,
        'materig'    => 7,
        'dbi'        => 8,
        'pauli'      => 9,
        'pkp'        => 10,
        'katosus'    => 11,
        'srq29'      => 12,
        'sikapkerja' => 13,
        'materin'    => 14,
    ];

    /** Controller yang melayani beberapa kelompok; kelompok diambil dari request. */
    private const GROUP_DARI_REQUEST = [
        'tryout'     => ['*'],
        'passhand'   => ['startujian'],
        'pembahasan' => ['ujian', 'startujian'],
        'latihan'    => ['startujianlatihanmateri'],
        'token'      => ['insertnotest'],
    ];

    /** Dibuka setelah ujian selesai atau sebelum peserta punya akun. */
    private const TANPA_TOKEN = ['hasiltryout', 'biodata'];

    public function before(RequestInterface $request, $arguments = null)
    {
        $router     = service('router');
        $controller = $router->controllerName();

        if (! is_string($controller)) {
            return null;
        }

        $controller = strtolower(ltrim($controller, '\\'));

        if (! str_starts_with($controller, self::NAMESPACE_UJIAN)) {
            return null;
        }

        $name   = substr($controller, strlen(self::NAMESPACE_UJIAN));
        $method = strtolower($router->methodName());
        $multi  = self::GROUP_DARI_REQUEST[$name] ?? [];

        if (in_array($method, self::TANPA_TOKEN, true)) {
            return null;
        }

        if (! isset(self::GROUP[$name]) && ! in_array('*', $multi, true) && ! in_array($method, $multi, true)) {
            return null;
        }

        if ((string) session()->get('user_nm') === '') {
            return $this->tolak($request, 401, 'Silakan login terlebih dahulu.', '/');
        }

        $wajib = $this->groupDariRequest($request, $name, $method);

        if (isset(self::GROUP[$name])) {
            $wajib[] = (string) self::GROUP[$name];
        } elseif ($name === 'tryout' && ($wajib === [] || $method === 'index')) {
            $wajib[] = '1';
        }

        $izin = new IzinUjian();

        foreach ($wajib as $group) {
            // MySQL menganggap '5abc' sama dengan 5, jadi hanya angka murni yang diterima.
            if (! is_string($group) || ! ctype_digit($group) || ! $izin->punya((int) $group)) {
                return $this->tolak($request, 403, 'Masukkan token ujian terlebih dahulu.', 'materi/pilihanMateri/1');
            }
        }

        if ($wajib === []) {
            return $this->tolak($request, 403, 'Masukkan token ujian terlebih dahulu.', 'materi/pilihanMateri/1');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    /**
     * Semua kelompok yang disebut request diperiksa, baik dari POST maupun URL.
     */
    private function groupDariRequest(RequestInterface $request, string $name, string $method): array
    {
        // URL Materi N: materiN/ujian/{group}/{materi}; lainnya {controller}/{method}/{materi}/{group}.
        $posisi   = $name === 'materin' && in_array($method, ['ujian', 'sikapkerja'], true) ? 2 : 3;
        $segments = array_values($request->getUri()->getSegments());

        return array_values(array_filter(
            [$request->getPost('group_id'), $segments[$posisi] ?? null],
            static fn ($group) => $group !== null && $group !== '',
        ));
    }

    private function tolak(RequestInterface $request, int $status, string $message, string $redirectTo): ResponseInterface
    {
        if ($request->isAJAX() || ! $request->is('get')) {
            return service('response')->setStatusCode($status)->setJSON(['error' => $message]);
        }

        return redirect()->to(base_url($redirectTo))->with('error', $message);
    }
}
