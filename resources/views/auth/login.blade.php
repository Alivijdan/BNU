<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ config('app.name', 'BNU System') }}</title>

  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-4">
                <svg class="h-12 w-12 text-blue-800 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.5a12.083 12.083 0 01-12-3.922L12 14z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7" />
                </svg>
                <h1 class="text-2xl font-bold text-gray-900">BNU</h1>
            </div>
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Faculty Appraisal System</h2>
            <p class="text-gray-600">Beaconhouse National University</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-600 text-sm mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.dashboard') }}" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                    placeholder="Enter your email"
                    required
                />
                @error('email')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                    placeholder="Enter your password"
                    required
                />
                @error('password')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-blue-800 hover:bg-blue-900 text-white font-semibold py-3 px-4 rounded-lg transition-colors flex items-center justify-center"
            >
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v4m-1 4v6a2 2 0 01-2 2h-6m-4-4l4-4-4-4m4 4H3" />
                </svg>
                Sign In
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Demo Accounts:</h3>

            <div class="space-y-2">
                @php
                    $demoAccounts = [
                        ['email' => 'admin@bnu.edu.pk', 'role' => 'Admin'],
                        ['email' => 'hr@bnu.edu.pk', 'role' => 'HR Manager'],
                        ['email' => 'faculty@bnu.edu.pk', 'role' => 'Faculty'],
                        ['email' => 'hod@bnu.edu.pk', 'role' => 'Head of Department'],
                        ['email' => 'dean@bnu.edu.pk', 'role' => 'Dean'],
                        ['email' => 'qa@bnu.edu.pk', 'role' => 'Quality Assurance'],
                        ['email' => 'finance@bnu.edu.pk', 'role' => 'Financial Officer'],
                    ];
                @endphp

                @foreach($demoAccounts as $account)
                    <button
                        type="button"
                        onclick="fillDemo('{{ $account['email'] }}')"
                        class="w-full text-left px-3 py-2 bg-gray-50 hover:bg-gray-100 rounded-lg text-sm transition-colors"
                    >
                        <div class="font-medium text-gray-900">{{ $account['role'] }}</div>
                        <div class="text-gray-600">{{ $account['email'] }}</div>
                    </button>
                @endforeach
                <p class="text-xs text-gray-500 mt-3">Password for all demo accounts: password123</p>
            </div>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
</body>
</html>
