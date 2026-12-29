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
        max-width: 1400px;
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

    .pf-card {
        background: #fff;
        border: 1px solid var(--pf-border);
        border-radius: var(--pf-radius);
        box-shadow: var(--pf-shadow);
        overflow: hidden;
        height: 100%;
    }
    .pf-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 16px 24px;
        border-bottom: 1px solid var(--pf-border);
        font-size: 18px;
        font-weight: 600;
        color: var(--pf-ink);
    }
    .pf-card-header i { color: var(--pf-primary); }
    .pf-card-body { padding: 24px; }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .contact-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: var(--pf-primary-soft);
        color: var(--pf-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .contact-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--pf-muted);
        margin-bottom: 2px;
    }

    .contact-value {
        font-size: 15px;
        color: var(--pf-ink);
        line-height: 1.6;
        word-break: break-word;
    }

    .contact-value a {
        color: var(--pf-primary);
        text-decoration: none;
        font-weight: 500;
    }
    .contact-value a:hover { text-decoration: underline; }

    .map-frame {
        width: 100%;
        min-height: 360px;
        border: 0;
        border-radius: 8px;
    }
</style>
<?= $this->endSection('style'); ?>

<?= $this->section('content'); ?>
<?php
$whatsapp     = trim((string) ($kontak['whatsapp'] ?? ''));
$mapsEmbedUrl = trim((string) ($kontak['maps_embed_url'] ?? ''));
if (preg_match('/src=["\']([^"\']+)["\']/i', $mapsEmbedUrl, $m)) {
    $mapsEmbedUrl = trim($m[1]);
}
$mapsLink     = trim((string) ($kontak['maps_link'] ?? ''));
$sosmedList   = is_array($kontak['sosial_media'] ?? null) ? $kontak['sosial_media'] : [];
$waDigits     = preg_replace('/\D+/', '', $whatsapp);
?>
<div class="info-page">
    <nav aria-label="Breadcrumb">
        <ol class="pf-breadcrumb">
            <li><a href="<?= base_url('home') ?>">Beranda</a></li>
            <li><span>Informasi</span></li>
            <li aria-current="page">Kontak Kami</li>
        </ol>
    </nav>

    <h1 class="pf-title"><?= esc($kontak['judul'] ?? 'Kontak Kami') ?></h1>
    <p class="pf-subtitle"><?= esc($kontak['subjudul'] ?? '') ?></p>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="pf-card">
                <div class="pf-card-header">
                    <i class="fa-solid fa-address-book"></i>
                    <span>Informasi Layanan <?= esc($nama_perpustakaan) ?></span>
                </div>
                <div class="pf-card-body">
                    <?php if (!empty($kontak['catatan_layanan'])): ?>
                        <p class="text-muted mb-4"><?= esc($kontak['catatan_layanan']) ?></p>
                    <?php endif; ?>

                    <ul class="contact-list">
                        <li class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <div class="contact-label">Alamat</div>
                                <div class="contact-value"><?= esc($alamat) ?></div>
                            </div>
                        </li>

                        <li class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <div class="contact-label">Telepon</div>
                                <div class="contact-value">
                                    <?php if ($phone !== '' && $phone !== '-'): ?>
                                        <a href="tel:<?= esc(preg_replace('/\s+/', '', $phone), 'attr') ?>"><?= esc($phone) ?></a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>

                        <?php if ($waDigits !== ''): ?>
                            <li class="contact-item">
                                <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
                                <div>
                                    <div class="contact-label">WhatsApp Layanan</div>
                                    <div class="contact-value">
                                        <a href="https://wa.me/<?= esc($waDigits, 'attr') ?>" target="_blank" rel="noopener"><?= esc($whatsapp) ?></a>
                                    </div>
                                </div>
                            </li>
                        <?php endif; ?>

                        <li class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <div class="contact-label">Email</div>
                                <div class="contact-value">
                                    <?php if ($email !== '' && $email !== '-'): ?>
                                        <a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>

                        <li class="contact-item">
                            <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <div class="contact-label">Jam Operasional</div>
                                <div class="contact-value"><?= nl2br(esc($jam_operasional)) ?></div>
                            </div>
                        </li>
                    </ul>

                    <?php
                    $activeSosmed = array_filter($sosmedList, static fn($s) => !empty($s['url']));
                    ?>
                    <?php if (!empty($activeSosmed)): ?>
                        <hr class="my-4">
                        <div class="contact-label mb-2">Media Sosial Resmi</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($activeSosmed as $sm): ?>
                                <a href="<?= esc($sm['url'], 'attr') ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                    <i class="<?= esc($sm['ikon'] ?? 'fa-solid fa-link', 'attr') ?> me-1"></i><?= esc($sm['nama'] ?? 'Tautan') ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="pf-card">
                <div class="pf-card-header">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span>Lokasi &amp; Layanan Online</span>
                </div>
                <div class="pf-card-body d-flex flex-column justify-content-between gap-4">
                    <?php if ($mapsEmbedUrl !== '' && str_starts_with($mapsEmbedUrl, 'https://')): ?>
                        <div>
                            <iframe class="map-frame" src="<?= esc($mapsEmbedUrl, 'attr') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi <?= esc($nama_perpustakaan, 'attr') ?>"></iframe>
                            <?php if ($mapsLink !== '' && str_starts_with($mapsLink, 'https://')): ?>
                                <div class="mt-2 text-end">
                                    <a href="<?= esc($mapsLink, 'attr') ?>" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none">
                                        Buka di Google Maps <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-4 rounded-3 border bg-light text-center">
                            <i class="fa-solid fa-map-pin fa-2x text-primary mb-2"></i>
                            <h2 class="h6 fw-bold mb-1"><?= esc($nama_perpustakaan) ?></h2>
                            <p class="small text-muted mb-3"><?= esc($alamat) ?></p>
                            <?php if ($mapsLink !== '' && str_starts_with($mapsLink, 'https://')): ?>
                                <a href="<?= esc($mapsLink, 'attr') ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-location-arrow me-1"></i>Petunjuk Arah
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 rounded-3 border bg-white">
                        <div class="fw-semibold mb-2">Saluran Layanan Cepat</div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('home/usulan-koleksi') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fa-solid fa-book-medical me-1"></i>Usulan Koleksi
                            </a>
                            <a href="<?= base_url('home/survey') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fa-solid fa-clipboard-list me-1"></i>Survei Kepuasan
                            </a>
                            <a href="<?= base_url('faq') ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="fa-solid fa-circle-question me-1"></i>Lihat FAQ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection('content'); ?>
