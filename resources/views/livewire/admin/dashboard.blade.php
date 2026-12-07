<section class="py-10 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Admin Top Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-6 dark:border-zinc-800">
            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-teal-deep dark:text-brand-teal">
                    MySQL Backend &middot; kapital
                </span>
                <h1 class="mt-1 font-serif text-3xl font-medium">
                    DAS KAPITAL LIMITED Control Panel
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-900">
                    View Live Site
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white hover:bg-brand-navy-dark cursor-pointer dark:bg-teal-400 dark:text-zinc-950">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        {{-- KPI Strip --}}
        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                <span class="text-xs text-slate-500 dark:text-zinc-400">Total Inquiries</span>
                <div class="mt-1 text-2xl font-semibold">{{ $stats['totalInquiries'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                <span class="text-xs text-slate-500 dark:text-zinc-400">New Leads</span>
                <div class="mt-1 text-2xl font-semibold text-brand-teal-deep dark:text-brand-teal">{{ $stats['newInquiries'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                <span class="text-xs text-slate-500 dark:text-zinc-400">Published Insights</span>
                <div class="mt-1 text-2xl font-semibold">{{ $stats['publishedPosts'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                <span class="text-xs text-slate-500 dark:text-zinc-400">Active Services</span>
                <div class="mt-1 text-2xl font-semibold">{{ $stats['activeServices'] }}</div>
            </div>
        </div>

        @if($flashMessage !== '')
            <div role="status" aria-live="polite" class="mt-6 rounded-xl border border-brand-teal/40 bg-brand-teal/10 px-4 py-3 text-xs font-semibold text-brand-navy dark:text-teal-300">
                {{ $flashMessage }}
            </div>
        @endif

        {{-- Tabs --}}
        <div class="mt-8 flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-zinc-800">
            @foreach([
                'inquiries' => 'Inquiries & Leads',
                'posts' => 'Insights / SEO Blog',
                'services' => 'Services & Industries',
                'settings' => 'Corporate Settings',
            ] as $tabKey => $tabLabel)
                <button
                    type="button"
                    wire:click="setTab('{{ $tabKey }}')"
                    @class([
                        'rounded-lg px-4 py-2 text-xs font-semibold transition-colors cursor-pointer',
                        'bg-brand-navy text-white dark:bg-teal-400 dark:text-zinc-950' => $activeTab === $tabKey,
                        'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 dark:bg-zinc-900 dark:text-zinc-300 dark:border-zinc-800' => $activeTab !== $tabKey,
                    ])
                >
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        {{-- TAB 1: INQUIRIES --}}
        @if($activeTab === 'inquiries')
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm lg:col-span-7 dark:border-zinc-800 dark:bg-zinc-900/90">
                    <div class="flex flex-wrap gap-3">
                        <input
                            type="search"
                            wire:model.live.debounce.300ms="inquirySearch"
                            placeholder="Search name, company, email..."
                            aria-label="Search inquiries"
                            class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs dark:border-zinc-700 dark:bg-zinc-950"
                        >
                        <select
                            wire:model.live="inquiryStatusFilter"
                            aria-label="Filter by status"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs dark:border-zinc-700 dark:bg-zinc-950"
                        >
                            <option value="all">All Statuses</option>
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="qualified">Qualified</option>
                            <option value="converted">Converted</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>

                    <div class="mt-4 divide-y divide-slate-200 dark:divide-zinc-800">
                        @forelse($this->inquiries as $inq)
                            <button
                                type="button"
                                wire:click="selectInquiry({{ $inq->id }})"
                                class="flex w-full items-start justify-between gap-3 py-3.5 text-left hover:bg-slate-50 dark:hover:bg-zinc-800/40 px-2 rounded-lg cursor-pointer"
                            >
                                <div>
                                    <div class="text-sm font-semibold">{{ $inq->full_name }} &middot; {{ $inq->business_name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-zinc-400">{{ $inq->service_topic }} &middot; {{ $inq->email }}</div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block rounded-full bg-brand-teal/15 px-2.5 py-0.5 text-[11px] font-semibold uppercase text-brand-navy dark:text-brand-teal">
                                        {{ $inq->status }}
                                    </span>
                                    <div class="mt-1 text-[11px] text-slate-400">{{ $inq->created_at?->diffForHumans() }}</div>
                                </div>
                            </button>
                        @empty
                            <p class="py-8 text-center text-xs text-slate-500 dark:text-zinc-400">No inquiries found.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm lg:col-span-5 dark:border-zinc-800 dark:bg-zinc-900/90">
                    @if($this->selectedInquiry)
                        <h2 class="font-serif text-xl font-medium">Lead Details #{{ $this->selectedInquiry->id }}</h2>
                        <dl class="mt-4 space-y-2 text-xs">
                            <div><dt class="font-semibold text-slate-500">Name:</dt><dd>{{ $this->selectedInquiry->full_name }}</dd></div>
                            <div><dt class="font-semibold text-slate-500">Organisation:</dt><dd>{{ $this->selectedInquiry->business_name }}</dd></div>
                            <div><dt class="font-semibold text-slate-500">Email / Phone:</dt><dd>{{ $this->selectedInquiry->email }} &middot; {{ $this->selectedInquiry->phone ?: 'N/A' }}</dd></div>
                            <div><dt class="font-semibold text-slate-500">Sector:</dt><dd>{{ $this->selectedInquiry->sector }}</dd></div>
                            <div><dt class="font-semibold text-slate-500">Topic:</dt><dd>{{ $this->selectedInquiry->service_topic }}</dd></div>
                            @if($this->selectedInquiry->message)
                                <div><dt class="font-semibold text-slate-500">Message:</dt><dd class="mt-1 rounded bg-slate-50 p-2 dark:bg-zinc-950">{{ $this->selectedInquiry->message }}</dd></div>
                            @endif
                            @if(!empty($this->selectedInquiry->blueprint_config))
                                <div>
                                    <dt class="font-semibold text-slate-500">Solution Builder Blueprint:</dt>
                                    <dd class="mt-1 rounded bg-brand-teal/10 p-2 text-[11px]">
                                        {{ $this->selectedInquiry->blueprint_config['tierLabel'] ?? '' }} &middot;
                                        {{ $this->selectedInquiry->blueprint_config['cadenceLabel'] ?? '' }} &middot;
                                        {{ $this->selectedInquiry->blueprint_config['aiName'] ?? '' }} &middot;
                                        ~{{ $this->selectedInquiry->blueprint_config['monthlyTxVolume'] ?? '' }} tx/mo
                                    </dd>
                                </div>
                            @endif
                        </dl>

                        <form wire:submit="saveInquiryUpdate" class="mt-5 space-y-3 border-t border-slate-200 pt-4 dark:border-zinc-800">
                            <div>
                                <label for="inq-status" class="mb-1 block text-xs font-medium">Lead Status</label>
                                <select id="inq-status" wire:model="selectedInquiryStatus" @error('selectedInquiryStatus') aria-invalid="true" aria-describedby="inq-status-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs dark:border-zinc-700 dark:bg-zinc-950">
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="qualified">Qualified</option>
                                    <option value="converted">Converted</option>
                                    <option value="archived">Archived</option>
                                </select>
                                @error('selectedInquiryStatus') <p id="inq-status-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="inq-notes" class="mb-1 block text-xs font-medium">Internal Notes</label>
                                <textarea id="inq-notes" rows="3" wire:model="selectedInquiryNotes" @error('selectedInquiryNotes') aria-invalid="true" aria-describedby="inq-notes-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                                @error('selectedInquiryNotes') <p id="inq-notes-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="rounded-lg bg-brand-navy px-4 py-2 text-xs font-semibold text-white cursor-pointer dark:bg-teal-400 dark:text-zinc-950">
                                Save Lead Update
                            </button>
                        </form>
                    @else
                        <p class="py-12 text-center text-xs text-slate-500 dark:text-zinc-400">
                            Select an inquiry from the list to inspect its details and update lead status.
                        </p>
                    @endif
                </div>
            </div>
        @endif

        {{-- TAB 2: INSIGHTS / SEO BLOG --}}
        @if($activeTab === 'posts')
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm lg:col-span-5 dark:border-zinc-800 dark:bg-zinc-900/90">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-lg font-medium">Published &amp; Draft Insights</h2>
                        <button type="button" wire:click="newPost" class="rounded-lg bg-brand-teal px-3 py-1.5 text-xs font-semibold text-brand-navy hover:brightness-110 cursor-pointer">
                            + New Post
                        </button>
                    </div>
                    <div class="mt-4 divide-y divide-slate-200 dark:divide-zinc-800">
                        @foreach($this->posts as $post)
                            <div class="flex items-start justify-between gap-3 py-3">
                                <button type="button" wire:click="editPost({{ $post->id }})" class="text-left cursor-pointer">
                                    <div class="text-sm font-semibold hover:text-brand-teal-deep dark:hover:text-brand-teal">{{ $post->title }}</div>
                                    <div class="mt-0.5 text-[11px] text-slate-500">{{ $post->category }} &middot; {{ $post->is_published ? 'Published' : 'Draft' }}</div>
                                </button>
                                <button type="button" wire:click="deletePost({{ $post->id }})" wire:confirm="Delete this article?" class="text-xs text-rose-600 hover:underline cursor-pointer">
                                    Delete
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm lg:col-span-7 dark:border-zinc-800 dark:bg-zinc-900/90">
                    <h2 class="font-serif text-xl font-medium">{{ $editingPostId ? 'Edit Article' : 'Create SEO Insight Article' }}</h2>
                    <form wire:submit="savePost" class="mt-4 space-y-3.5 text-xs">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="post-title" class="mb-1 block font-medium">Title</label>
                                <input id="post-title" type="text" wire:model="postTitle" required @error('postTitle') aria-invalid="true" aria-describedby="post-title-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postTitle') <p id="post-title-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="post-slug" class="mb-1 block font-medium">URL Slug</label>
                                <input id="post-slug" type="text" wire:model="postSlug" placeholder="auto-generated-from-title" @error('postSlug') aria-invalid="true" aria-describedby="post-slug-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postSlug') <p id="post-slug-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="post-category" class="mb-1 block font-medium">Category</label>
                                <input id="post-category" type="text" wire:model="postCategory" required @error('postCategory') aria-invalid="true" aria-describedby="post-category-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postCategory') <p id="post-category-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="post-minutes" class="mb-1 block font-medium">Read Minutes</label>
                                <input id="post-minutes" type="number" min="1" max="60" wire:model="postReadMinutes" required @error('postReadMinutes') aria-invalid="true" aria-describedby="post-minutes-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postReadMinutes') <p id="post-minutes-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="post-excerpt" class="mb-1 block font-medium">Excerpt</label>
                            <textarea id="post-excerpt" rows="2" wire:model="postExcerpt" required @error('postExcerpt') aria-invalid="true" aria-describedby="post-excerpt-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                            @error('postExcerpt') <p id="post-excerpt-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="post-body" class="mb-1 block font-medium">Body</label>
                            <textarea id="post-body" rows="6" wire:model="postBody" required @error('postBody') aria-invalid="true" aria-describedby="post-body-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                            @error('postBody') <p id="post-body-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="post-seo-title" class="mb-1 block font-medium">SEO Title</label>
                                <input id="post-seo-title" type="text" wire:model="postSeoTitle" @error('postSeoTitle') aria-invalid="true" aria-describedby="post-seo-title-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postSeoTitle') <p id="post-seo-title-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="post-seo-desc" class="mb-1 block font-medium">SEO Description</label>
                                <input id="post-seo-desc" type="text" wire:model="postSeoDescription" @error('postSeoDescription') aria-invalid="true" aria-describedby="post-seo-desc-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('postSeoDescription') <p id="post-seo-desc-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <div>
                                <label class="inline-flex items-center gap-2">
                                    <input id="post-published" type="checkbox" wire:model="postPublished" @error('postPublished') aria-invalid="true" aria-describedby="post-published-error" @enderror class="h-4 w-4 accent-brand-teal">
                                    <span>Publish immediately</span>
                                </label>
                                @error('postPublished') <p id="post-published-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="rounded-lg bg-brand-navy px-5 py-2.5 text-xs font-semibold text-white cursor-pointer dark:bg-teal-400 dark:text-zinc-950">
                                Save Article
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- TAB 3: SERVICES & SECTORS --}}
        @if($activeTab === 'services')
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-6">
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <h2 class="font-serif text-lg font-medium">Services</h2>
                        <div class="mt-3 divide-y divide-slate-200 dark:divide-zinc-800">
                            @foreach($this->servicesList as $svc)
                                <div class="flex items-center justify-between gap-3 py-3 text-xs">
                                    <div>
                                        <div class="font-semibold">{{ $svc->code }} &middot; {{ $svc->title }}</div>
                                        <div class="text-slate-500">/services/{{ $svc->slug }}</div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" wire:click="editService({{ $svc->id }})" class="rounded border border-slate-300 px-2.5 py-1 hover:bg-slate-50 cursor-pointer dark:border-zinc-700">
                                            Edit SEO
                                        </button>
                                        <button type="button" wire:click="toggleServiceActive({{ $svc->id }})" class="rounded px-2.5 py-1 font-semibold cursor-pointer {{ $svc->is_active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $svc->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                        <h2 class="font-serif text-lg font-medium">PNG Sectors</h2>
                        <div class="mt-3 divide-y divide-slate-200 dark:divide-zinc-800">
                            @foreach($this->sectorsList as $sec)
                                <div class="flex items-center justify-between gap-3 py-2.5 text-xs">
                                    <div>
                                        <div class="font-semibold">{{ $sec->name }}</div>
                                        <div class="text-slate-500">{{ $sec->kpi_focus }}</div>
                                    </div>
                                    <button type="button" wire:click="toggleSectorActive({{ $sec->id }})" class="rounded px-2.5 py-1 font-semibold cursor-pointer {{ $sec->is_active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $sec->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm lg:col-span-6 dark:border-zinc-800 dark:bg-zinc-900/90">
                    @if($editingServiceId)
                        <h2 class="font-serif text-xl font-medium">Edit Service SEO &amp; Copy</h2>
                        <form wire:submit="saveService" class="mt-4 space-y-3.5 text-xs">
                            <div>
                                <label for="svc-title" class="mb-1 block font-medium">Title</label>
                                <input id="svc-title" type="text" wire:model="serviceTitle" required @error('serviceTitle') aria-invalid="true" aria-describedby="svc-title-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('serviceTitle') <p id="svc-title-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="svc-tagline" class="mb-1 block font-medium">Tagline</label>
                                <textarea id="svc-tagline" rows="2" wire:model="serviceTagline" required @error('serviceTagline') aria-invalid="true" aria-describedby="svc-tagline-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                                @error('serviceTagline') <p id="svc-tagline-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="svc-seo-title" class="mb-1 block font-medium">SEO Title</label>
                                <input id="svc-seo-title" type="text" wire:model="serviceSeoTitle" required @error('serviceSeoTitle') aria-invalid="true" aria-describedby="svc-seo-title-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
                                @error('serviceSeoTitle') <p id="svc-seo-title-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="svc-seo-desc" class="mb-1 block font-medium">SEO Description</label>
                                <textarea id="svc-seo-desc" rows="3" wire:model="serviceSeoDescription" required @error('serviceSeoDescription') aria-invalid="true" aria-describedby="svc-seo-desc-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                                @error('serviceSeoDescription') <p id="svc-seo-desc-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="rounded-lg bg-brand-navy px-5 py-2.5 text-xs font-semibold text-white cursor-pointer dark:bg-teal-400 dark:text-zinc-950">
                                Update Service
                            </button>
                        </form>
                    @else
                        <p class="py-12 text-center text-xs text-slate-500 dark:text-zinc-400">
                            Click &ldquo;Edit SEO&rdquo; on any service to update its title, tagline, and search metadata.
                        </p>
                    @endif
                </div>
            </div>
        @endif

        {{-- TAB 4: CORPORATE SETTINGS --}}
        @if($activeTab === 'settings')
            <div class="mt-6 max-w-3xl rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90">
                <h2 class="font-serif text-xl font-medium">Corporate Contact &amp; Profile Settings</h2>
                <form wire:submit="saveSettings" class="mt-5 space-y-4 text-xs">
                    <div>
                        <label for="set-address" class="mb-1 block font-medium">Office Address</label>
                        <input id="set-address" type="text" wire:model="settingAddress" required @error('settingAddress') aria-invalid="true" aria-describedby="set-address-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                        @error('settingAddress') <p id="set-address-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="set-phone" class="mb-1 block font-medium">Phone</label>
                            <input id="set-phone" type="text" wire:model="settingPhone" required @error('settingPhone') aria-invalid="true" aria-describedby="set-phone-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                            @error('settingPhone') <p id="set-phone-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="set-email" class="mb-1 block font-medium">Email</label>
                            <input id="set-email" type="email" wire:model="settingEmail" required @error('settingEmail') aria-invalid="true" aria-describedby="set-email-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 dark:border-zinc-700 dark:bg-zinc-950">
                            @error('settingEmail') <p id="set-email-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="set-mission" class="mb-1 block font-medium">Mission Statement</label>
                        <textarea id="set-mission" rows="3" wire:model="settingMission" required @error('settingMission') aria-invalid="true" aria-describedby="set-mission-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                        @error('settingMission') <p id="set-mission-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="set-vision" class="mb-1 block font-medium">Vision Statement</label>
                        <textarea id="set-vision" rows="3" wire:model="settingVision" required @error('settingVision') aria-invalid="true" aria-describedby="set-vision-error" @enderror class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                        @error('settingVision') <p id="set-vision-error" role="alert" class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-brand-navy px-5 py-2.5 text-xs font-semibold text-white cursor-pointer dark:bg-teal-400 dark:text-zinc-950">
                        Save Corporate Settings
                    </button>
                </form>
            </div>
        @endif
    </div>
</section>
