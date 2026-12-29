<?= $this->extend('App\Views\layout\opac\layout'); ?>

<?= $this->section('style'); ?>
<style>
    :root {
        --pf-primary: #2d659e;
        --pf-primary-dark: #1e4b7a;
        --pf-primary-soft: #eef4fa;
        --pf-ink: #0f172a;
        --pf-ink-subtle: #334155;
        --pf-muted: #64748b;
        --pf-border: #e2e8f0;
        --pf-line: #cbd5e1;
        --pf-bg: #f8fafc;
        --pf-radius: 14px;
        --pf-radius-sm: 10px;
        --pf-shadow: 0 4px 14px rgba(15, 23, 42, .05), 0 1px 3px rgba(15, 23, 42, .06);
        --pf-shadow-hover: 0 10px 24px rgba(45, 101, 158, .12), 0 2px 6px rgba(15, 23, 42, .06);
    }

    body { background: var(--pf-bg); }

    .info-page {
        max-width: 1440px;
        margin: 0 auto;
        padding: 110px 2rem 56px;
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

    .org-hero-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 24px;
    }

    .pf-title { margin: 0 0 4px; font-size: 28px; line-height: 36px; font-weight: 800; color: var(--pf-ink); letter-spacing: -0.02em; }
    .pf-subtitle { margin: 0; font-size: 15.5px; line-height: 24px; color: var(--pf-muted); }

    .org-period-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--pf-primary-soft);
        color: var(--pf-primary);
        font-size: 13px;
        font-weight: 700;
        border: 1px solid rgba(45, 101, 158, .18);
    }

    .pf-card {
        background: #fff;
        border: 1px solid var(--pf-border);
        border-radius: var(--pf-radius);
        box-shadow: var(--pf-shadow);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .pf-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 24px;
        border-bottom: 1px solid var(--pf-border);
        font-size: 17px;
        font-weight: 700;
        color: var(--pf-ink);
        background: #fff;
    }
    .pf-card-header i { color: var(--pf-primary); }
    .pf-card-body { padding: 32px 24px; }

    .org-chart-img {
        display: block;
        width: 100%;
        height: auto;
        max-height: 680px;
        object-fit: contain;
        margin: 0 auto;
        border-radius: var(--pf-radius-sm);
        border: 1px solid var(--pf-border);
        background: #fff;
    }

    /* Avatar responsif 1:1 */
    .org-avatar {
        width: clamp(96px, 8.5vw, 120px);
        aspect-ratio: 1 / 1;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #eef4fa 0%, #dbeafe 100%);
        color: var(--pf-primary);
        font-weight: 800;
        font-size: 28px;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px rgba(45, 101, 158, .22);
    }

    .org-avatar--sm {
        width: clamp(64px, 6vw, 78px);
        font-size: 20px;
        box-shadow: 0 0 0 1.5px rgba(45, 101, 158, .2);
    }

    .org-avatar--leader {
        width: clamp(112px, 10vw, 144px);
        margin: 0 auto 14px;
        background: rgba(255, 255, 255, .18);
        color: #fff;
        border: 4px solid rgba(255, 255, 255, .7);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .25);
        font-size: 34px;
    }

    .org-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }

    /* Tree Layout */
    .org-tree {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Pimpinan Card */
    .org-leader-wrap {
        position: relative;
        width: 100%;
        max-width: 480px;
    }

    .org-leader-card {
        text-align: center;
        padding: 28px 24px 24px;
        border-radius: var(--pf-radius);
        background: linear-gradient(145deg, var(--pf-primary) 0%, var(--pf-primary-dark) 100%);
        color: #fff;
        box-shadow: 0 10px 28px rgba(45, 101, 158, .24);
        position: relative;
    }

    .org-leader-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .18);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .org-leader-name { font-size: 20px; font-weight: 800; margin: 0 0 4px; }
    .org-leader-nip { font-size: 13px; opacity: .85; margin: 0 0 10px; }
    .org-leader-desc { font-size: 13.5px; opacity: .92; margin: 0; line-height: 1.6; }

    /* Garis konektor dari pimpinan ke barisan unit */
    .org-stem-down {
        width: 2px;
        height: 28px;
        background: var(--pf-line);
        margin: 0 auto;
    }

    /* Grid unit (Parent row) dengan garis horizontal atas */
    .org-units-row {
        position: relative;
        display: grid;
        grid-template-columns: repeat(var(--org-cols, 4), minmax(0, 1fr));
        gap: 20px;
        width: 100%;
        padding-top: 24px;
        align-items: start;
    }

    .org-units-row.is-single {
        max-width: 100%;
        margin: 0 auto;
    }

    .org-units-row.is-single > .org-branch > .org-unit-card {
        max-width: 480px;
        width: 100%;
        margin: 0 auto;
    }

    .org-units-row.is-pair {
        max-width: 1040px;
        margin: 0 auto;
    }

    /* Garis horizontal penghubung antar kolom (desktop) */
    .org-units-row.has-multi::before {
        content: "";
        position: absolute;
        top: 0;
        left: calc(100% / (var(--org-cols, 4) * 2));
        right: calc(100% / (var(--org-cols, 4) * 2));
        height: 2px;
        background: var(--pf-line);
    }

    .org-branch {
        position: relative;
        display: flex;
        flex-direction: column;
    }

    /* Garis vertikal turun ke masing-masing kartu parent */
    .org-branch::before {
        content: "";
        position: absolute;
        top: -24px;
        left: 50%;
        width: 2px;
        height: 24px;
        background: var(--pf-line);
        transform: translateX(-50%);
    }

    /* Kartu Parent */
    .org-unit-card {
        background: #fff;
        border: 1px solid var(--pf-border);
        border-top: 4px solid var(--pf-primary);
        border-radius: var(--pf-radius);
        padding: 22px 18px 18px;
        box-shadow: var(--pf-shadow);
        transition: transform .2s ease, box-shadow .2s ease;
        text-align: center;
    }

    .org-unit-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--pf-shadow-hover);
    }

    .org-unit-top {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .org-unit-role {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        background: var(--pf-primary-soft);
        font-size: 11.5px;
        font-weight: 700;
        color: var(--pf-primary);
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .org-unit-name {
        font-size: 16px;
        font-weight: 700;
        color: var(--pf-ink);
        margin: 0;
        line-height: 1.35;
    }

    .org-unit-nip {
        font-size: 12px;
        color: var(--pf-muted);
        margin: 2px 0 0;
    }

    .org-unit-tasks {
        margin: 0;
        padding: 12px 0 0;
        border-top: 1px dashed var(--pf-border);
        list-style: none;
        text-align: left;
        color: var(--pf-ink-subtle);
        font-size: 13.5px;
        line-height: 1.55;
    }

    .org-unit-tasks li {
        position: relative;
        padding-left: 18px;
    }

    .org-unit-tasks li + li { margin-top: 6px; }

    .org-unit-tasks li::before {
        content: "•";
        position: absolute;
        left: 4px;
        top: 0;
        color: var(--pf-primary);
        font-weight: 700;
    }

    /* Child tree di bawah Parent: default horizontal, otomatis vertikal saat layar sempit */
    .org-children-stem {
        width: 2px;
        height: 20px;
        background: var(--pf-line);
        margin: 0 auto;
    }

    .org-children-wrap {
        position: relative;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 14px;
        width: 100%;
        padding-top: 20px;
        align-items: start;
    }

    .org-children-wrap.is-single-child {
        max-width: 100%;
        margin: 0 auto;
    }

    .org-children-wrap.is-single-child > .org-branch > .org-child-card {
        max-width: 460px;
        width: 100%;
        margin: 0 auto;
    }

    .org-children-wrap.has-multi::before {
        content: "";
        position: absolute;
        top: 0;
        left: calc(100% / (var(--child-cols, 2) * 2));
        right: calc(100% / (var(--child-cols, 2) * 2));
        height: 2px;
        background: var(--pf-line);
    }

    .org-children-wrap > .org-branch::before {
        top: -20px;
        height: 20px;
    }

    .org-child-card {
        position: relative;
        background: #f8fafc;
        border: 1px solid var(--pf-border);
        border-top: 3px solid var(--pf-primary);
        border-radius: var(--pf-radius-sm);
        padding: 16px 14px;
        text-align: left;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
    }

    .org-child-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .org-child-card .org-unit-role {
        font-size: 10.5px;
        padding: 2px 8px;
        margin-bottom: 3px;
    }

    .org-child-card .org-unit-name {
        font-size: 14.5px;
    }

    .org-child-card .org-unit-tasks {
        font-size: 13px;
        padding-top: 8px;
    }

    /* Tablet & Mobile: otomatis beralih ke vertikal */
    @media (max-width: 1100px) {
        .org-units-row {
            grid-template-columns: 1fr;
            padding-top: 0;
        }
        .org-units-row.has-multi::before,
        .org-units-row > .org-branch::before {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .org-children-wrap {
            grid-template-columns: 1fr;
            padding-top: 0;
            padding-left: 16px;
            border-left: 2px solid var(--pf-line);
            margin-top: 12px;
        }
        .org-children-stem,
        .org-children-wrap.has-multi::before,
        .org-children-wrap > .org-branch::before {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .info-page { padding: 96px 1rem 36px; }
        .pf-card-body { padding: 20px 14px; }
        .org-units-row {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('content'); ?>
<?php
$gambarBagan = trim((string) ($struktur['gambar_bagan'] ?? ''));
$pimpinan    = is_array($struktur['pimpinan'] ?? null) ? $struktur['pimpinan'] : [];
$units       = is_array($struktur['unit'] ?? null) ? $struktur['unit'] : [];
$unitCount   = max(1, min(4, count($units)));

$getInitials = static function (string $name): string {
    $words = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= mb_strtoupper(mb_substr($w, 0, 1));
    }
    return $initials !== '' ? $initials : 'P';
};

$renderAvatar = static function (array $person, string $extraClass = '') use ($getInitials): string {
    $foto = trim((string) ($person['foto'] ?? ''));
    $nama = (string) ($person['nama'] ?? 'Pengurus');
    $hasFile = $foto !== '' && (str_starts_with($foto, 'https://') || is_file(FCPATH . ltrim($foto, '/')));
    $src = str_starts_with($foto, 'https://') ? $foto : base_url(ltrim($foto, '/'));

    $html = '<div class="org-avatar ' . esc($extraClass, 'attr') . '">';
    if ($hasFile) {
        $html .= '<img src="' . esc($src, 'attr') . '" alt="Foto ' . esc($nama, 'attr') . '" loading="lazy">';
    } else {
        $html .= '<span>' . esc($getInitials($nama)) . '</span>';
    }
    $html .= '</div>';
    return $html;
};

$renderMeta = static function (array $person): string {
    $parts = [];
    $nip = trim((string) ($person['nip'] ?? ''));
    $gol = trim((string) ($person['golongan'] ?? ''));
    if ($nip !== '') {
        $parts[] = 'NIP. ' . esc($nip);
    }
    if ($gol !== '') {
        $parts[] = 'Gol. ' . esc($gol);
    }
    return implode(' · ', $parts);
};

$renderBranch = null;
$renderBranch = static function (array $node, bool $isChild = false) use (&$renderBranch, $renderAvatar, $renderMeta): void {
    $children = is_array($node['children'] ?? null) ? $node['children'] : [];
    $metaText = $renderMeta($node);
    ?>
    <div class="org-branch">
        <?php if (!$isChild): ?>
            <div class="org-unit-card">
                <div class="org-unit-top">
                    <?= $renderAvatar($node) ?>
                    <span class="org-unit-role"><?= esc($node['jabatan'] ?? '-') ?></span>
                    <div>
                        <h3 class="org-unit-name"><?= esc($node['nama'] ?? '-') ?></h3>
                        <?php if ($metaText !== ''): ?>
                            <p class="org-unit-nip"><?= $metaText ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!empty($node['deskripsi'])): ?>
                    <p class="small text-muted mb-2"><?= esc($node['deskripsi']) ?></p>
                <?php endif; ?>
                <?php if (!empty($node['tugas']) && is_array($node['tugas'])): ?>
                    <ul class="org-unit-tasks">
                        <?php foreach ($node['tugas'] as $tugas): ?>
                            <li><?= esc($tugas) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="org-child-card">
                <div class="org-child-head">
                    <?= $renderAvatar($node, 'org-avatar--sm') ?>
                    <div>
                        <span class="org-unit-role"><?= esc($node['jabatan'] ?? '-') ?></span>
                        <h4 class="org-unit-name"><?= esc($node['nama'] ?? '-') ?></h4>
                        <?php if ($metaText !== ''): ?>
                            <p class="org-unit-nip"><?= $metaText ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!empty($node['deskripsi'])): ?>
                    <p class="small text-muted mb-2"><?= esc($node['deskripsi']) ?></p>
                <?php endif; ?>
                <?php if (!empty($node['tugas']) && is_array($node['tugas'])): ?>
                    <ul class="org-unit-tasks">
                        <?php foreach ($node['tugas'] as $tugas): ?>
                            <li><?= esc($tugas) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($children)): ?>
            <?php
            $childCount = count($children);
            $childClasses = ['org-children-wrap'];
            if ($childCount > 1) {
                $childClasses[] = 'has-multi';
            } else {
                $childClasses[] = 'is-single-child';
            }
            ?>
            <div class="org-children-stem" aria-hidden="true"></div>
            <div class="<?= implode(' ', $childClasses) ?>" style="--child-cols: <?= min(4, $childCount) ?>;">
                <?php foreach ($children as $child): ?>
                    <?php if (is_array($child)) { $renderBranch($child, true); } ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
};
?>
<div class="info-page">
    <nav aria-label="Breadcrumb">
        <ol class="pf-breadcrumb">
            <li><a href="<?= base_url('home') ?>">Beranda</a></li>
            <li><span>Informasi</span></li>
            <li aria-current="page">Struktur Organisasi</li>
        </ol>
    </nav>

    <div class="org-hero-head">
        <div>
            <h1 class="pf-title"><?= esc($struktur['judul'] ?? 'Struktur Organisasi') ?></h1>
            <p class="pf-subtitle"><?= esc($struktur['subjudul'] ?? '') ?></p>
        </div>
        <?php if (!empty($struktur['periode'])): ?>
            <span class="org-period-pill">
                <i class="fa-regular fa-calendar-check"></i><?= esc($struktur['periode']) ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if ($gambarBagan !== '' && is_file(FCPATH . ltrim($gambarBagan, '/'))): ?>
        <div class="pf-card">
            <div class="pf-card-header">
                <span><i class="fa-solid fa-sitemap me-2"></i>Bagan Struktur Organisasi</span>
                <a href="<?= base_url(ltrim($gambarBagan, '/')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-expand me-1"></i>Lihat Ukuran Penuh
                </a>
            </div>
            <div class="pf-card-body">
                <img src="<?= base_url(ltrim($gambarBagan, '/')) ?>" alt="Bagan Struktur Organisasi <?= esc($nama_perpustakaan, 'attr') ?>" class="org-chart-img">
            </div>
        </div>
    <?php endif; ?>

    <div class="pf-card">
        <div class="pf-card-header">
            <span><i class="fa-solid fa-users-gear me-2"></i>Susunan Pengurus &amp; Bidang Layanan</span>
        </div>
        <div class="pf-card-body">
            <div class="org-tree">
                <?php if (!empty($pimpinan)): ?>
                    <div class="org-leader-wrap">
                        <div class="org-leader-card">
                            <?= $renderAvatar($pimpinan, 'org-avatar--leader') ?>
                            <div class="org-leader-badge"><?= esc($pimpinan['jabatan'] ?? 'Pimpinan') ?></div>
                            <h2 class="org-leader-name"><?= esc($pimpinan['nama'] ?? '-') ?></h2>
                            <?php $leaderMeta = $renderMeta($pimpinan); ?>
                            <?php if ($leaderMeta !== ''): ?>
                                <p class="org-leader-nip"><?= $leaderMeta ?></p>
                            <?php endif; ?>
                            <?php if (!empty($pimpinan['deskripsi'])): ?>
                                <p class="org-leader-desc"><?= esc($pimpinan['deskripsi']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pimpinan) && !empty($units)): ?>
                    <div class="org-stem-down" aria-hidden="true"></div>
                <?php endif; ?>

                <?php if (!empty($units)): ?>
                    <?php
                    $rowClasses = ['org-units-row'];
                    if (count($units) > 1) {
                        $rowClasses[] = 'has-multi';
                    }
                    if (count($units) === 1) {
                        $rowClasses[] = 'is-single';
                    } elseif (count($units) === 2) {
                        $rowClasses[] = 'is-pair';
                    }
                    ?>
                    <div class="<?= implode(' ', $rowClasses) ?>" style="--org-cols: <?= $unitCount ?>;">
                        <?php foreach ($units as $unit): ?>
                            <?php if (is_array($unit)) { $renderBranch($unit, false); } ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection('content'); ?>
