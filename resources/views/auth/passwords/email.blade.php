<head>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 overflow-hidden">

    <img src="{{ asset('frontend/images/car_background3.jpg') }}" alt="Car Background"
         class="absolute inset-0 w-full h-full object-cover object-center z-0 filter brightness-75">

    <div class="absolute inset-0 bg-black opacity-40 z-10"></div>

    {{-- Form Reset Password --}}
    <div class="relative z-20 bg-white bg-opacity-70 backdrop-blur-custom p-8 sm:p-10 lg:p-12 rounded-xl shadow-2xl w-full max-w-md mx-auto transform transition-all duration-300 scale-95 md:scale-100">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3 text-center">
            Lupa Kata Sandi?
        </h2>
        <p class="text-gray-700 text-lg sm:text-xl mb-8 text-center font-medium">
            {{ __('Masukkan alamat email Anda untuk mendapatkan tautan setel ulang kata sandi.') }}
        </p>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-center text-sm" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            {{-- Input Email --}}
            <div class="relative">
                <input type="email" name="email"
                    class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent text-gray-800 placeholder-gray-500 bg-white bg-opacity-75 @error('email') border-red-500 ring-red-200 @enderror"
                    placeholder="Email" required autofocus>
                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-600">
                    <i class="fas fa-envelope"></i>
                </span>
                @error('email')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol Kirim Tautan Reset --}}
            <div class="col-12 text-center mt-6">
                <button type="submit"
                        class="w-full px-10 py-3 bg-gray-800 text-white font-semibold rounded-full shadow-lg hover:bg-gray-900 transition duration-300 ease-in-out transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-75 text-lg">
                    {{ __('Kirim Tautan Setel Ulang Kata Sandi') }}
                </button>
            </div>
        </form>

        {{-- Tautan kembali ke halaman login --}}
        <div class="mt-8 text-center">
            <p class="text-gray-700">
                <a href="{{ route('login') }}"
                    class="text-gray-700 hover:text-gray-900 font-medium transition duration-300">
                    {{ __('Kembali ke Login') }}
                </a>
            </p>
        </div>
    </div>
</div>
