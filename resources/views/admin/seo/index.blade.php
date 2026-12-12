@extends('layouts.admin')
@section('title', 'SEO Manager')

@push('styles')
<style>
    .seo-topbar {
        background: linear-gradient(135deg, #064E3B 0%, #0F766E 100%);
        border-radius: 14px;
        padding: 14px 20px;
        color: #FFFFFF;
        margin-bottom: 14px;
        box-shadow: 0 4px 16px rgba(6, 78, 59, 0.14);
    }
    .seo-mini-stat {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        color: #FFFFFF;
        white-space: nowrap;
    }
    .seo-pill-tabs {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 6px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    .seo-pill-tabs .nav-link {
        border: none;
        border-radius: 8px;
        padding: 7px 13px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .seo-pill-tabs .nav-link:hover {
        background: #F1F5F9;
        color: #064E3B;
    }
    .seo-pill-tabs .nav-link.active {
        background: #064E3B;
        color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(6, 78, 59, 0.2);
    }
    .seo-workspace {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
    }
    .seo-sidebar-list {
        border-right: 1px solid #E2E8F0;
        background: #F8FAFC;
        height: 490px;
        overflow-y: auto;
        padding: 10px;
    }
    .seo-sidebar-list::-webkit-scrollbar { width: 5px; }
    .seo-sidebar-list::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
    .seo-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        cursor: pointer;
        border: 1px solid transparent;
        margin-bottom: 4px;
        transition: all 0.15s ease;
    }
    .seo-list-item:hover {
        background: #FFFFFF;
        border-color: #E2E8F0;
    }
    .seo-list-item.active {
        background: #EFF8F1;
        border-color: #087A45;
        box-shadow: 0 2px 8px rgba(8, 122, 69, 0.08);
    }
    .seo-list-name {
        font-size: 0.84rem;
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .seo-list-sub {
        font-size: 0.72rem;
        color: #64748B;
        font-family: monospace;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .seo-status-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .seo-status-dot.ready { background: #16A34A; box-shadow: 0 0 0 3px #DCFCE7; }
    .seo-status-dot.pending { background: #F59E0B; box-shadow: 0 0 0 3px #FEF3C7; }

    .seo-editor-pane {
        padding: 20px 24px;
        min-height: 490px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Google SERP Snippet Preview */
    .google-serp-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 12px 16px;
        font-family: Arial, sans-serif;
        margin-bottom: 16px;
    }
    .google-serp-badge {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748B;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .google-serp-site-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 3px;
    }
    .google-serp-favicon {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #064E3B;
        font-weight: 800;
        flex-shrink: 0;
    }
    .google-serp-domain { font-size: 12px; color: #202124; line-height: 1.2; }
    .google-serp-url { font-size: 11px; color: #4D5156; word-break: break-all; }
    .google-serp-title {
        font-size: 17px;
        line-height: 1.3;
        color: #1A0DAB;
        font-weight: 500;
        margin: 3px 0;
        word-break: break-word;
    }
    .google-serp-desc {
        font-size: 13px;
        line-height: 1.45;
        color: #4D5156;
        margin: 0;
        word-break: break-word;
    }
    .seo-counter-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        background: #F1F5F9;
        color: #475569;
    }
    .seo-counter-pill.good { background: #DCFCE7; color: #166534; }
    .seo-counter-pill.warn { background: #FEF3C7; color: #92400E; }
    .seo-counter-pill.over { background: #FEE2E2; color: #991B1B; }

    @media (max-width: 991px) {
        .seo-sidebar-list { height: 220px; border-right: none; border-bottom: 1px solid #E2E8F0; }
        .seo-editor-pane { min-height: auto; }
    }
</style>
@endpush

@section('content')
@php
    $pageDone = $seoPages->filter(fn($s) => !empty($s->meta_title) && !empty($s->meta_description))->count();
    $prodDone = $products->filter(fn($p) => !empty($p->meta_title) && !empty($p->meta_description))->count();
    $catDone  = $categories->filter(fn($c) => !empty($c->meta_title) && !empty($c->meta_description))->count()
              + $subcategories->filter(fn($s) => !empty($s->meta_title) && !empty($s->meta_description))->count();
    $catTotal = $categories->count() + $subcategories->count();
    $blogDone = $blogs->filter(fn($b) => !empty($b->meta_title) && !empty($b->meta_description))->count();

    $seoDataset = [
        'pages' => $seoPages->map(fn($sp) => [
            'uid' => 'page-' . $sp->id,
            'id' => $sp->id,
            'mode' => 'page',
            'action' => route('admin.seo.page.update', $sp),
            'name' => $sp->page_name,
            'sub' => $sp->route_url,
            'url' => url($sp->route_url),
            'meta_title' => $sp->meta_title ?? '',
            'meta_description' => $sp->meta_description ?? '',
            'meta_keywords' => $sp->meta_keywords ?? '',
            'meta_robots' => $sp->meta_robots ?? 'index, follow',
            'default_title' => $sp->page_name . ' - GastroWellness',
            'default_desc' => 'Premium Ayurvedic gastro wellness solutions formulated by CPF doctors.',
        ])->values(),

        'products' => $products->map(fn($p) => [
            'uid' => 'product-' . $p->id,
            'id' => $p->id,
            'mode' => 'entity',
            'entity_type' => 'product',
            'action' => route('admin.seo.entity.update'),
            'name' => $p->name,
            'sub' => '/product/' . $p->slug,
            'url' => route('product.show', $p->slug),
            'meta_title' => $p->meta_title ?? '',
            'meta_description' => $p->meta_description ?? '',
            'default_title' => $p->name . ' - GastroWellness',
            'default_desc' => 'Buy ' . $p->name . ' online at GastroWellness. Doctor-formulated Ayurvedic remedy.',
        ])->values(),

        'categories' => $categories->map(fn($c) => [
            'uid' => 'category-' . $c->id,
            'id' => $c->id,
            'mode' => 'entity',
            'entity_type' => 'category',
            'action' => route('admin.seo.entity.update'),
            'name' => $c->name,
            'sub' => '/shop/' . $c->slug,
            'url' => route('shop.category', $c->slug),
            'meta_title' => $c->meta_title ?? '',
            'meta_description' => $c->meta_description ?? '',
            'default_title' => $c->name . ' - Ayurvedic Treatments',
            'default_desc' => 'Explore doctor-verified Ayurvedic herbal remedies for ' . $c->name . ' at GastroWellness.',
        ])->concat($subcategories->map(fn($s) => [
            'uid' => 'subcategory-' . $s->id,
            'id' => $s->id,
            'mode' => 'entity',
            'entity_type' => 'subcategory',
            'action' => route('admin.seo.entity.update'),
            'name' => $s->name . ' (Sub)',
            'sub' => ($s->category->name ?? 'Category') . ' / ' . $s->slug,
            'url' => url('/shop/' . $s->slug),
            'meta_title' => $s->meta_title ?? '',
            'meta_description' => $s->meta_description ?? '',
            'default_title' => $s->name . ' - GastroWellness',
            'default_desc' => 'Doctor-verified Ayurvedic herbal treatments for ' . $s->name . ' at GastroWellness.',
        ]))->values(),

        'blogs' => $blogs->map(fn($b) => [
            'uid' => 'blog-' . $b->id,
            'id' => $b->id,
            'mode' => 'entity',
            'entity_type' => 'blog',
            'action' => route('admin.seo.entity.update'),
            'name' => $b->title,
            'sub' => '/blog/' . $b->slug,
            'url' => route('blog.show', $b->slug),
            'meta_title' => $b->meta_title ?? '',
            'meta_description' => $b->meta_description ?? '',
            'default_title' => $b->title,
            'default_desc' => 'Read expert Ayurvedic medical guide on ' . $b->title . ' at GastroWellness.',
        ])->values(),

        'cms' => $cmsPages->map(fn($cp) => [
            'uid' => 'page-' . $cp->id,
            'id' => $cp->id,
            'mode' => 'entity',
            'entity_type' => 'page',
            'action' => route('admin.seo.entity.update'),
            'name' => $cp->title,
            'sub' => '/' . $cp->slug,
            'url' => route('page.show', $cp->slug),
            'meta_title' => $cp->meta_title ?? '',
            'meta_description' => $cp->meta_description ?? '',
            'default_title' => $cp->title . ' - GastroWellness',
            'default_desc' => $cp->title . ' - GastroWellness Ayurvedic Healthcare.',
        ])->values(),
    ];
@endphp

{{-- Compact Top Header + Inline Stats --}}
<div class="seo-topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center flex-wrap gap-2">
        <h5 class="fw-700 mb-0 text-white me-2"><i class="bi bi-search-heart me-1"></i> SEO Manager</h5>
        <span class="seo-mini-stat">Pages: {{ $pageDone }}/{{ $seoPages->count() }}</span>
        <span class="seo-mini-stat">Products: {{ $prodDone }}/{{ $products->count() }}</span>
        <span class="seo-mini-stat">Categories: {{ $catDone }}/{{ $catTotal }}</span>
        <span class="seo-mini-stat">Blogs: {{ $blogDone }}/{{ $blogs->count() }}</span>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('admin.seo.autofill') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm fw-700 text-dark px-2 py-1" style="font-size:12px;">
                <i class="bi bi-magic me-1"></i> Auto-Fill Missing SEO
            </button>
        </form>
        <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-light btn-sm fw-700 text-success px-2 py-1" style="font-size:12px;">
            <i class="bi bi-diagram-3 me-1"></i> Sitemap.xml
        </a>
        <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-outline-light btn-sm fw-600 px-2 py-1" style="font-size:12px;">
            <i class="bi bi-robot me-1"></i> Robots.txt
        </a>
    </div>
</div>

{{-- Tabs + Search Bar --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <ul class="nav seo-pill-tabs mb-0" id="seoTabs">
        <li class="nav-item">
            <button class="nav-link active" data-tab="pages" type="button">
                <i class="bi bi-window me-1"></i> Frontend Pages ({{ $seoPages->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-tab="products" type="button">
                <i class="bi bi-box-seam me-1"></i> Products ({{ $products->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-tab="categories" type="button">
                <i class="bi bi-tags me-1"></i> Categories ({{ $catTotal }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-tab="blogs" type="button">
                <i class="bi bi-newspaper me-1"></i> Blogs ({{ $blogs->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-tab="cms" type="button">
                <i class="bi bi-file-earmark-text me-1"></i> CMS Pages ({{ $cmsPages->count() }})
            </button>
        </li>
    </ul>

    <div class="input-group input-group-sm" style="max-width: 260px;">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input type="text" id="seo-live-search" class="form-control border-start-0" placeholder="Search page / product...">
    </div>
</div>

<div id="seo-toast-box"></div>

{{-- Zero-Scroll Master-Detail Workspace --}}
<div class="seo-workspace">
    <div class="row g-0">
        {{-- Left List --}}
        <div class="col-lg-4">
            <div class="seo-sidebar-list" id="seo-item-list"></div>
        </div>

        {{-- Right Active Editor + Live Google SERP Preview --}}
        <div class="col-lg-8">
            <form id="seo-active-form" class="seo-editor-pane">
                @csrf
                <input type="hidden" id="seo-entity-type" name="entity_type">
                <input type="hidden" id="seo-entity-id" name="entity_id">

                <div>
                    {{-- Active Item Header --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div class="min-width-0">
                            <h6 class="fw-700 mb-0 text-dark" id="seo-active-name">—</h6>
                            <a href="#" id="seo-active-link" target="_blank" class="text-success small text-decoration-none font-monospace">—</a>
                        </div>
                        <span id="seo-active-status" class="badge bg-success-subtle text-success border">SEO Ready</span>
                    </div>

                    {{-- Live Google SERP Preview --}}
                    <div class="google-serp-box">
                        <div class="google-serp-badge">
                            <span><i class="bi bi-google me-1 text-primary"></i> Live Google Search Preview</span>
                            <span class="text-success" style="font-size:10px;">Real-time SERP</span>
                        </div>
                        <div class="google-serp-site-row">
                            <span class="google-serp-favicon">G</span>
                            <div>
                                <div class="google-serp-domain">GastroWellness</div>
                                <div class="google-serp-url" id="serp-url">—</div>
                            </div>
                        </div>
                        <div class="google-serp-title" id="serp-title">—</div>
                        <p class="google-serp-desc" id="serp-desc">—</p>
                    </div>

                    {{-- Meta Title --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-600 mb-0 small">Meta Title</label>
                            <span class="seo-counter-pill" id="title-counter">0 / 60</span>
                        </div>
                        <input type="text" id="input-meta-title" name="meta_title" class="form-control" maxlength="160" placeholder="Recommended: 45-60 characters">
                    </div>

                    {{-- Meta Description --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-600 mb-0 small">Meta Description</label>
                            <span class="seo-counter-pill" id="desc-counter">0 / 158</span>
                        </div>
                        <textarea id="input-meta-desc" name="meta_description" rows="2" class="form-control" maxlength="320" placeholder="Recommended: 120-158 characters"></textarea>
                    </div>

                    {{-- Extra Fields (only for Frontend Pages tab) --}}
                    <div class="row g-2 mb-3" id="seo-extra-fields">
                        <div class="col-md-8">
                            <label class="form-label fw-600 mb-1 small">Meta Keywords</label>
                            <input type="text" id="input-meta-keywords" name="meta_keywords" class="form-control form-control-sm" placeholder="comma, separated, keywords">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 mb-1 small">Robots</label>
                            <select id="input-meta-robots" name="meta_robots" class="form-select form-select-sm">
                                <option value="index, follow">index, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                                <option value="index, nofollow">index, nofollow</option>
                                <option value="noindex, follow">noindex, follow</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Footer Save Bar --}}
                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <small class="text-muted"><span class="seo-status-dot ready d-inline-block me-1"></span> SEO Ready &nbsp;&nbsp; <span class="seo-status-dot pending d-inline-block me-1"></span> Needs SEO</small>
                    <button type="submit" id="seo-save-btn" class="btn btn-admin-primary text-white px-4 fw-600">
                        <i class="bi bi-check2-circle me-1"></i> Save SEO Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const seoDataset = @json($seoDataset);
    let activeTab = 'pages';
    let activeUid = null;

    const listEl      = document.getElementById('seo-item-list');
    const searchEl    = document.getElementById('seo-live-search');
    const formEl      = document.getElementById('seo-active-form');
    const titleInput  = document.getElementById('input-meta-title');
    const descInput   = document.getElementById('input-meta-desc');
    const kwInput     = document.getElementById('input-meta-keywords');
    const robotsInput = document.getElementById('input-meta-robots');
    const extraBox    = document.getElementById('seo-extra-fields');
    const saveBtn     = document.getElementById('seo-save-btn');

    function getActiveItem() {
        const items = seoDataset[activeTab] || [];
        return items.find(i => i.uid === activeUid) || items[0] || null;
    }

    function syncPreviewAndCounters() {
        const item = getActiveItem();
        if (!item) return;

        const tVal = titleInput.value.trim();
        const dVal = descInput.value.trim();

        const tBadge = document.getElementById('title-counter');
        tBadge.textContent = tVal.length + ' / 60';
        tBadge.className = 'seo-counter-pill ' + (tVal.length > 60 ? 'over' : (tVal.length >= 30 ? 'good' : (tVal.length > 0 ? 'warn' : '')));

        const dBadge = document.getElementById('desc-counter');
        dBadge.textContent = dVal.length + ' / 158';
        dBadge.className = 'seo-counter-pill ' + (dVal.length > 158 ? 'over' : (dVal.length >= 110 ? 'good' : (dVal.length > 0 ? 'warn' : '')));

        const serpT = tVal || item.default_title || '';
        const serpD = dVal || item.default_desc || '';
        document.getElementById('serp-title').textContent = serpT.length > 60 ? serpT.slice(0, 60) + '...' : serpT;
        document.getElementById('serp-desc').textContent  = serpD.length > 158 ? serpD.slice(0, 155) + '...' : serpD;
    }

    function loadEditor(item) {
        if (!item) {
            document.getElementById('seo-active-name').textContent = 'No items found';
            document.getElementById('seo-active-link').textContent = '';
            formEl.querySelectorAll('input, textarea, select, button').forEach(el => el.disabled = true);
            return;
        }
        formEl.querySelectorAll('input, textarea, select, button').forEach(el => el.disabled = false);
        activeUid = item.uid;

        document.getElementById('seo-active-name').textContent = item.name;
        const linkEl = document.getElementById('seo-active-link');
        linkEl.textContent = item.sub;
        linkEl.href = item.url;
        document.getElementById('serp-url').textContent = item.url;

        const isReady = !!(item.meta_title && item.meta_description);
        const statusEl = document.getElementById('seo-active-status');
        statusEl.textContent = isReady ? 'SEO Ready' : 'Needs SEO';
        statusEl.className = 'badge ' + (isReady ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border');

        document.getElementById('seo-entity-type').value = item.entity_type || '';
        document.getElementById('seo-entity-id').value = item.id || '';

        titleInput.value = item.meta_title || '';
        titleInput.placeholder = item.default_title || '';
        descInput.value  = item.meta_description || '';
        descInput.placeholder = item.default_desc || '';

        if (item.mode === 'page') {
            extraBox.style.display = '';
            kwInput.value = item.meta_keywords || '';
            robotsInput.value = item.meta_robots || 'index, follow';
        } else {
            extraBox.style.display = 'none';
        }

        syncPreviewAndCounters();
    }

    function renderList() {
        const q = (searchEl.value || '').trim().toLowerCase();
        const items = (seoDataset[activeTab] || []).filter(i => {
            if (!q) return true;
            return (i.name + ' ' + i.sub).toLowerCase().includes(q);
        });

        if (!items.length) {
            listEl.innerHTML = '<div class="text-center text-muted py-5 small">No matching items found.</div>';
            loadEditor(null);
            return;
        }

        if (!items.some(i => i.uid === activeUid)) {
            activeUid = items[0].uid;
        }

        listEl.innerHTML = items.map(item => {
            const isReady = !!(item.meta_title && item.meta_description);
            const activeCls = item.uid === activeUid ? 'active' : '';
            return `
                <div class="seo-list-item ${activeCls}" data-uid="${item.uid}">
                    <div style="min-width:0; flex:1;">
                        <div class="seo-list-name">${escapeHtml(item.name)}</div>
                        <div class="seo-list-sub">${escapeHtml(item.sub)}</div>
                    </div>
                    <span class="seo-status-dot ${isReady ? 'ready' : 'pending'}" title="${isReady ? 'SEO Ready' : 'Needs SEO'}"></span>
                </div>
            `;
        }).join('');

        listEl.querySelectorAll('.seo-list-item').forEach(el => {
            el.addEventListener('click', function () {
                const uid = this.dataset.uid;
                const found = (seoDataset[activeTab] || []).find(i => i.uid === uid);
                if (found) {
                    activeUid = found.uid;
                    renderList();
                    loadEditor(found);
                }
            });
        });

        loadEditor(items.find(i => i.uid === activeUid) || items[0]);
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    // Tab switching
    document.querySelectorAll('#seoTabs .nav-link').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#seoTabs .nav-link').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeTab = this.dataset.tab;
            activeUid = null;
            searchEl.value = '';
            renderList();
        });
    });

    titleInput.addEventListener('input', syncPreviewAndCounters);
    descInput.addEventListener('input', syncPreviewAndCounters);
    searchEl.addEventListener('input', renderList);

    // Save Active Item via AJAX
    formEl.addEventListener('submit', function (e) {
        e.preventDefault();
        const item = getActiveItem();
        if (!item) return;

        const origHtml = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        fetch(item.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(formEl)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                item.meta_title = titleInput.value.trim();
                item.meta_description = descInput.value.trim();
                if (item.mode === 'page') {
                    item.meta_keywords = kwInput.value.trim();
                    item.meta_robots = robotsInput.value;
                }
                renderList();

                document.getElementById('seo-toast-box').innerHTML =
                    '<div class="alert alert-success alert-dismissible fade show py-2 mb-2 rounded-3"><i class="bi bi-check-circle-fill me-2"></i>' + escapeHtml(data.message) + '<button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button></div>';
                saveBtn.innerHTML = '<i class="bi bi-check2-all me-1"></i> Saved!';
                setTimeout(() => { saveBtn.innerHTML = origHtml; }, 1600);
            }
        })
        .catch(() => {
            document.getElementById('seo-toast-box').innerHTML = '<div class="alert alert-danger py-2 mb-2">Error saving SEO.</div>';
            saveBtn.innerHTML = origHtml;
        })
        .finally(() => {
            saveBtn.disabled = false;
        });
    });

    renderList();
});
</script>
@endpush
