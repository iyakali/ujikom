<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f7ff] text-gray-800 antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-[#0b1739] text-white p-6 hidden lg:block shadow-2xl">
            <h1 class="text-xl font-bold mb-8">ShopCentral</h1>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg bg-[#1d4ed8]">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#142653]">Produk</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#142653]">Kelola User</a>
                <a href="{{ route('admin.backup.index') }}" class="block px-3 py-2 rounded-lg hover:bg-[#142653]">Backup & Restore</a>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-[#0b1739]">Dashboard Overview</h2>
                    <p class="text-sm text-gray-500">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</p>
                </div>
                <button class="bg-[#2563eb] hover:bg-[#1d4ed8] text-white px-4 py-2 rounded-lg text-sm">Generate Report</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-sm p-5 border border-[#e7eeff]">
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold mt-2">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    <p class="text-xs text-green-600 mt-2">+8.2% from last month</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-[#e7eeff]">
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-500 mt-2">Catalog aktif</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-[#e7eeff]">
                    <p class="text-sm text-gray-500">Total Customers</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalUsers }}</p>
                    <p class="text-xs text-gray-500 mt-2">Registered users</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-[#e7eeff]">
                    <p class="text-sm text-gray-500">Low Stock Alert</p>
                    <p class="text-2xl font-bold mt-2 text-amber-600">{{ $lowStockProducts }}</p>
                    <p class="text-xs text-gray-500 mt-2">Produk stok ≤ 5</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                <div class="xl:col-span-2 bg-white rounded-xl shadow-sm border border-[#e7eeff] p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg">Sales Trends</h3>
                        <span class="text-xs text-gray-500">Last 7 days</span>
                    </div>
                    <div class="h-56 bg-gradient-to-b from-[#eef4ff] to-white rounded-lg border border-[#dfe8ff] flex items-end gap-3 px-4 pb-4">
                        <div class="flex-1 rounded-t-md bg-[#93c5fd]" style="height: 35%"></div>
                        <div class="flex-1 rounded-t-md bg-[#60a5fa]" style="height: 52%"></div>
                        <div class="flex-1 rounded-t-md bg-[#93c5fd]" style="height: 40%"></div>
                        <div class="flex-1 rounded-t-md bg-[#3b82f6]" style="height: 70%"></div>
                        <div class="flex-1 rounded-t-md bg-[#60a5fa]" style="height: 62%"></div>
                        <div class="flex-1 rounded-t-md bg-[#1d4ed8]" style="height: 85%"></div>
                        <div class="flex-1 rounded-t-md bg-[#2563eb]" style="height: 76%"></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-[#e7eeff] p-6">
                    <h3 class="font-semibold text-lg mb-4">System Stats</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between"><span>Total Admin</span><span class="font-semibold">{{ $totalAdmins }}</span></div>
                        <div class="flex justify-between"><span>Total Staff</span><span class="font-semibold">{{ $totalStaff }}</span></div>
                        <div class="flex justify-between"><span>User Active</span><span class="font-semibold text-green-600">{{ $totalActiveUsers }}</span></div>
                        <div class="flex justify-between"><span>User Inactive</span><span class="font-semibold text-red-600">{{ $totalInactiveUsers }}</span></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-[#e7eeff] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-lg">Recent Orders</h3>
                    <span class="text-sm text-gray-500">{{ now()->format('d M Y') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left">Customer</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-left">Role</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-3 uppercase text-xs">{{ $user->role }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $user->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-500">{{ $user->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>