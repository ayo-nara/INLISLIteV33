<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('style'); ?>
<style>
    :root {
        --pf-primary: #2d659e;
        --pf-primary-hover: #24527f;
        --pf-primary-soft: #eef4fa;
        --pf-ink: #1f2937;
        --pf-ink-subtle: #374151;
        --pf-muted: #6b7280;
        --pf-border: #e5e7eb;
        --pf-bg: #f7f7f8;
        --pf-radius: 12px;
        --pf-shadow: 0 1px 3px rgba(16, 24, 40, .08), 0 1px 2px rgba(16, 24, 40, .04);
    }

    body { background: var(--pf-bg); }

    .info-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 110px 2rem 48px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: var(--pf-ink);
    }

    .pf-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 16px;
        padding: 0;
        list-style: none;
        font-size: 14px;
        color: var(--pf-muted);
    }
    .pf-breadcrumb a { color: var(--pf-primary); font-weight: 500; text-decoration: none; }
    .pf-breadcrumb a:hover { text-decoration: underline; }
    .pf-breadcrumb li + li::before { content: "/"; margin-right: 8px; color: var(--pf-muted); }
    .pf-breadcrumb [aria-current] { color: var(--pf-ink); font-weight: 600; }

    .pf-title { margin: 0 0 4px; font-size: 28px; line-height: 36px; font-weight: 700; color: var(--pf-ink); }
    .pf-subtitle { margin: 0 0 24px; font-size: 16px; line-height: 24px; color: var(--pf-muted); }

    .faq-toolbar {
        background: #fff;
        border: 1px solid var(--pf-border);
        border-radius: var(--pf-radius);
        padding: 16px 20px;
        box-shadow: var(--pf-shadow);
        margin-bottom: 20px;
    }

    .faq-filter-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .faq-pill {
        border: 1px solid var(--pf-border);
        background: #fff;
        color: var(--pf-ink-subtle);
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s ease;
    }

    .faq-pill.active,
    .faq-pill:hover {
        background: var(--pf-primary);
        border-color: var(--pf-primary);
        color: #fff;
    }

    /* Parent Category Accordion */
    .faq-parent-accordion > .accordion-item {
        border: 1px solid var(--pf-border);
        border-radius: var(--pf-radius) !important;
        overflow: hidden;
        margin-bottom: 14px;
        box-shadow: var(--pf-shadow);
        background: #fff;
    }

    .faq-parent-btn {
        font-weight: 700;
        font-size: 17px;
        color: var(--pf-ink);
        background: #fff;
        padding: 18px 22px;
        gap: 12px;
    }

    .faq-parent-btn:not(.collapsed) {
        background: var(--pf-primary-soft);
        color: var(--pf-primary);
        box-shadow: inset 0 -1px 0 var(--pf-border);
    }

    .faq-cat-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--pf-primary-soft);
        color: var(--pf-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .faq-parent-btn:not(.collapsed) .faq-cat-icon {
        background: var(--pf-primary);
        color: #fff;
    }

    .faq-cat-count {
        margin-left: auto;
        margin-right: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--pf-primary);
        background: var(--pf-primary-soft);
        padding: 3px 10px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    .faq-parent-btn::after {
        margin-left: 0 !important;
    }

    .faq-parent-body {
        padding: 16px 20px;
        background: #fafafa;
    }

    /* Child Question Accordion */
    .faq-child-accordion .accordion-item {
        border: 1px solid var(--pf-border);
        border-radius: 10px !important;
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }

    .faq-child-accordion .accordion-item:last-child {
        margin-bottom: 0;
    }

    .faq-child-accordion .accordion-button {
        font-weight: 600;
        font-size: 15px;
        color: var(--pf-ink);
        background: #fff;
        padding: 14px 18px;
        align-items: flex-start;
        gap: 10px;
    }

    .faq-q-num {
        min-width: 26px;
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: var(--pf-primary);
        flex-shrink: 0;
    }

    .faq-child-accordion .accordion-button:not(.collapsed) {
        background: #fff;
        color: var(--pf-primary);
        box-shadow: inset 0 -1px 0 var(--pf-border);
    }

    .faq-child-accordion .accordion-body {
        font-size: 14.5px;
        line-height: 1.7;
        color: var(--pf-ink-subtle);
        padding: 14px 18px;
        background: #fff;
    }

    .faq-cta {
        margin-top: 28px;
        background: #fff;
        border: 1px solid var(--pf-border);
        border-radius: var(--pf-radius);
        padding: 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: var(--pf-shadow);
    }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('content'); ?>
<?php
$groupedItems = [];
foreach ($faq_items as $item) {
    $kat = trim((string) ($item['kategori'] ?? 'Umum'));
    $groupedItems[$kat][] = $item;
}

$categoryIcons = [
    'Informasi Umum'            => 'fa-solid fa-circle-info',
    'Keanggotaan'               => 'fa-solid fa-id-card',
    'Peminjaman & Pengembalian' => 'fa-solid fa-book-open-reader',
    'Koleksi & Fasilitas'       => 'fa-solid fa-building-columns',
    'Tata Tertib'               => 'fa-solid fa-scale-balanced',
    'Kontak & Pengaduan'        => 'fa-solid fa-headset',
];
?>
<div class="info-page">
    <nav aria-label="Breadcrumb">
        <ol class="pf-breadcrumb">
            <li><a href="<?= base_url('home') ?>">Beranda</a></li>
            <li><span>Informasi</span></li>
            <li aria-current="page">FAQ</li>
        </ol>
    </nav>

    <h1 class="pf-title"><?= esc($faq['judul'] ?? 'FAQ') ?></h1>
    <p class="pf-subtitle"><?= esc($faq['subjudul'] ?? '') ?></p>

    <div class="faq-toolbar">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="search" id="faqSearchInput" class="form-control border-start-0" placeholder="Cari pertanyaan atau kata kunci..." aria-label="Cari pertanyaan FAQ">
        </div>

        <?php if (!empty($faq_categories)): ?>
            <div class="faq-filter-pills" role="group" aria-label="Filter kategori FAQ">
                <button type="button" class="faq-pill active" data-category="all">Semua (<?= count($faq_items) ?>)</button>
                <?php foreach ($faq_categories as $kat): ?>
                    <button type="button" class="faq-pill" data-category="<?= esc($kat, 'attr') ?>">
                        <?= esc($kat) ?> (<?= count($groupedItems[$kat] ?? []) ?>)
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($groupedItems)): ?>
        <div class="accordion faq-parent-accordion" id="faqParentAccordion">
            <?php $catIdx = 0; ?>
            <?php foreach ($groupedItems as $kat => $items): ?>
                <?php
                $parentCollapseId = 'faqCatCollapse' . $catIdx;
                $parentHeadingId  = 'faqCatHeading' . $catIdx;
                $childAccordionId = 'faqChildAccordion' . $catIdx;
                $iconClass        = $categoryIcons[$kat] ?? 'fa-solid fa-folder-open';
                ?>
                <div class="accordion-item faq-category-group" data-category="<?= esc($kat, 'attr') ?>">
                    <h2 class="accordion-header" id="<?= $parentHeadingId ?>">
                        <button class="accordion-button faq-parent-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $parentCollapseId ?>" aria-expanded="false" aria-controls="<?= $parentCollapseId ?>">
                            <span class="faq-cat-icon"><i class="<?= esc($iconClass, 'attr') ?>"></i></span>
                            <span><?= esc($kat) ?></span>
                            <span class="faq-cat-count"><?= count($items) ?> pertanyaan</span>
                        </button>
                    </h2>
                    <div id="<?= $parentCollapseId ?>" class="accordion-collapse collapse" aria-labelledby="<?= $parentHeadingId ?>" data-bs-parent="#faqParentAccordion">
                        <div class="accordion-body faq-parent-body">
                            <div class="accordion faq-child-accordion" id="<?= $childAccordionId ?>">
                                <?php foreach ($items as $qIdx => $item): ?>
                                    <?php
                                    $question   = (string) ($item['pertanyaan'] ?? '');
                                    $answer     = (string) ($item['jawaban'] ?? '');
                                    $qCollapse  = 'faqQCollapse' . $catIdx . '_' . $qIdx;
                                    $qHeading   = 'faqQHeading' . $catIdx . '_' . $qIdx;
                                    ?>
                                    <div class="accordion-item faq-item" data-text="<?= esc(mb_strtolower($kat . ' ' . $question . ' ' . $answer), 'attr') ?>">
                                        <h3 class="accordion-header" id="<?= $qHeading ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $qCollapse ?>" aria-expanded="false" aria-controls="<?= $qCollapse ?>">
                                                <span class="faq-q-num"><?= ($qIdx + 1) ?>.</span>
                                                <span><?= esc($question) ?></span>
                                            </button>
                                        </h3>
                                        <div id="<?= $qCollapse ?>" class="accordion-collapse collapse" aria-labelledby="<?= $qHeading ?>" data-bs-parent="#<?= $childAccordionId ?>">
                                            <div class="accordion-body">
                                                <?= nl2br(esc($answer)) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $catIdx++; ?>
            <?php endforeach; ?>
        </div>

        <div id="faqEmptyState" class="alert alert-light border text-center py-4 d-none">
            <i class="fa-regular fa-circle-question fa-2x text-muted mb-2 d-block"></i>
            Tidak ada pertanyaan yang cocok dengan pencarian Anda.
        </div>
    <?php else: ?>
        <div class="alert alert-info">Belum ada data FAQ. Silakan isi melalui <code>writable/informasi/faq.json</code>.</div>
    <?php endif; ?>

    <div class="faq-cta">
        <div>
            <h2 class="h5 fw-bold mb-1">Pertanyaan Anda belum terjawab?</h2>
            <p class="text-muted mb-0">Tim layanan <?= esc($nama_perpustakaan) ?> siap membantu Anda.</p>
        </div>
        <a href="<?= base_url('kontak') ?>" class="btn btn-primary px-4 py-2 fw-semibold">
            <i class="fa-solid fa-envelope me-2"></i>Hubungi Kami
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('faqSearchInput');
    const pills = document.querySelectorAll('.faq-pill');
    const groups = document.querySelectorAll('.faq-category-group');
    const emptyState = document.getElementById('faqEmptyState');
    let activeCategory = 'all';

    function setCollapseState(collapseEl, btnEl, open) {
        if (!collapseEl || !btnEl) return;
        collapseEl.classList.toggle('show', open);
        btnEl.classList.toggle('collapsed', !open);
        btnEl.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function applyFilter() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let totalVisibleGroups = 0;

        groups.forEach(function (group) {
            const cat = group.getAttribute('data-category') || '';
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            const items = group.querySelectorAll('.faq-item');
            const countBadge = group.querySelector('.faq-cat-count');
            const parentCollapse = group.querySelector(':scope > .accordion-collapse');
            const parentBtn = group.querySelector(':scope > .accordion-header > .accordion-button');

            let visibleInGroup = 0;
            items.forEach(function (item) {
                const text = item.getAttribute('data-text') || '';
                const matchText = keyword === '' || text.indexOf(keyword) !== -1;
                const showItem = matchCat && matchText;
                item.classList.toggle('d-none', !showItem);
                if (showItem) visibleInGroup++;
            });

            const showGroup = matchCat && visibleInGroup > 0;
            group.classList.toggle('d-none', !showGroup);
            if (countBadge) {
                countBadge.textContent = visibleInGroup + ' pertanyaan';
            }

            if (showGroup) {
                totalVisibleGroups++;
                // Otomatis buka kategori saat user mencari atau memilih kategori spesifik
                if (keyword !== '' || activeCategory !== 'all') {
                    setCollapseState(parentCollapse, parentBtn, true);
                } else {
                    setCollapseState(parentCollapse, parentBtn, false);
                }
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', totalVisibleGroups > 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            activeCategory = pill.getAttribute('data-category') || 'all';
            applyFilter();
        });
    });
});
</script>
<?= $this->endSection('content'); ?>
