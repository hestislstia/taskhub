<x-guest-layout>
    <div class="min-h-screen py-10 flex items-center justify-center bg-white">
        <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2">

            <!-- LEFT -->
            <div class="hidden md:flex flex-col justify-center bg-gradient-to-b from-[#5A7DBD] to-[#648ecd] text-white p-6">
                <h1 class="text-2xl font-bold mb-3">Satu Klik Untuk Mengatur Tugas Anda</h1>
                <p class="opacity-80 mb-4 text-sm">
                    TaskFlow bekerja untuk Anda 24/7 dan memastikan pekerjaan Anda terus berjalan lancar.
                </p>

                <img src="{{ asset('images/Task-bro.svg') }}" class="w-full max-w-xs mx-auto opacity-60 drop-shadow-lg">
            </div>

            <!-- RIGHT -->
            <div class="p-6">
                <h2 class="text-2xl text-center font-bold mb-4 text-gray-800">Daftar</h2>

                <form action="{{ route('register') }}" method="post">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Nama')" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="text" name="name" required />
                    </div>

                    <div class="mt-3">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="email" name="email" required />
                    </div>

                    <div class="mt-3">
                        <x-input-label for="password" :value="__('Kata Sandi')" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="password" name="password" required />
                    </div>

                    <div class="mt-3">
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="password" name="password_confirmation" required />
                    </div>

                    <!-- BUTTON -->
                    <div class="mt-5">
                        <button type="submit"
                        class="w-full bg-[#5A7DBD] text-white py-2 rounded-lg 
                            border border-[#5A7DBD] 
                            hover:bg-transparent hover:text-[#5A7DBD] 
                            transition duration-200 ease-in-out
                            hover:shadow-md active:scale-95">
                            Daftar
                        </button>
                    </div>

                    <!-- LINK LOGIN -->
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-[#5A7DBD] hover:underline">
                            Masuk
                        </a>
                    </p>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>