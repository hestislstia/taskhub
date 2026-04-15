<x-app-layout>
    <div class="py-3">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- header -->
            <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-[#5A7DBD]">
                        Daftar Semua Tugas
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 max-w-md">
                        Pantau dan kelola semua tugas yang tersedia.
                    </p>

                    <a href="{{ route('admin.task.add') }}" 
                       class="mt-4 inline-block px-5 py-2.5 bg-[#5A7DBD] text-white rounded-3xl 
                              font-semibold tracking-wide border border-[#5A7DBD] shadow-sm
                              hover:bg-transparent hover:text-[#5A7DBD] hover:shadow-md
                              transition-all duration-300 ease-in-out active:scale-95">
                        Tambah Tugas
                    </a>
                </div>

                <div class="hidden md:block">
                    <img src="{{ asset('images/task.svg') }}" 
                         class="w-60 opacity-90 drop-shadow-2xl">
                </div>
            </div>

            <!-- table -->
            <div class="mt-6 overflow-x-auto bg-white shadow-sm rounded-xl">
                <table class="min-w-full text-sm">
                    
                    <!-- table header -->
                    <thead class="bg-[#5A7DBD] text-white uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Tugas</th>
                            <th class="px-4 py-3 text-left">Deskripsi</th>
                            <th class="px-4 py-3 text-left">Pemilik</th>
                            <th class="px-4 py-3 text-left">Tenggat Waktu</th>
                            <th class="px-4 py-3 text-left">Lampiran</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <!-- table body -->
                    <tbody class="divide-y">
                        @forelse ($tasks as $task)
                            <tr class="hover:bg-blue-50 transition">

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $tasks->firstItem() + $loop->index }}
                                </td>

                                <td class="px-4 py-3 text-gray-700 font-medium">
                                    {{ $task->title }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ \Str::limit($task->description, 100) }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $task->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $task->due_date 
                                        ? \Carbon\Carbon::parse($task->due_date)->translatedFormat('d M Y') : '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    @if($task->attachment && Storage::disk('public')->exists($task->attachment))
                                        <a href="#"
                                            onclick="openModal('{{ asset('storage/'.$task->attachment) }}')"
                                            class="text-xs text-[#5A7DBD] hover:underline mt-2 inline-block">
                                            Lihat Lampiran
                                        </a>
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @php
                                        $statusClass = [
                                            'open' => 'bg-yellow-100 text-yellow-700',
                                            'in_progress' => 'bg-blue-100 text-blue-700',
                                            'done' => 'bg-green-100 text-green-700',
                                        ];
                                    @endphp

                                    <span class="px-3 py-1 text-xs rounded-full {{ $statusClass[$task->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 flex gap-2">
                                    <a href="{{ route('admin.task.edit', $task->id) }}" 
                                       class="px-3 py-1 text-xs bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.task.delete', $task->id) }}"
                                          method="POST"
                                          class="form-delete inline-block">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <p class="mt-2">Tidak ada data tugas</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- pagination -->
            <div class="mt-4">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>

    <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-4 max-w-3xl w-full relative">

        <button onclick="closeModal()" class="absolute top-2 right-3 text-gray-600 hover:text-red-500 transition">
            <svg xmlns="http://www.w3.org/2000/svg" 
                class="w-6 h-6" 
                fill="none" 
                viewBox="0 0 24 24" 
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

            <!-- isi preview -->
            <div id="previewContent" class="mt-4 text-center"></div>

        </div>
    </div>
</x-app-layout>

<!-- sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('click', function(e) {
        let btn = e.target.closest('.form-delete button');
        if (!btn) return;

        e.preventDefault();

        let form = btn.closest('form');

        Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Data tugas ini akan dihapus!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Iya, hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                btn.disabled = true;
                form.submit();
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
    function openModal(fileUrl) {
        const modal = document.getElementById('previewModal');
        const content = document.getElementById('previewContent');

        let ext = fileUrl.split('.').pop().toLowerCase();

        if (['jpg','jpeg','png'].includes(ext)) {
            content.innerHTML = `<img src="${fileUrl}" class="max-h-[70vh] mx-auto rounded-lg">`;
        } 
        else if (ext === 'pdf') {
            content.innerHTML = `<iframe src="${fileUrl}" class="w-full h-[70vh]"></iframe>`;
        } 
        else {
            content.innerHTML = `
                <p class="text-gray-600">Preview tidak tersedia</p>
                <a href="${fileUrl}" target="_blank" class="text-blue-500 underline">
                    Download file
                </a>
            `;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        document.getElementById('previewModal').classList.add('hidden');
    }

    // 🔥 INI YANG PENTING
    window.openModal = openModal;
    window.closeModal = closeModal;

    // klik luar modal
    const modal = document.getElementById('previewModal');
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    });
</script>