<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
        'auth' => [
            'user' => $request->user() ? [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                // 'username' => $request->user()->username, // Tambahkan ini jika perlu
                // 'jabatan'  => $request->user()->jabatan,  // WAJIB: Supaya muncul di Navbar
                'foto'     => $request->user()->foto,
                // Pastikan Spatie terinstall untuk menggunakan getRoleNames()
                'roles' => $request->user()->getRoleNames(), 
            ] : null,
        ],
        // Untuk menampilkan notifikasi success
        'flash' => [
            'success' => fn () => $request->session()->get('success'),
        ],
        ]);
    }
}
