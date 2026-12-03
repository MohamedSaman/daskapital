<?php

namespace App\Livewire\Admin;

use App\Data\CorporateProfile;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', [
    'title' => 'Admin Dashboard | DAS KAPITAL LIMITED',
    'description' => 'Backend management portal for DAS KAPITAL LIMITED.',
    'robots' => 'noindex, nofollow',
])]
class Dashboard extends Component
{
    public string $activeTab = 'inquiries';

    // Inquiries filter & inspection
    public string $inquirySearch = '';

    public string $inquiryStatusFilter = 'all';

    public ?int $selectedInquiryId = null;

    public string $selectedInquiryStatus = 'new';

    public string $selectedInquiryNotes = '';

    // Insights / Posts editor
    public ?int $editingPostId = null;

    public string $postTitle = '';

    public string $postSlug = '';

    public string $postCategory = 'Xero & PNG Compliance';

    public string $postExcerpt = '';

    public string $postBody = '';

    public string $postSeoTitle = '';

    public string $postSeoDescription = '';

    public int $postReadMinutes = 4;

    public bool $postPublished = true;

    // Service SEO editor
    public ?int $editingServiceId = null;

    public string $serviceTitle = '';

    public string $serviceTagline = '';

    public string $serviceSeoTitle = '';

    public string $serviceSeoDescription = '';

    // Site settings
    public string $settingAddress = '';

    public string $settingPhone = '';

    public string $settingEmail = '';

    public string $settingMission = '';

    public string $settingVision = '';

    public string $flashMessage = '';

