<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    Direktori Pengguna (User List)
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Database lengkap seluruh pengguna sistem (Petani, Karyawan,
                    Admin).</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-4 py-2 font-bold text-gray-700 transition bg-white border border-gray-300 shadow-sm rounded-xl hover:bg-gray-50 w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-6">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

                <div
                    class="flex items-center justify-between p-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase">Total Akun</p>
                        <h3 class="text-2xl font-black text-gray-800">{{ $users->total() }}</h3>
                    </div>
                    <div class="p-3 text-gray-500 bg-gray-100 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between p-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div>
                        <p class="text-xs font-bold text-green-600 uppercase">Pemasok / Petani</p>
                        {{-- Logika hitung sederhana via view (ideal di controller) --}}
                        <h3 class="text-2xl font-black text-green-700">
                            {{ \App\Models\User::where('role_id', 4)->count() }}</h3>
                    </div>
                    <div class="p-3 text-green-600 bg-green-50 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between p-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div>
                        <p class="text-xs font-bold text-blue-600 uppercase">Karyawan Internal</p>
                        <h3 class="text-2xl font-black text-blue-700">
                            {{ \App\Models\User::whereIn('role_id', [1, 2, 5])->count() }}</h3>
                    </div>
                    <div class="p-3 text-blue-600 bg-blue-50 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between p-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <div>
                        <p class="text-xs font-bold text-red-600 uppercase">Perlu Tindakan</p>
                        <h3 class="text-2xl font-black text-red-700">
                            {{ \App\Models\User::where('account_status', '!=', 'active')->count() }}</h3>
                    </div>
                    <div class="p-3 text-red-600 bg-red-50 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <form action="{{ route('report.users') }}" method="GET">
                    <div class="grid items-end grid-cols-1 gap-4 md:grid-cols-12">

                        <div class="md:col-span-4">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Cari User</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-blue-500 focus:ring focus:ring-blue-500/20 text-sm transition placeholder-gray-400"
                                    placeholder="Nama Lengkap / Username...">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Filter Role</label>
                            <select name="role"
                                class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-blue-500 focus:ring focus:ring-blue-500/20 text-sm transition text-gray-700">
                                <option value="">Semua Role</option>
                                <option value="4" {{ request('role') == '4' ? 'selected' : '' }}>Pemasok (Petani)
                                </option>
                                <option value="5" {{ request('role') == '5' ? 'selected' : '' }}>Karyawan
                                    (Sopir/Staff)</option>
                                <option value="1" {{ request('role') == '1' ? 'selected' : '' }}>Administrasi (Ops)
                                </option>
                                <option value="2" {{ request('role') == '2' ? 'selected' : '' }}>Administrator
                                    (IT)</option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Filter Status</label>
                            <select name="status"
                                class="w-full py-2.5 bg-gray-50 border-gray-200 rounded-xl focus:border-blue-500 focus:ring focus:ring-blue-500/20 text-sm transition text-gray-700">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="pending">Pending (Menunggu)</option>
                                <option value="blocked">Non-Aktif / Resign</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full py-2.5 bg-gray-800 hover:bg-gray-700 text-white font-bold rounded-xl shadow transition flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Terapkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead class="text-white bg-gray-800">
                            <tr>
                                <th class="px-6 py-4 font-bold tracking-wider text-center uppercase w-28">Status</th>
                                <th class="px-6 py-4 font-bold tracking-wider text-left uppercase">Identitas Pengguna
                                </th>
                                <th class="px-6 py-4 font-bold tracking-wider text-left uppercase">Peran & Posisi</th>
                                <th class="px-6 py-4 font-bold tracking-wider text-left uppercase">Kontak & Keuangan
                                </th>
                                <th class="w-32 px-6 py-4 font-bold tracking-wider text-center uppercase">Bergabung
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($users as $u)
                                <tr
                                    class="hover:bg-gray-50 transition {{ $u->trashed() ? 'bg-gray-50 opacity-70' : '' }}">

                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if ($u->trashed())
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-600 border border-gray-300">
                                                ARCHIVED
                                            </span>
                                        @elseif($u->account_status == 'active')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">
                                                ACTIVE
                                            </span>
                                        @elseif($u->account_status == 'blocked')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200">
                                                BLOCKED/RESIGN
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200 animate-pulse">
                                                PENDING
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="flex items-center justify-center w-10 h-10 text-sm font-bold text-white rounded-full shadow-sm bg-gradient-to-tr from-gray-700 to-gray-600 ring-2 ring-white">
                                                {{ substr($u->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <div
                                                    class="font-bold text-gray-900 {{ $u->trashed() ? 'line-through' : '' }}">
                                                    {{ $u->name }}</div>
                                                <div class="font-mono text-xs text-gray-500">@ {{ $u->username }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($u->role_id == 1)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                Administrasi
                                            </span>
                                        @elseif($u->role_id == 2)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-red-50 text-red-700 border border-red-100">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                    </path>
                                                </svg>
                                                IT Admin
                                            </span>
                                        @elseif($u->role_id == 3)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                                Owner
                                            </span>
                                        @elseif($u->role_id == 4)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-green-50 text-green-700 border border-green-100">
                                                Petani / Pemasok
                                            </span>
                                        @elseif($u->role_id == 5)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                                Karyawan
                                            </span>
                                        @endif

                                        @if ($u->position)
                                            <div class="pl-1 mt-1 text-xs text-gray-400">{{ ucfirst($u->position) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            @if ($u->phone)
                                                <a href="https://wa.me/{{ $u->phone }}" target="_blank"
                                                    class="flex items-center gap-1 text-xs font-bold text-green-600 hover:text-green-800 hover:underline">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                    </svg>
                                                    {{ $u->phone }}
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif

                                            @if ($u->bank_name)
                                                <div
                                                    class="text-xs text-gray-500 font-mono bg-gray-100 px-1.5 py-0.5 rounded w-fit border border-gray-200">
                                                    {{ $u->bank_name }}: {{ $u->account_number }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-xs text-center text-gray-500 whitespace-nowrap">
                                        <div class="font-mono">{{ $u->created_at->format('d M Y') }}</div>
                                        @if ($u->resignation_date)
                                            <div class="mt-1 font-bold text-red-500">Resign:
                                                {{ \Carbon\Carbon::parse($u->resignation_date)->format('d/m/y') }}
                                            </div>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
