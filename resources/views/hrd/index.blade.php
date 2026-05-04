<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pegawai & Akun</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg text-sm font-semibold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg text-sm font-semibold">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Total</p><p class="text-2xl font-black">{{ $summary['total'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Pelanggan</p><p class="text-2xl font-black">{{ $summary['user'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Staff</p><p class="text-2xl font-black">{{ $summary['staff'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">HRD</p><p class="text-2xl font-black">{{ $summary['hrd'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Manager</p><p class="text-2xl font-black">{{ $summary['manager'] }}</p></div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Akun Baru</h3>
                <form method="POST" action="{{ route('hrd.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    @csrf
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama akun" class="rounded-md border-gray-300 text-sm" required>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email akun" class="rounded-md border-gray-300 text-sm" required>
                    <select name="role" class="rounded-md border-gray-300 text-sm" required>
                        @php
                            $roleOptions = auth()->user()->role === 'manager'
                                ? ['user' => 'User', 'staff' => 'Staff', 'hrd' => 'HRD', 'manager' => 'Manager']
                                : ['user' => 'User', 'staff' => 'Staff', 'hrd' => 'HRD'];
                        @endphp
                        @foreach($roleOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="password" placeholder="Password (opsional, default: password)" class="rounded-md border-gray-300 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                        Buat Akun
                    </button>
                </form>
                @if($errors->any())
                    <div class="mt-3 text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 border text-left">Nama Akun</th>
                                <th class="px-4 py-3 border text-left">Email</th>
                                <th class="px-4 py-3 border text-left">Role</th>
                                <th class="px-4 py-3 border text-left">Terdaftar</th>
                                <th class="px-4 py-3 border text-left">Aksi Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $item)
                                <tr>
                                    <td class="px-4 py-3 border font-semibold">{{ $item->name }}</td>
                                    <td class="px-4 py-3 border">{{ $item->email }}</td>
                                    <td class="px-4 py-3 border uppercase text-blue-600 font-bold">{{ $item->role }}</td>
                                    <td class="px-4 py-3 border">{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3 border">
                                        @php
                                            $isSelf = auth()->id() === $item->id;
                                            $isManagerTarget = $item->role === 'manager';
                                            $isManagerActor = auth()->user()->role === 'manager';
                                            $canEdit = ! $isSelf && ($isManagerActor || ! $isManagerTarget);
                                            $roleOptions = $isManagerActor
                                                ? ['user' => 'User', 'staff' => 'Staff', 'hrd' => 'HRD', 'manager' => 'Manager']
                                                : ['user' => 'User', 'staff' => 'Staff', 'hrd' => 'HRD'];
                                        @endphp

                                        @if($canEdit)
                                            <form method="POST" action="{{ route('hrd.role.update', $item) }}" class="flex gap-2 items-center">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="rounded-md border-gray-300 text-sm">
                                                    @foreach($roleOptions as $value => $label)
                                                        <option value="{{ $value }}" @selected($item->role === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="px-3 py-1 rounded-md bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                                    Simpan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500">Tidak dapat diubah</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center border text-gray-500">Belum ada data akun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