    public function mount(): void
    {
        $this->loadSettings();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['inquiries', 'posts', 'services', 'settings'], true)) {
            $this->activeTab = $tab;
            $this->flashMessage = '';
        }
    }

    // -----------------------------------------------------------------------
    // INQUIRIES MANAGEMENT
    // -----------------------------------------------------------------------

    #[Computed]
    public function inquiries()
    {
        return Inquiry::query()
            ->when($this->inquiryStatusFilter !== 'all', fn ($q) => $q->where('status', $this->inquiryStatusFilter))
            ->when($this->inquirySearch !== '', function ($q) {
                $term = '%'.$this->inquirySearch.'%';
                $q->where(fn ($sub) => $sub
                    ->where('full_name', 'like', $term)
                    ->orWhere('business_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('service_topic', 'like', $term));
            })
            ->latest()
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function selectedInquiry(): ?Inquiry
    {
        return $this->selectedInquiryId ? Inquiry::find($this->selectedInquiryId) : null;
    }

    public function selectInquiry(int $id): void
    {
        $inquiry = Inquiry::findOrFail($id);
        $this->selectedInquiryId = $inquiry->id;
        $this->selectedInquiryStatus = $inquiry->status;
        $this->selectedInquiryNotes = (string) ($inquiry->admin_notes ?? '');
        $this->flashMessage = '';
    }

    public function saveInquiryUpdate(): void
    {
        if (! $this->selectedInquiryId) {
            return;
        }

        $this->validate([
            'selectedInquiryStatus' => ['required', 'in:new,contacted,qualified,converted,archived'],
            'selectedInquiryNotes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry = Inquiry::findOrFail($this->selectedInquiryId);
        $inquiry->update([
            'status' => $this->selectedInquiryStatus,
            'admin_notes' => $this->selectedInquiryNotes,
        ]);

        $this->flashMessage = "Inquiry #{$inquiry->id} updated.";
    }

    // -----------------------------------------------------------------------
    // INSIGHTS / BLOG SEO MANAGEMENT
    // -----------------------------------------------------------------------

    #[Computed]
    public function posts()
    {
        return Post::query()->latest('published_at')->latest('id')->get();
    }

    public function newPost(): void
    {
        $this->reset(['editingPostId', 'postTitle', 'postSlug', 'postExcerpt', 'postBody', 'postSeoTitle', 'postSeoDescription']);
        $this->postCategory = 'Xero & PNG Compliance';
        $this->postReadMinutes = 4;
        $this->postPublished = true;
        $this->flashMessage = '';
    }

    public function editPost(int $id): void
    {
        $post = Post::findOrFail($id);
        $this->editingPostId = $post->id;
        $this->postTitle = $post->title;
        $this->postSlug = $post->slug;
        $this->postCategory = $post->category;
        $this->postExcerpt = $post->excerpt;
        $this->postBody = $post->body;
        $this->postSeoTitle = $post->seo_title;
        $this->postSeoDescription = $post->seo_description;
        $this->postReadMinutes = $post->read_minutes;
        $this->postPublished = (bool) $post->is_published;
        $this->flashMessage = '';
    }

    public function savePost(): void
    {
        if ($this->postSlug === '' && $this->postTitle !== '') {
            $this->postSlug = Str::slug($this->postTitle);
        }

        $validated = $this->validate([
            'postTitle' => ['required', 'string', 'max:200'],
            'postSlug' => ['required', 'string', 'max:200', 'unique:posts,slug,'.$this->editingPostId],
            'postCategory' => ['required', 'string', 'max:80'],
            'postExcerpt' => ['required', 'string', 'max:500'],
            'postBody' => ['required', 'string'],
            'postSeoTitle' => ['nullable', 'string', 'max:200'],
            'postSeoDescription' => ['nullable', 'string', 'max:350'],
            'postReadMinutes' => ['required', 'integer', 'min:1', 'max:60'],
            'postPublished' => ['boolean'],
        ]);

        // Keep the original publish date when a published article is edited;
        // set it only when publishing for the first time. Drafts have none.
        $existingPublishedAt = $this->editingPostId
            ? Post::whereKey($this->editingPostId)->value('published_at')
            : null;

        $post = Post::updateOrCreate(
            ['id' => $this->editingPostId],
            [
                'title' => $validated['postTitle'],
                'slug' => Str::slug($validated['postSlug']),
                'category' => $validated['postCategory'],
                'excerpt' => $validated['postExcerpt'],
                'body' => $validated['postBody'],
                'seo_title' => $validated['postSeoTitle'] ?: $validated['postTitle'].' | DAS KAPITAL LIMITED',
                'seo_description' => $validated['postSeoDescription'] ?: Str::limit($validated['postExcerpt'], 155),
                'read_minutes' => $validated['postReadMinutes'],
                'is_published' => $validated['postPublished'],
                'published_at' => $validated['postPublished'] ? ($existingPublishedAt ?? now()) : null,
            ]
        );

        $this->editingPostId = $post->id;
        $this->flashMessage = 'Insight article saved to MySQL.';
    }

    public function deletePost(int $id): void
    {
        Post::whereKey($id)->delete();
        if ($this->editingPostId === $id) {
            $this->newPost();
        }
        $this->flashMessage = 'Article deleted.';
    }

    // -----------------------------------------------------------------------
    // SERVICES & SECTORS MANAGEMENT
    // -----------------------------------------------------------------------

    #[Computed]
    public function servicesList()
    {
        return Service::query()->orderBy('sort_order')->get();
    }

    #[Computed]
    public function sectorsList()
    {
        return Sector::query()->orderBy('sort_order')->get();
    }

    public function editService(int $id): void
    {
        $service = Service::findOrFail($id);
        $this->editingServiceId = $service->id;
        $this->serviceTitle = $service->title;
        $this->serviceTagline = $service->tagline;
        $this->serviceSeoTitle = $service->seo_title;
        $this->serviceSeoDescription = $service->seo_description;
        $this->flashMessage = '';
    }

    public function saveService(): void
    {
        if (! $this->editingServiceId) {
            return;
        }

        $validated = $this->validate([
            'serviceTitle' => ['required', 'string', 'max:200'],
            'serviceTagline' => ['required', 'string', 'max:500'],
            'serviceSeoTitle' => ['required', 'string', 'max:200'],
            'serviceSeoDescription' => ['required', 'string', 'max:350'],
        ]);

        Service::whereKey($this->editingServiceId)->update([
            'title' => $validated['serviceTitle'],
            'tagline' => $validated['serviceTagline'],
            'seo_title' => $validated['serviceSeoTitle'],
            'seo_description' => $validated['serviceSeoDescription'],
        ]);

        SiteSetting::clearCache();
        $this->flashMessage = 'Service SEO & content updated.';
    }

    public function toggleServiceActive(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => ! $service->is_active]);
        SiteSetting::clearCache();
    }

    public function toggleSectorActive(int $id): void
    {
        $sector = Sector::findOrFail($id);
        $sector->update(['is_active' => ! $sector->is_active]);
        SiteSetting::clearCache();
    }

    // -----------------------------------------------------------------------
    // SITE SETTINGS
    // -----------------------------------------------------------------------

    private function loadSettings(): void
    {
        $this->settingAddress = CorporateProfile::setting('address', CorporateProfile::ADDRESS);
        $this->settingPhone = CorporateProfile::setting('phone', CorporateProfile::PHONE);
        $this->settingEmail = CorporateProfile::setting('email', CorporateProfile::EMAIL);
        $this->settingMission = CorporateProfile::setting('mission', CorporateProfile::MISSION);
        $this->settingVision = CorporateProfile::setting('vision', CorporateProfile::VISION);
    }

    public function saveSettings(): void
    {
        $validated = $this->validate([
            'settingAddress' => ['required', 'string', 'max:255'],
            'settingPhone' => ['required', 'string', 'max:40'],
            'settingEmail' => ['required', 'email', 'max:160'],
            'settingMission' => ['required', 'string', 'max:1000'],
            'settingVision' => ['required', 'string', 'max:1000'],
        ]);

        $map = [
            'address' => $validated['settingAddress'],
            'phone' => $validated['settingPhone'],
            'email' => $validated['settingEmail'],
            'mission' => $validated['settingMission'],
            'vision' => $validated['settingVision'],
        ];

        foreach ($map as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        SiteSetting::clearCache();
        $this->flashMessage = 'Corporate settings saved.';
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => [
                'totalInquiries' => Inquiry::count(),
                'newInquiries' => Inquiry::where('status', 'new')->count(),
                'publishedPosts' => Post::where('is_published', true)->count(),
                'activeServices' => Service::where('is_active', true)->count(),
            ],
        ]);
    }
}
