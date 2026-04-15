<x-guest-layout>
    <div class="min-h-screen py-10 flex items-center justify-center bg-white">
        <div class="w-full max-w-4xl max-h-[500px] bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

            <!-- LEFT -->
            <div class="hidden md:flex flex-col justify-center bg-gradient-to-b from-[#5A7DBD] to-[#648ecd] text-white p-6">
                <h1 class="text-3xl font-bold mb-3">Satu Klik untuk Mengatur Tugas Anda</h1>
                <p class="opacity-100 mb-4 text-sm">
                    TaskFlow bekerja untuk Anda 24/7 dan memastikan pekerjaan Anda terus berjalan lancar.
                </p>

                <img src="{{ asset('images/Task-bro.svg') }}" class="w-full max-w-xs mx-auto opacity-70 drop-shadow-lg">
            </div>

            <!-- RIGHT -->
            <div class="p-6">
                <h2 class="text-2xl text-center font-bold mb-4 text-gray-800">Login</h2>

                <x-auth-session-status class="mb-3" :status="session('status')" />

                <form action="{{ route('login') }}" method="post">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="email" name="email" required />
                    </div>

                    <div class="mt-3">
                        <x-input-label for="password" :value="__('Kata Sandi')" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-[#5A7DBD] focus:ring-[#5A7DBD]" type="password" name="password" required />
                    </div>

                    <div class="mt-4">
                        <button type="submit"
                        class="w-full bg-[#5A7DBD] text-white py-2 rounded-lg 
                            border border-[#5A7DBD] 
                            hover:bg-transparent hover:text-[#5A7DBD] 
                            transition duration-200 ease-in-out
                            hover:shadow-md active:scale-95">
                            Masuk
                        </button>
                    </div>

                    <p class="text-sm text-gray-600 mt-3 text-center">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-[#5A7DBD] hover:underline">
                            Daftar
                        </a>
                    </p>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>