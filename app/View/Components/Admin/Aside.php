<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Aside extends Component
{
    /**
     * Create a new component instance.
     */

    public array $routes;

    public function __construct()
    {
        //
        $this->routes = [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-home",
                "route_name" => "dashboard",
                "route_active" => "dashboard",
                "is_dropdown" => false
            ],

            [
                "label"        => "Administrator",
                "icon"         => "fas fa-database",
                "route_active" => "administrator.*",
                "is_dropdown"  => true,
                "dropdown"     => [
                    [
                        "label" => "Data Users",
                        "icon" => "fas fa-user-friends nav-icon",
                        "route_active" => "administrator.users.*",
                        "route_name" => "administrator.users.index",
                    ],
                    [
                        "label"        => "Roles",
                        "icon" => "far fa-circle nav-icon",
                        "route_active" => "administrator.role.*",
                        "route_name"   => "administrator.role.index",
                    ],
                    [
                        "label"        => "Permissions",
                        "icon" => "fa fa-universal-access nav-icon",
                        "route_active" => "administrator.permission.*",
                        "route_name"   => "administrator.permission.index",
                    ],

                ]
            ],
            [
                "label"        => "Master Data",
                "icon"         => "fas fa-database",
                "route_active" => "master-data.*",
                "is_dropdown"  => true,
                "dropdown"     => [
                    [
                        "label"        => "Kategori",
                        "icon" => "fa fa-address-card nav-icon",
                        "route_active" => "master-data.kategori.*",
                        "route_name"   => "master-data.kategori.index",
                    ],
                    [
                        "label"        => "Master Sapi",
                        "icon"         => "fa fa-address-card nav-icon",
                        "route_active" => "master-data.mastersapi.*",
                        "route_name"   => "master-data.mastersapi.index",
                    ],

                ]
            ],
            [
                "label" => "Penjualan sapi",
                "icon" => "fas fa-store",
                "route_name" => "penjualan-sapi.index",
                "route_active" => "penjualan-sapi.*",
                "is_dropdown" => false
            ],
            [
                "label" => "Customer",
                "icon" => "fas fa-user-friends",
                "route_name" => "customer.index",
                "route_active" => "customer.*",
                "is_dropdown" => false
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.aside');
    }
}
