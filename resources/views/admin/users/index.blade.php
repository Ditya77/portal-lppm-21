<x-layouts.admin title="Manajemen Pengguna" active="users">
    <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Akses Khusus Admin</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Pengguna Portal</h2>
    </div>

    <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
        <table class="w-full text-left border-collapse">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Nama</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Email</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @foreach ($users as $user)
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">{{ $user->name }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md capitalize">
                                {{ $user->role }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $users->links() }}</div>
</x-layouts.admin>
