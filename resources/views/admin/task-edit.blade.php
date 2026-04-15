<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto">

            <!-- header -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-[#5A7DBD]">
                    Edit Tugas
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Isi data tugas dengan lengkap dan benar
                </p>
            </div>

            <!-- form -->
            <form action="{{ route('admin.task.update', $task->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white p-8 rounded-2xl shadow-md">

                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- title -->
                    <div>
                        <label class="text-sm text-gray-600">Nama Tugas</label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $task->title) }}"
                               required
                               class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">

                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- user -->
                    <div>
                        <label class="text-sm text-gray-600">Pemilik Tugas</label>

                        <select name="user_id"
                                required
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">

                            <option value="">Pilih</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $task->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('user_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- deadline -->
                    <div>
                        <label class="text-sm text-gray-600">Tenggat Waktu</label>

                        <input type="datetime-local"
                               name="due_date"
                               value="{{ old('due_date', optional($task->due_date)->format('Y-m-d\TH:i')) }}"
                               required
                               class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">

                        @error('due_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- status -->
                    <div>
                        <label class="text-sm text-gray-600">Status Tugas</label>

                        <select name="status"
                                required
                                class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">

                            <option value="open" {{ old('status', $task->status) == 'open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>
                                Done
                            </option>

                        </select>

                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- description -->
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600">Deskripsi</label>

                        <textarea name="description"
                                  rows="4"
                                  required
                                  class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                         focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- file -->
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600">Lampiran</label>

                        <input type="file"
                               name="attachment"
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx"
                               onchange="previewFile(event)"
                               class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-[#5A7DBD]">

                        <p class="text-xs text-gray-400 mt-1">
                            Format: PDF, JPG, PNG, DOC, XLS (Max: 2MB)
                        </p>

                        <p id="file-name" class="text-sm text-gray-600 mt-1"></p>

                        @error('attachment')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- button -->
                <div class="flex justify-end gap-3 mt-8">
                    <a href="{{ route('admin.tasks') }}"
                       class="px-5 py-2 bg-white text-[#5A7DBD] rounded-lg font-semibold
                              shadow-sm border border-[#5A7DBD]
                              hover:bg-[#5A7DBD] hover:text-white
                              transition-all duration-300">

                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-2 bg-[#5A7DBD] text-white rounded-lg font-semibold
                                   border border-[#5A7DBD]
                                   hover:bg-transparent hover:text-[#5A7DBD]
                                   transition-all duration-300">

                        Simpan
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>