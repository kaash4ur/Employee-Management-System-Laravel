<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-white">
            Welcome Back
        </h2>

        <p class="mt-2 text-gray-400">
            Sign in to your EMS Pro account
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label
                for="email"
                :value="__('Email Address')" />

            <x-text-input
                id="email"
                class="block mt-2 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username" />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label
                for="password"
                :value="__('Password')" />

            <x-text-input
                id="password"
                class="block mt-2 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password" />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="mt-6">
            <label class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300">

                <span class="ml-2 text-gray-400">
                    Remember Me
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="mt-8">
            <button
    type="submit"
    class="w-full py-3 rounded-lg text-white font-semibold text-lg transition"
    style="background-color:#0d6efd;"
onmouseover="this.style.backgroundColor='#0b5ed7'"
onmouseout="this.style.backgroundColor='#0d6efd'">
    Log In
</button>
        </div>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div class="text-center mt-6 pb-2">
                <a href="{{ route('password.request') }}"
   style="color:#60a5fa;"
   class="text-sm hover:underline">
    Forgot your password?
</a>
            </div>
        @endif

    </form>

</x-guest-layout>