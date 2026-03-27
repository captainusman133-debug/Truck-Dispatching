<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Registration – {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .form-input:focus { outline: none; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.4); }
        .form-select:focus { outline: none; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.4); }
    </style>
</head>
<body class="min-h-screen bg-slate-100 antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center py-8 px-4">
        <div class="w-full max-w-md">
            {{-- Success message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 px-8 py-6">
                    <h1 class="text-xl font-bold text-white tracking-tight">Create your account</h1>
                    <p class="mt-1 text-indigo-100 text-sm">Fill in your details to register.</p>
                </div>

                <form action="" method="post" class="p-8 space-y-6">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Full name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="e.g. John Doe"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 placeholder-slate-400 transition focus:border-indigo-500"
                            required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email address <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="you@example.com"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 placeholder-slate-400 transition focus:border-indigo-500"
                            required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                        <input type="password" id="password" name="password"
                            placeholder="At least 8 characters"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 placeholder-slate-400 transition focus:border-indigo-500"
                            required minlength="8">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password confirmation --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Confirm password <span class="text-red-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Repeat your password"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 placeholder-slate-400 transition focus:border-indigo-500"
                            required minlength="8">
                    </div>

                    {{-- Country --}}
                    <div>
                        <label for="country" class="block text-sm font-medium text-slate-700 mb-1.5">Country <span class="text-red-500">*</span></label>
                        <select id="country" name="country" required
                            class="form-select w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 transition focus:border-indigo-500">
                            <option value="">Select country</option>
                            <option value="usa" {{ old('country') === 'usa' ? 'selected' : '' }}>USA</option>
                            <option value="canada" {{ old('country') === 'canada' ? 'selected' : '' }}>Canada</option>
                            <option value="uk" {{ old('country') === 'uk' ? 'selected' : '' }}>UK</option>
                            <option value="australia" {{ old('country') === 'australia' ? 'selected' : '' }}>Australia</option>
                            <option value="india" {{ old('country') === 'india' ? 'selected' : '' }}>India</option>
                            <option value="germany" {{ old('country') === 'germany' ? 'selected' : '' }}>Germany</option>
                            <option value="france" {{ old('country') === 'france' ? 'selected' : '' }}>France</option>
                        </select>
                        @error('country')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Phone number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            placeholder="e.g. +1 234 567 8900"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 placeholder-slate-400 transition focus:border-indigo-500">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date of birth --}}
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-slate-700 mb-1.5">Date of birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                            class="form-input w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 transition focus:border-indigo-500">
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Gender</label>
                        <div class="flex gap-4">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="gender" value="male" {{ old('gender') === 'male' ? 'checked' : '' }}
                                    class="rounded-full border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-slate-700">Male</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="gender" value="female" {{ old('gender') === 'female' ? 'checked' : '' }}
                                    class="rounded-full border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-slate-700">Female</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="gender" value="other" {{ old('gender') === 'other' ? 'checked' : '' }}
                                    class="rounded-full border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-slate-700">Other</span>
                            </label>
                        </div>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms and Conditions --}}
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }}
                                class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                required>
                            <span class="text-sm text-slate-700">
                                I agree to the <a href="{{ url('/terms') }}" target="_blank" class="font-medium text-indigo-600 hover:text-indigo-700 underline">Terms and Conditions</a> and <a href="{{ url('/privacy') }}" target="_blank" class="font-medium text-indigo-600 hover:text-indigo-700 underline">Privacy Policy</a> <span class="text-red-500">*</span>
                            </span>
                        </label>
                        @error('terms')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white shadow-md shadow-indigo-500/30 transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Register
                        </button>
                        <a href="{{ route('home') }}"
                            class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-3 font-medium text-slate-700 text-center transition hover:bg-slate-50 focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            Back to Home
                        </a>
                    </div>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                Already have an account? <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Go to Home</a>
            </p>
        </div>
    </div>
</body>
</html>
