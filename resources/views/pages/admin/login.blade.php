<x-layouts.app
    title="Admin Sign In | DAS KAPITAL LIMITED"
    description="Sign in to manage DAS KAPITAL LIMITED website leads, insights, services, and SEO settings."
    robots="noindex, nofollow"
>
    <section class="py-20">
        <div class="mx-auto max-w-md px-4">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm sm:p-8 dark:border-zinc-800 dark:bg-zinc-900/90">
                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-teal-deep dark:text-brand-teal">
                    DAS KAPITAL LIMITED &middot; Backend
                </span>
                <h1 class="mt-2 font-serif text-2xl font-medium text-brand-navy dark:text-white">
                    Admin Sign In
                </h1>
                <p class="mt-1 text-xs text-slate-600 dark:text-zinc-400">
                    Manage consultation leads, SEO articles, services, and corporate settings.
                </p>

                <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="login-email" class="mb-1 block text-xs font-medium">
                            Email Address
                        </label>
                        <input
                            id="login-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100"
                        >
                        @error('email')
                            <p role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="login-password" class="mb-1 block text-xs font-medium">
                            Password
                        </label>
                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:border-brand-teal-deep focus:outline-hidden focus:ring-2 focus:ring-brand-teal-deep dark:focus:border-brand-teal dark:focus:ring-brand-teal dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-100"
                        >
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            id="remember-me"
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded accent-brand-teal"
                        >
                        <label for="remember-me" class="text-xs text-slate-600 dark:text-zinc-400">Keep me signed in</label>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-brand-navy py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
                    >
                        Sign In to Dashboard
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
