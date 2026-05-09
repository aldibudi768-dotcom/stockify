@php
    $role = auth()->user()->role ?? 'staff';
    $menus = match($role) {
        'admin' => [
            ['name' => 'Dashboard', 'icon' => '📊', 'route' => 'dashboard'],
            ['name' => 'Produk', 'icon' => '📦', 'route' => 'products.index'],
            ['name' => 'Kategori', 'icon' => '🏷️', 'route' => 'categories.index'],
            ['name' => 'Stok', 'icon' => '🔄', 'route' => 'stock.index'],
            ['name' => 'Opname', 'icon' => '📋', 'route' => 'stock.opname'],
            ['name' => 'Supplier', 'icon' => '🏭', 'route' => 'suppliers.index'],
            ['name' => 'Pengguna', 'icon' => '👥', 'route' => 'users.index'],
            ['name' => 'Laporan', 'icon' => '📄', 'route' => 'reports.index'],
            ['name' => 'Aktivitas', 'icon' => '📜', 'route' => 'activities.index'],
            ['name' => 'Pengaturan', 'icon' => '⚙️', 'route' => 'settings.index'],
        ],
        'manager' => [
            ['name' => 'Dashboard', 'icon' => '📊', 'route' => 'dashboard'],
            ['name' => 'Produk', 'icon' => '📦', 'route' => 'products.index'],
            ['name' => 'Stok', 'icon' => '🔄', 'route' => 'stock.index'],
            ['name' => 'Opname', 'icon' => '📋', 'route' => 'stock.opname'],
            ['name' => 'Supplier', 'icon' => '🏭', 'route' => 'suppliers.index'],
            ['name' => 'Laporan', 'icon' => '📄', 'route' => 'reports.index'],
            ['name' => 'Pengaturan', 'icon' => '⚙️', 'route' => 'settings.index'],
        ],
        default => [ // staff
            ['name' => 'Dashboard', 'icon' => '📊', 'route' => 'dashboard'],
            ['name' => 'Produk', 'icon' => '📦', 'route' => 'products.index'],
            ['name' => 'Stok', 'icon' => '🔄', 'route' => 'stock.index'],
            ['name' => 'Laporan', 'icon' => '📄', 'route' => 'reports.index'],
        ],
    };
@endphp

<aside class="w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transition-all duration-300">
    <div class="p-4 flex items-center space-x-2 border-b border-gray-200 dark:border-gray-700">
        <span class="text-2xl">📦</span>
        <span class="text-xl font-bold text-gray-800 dark:text-white">Stockify</span>
    </div>
    <nav class="mt-4 space-y-1">
        @foreach($menus as $menu)
            <a href="{{ route($menu['route']) }}" 
               class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs($menu['route']) ? 'bg-gray-100 dark:bg-gray-700 border-r-4 border-blue-500' : '' }}">
                <span class="mr-3 text-xl">{{ $menu['icon'] }}</span>
                <span>{{ $menu['name'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>