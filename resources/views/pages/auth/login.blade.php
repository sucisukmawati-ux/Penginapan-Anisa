<x-layouts::auth.login :title="__('Log in')">
    <div class="flex flex-col gap-2.5">
        <div class="flex w-full flex-col gap-1 text-center">
            <p class="text-[8px] font-bold uppercase tracking-[0.2em] text-[#b38a3a]">{{ __('Selamat datang kembali') }}</p>
            <h1 class="font-serif text-[1.45rem] font-medium leading-[1.12] tracking-tight text-[#26332e] sm:text-[1.65rem]">{{ __('Masuk ke akun Anda') }}</h1>
            <p class="mx-auto max-w-sm text-[11px] leading-relaxed text-[#7a8075] sm:text-xs">{{ __('Masukkan email dan kata sandi untuk melanjutkan.') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <a href="{{ route('auth.google') }}" class="flex min-h-10 w-full items-center justify-center gap-2.5 rounded-[0.7rem] border border-[#e3ddcd] bg-white px-3 text-[11px] font-semibold text-[#26332e] shadow-[0_1px_2px_rgba(38,51,46,0.04)] transition hover:border-[#cfc6b0] hover:bg-[#faf8f2]">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" transform="translate(0 4)" />
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 38.02 46.98 31.84 46.98 24.55z" />
                <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z" transform="translate(0 4)" />
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.14 1.45-4.89 2.3-8.18 2.3-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" transform="translate(0 -4)" />
            </svg>
            {{ __('Masuk dengan Google') }}
        </a>

        {{-- @chisel-passkeys --}}
        <x-passkey-verify separator="Atau masuk dengan email" />
        {{-- @end-chisel-passkeys --}}

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-2.5">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Alamat email')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@email.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Kata sandi')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Masukkan kata sandi')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-[11px] font-semibold end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Lupa kata sandi?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <flux:checkbox name="remember" :label="__('Ingat saya')" :checked="old('remember')" />
            </div>

            <flux:button variant="primary" type="submit" class="w-full !min-h-10 !rounded-[0.7rem] !border-[#e1b82e] !bg-gradient-to-b !from-[#f4d257] !to-[#ecc038] !py-1.5 !text-xs !font-bold !tracking-wide !text-[#342d1e] shadow-md shadow-[#c69c20]/25 transition hover:!border-[#d2a72c] hover:!from-[#f7d96c] hover:!to-[#f0c943] active:!translate-y-px" data-test="login-button">
                {{ __('Masuk') }}
            </flux:button>
        </form>

        {{-- @chisel-registration --}}
        <div class="space-x-1 text-center text-[11px] text-[#7a8075] rtl:space-x-reverse">
            <span>{{ __('Belum punya akun?') }}</span>
            <flux:link :href="route('register')" wire:navigate class="font-semibold">{{ __('Daftar sebagai tamu') }}</flux:link>
        </div>
        {{-- @end-chisel-registration --}}
    </div>
</x-layouts::auth.login>
