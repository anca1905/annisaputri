<?php

namespace App\Helpers;

class FeatureRouteHelper
{
    /**
     * Get target route for a feature based on the user's role.
     *
     * @param string $role
     * @param string $feature
     * @return string
     */
    public static function getRoute(string $role, string $feature): string
    {
        $mapping = [
            'admin' => [
                'warga' => route('admin.warga'),
                'unit' => route('admin.unitrumah'),
                'pengajuan' => route('admin.pengajuan'),
                'penempatan' => route('admin.penempatan'),
                'keamanan' => route('admin.profile'),
                'akses' => route('dashboard'),
            ],
            'warga' => [
                'warga' => route('warga.profile'),
                'unit' => route('warga.unit'),
                'pengajuan' => route('warga.pengajuan'),
                'penempatan' => route('warga.dashboard'),
                'keamanan' => route('warga.profile'),
                'akses' => route('warga.dashboard'),
            ],
            'pimpinan' => [
                'warga' => route('pimpinan.arsip'),
                'unit' => route('pimpinan.laporan'),
                'pengajuan' => route('pimpinan.dashboard'),
                'penempatan' => route('pimpinan.arsip'),
                'keamanan' => route('pimpinan.dashboard'),
                'akses' => route('pimpinan.dashboard'),
            ],
        ];

        return $mapping[$role][$feature] ?? route($role === 'admin' ? 'dashboard' : ($role === 'warga' ? 'warga.dashboard' : 'pimpinan.dashboard'));
    }
}
