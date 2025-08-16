<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Log In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-green-100 flex items-center justify-center min-h-screen min-w-screen">

    <div class="max-w-[200rem] bg-white  overflow-hidden shadow-lg flex w-full max-w-6xl h-screen">
        <!-- Kiri -->
        <div class="w-1/2 bg-[#0d1324] flex items-center justify-center relative rounded-tr-[900px]">
            <img src="{{ asset('img/LogoDev.png') }}" alt="Logo" class="w-64 h-auto -ml-24" />
        </div>

        <!-- Kanan -->
        <div class="w-1/2 p-10 flex flex-col justify-center min-h-[500px] rounded-bl-3xl rounded-tr-[999px]">
            <h2 class="text-2xl font-bold text-center mb-8 flex items-center justify-center">
                <i data-feather="lock" class="w-5 h-5 mr-2"></i> Log In
            </h2>

            @if ($errors->any())
                <div class="mb-4 text-red-600 text-sm bg-red-100 p-2 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Username / Email -->
                <div>
                    <label class="block text-sm mb-1">Username/Email</label>
                    <input type="text" name="email"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500"
                        placeholder="Email atau Username" value="{{ old('email') }}" required />
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="w-full border border-gray-300 rounded-xl px-3 py-2 pr-10 focus:ring-2 focus:ring-blue-500"
                            placeholder="••••••••" required />
                        <button type="button" class="absolute inset-y-0 right-3 flex items-center text-gray-500"
                            onclick="togglePassword()">
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="remember" class="rounded border-gray-300" />
                        <span>Ingat Saya</span>
                    </label>
                    <a href="/reset-password" class="text-red-500 hover:underline">Reset</a>
                </div>

                <!-- Tombol Login -->
                <button type="submit"
                    class="w-full bg-[#0d1324] hover:bg-[#1a2338] text-white py-2 rounded-2xl font-semibold">
                    Login
                </button>
            </form>
        </div>
    </div>

    <script>
        feather.replace();

        function togglePassword() {
            const input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>

</html>
