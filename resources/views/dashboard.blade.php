<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- header -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-[#5A7DBD]">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 max-w-md">
                        Kelola tugas kamu dengan lebih mudah. Pantau progress dan selesaikan pekerjaan lebih cepat.
                    </p>
                </div>

                <div class="hidden md:block">
                    <img src="{{ asset('images/task.svg') }}" class="w-56 opacity-90">
                </div>
            </div>

            <!-- task -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <!-- open  -->
                <div class="bg-yellow-50 rounded-xl p-4 shadow-sm border border-yellow-100">
                    <h3 class="text-yellow-700 text-center text-xl font-bold mb-4">Open</h3>

                    @foreach($tasks->where('status','open') as $task)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4 hover:shadow-md transition">

                            <div class="flex justify-between items-start">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $task->title }}
                                </h4>

                                <span class="text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-700">
                                    Open
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                {{ \Illuminate\Support\Str::limit($task->description, 90) }}
                            </p>

                            @if($task->attachment)
                                <a href="{{ asset('storage/'.$task->attachment) }}"
                                   target="_blank"
                                   class="text-xs text-[#5A7DBD] hover:underline mt-2 inline-block">
                                    Lihat Lampiran
                                </a>
                            @endif

                            <form action="{{ route('task.status', $task->id) }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">

                                <button class="w-full px-3 py-2 text-sm bg-yellow-300 text-white rounded-lg 
                                    hover:bg-yellow-500 transition">
                                    Tandai Sedang Dikerjakan
                                </button>
                            </form>

                        </div>
                    @endforeach
                </div>

                <!-- in progress -->
                <div class="bg-blue-50 rounded-xl p-4 shadow-sm border border-blue-100">
                    <h3 class="text-blue-700 text-center text-xl font-bold mb-4">In Progress</h3>

                    @foreach($tasks->where('status','in_progress') as $task)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4 hover:shadow-md transition">

                            <div class="flex justify-between items-start">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $task->title }}
                                </h4>

                                <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-700">
                                    In Progress
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                {{ \Illuminate\Support\Str::limit($task->description, 90) }}
                            </p>

                            @if($task->attachment)
                                <a href="{{ asset('storage/'.$task->attachment) }}"
                                   target="_blank"
                                   class="text-xs text-[#5A7DBD] hover:underline mt-2 inline-block">
                                    Lihat Lampiran
                                </a>
                            @endif

                            <form action="{{ route('task.status', $task->id) }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="status" value="done">

                                <button class="w-full px-3 py-2 text-sm bg-blue-300 text-white rounded-lg 
                                    hover:bg-blue-500 transition">
                                    Tandai Selesai
                                </button>
                            </form>

                        </div>
                    @endforeach
                </div>

                <!-- done -->
                <div class="bg-green-50 rounded-xl p-4 shadow-sm border border-green-100">
                    <h3 class="text-green-700 text-center text-xl font-bold mb-4">Done</h3>

                    @foreach($tasks->where('status','done') as $task)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4 hover:shadow-md transition">

                            <div class="flex justify-between items-start">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $task->title }}
                                </h4>

                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-700">
                                    Done
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                {{ \Illuminate\Support\Str::limit($task->description, 90) }}
                            </p>

                            @if($task->attachment)
                            <a href="#"
                                onclick="openModal('{{ asset('storage/'.$task->attachment) }}')"
                                class="text-xs text-[#5A7DBD] hover:underline mt-2 inline-block">
                                Lihat Lampiran
                            </a>
                            @endif

                           <p class="mt-3 text-sm text-green-600 font-semibold text-center">
                                Tugas telah selesai
                           </p>    

                        </div>
                    @endforeach
                </div>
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