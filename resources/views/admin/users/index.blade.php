<x-layouts.app title="Manajemen Pengguna — LPPM Poliban">
    <h1 class="font-display mb-6 text-2xl font-bold md:text-3xl">Manajemen Pengguna</h1>

    <div class="overflow-x-auto rounded-xl border border-[#C2C7D1] bg-white">
        <table class="w-full min-w-[560px] text-left text-sm">
            <thead class="bg-[#F3F3F8] text-[#42474F]">
                <tr>
                    <th class="px-4 py-3 font-bold">Nama</th>
                    <th class="px-4 py-3 font-bold">Email</th>
                    <th class="px-4 py-3 font-bold">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EDEDF3]">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3 capitalize">{{ $user->role }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</x-layouts.app>
