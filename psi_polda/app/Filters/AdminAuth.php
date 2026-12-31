<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Mewajibkan login dan peran admin untuk semua controller di App\Controllers\Admin.
 *
 * Pemeriksaan memakai controller hasil routing, bukan pola URL, karena controller
 * admin juga dapat diakses lewat alias (soal/*, jawaban/*) dan auto-routing.
 */
class AdminAuth implements FilterInterface
{
    private const ADMIN_NAMESPACE = 'app\\controllers\\admin\\';

    private const ADMIN_GROUPS = ['owner', 'manajer'];

    /**
     * Khusus owner, mengikuti menu dan tombol yang hanya tampil untuk owner.
     * '*' berarti semua method pada controller tersebut.
     */
    private const OWNER_ONLY = [
        'soal'           => ['*'],
        'soallatihan'    => ['*'],
        'jawaban'        => ['*'],
        'jawabanlatihan' => ['*'],
        'reset'          => ['*'],
        'users'          => ['edituser', 'updateuser', 'hapususer', 'resetmateri', 'resetrespon'],
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        $router     = service('router');
        $controller = $router->controllerName();

        if (! is_string($controller)) {
            return null;
        }

        // Nama class dan method PHP tidak membedakan huruf besar/kecil.
        $controller = strtolower(ltrim($controller, '\\'));

        if (! str_starts_with($controller, self::ADMIN_NAMESPACE)) {
            return null;
        }

        $session = session();
        $group   = $session->get('user_group');

        if ((string) $session->get('user_nm') === '') {
            return $this->deny($request, 401, 'Silakan login terlebih dahulu.', 'belakang');
        }

        if (! in_array($group, self::ADMIN_GROUPS, true)) {
            return $this->deny($request, 403, 'Anda tidak memiliki akses ke panel admin.', 'home');
        }

        if ($group === 'owner') {
            return null;
        }

        $name      = substr($controller, strlen(self::ADMIN_NAMESPACE));
        $method    = strtolower($router->methodName());
        $ownerOnly = self::OWNER_ONLY[$name] ?? [];

        if (in_array('*', $ownerOnly, true) || in_array($method, $ownerOnly, true)) {
            return $this->deny($request, 403, 'Fitur ini khusus untuk owner.', 'admin');
        }

        // Selain owner hanya boleh membuat akun peserta, agar tidak bisa menaikkan hak akses.
        if ($name === 'users' && $method === 'simpanuser' && $request->getPost('user_group') !== 'siswa') {
            return $this->deny($request, 403, 'Hanya owner yang dapat membuat akun admin.', 'admin');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function deny(RequestInterface $request, int $status, string $message, string $redirectTo): ResponseInterface
    {
        if ($request->isAJAX() || ! $request->is('get')) {
            return service('response')->setStatusCode($status)->setJSON(['error' => $message]);
        }

        return redirect()->to(base_url($redirectTo))->with('error', $message);
    }
}
