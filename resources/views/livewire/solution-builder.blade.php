<section
    id="configurator"
    class="relative overflow-hidden border-y border-slate-200 bg-white py-20 dark:border-zinc-800 dark:bg-zinc-900/30"
>
    {{-- Subtle Tech & Data Background Image --}}
    <div class="pointer-events-none absolute inset-0">
        <x-picture
            webp="images/studio-bg.webp"
            fallback="images/studio-bg.jpg"
            alt="Cloud financial software workspace"
            width="1600"
            height="1067"
            class="h-full w-full object-cover opacity-[0.06] dark:opacity-[0.07]"
        />
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                Interactive Solution Builder
            </span>
            <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight sm:text-4xl">
                Configure Your Cloud Bookkeeping &amp; AI Reporting Cadence
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-zinc-400">
                Select your bookkeeping cycle, monthly transaction volume, and AI analytics depth to
                preview how Kapital PNG structures your financial visibility.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left Controls --}}
            <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8 lg:col-span-6 dark:border-zinc-800 dark:bg-zinc-900/90">
                {{-- 1. Bookkeeping Cadence --}}
                <fieldset>
                    <legend class="mb-2.5 block text-sm font-semibold">
                        1. Bookkeeping &amp; Reconciliation Cycle
                    </legend>
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach([
                            ['id' => 'monthly', 'label' => 'Monthly', 'sub' => 'Month-end close'],
                            ['id' => 'weekly', 'label' => 'Weekly', 'sub' => 'Every Friday pulse'],
                            ['id' => 'daily', 'label' => 'Daily', 'sub' => '24h live ledger'],
                        ] as $opt)
                            @php $active = $bookkeepingCadence === $opt['id']; @endphp
                            <button
                                type="button"
                                wire:click="setCadence('{{ $opt['id'] }}')"
                                aria-pressed="{{ $active ? 'true' : 'false' }}"
                                @class([
                                    'rounded-xl border p-3 text-left transition-all cursor-pointer',
                                    'border-brand-navy bg-brand-navy text-white dark:border-teal-400 dark:bg-teal-400/15 dark:text-zinc-100' => $active,
                                    'border-slate-200 bg-slate-50 hover:bg-slate-100 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:border-zinc-700' => ! $active,
                                ])
                            >
                                <div class="text-xs font-semibold">{{ $opt['label'] }}</div>
                                <div @class([
                                    'mt-0.5 text-[11px]',
                                    'text-slate-200 dark:text-teal-200' => $active,
                                    'text-slate-600 dark:text-zinc-400' => ! $active,
                                ])>
                                    {{ $opt['sub'] }}
                                </div>
                            </button>
                        @endforeach
                    </div>
                </fieldset>

                {{-- 2. Monthly Transaction Volume Slider --}}
                <div class="mt-7">
                    <div class="flex items-center justify-between">
                        <label for="tx-slider" class="text-sm font-semibold">
                            2. Monthly Bank &amp; Invoice Volume
                        </label>
                        <span class="text-base font-semibold text-brand-teal-deep dark:text-brand-teal">
                            ~{{ $monthlyTxVolume }} transactions/mo
                        </span>
                    </div>
                    <input
                        id="tx-slider"
                        type="range"
                        min="100"
                        max="1500"
                        step="50"
                        wire:model.live="monthlyTxVolume"
                        class="mt-3 w-full accent-brand-teal cursor-pointer"
                    >
                    <div class="mt-1 flex justify-between text-xs text-slate-600 dark:text-zinc-400">
                        <span>100 (Start-up)</span>
                        <span>750 (Growing SME)</span>
                        <span>1,500+ (Multi-site)</span>
                    </div>
                </div>

                {{-- 3. AI Analytics Tier --}}
                <fieldset class="mt-7">
                    <legend class="mb-2.5 block text-sm font-semibold">
                        3. AI-Aided Financial Analytics Layer
                    </legend>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                        @foreach([
                            ['id' => 'essential', 'name' => 'Core AI Pack', 'desc' => 'Plain-language P&L'],
                            ['id' => 'executive', 'name' => 'Executive AI', 'desc' => 'Cash forecast & alerts'],
                            ['id' => 'cfo', 'name' => 'Outsourced + AI', 'desc' => 'Scenarios & advisory'],
                        ] as $tier)
                            @php $active = $aiAnalyticsLevel === $tier['id']; @endphp
                            <button
                                type="button"
                                wire:click="setAiLevel('{{ $tier['id'] }}')"
                                aria-pressed="{{ $active ? 'true' : 'false' }}"
                                @class([
                                    'rounded-xl border p-3 text-left transition-all cursor-pointer',
                                    'border-brand-navy bg-brand-navy text-white dark:border-teal-400 dark:bg-teal-400/15 dark:text-zinc-100' => $active,
                                    'border-slate-200 bg-slate-50 hover:bg-slate-100 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:border-zinc-700' => ! $active,
                                ])
                            >
                                <div class="text-xs font-semibold">{{ $tier['name'] }}</div>
                                <div @class([
                                    'mt-0.5 text-[11px]',
                                    'text-slate-200 dark:text-teal-200' => $active,
                                    'text-slate-600 dark:text-zinc-400' => ! $active,
                                ])>
                                    {{ $tier['desc'] }}
                                </div>
                            </button>
                        @endforeach
                    </div>
                </fieldset>

                {{-- 4. Xero Migration Toggle --}}
                <div class="mt-6 flex items-center justify-between rounded-xl border border-slate-200/80 p-3.5 dark:border-zinc-800">
                    <div>
                        <div class="text-xs font-semibold">
                            Moving from manual books or legacy software?
                        </div>
                        <div class="text-[11px] text-slate-600 dark:text-zinc-400">
                            Include Xero setup, bank feeds &amp; chart of accounts migration
                        </div>
                    </div>
                    <button
                        type="button"
                        wire:click="toggleMigration"
                        aria-label="Toggle Xero setup and migration inclusion"
                        aria-pressed="{{ $needsXeroMigration ? 'true' : 'false' }}"
                        @class([
                            'relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors cursor-pointer',
                            'bg-brand-teal' => $needsXeroMigration,
                            'bg-slate-300 dark:bg-zinc-700' => ! $needsXeroMigration,
                        ])
                    >
                        <span
                            @class([
                                'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                                'translate-x-6' => $needsXeroMigration,
                                'translate-x-1' => ! $needsXeroMigration,
                            ])
                        ></span>
                    </button>
                </div>
            </div>

            {{-- Right Blueprint Output --}}
            @php $bp = $this->blueprint; @endphp
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8 lg:col-span-6 dark:border-zinc-800 dark:bg-zinc-900/90">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-md bg-brand-teal/15 px-2.5 py-1 text-xs font-semibold text-brand-navy dark:text-brand-teal">
                            {{ $bp['tierLabel'] }}
                        </span>
                        <span class="text-xs font-medium text-slate-600 dark:text-zinc-400">
                            {{ $bp['cadence']['turnaround'] }}
                        </span>
                    </div>

                    <h3 class="mt-3 font-serif text-2xl font-medium">
                        {{ $bp['cadence']['label'] }} + {{ $bp['ai']['name'] }}
                    </h3>

                    <p class="mt-1.5 text-xs text-slate-600 dark:text-zinc-400">
                        {{ $bp['setupNote'] }}
                    </p>

                    {{-- Simulated Plain-Language AI Insight Preview --}}
                    <div class="mt-5 rounded-xl border border-brand-navy/15 bg-slate-50 p-4 dark:border-teal-400/25 dark:bg-zinc-950">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-brand-teal-deep dark:text-brand-teal">
                            <x-icon name="sparkles" class="h-3.5 w-3.5" />
                            <span>Sample AI Plain-Language Owner Summary</span>
                        </div>
                        <p class="mt-2 text-xs italic leading-relaxed">
                            {{ $bp['ai']['briefSample'] }}
                        </p>
                    </div>

                    {{-- Included Blueprint Deliverables --}}
                    <div class="mt-5 space-y-2.5">
                        <div class="flex items-start gap-2 text-xs">
                            <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                            <span>{{ $bp['cadence']['reconciliation'] }}</span>
                        </div>
                        @foreach($bp['ai']['features'] as $feat)
                            <div class="flex items-start gap-2 text-xs">
                                <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brand-teal" />
                                <span>{{ $feat }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button
                    type="button"
                    wire:click="requestProposal"
                    class="mt-7 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-navy py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950 dark:hover:bg-teal-300"
                >
                    <span>Request Tailored PNG SME Proposal</span>
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </button>
            </div>
        </div>
    </div>
</section>
