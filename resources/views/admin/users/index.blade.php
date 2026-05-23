<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl tracking-tighter text-gray-900">Manajemen User</h2>
    </x-slot>

    <div x-data="{
        isEdit: false,
        formData: { id: '', name: '', email: '' },
    
        editUser(user) {
            this.isEdit = true;
            this.formData = { ...user };
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
    
        resetForm() {
            this.isEdit = false;
            this.formData = { id: '', name: '', email: '' };
        }
    }" class="py-6 sm:py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">

            {{-- SISI KIRI: FORM (TAMBAH / EDIT) --}}
            <div class="w-full lg:w-1/3 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8 sticky top-8">

                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-colors"
                        :class="isEdit ? 'bg-blue-50 text-blue-600' : 'bg-black text-white'">
                        <svg x-show="!isEdit" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <svg x-show="isEdit" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-black text-lg text-gray-900"
                            x-text="isEdit ? 'Edit Data User' : 'Tambah User Baru'"></h3>
                        <p class="text-[10px] font-bold text-gray-400"
                            x-text="isEdit ? 'Perbarui informasi pelanggan.' : 'Buat akun pelanggan baru.'"></p>
                    </div>
                </div>

                <form :action="isEdit ? '/admin/users/' + formData.id : '{{ route('admin.users.store') }}'"
                    method="POST" class="space-y-4">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Nama
                            Lengkap</label>
                        <input type="text" name="name" x-model="formData.name"
                            class="w-full bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-black focus:border-black transition"
                            required>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Alamat
                            Email</label>
                        <input type="email" name="email" x-model="formData.email"
                            class="w-full bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-black focus:border-black transition"
                            required>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                        <input type="password" name="password"
                            class="w-full bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-black focus:border-black transition"
                            :placeholder="isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter'"
                            :required="!isEdit">
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-3">
                        <button type="button" x-show="isEdit" @click="resetForm()"
                            class="w-full sm:w-1/3 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-xs hover:bg-gray-200 transition">
                            BATAL
                        </button>
                        <button type="submit"
                            class="w-full py-3 bg-black text-white rounded-xl font-black text-xs hover:bg-gray-800 shadow-lg shadow-black/20 transition flex-1">
                            <span x-text="isEdit ? 'SIMPAN PERUBAHAN' : 'BUAT AKUN'"></span>
                        </button>
                    </div>
                </form>
            </div>


            {{-- SISI KANAN: DAFTAR USER + SEARCH BAR --}}
            <div
                class="w-full lg:w-2/3 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">

                {{-- HEADER & FORM PENCARIAN --}}
                <div
                    class="p-5 sm:p-6 border-b border-gray-50 bg-gray-50/30 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="font-black text-lg text-gray-900">Daftar Customer</h3>
                        <span
                            class="inline-block mt-1 text-[10px] bg-white border border-gray-200 px-2.5 py-0.5 rounded-full font-bold text-gray-500 shadow-sm">
                            {{ $users->total() }} Akun
                        </span>
                    </div>

                    {{-- Form Input Pencarian --}}
                    <form action="{{ route('admin.users.index') }}" method="GET"
                        class="w-full sm:w-64 relative flex items-center">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau email..."
                            class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-black focus:border-black transition shadow-sm placeholder:text-gray-300">
                        <div class="absolute left-3.5 pointer-events-none text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        @if (request('search'))
                            <a href="{{ route('admin.users.index') }}"
                                class="absolute right-3 text-gray-400 hover:text-black text-xs font-bold uppercase tracking-wider">Clear</a>
                        @endif
                    </form>
                </div>

                {{-- Tampilan Desktop (Tabel) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead
                            class="bg-white text-[10px] uppercase tracking-widest text-gray-400 font-black border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4">Informasi User</th>
                                <th class="px-6 py-4">Terdaftar</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <p class="font-black text-gray-900 group-hover:text-blue-600 transition">
                                            {{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 font-medium mt-0.5">{{ $user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-xs font-bold text-gray-400">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center justify-end gap-2 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                @click="editUser({ id: {{ $user->id }}, name: '{{ addslashes($user->name) }}', email: '{{ addslashes($user->email) }}' })"
                                                class="px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg text-[10px] font-black transition">
                                                EDIT
                                            </button>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus user ini secara permanen?')">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-[10px] font-black transition">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center text-gray-400 font-bold text-sm">
                                        Tidak ada data customer yang cocok dengan pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan Mobile (Card List) --}}
                <div class="md:hidden flex flex-col divide-y divide-gray-50">
                    @forelse($users as $user)
                        <div class="p-4 flex flex-col gap-3">
                            <div>
                                <p class="font-black text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                            <div class="flex gap-2 border-t border-gray-50 pt-3">
                                <button
                                    @click="editUser({ id: {{ $user->id }}, name: '{{ addslashes($user->name) }}', email: '{{ addslashes($user->email) }}' })"
                                    class="flex-1 py-2 bg-gray-50 border border-gray-100 text-gray-700 hover:bg-gray-100 rounded-lg text-[10px] font-black transition text-center">
                                    EDIT
                                </button>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    class="flex-1" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="w-full py-2 bg-red-50 border border-red-100 text-red-600 hover:bg-red-100 rounded-lg text-[10px] font-black transition text-center">
                                        HAPUS
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-gray-400 font-bold text-xs">
                            Tidak ada data customer yang cocok dengan pencarian.
                        </div>
                    @endforelse
                </div>

                {{-- PAGINATION LINK (Dengan Query String Append) --}}
                @if ($users->hasPages())
                    <div class="p-4 border-t border-gray-50 bg-gray-50/30">
                        {{-- appends() menjaga parameter ?search=... tetap ikut saat ganti page --}}
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
