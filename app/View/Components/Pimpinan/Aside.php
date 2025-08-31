<?php

namespace App\View\Components\Pimpinan;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Aside extends Component
{
    /**
     * Create a new component instance.
     */
    public $routes;
    public function __construct()
    {
        $this->routes = [
            [ // dashboard
                'label' => 'Dashboard',
                'icon' => 'fas fa-chart-line',
                'route_name' => 'pimpinan.dashboard',
                'route_active' => 'pimpinan.dashboard',
                'is_dropdown' => false
            ],
            [ // Users (opsional, kalau pimpinan boleh lihat daftar user)
                    'label' => 'Users',
                    'icon' => 'fas fa-users',
                    'route_name' => 'users.index',
                    'route_active' => 'users.*',
                    'is_dropdown' => false
            ],
            [ // laporan
                'label' => 'Laporan',
                'icon' => 'fas fa-file-invoice',
                'route_active' => 'laporan.*',
                'is_dropdown' => true,
                'dropdown' => [
                    [
                        'label' => 'Penerimaan Barang',
                        'route_active' => 'laporan.penerimaan-barang.*',
                        'route_name' => 'laporan.penerimaan-barang.laporan',
                    ],
                    [
                        'label' => 'Pengeluaran Barang',
                        'route_active' => 'laporan.pengeluaran-barang.*',
                        'route_name' => 'laporan.pengeluaran-barang.laporan',
                    ],
                ]
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.pimpinan.aside');
    }
}
