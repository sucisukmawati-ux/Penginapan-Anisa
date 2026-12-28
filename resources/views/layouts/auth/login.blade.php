<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            .auth-login-panel {
                --color-accent: #31584a;
                --color-accent-content: #31584a;
                --color-accent-foreground: #ffffff;
                color-scheme: light;
            }

            .auth-login-panel ui-field[data-flux-field]:has(input[data-flux-control]) {
                gap: 0.25rem;
            }

            .auth-login-panel ui-field[data-flux-field] > [data-flux-label] {
                font-size: 0.7rem;
                font-weight: 600;
                letter-spacing: 0.01em;
                color: #4d5a50;
            }

            .auth-login-panel input[data-flux-control] {
                min-height: 2.5rem;
                border-radius: 0.7rem;
                border: 1px solid #e3ddcd;
                background-color: #fbfaf7;
                padding-inline: 0.85rem;
                padding-block: 0.4rem;
                font-size: 0.75rem;
                color: #26332e;
                box-shadow: inset 0 1px 2px rgba(38, 51, 46, 0.03);
                transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
            }

            .auth-login-panel [data-flux-input] input[data-flux-control] {
                padding-inline-end: 2.4rem;
            }

            .auth-login-panel input[data-flux-control]::placeholder {
                color: #a3a69b;
            }

            .auth-login-panel input[data-flux-control]:focus {
                border-color: #31584a;
                background-color: #ffffff;
                box-shadow: 0 0 0 4px rgba(49, 88, 74, 0.12);
                outline: none;
            }

            .auth-login-panel input[data-flux-control][data-invalid] {
                border-color: #dc2626;
                box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
            }

            .auth-login-panel input:-webkit-autofill,
            .auth-login-panel input:-webkit-autofill:hover,
            .auth-login-panel input:-webkit-autofill:focus {
                -webkit-text-fill-color: #26332e;
                -webkit-box-shadow: 0 0 0 1000px #fbfaf7 inset;
                caret-color: #26332e;
                transition: background-color 9999s ease-in-out 0s;
            }

            .auth-login-panel [data-flux-input] > div.absolute {
                padding-inline-end: 0.85rem;
                color: #7c8478;
            }

            .auth-login-panel .auth-passkey-button {
                min-height: 2.5rem;
                border-radius: 0.7rem;
                border: 1px solid #e3ddcd;
                background-color: #ffffff;
                color: #26332e;
                font-size: 0.7rem;
                font-weight: 600;
                box-shadow: 0 1px 2px rgba(38, 51, 46, 0.04);
                transition: border-color 0.2s ease, background-color 0.2s ease;
            }

            .auth-login-panel .auth-passkey-button:hover {
                border-color: #cfc6b0;
                background-color: #faf8f2;
            }

            .auth-login-panel .relative.my-4 {
                margin-block: 0.5rem;
            }

            .auth-login-panel .relative.my-4 span {
                background-color: #ffffff;
                color: #939688;
                font-size: 0.5rem;
                font-weight: 600;
                letter-spacing: 0.16em;
            }
        </style>
    </head>
    <body class="font-sans min-h-screen bg-[#faf8f2] antialiased text-[#26332e]" style="--font-sans: 'Plus Jakarta Sans', sans-serif; --font-serif: 'Playfair Display', serif;">
        <div class="relative isolate flex min-h-svh items-center justify-center overflow-hidden p-3 sm:p-4 lg:p-5">
            <div aria-hidden="true" class="absolute -left-24 -top-24 -z-10 size-80 rounded-full bg-[#f5df8b]/35 blur-3xl"></div>
            <div aria-hidden="true" class="absolute -bottom-32 -right-20 -z-10 size-96 rounded-full bg-[#f8eab9]/45 blur-3xl"></div>
            <div aria-hidden="true" class="absolute left-1/2 top-1/2 -z-10 h-[75%] w-[75%] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#e9dfc8]/60"></div>

            <div class="grid w-full min-w-0 max-w-4xl overflow-hidden rounded-[1.5rem] border border-[#e9e1cf] bg-white shadow-2xl shadow-[#26332e]/10 lg:grid-cols-[1.04fr_0.96fr]">
                <aside class="relative flex min-w-0 flex-col justify-between gap-4 overflow-hidden bg-gradient-to-br from-[#26332e] via-[#223029] to-[#1b2822] p-4 text-white sm:p-5 lg:p-6">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-24 size-72 rounded-full bg-[#f0c943]/20 blur-3xl"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-16 size-72 rounded-full bg-[#c28a55]/20 blur-3xl"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>

                    <div class="relative flex items-center gap-3 font-medium">
                        <span class="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#e7c766]/40 bg-white/10 p-0.5 shadow-lg shadow-black/20">
                            <img src="{{ asset('images/logo_anisa.jpeg') }}" alt="Logo Penginapan Anisa" class="size-full rounded-full object-cover" />
                        </span>
                        <span class="flex flex-col gap-0.5">
                            <span class="text-sm font-semibold tracking-wide">Penginapan Anisa</span>
                            <span class="text-[8px] font-medium uppercase tracking-[0.2em] text-[#e7c766]/85">Istirahat dengan hangat</span>
                        </span>
                    </div>

                    <div class="relative">
                        <div class="overflow-hidden rounded-2xl border border-white/15 bg-white/5 p-1.5 shadow-2xl shadow-black/25">
                            <img
                                src="{{ asset('images/tampak_depan_login.png') }}"
                                alt="Tampak depan Penginapan Anisa"
                                class="h-auto w-full max-w-full rounded-xl object-cover transition-transform duration-700 ease-out hover:scale-[1.03]"
                            />
                        </div>

                        <div class="mt-3 hidden sm:block">
                            <div class="flex items-center gap-2.5">
                                <span class="h-px w-5 bg-[#e7c766]/70"></span>
                                <p class="text-[8px] font-semibold uppercase tracking-[0.2em] text-[#e7c766]">Penginapan Anisa</p>
                            </div>
                            <p class="mt-1.5 max-w-md font-serif text-lg font-medium leading-snug tracking-tight text-white sm:text-xl">
                                Istirahat hangat, suasana seperti rumah.
                            </p>
                            <div class="mt-2.5 flex flex-wrap gap-1.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.06] px-2 py-0.5 text-[8px] font-medium text-white/80">
                                    <span class="size-1 rounded-full bg-[#f0c943]"></span>
                                    Kamar Kipas Angin &amp; AC
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.06] px-2 py-0.5 text-[8px] font-medium text-white/80">
                                    <span class="size-1 rounded-full bg-[#e7c766]"></span>
                                    Reservasi Online
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="relative hidden items-center justify-between border-t border-white/10 pt-2 text-[8px] uppercase tracking-[0.14em] text-white/40 lg:flex">
                        <span>© {{ date('Y') }} Penginapan Anisa</span>
                        <span class="font-bold tracking-[0.2em] text-[#e7c766]/70">ANISA</span>
                    </div>
                </aside>

                <main class="auth-login-panel relative flex min-w-0 flex-col justify-center bg-white px-4 py-5 sm:px-7 sm:py-6 lg:px-10">
                    <div aria-hidden="true" class="pointer-events-none absolute right-0 top-0 size-24 rounded-bl-[3.5rem] bg-[#fbf6e7]"></div>
                    <div class="relative mx-auto flex w-full min-w-0 max-w-[330px] flex-col gap-3">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
