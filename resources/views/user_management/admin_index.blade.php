<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold leading-tight text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-slate-700">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                    </svg>
                    Pusat Kontrol User (Super Admin)
                </h2>
                <p class="mt-1 ml-8 text-sm text-gray-500">Konfigurasi hak akses, keamanan, dan pemulihan akun.</p>
            </div>

            <a href="{{ route('super.users.create') }}"
                class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3.75 13.5v-2.812a3.375 3.375 0 0 0-3.375-3.375h-1.5M1.688 20.625h20.625M11.25 15.75h9.75" />
                </svg>
                Tambah User Manual
            </a>
        </div>
    </x-slot>

    <div class="py-8 animate-[fadeIn_0.5s_ease-out_forwards]">
        <div class="mx-auto space-y-8">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="flex items-center gap-4 p-4 bg-white border shadow-sm rounded-xl border-slate-200">
                    <div class="p-3 rounded-lg bg-slate-100 text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Total Akun</p>
                        <h4 class="text-2xl font-black text-slate-800">{{ $users->count() }}</h4>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-white border shadow-sm rounded-xl border-slate-200">
                    <div class="p-3 text-blue-600 rounded-lg bg-blue-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Akses Admin</p>
                        <h4 class="text-2xl font-black text-blue-700">{{ $users->whereIn('role_id', [1, 2])->count() }}
                        </h4>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-white border shadow-sm rounded-xl border-slate-200">
                    <div class="p-3 text-green-600 rounded-lg bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">User Umum</p>
                        <h4 class="text-2xl font-black text-green-700">{{ $users->whereIn('role_id', [4, 5])->count() }}
                        </h4>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 bg-white border shadow-sm rounded-xl border-slate-200">
                    <div class="p-3 text-red-600 rounded-lg bg-red-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Non-Aktif</p>
                        <h4 class="text-2xl font-black text-red-600">
                            {{ $users->where('account_status', '!=', 'active')->count() }}</h4>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden bg-white border shadow-sm border-slate-200 rounded-2xl">

                <div class="px-6 py-4 border-b bg-slate-50 border-slate-200">
                    <form action="{{ route('super.users.index') }}" method="GET" class="flex gap-4">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full py-2 pl-10 pr-4 text-sm bg-white border rounded-lg border-slate-300 focus:ring-slate-500 focus:border-slate-500"
                                placeholder="Cari Username, Nama, atau Role...">
                        </div>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-bold text-white transition rounded-lg bg-slate-700 hover:bg-slate-800">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-slate-100">
                        <thead class="text-xs font-bold text-white uppercase bg-slate-800">
                            <tr>
                                <th class="w-24 px-6 py-4 text-center">Akses</th>
                                <th class="px-6 py-4 text-left">Identitas User</th>
                                <th class="px-6 py-4 text-left">Role & Jabatan</th>
                                <th class="px-6 py-4 text-left">Info Login</th>
                                <th class="w-32 px-6 py-4 text-center">Kontrol</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @foreach ($users as $u)
                                <tr
                                    class="hover:bg-slate-50 transition duration-150 {{ $u->trashed() ? 'bg-slate-100 opacity-60' : '' }}">

                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if ($u->trashed())
                                            <div class="w-3 h-3 mx-auto bg-gray-400 rounded-full" title="Arsip">
                                            </div>
                                        @elseif($u->account_status == 'active')
                                            <div class="w-3 h-3 bg-green-500 rounded-full mx-auto shadow-[0_0_8px_rgba(34,197,94,0.6)]"
                                                title="Aktif"></div>
                                        @elseif($u->account_status == 'blocked')
                                            <div class="w-3 h-3 mx-auto bg-red-500 rounded-full" title="Diblokir">
                                            </div>
                                        @else
                                            <div class="w-3 h-3 mx-auto bg-yellow-400 rounded-full animate-pulse"
                                                title="Pending"></div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div
                                            class="font-bold text-slate-800 {{ $u->trashed() ? 'line-through' : '' }}">
                                            {{ $u->name }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Join: {{ $u->created_at->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($u->role_id == 1)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                                ADMINISTRASI
                                            </span>
                                        @elseif($u->role_id == 2)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800 border border-red-200">
                                                IT ADMIN
                                            </span>
                                        @elseif($u->role_id == 3)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                                OWNER
                                            </span>
                                        @elseif($u->role_id == 4)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800 border border-green-200">
                                                PETANI
                                            </span>
                                        @elseif($u->role_id == 5)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                                KARYAWAN
                                            </span>
                                        @endif

                                        @if ($u->position)
                                            <div class="pl-1 mt-1 text-xs capitalize text-slate-400">
                                                {{ $u->position }}</div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div
                                            class="px-2 py-1 font-mono text-xs border rounded bg-slate-100 w-fit border-slate-200 text-slate-600">
                                            @ {{ $u->username }}
                                        </div>
                                        @if ($u->email)
                                            <div class="text-[10px] text-slate-400 mt-1 truncate max-w-[150px]">
                                                {{ $u->email }}</div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            @if ($u->trashed())
                                                <form action="{{ route('super.users.restore', $u->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Kembalikan akses user ini?')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="p-1.5 bg-slate-200 hover:bg-slate-300 text-slate-600 rounded transition"
                                                        title="Restore User">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('super.users.edit', $u->id) }}"
                                                    class="p-1.5 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded transition"
                                                    title="Edit Data & Password">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                        </path>
                                                    </svg>
                                                </a>

                                                @if (Auth::id() !== $u->id)
                                                    <form action="{{ route('super.users.destroy', $u->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('⚠️ PERINGATAN: User akan diarsipkan dan tidak bisa login. Lanjutkan?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded transition"
                                                            title="Non-aktifkan / Arsip">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
