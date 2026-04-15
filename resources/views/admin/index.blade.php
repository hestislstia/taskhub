<x-app-layout>
    <div class="py-3">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- header -->
            <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-[#5A7DBD]">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 max-w-md">
                        Kelola tugas kamu dengan lebih mudah. Pantau progress dan selesaikan pekerjaan lebih cepat.
                    </p>

                    <a href="{{ route('admin.task.add') }}" 
                       class="mt-4 inline-block px-5 py-2.5 bg-[#5A7DBD] text-white rounded-3xl 
                              font-semibold tracking-wide
                              border border-[#5A7DBD] 
                              shadow-sm
                              hover:bg-transparent hover:text-[#5A7DBD] 
                              hover:shadow-md
                              transition-all duration-300 ease-in-out
                              active:scale-95">
                        Tambah Tugas
                    </a>
                </div>

                <div class="hidden md:block">
                    <img src="{{ asset('images/task.svg') }}" 
                         class="w-60 opacity-90 drop-shadow-2xl">
                </div>
            </div>

            <!-- dashboard -->
            <div class="grid grid-cols-1 mt-6 md:grid-cols-3 gap-6 justify-items-center">
                <!-- user -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">Pengguna</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{$users}}</h3>
                    </div>
                    <img src="{{ asset('images/user.svg') }}" 
                        alt="user icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>

                <!-- admin -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">Admin</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{$admins}}</h3>
                    </div>
                    <img src="{{ asset('images/admin.svg') }}" 
                        alt="admin icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>

                <!-- all task -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">Semua Tugas</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{$totalTasks}}</h3>
                    </div>
                    <img src="{{ asset('images/task-icon.svg') }}" 
                        alt="task icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>

                <!-- open -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">Open</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{ $openTasks }}</h3>
                    </div>
                    <img src="{{ asset('images/open.svg') }}" 
                        alt="open icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>

                <!-- in progres -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">In Progress</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{ $inProgressTasks }}</h3>
                    </div>
                    <img src="{{ asset('images/progress.svg') }}" 
                        alt="progress icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>

                <!-- done -->
                <div class="bg-white p-6 w-full rounded-2xl shadow flex items-center justify-between">
                    <div>
                        <p class="text-xl font-bold text-[#5A7DBD]">Done</p>
                        <h3 class="text-lg font-semibold text-[#5A7DBD]">{{ $doneTasks }}</h3>
                    </div>
                    <img src="{{ asset('images/done.svg') }}" 
                        alt="done icon" 
                        class="opacity-90 drop-shadow-2xl w-20 h-20">
                </div>
            </div>

            <!-- task list -->
            <div class="mt-6 overflow-x-auto bg-white shadow-sm rounded-xl">
                <table class="min-w-full text-sm">
                    <!-- header -->
                    <thead class="bg-[#5A7DBD] text-white uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Deskripsi</th>
                            <th class="px-4 py-3 text-left">Pemilik Tugas</th>
                            <th class="px-4 py-3 text-left">Tenggat Waktu</th>
                            <th class="px-4 py-3 text-left">File</th>
                            <th class="px-4 py-3 text-left">Status</th>
                        </tr>
                    </thead>

                    <!-- body -->
                    <tbody class="divide-y">
                        @forelse ($tasks as $task)
                            <tr class="hover:bg-blue-50 transition">

                                
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $tasks->firstItem() + $loop->index }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-600">
                                    {{ $task->title }}
                                </td>

                                <td class="px-4 py-3 text-gray-600 max-w-xs truncate">
                                    {{ \Str::limit($task->description, 100) }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $task->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    @if($task->attachment && Storage::disk('public')->exists($task->attachment))
                                    <a href="#"
                                        onclick="openModal('{{ asset('storage/'.$task->attachment) }}')"
                                        class="text-xs text-[#5A7DBD] hover:underline mt-2 inline-block">
                                        Lihat Lampiran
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

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-6 text-gray-400">
                                    Tidak ada data tugas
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

<script>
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