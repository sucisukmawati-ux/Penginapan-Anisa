<x-layouts::auth.login :title="__('Register')">
    <div class="flex flex-col gap-2.5">
        <div class="flex w-full flex-col gap-1 text-center">
            <p class="text-[8px] font-bold uppercase tracking-[0.2em] text-[#b38a3a]">{{ __('Mulai menginap') }}</p>
            <h1 class="font-serif text-[1.45rem] font-medium leading-[1.12] tracking-tight text-[#26332e] sm:text-[1.65rem]">{{ __('Daftar akun tamu') }}</h1>
            <p class="mx-auto max-w-sm text-[11px] leading-relaxed text-[#7a8075] sm:text-xs">{{ __('Buat akun untuk memesan kamar dan melihat reservasi Anda.') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-2.5">
            @csrf
            <flux:input
                name="name"
                :label="__('Nama lengkap')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Nama lengkap')"
            />

            <flux:input
                name="email"
                :label="__('Alamat email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="nama@email.com"
            />

            <flux:input
                name="phone"
                :label="__('Nomor WhatsApp (opsional)')"
                :value="old('phone')"
                type="tel"
                autocomplete="tel"
                placeholder="08xxxxxxxxxx"
            />

            <flux:input
                name="password"
                :label="__('Kata sandi')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Minimal 8 karakter')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:input
                name="password_confirmation"
                :label="__('Ulangi kata sandi')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Ulangi kata sandi')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:button type="submit" variant="primary" class="mt-0.5 w-full !min-h-10 !rounded-[0.7rem] !border-[#e1b82e] !bg-gradient-to-b !from-[#f4d257] !to-[#ecc038] !py-1.5 !text-xs !font-bold !tracking-wide !text-[#342d1e] shadow-md shadow-[#c69c20]/25 transition hover:!border-[#d2a72c] hover:!from-[#f7d96c] hover:!to-[#f0c943] active:!translate-y-px" data-test="register-user-button">
                {{ __('Daftar') }}
            </flux:button>
        </form>

        <div class="space-x-1 text-center text-[11px] text-[#7a8075] rtl:space-x-reverse">
            <span>{{ __('Sudah punya akun?') }}</span>
            <flux:link :href="route('login')" wire:navigate class="font-semibold">{{ __('Masuk') }}</flux:link>
        </div>
    </div>
</x-layouts::auth.login>
