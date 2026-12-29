<?php

namespace Informasi\Controllers;

/**
 * Controller halaman publik di bawah menu Informasi
 * (Struktur Organisasi, FAQ, dan Kontak Kami) dengan sumber data JSON.
 */
class Informasi extends \Base\Controllers\BaseController
{
    public function strukturOrganisasi()
    {
        $json = $this->loadJsonData('struktur_organisasi.json', [
            'judul'        => 'Struktur Organisasi',
            'subjudul'     => 'Susunan kepengurusan dan pembagian bidang layanan perpustakaan',
            'periode'      => '',
            'gambar_bagan' => '',
            'catatan'      => '',
            'pimpinan'     => [],
            'unit'         => [],
        ]);

        $this->data['title']             = $json['judul'] ?? 'Struktur Organisasi';
        $this->data['nama_perpustakaan'] = get_setting_parameter('NamaPerpustakaan') ?? 'Perpustakaan';
        $this->data['struktur']          = $json;

        return view('Informasi\Views\struktur_organisasi', $this->data);
    }

    public function faq()
    {
        $json = $this->loadJsonData('faq.json', [
            'judul'    => 'Pertanyaan yang Sering Diajukan (FAQ)',
            'subjudul' => 'Temukan jawaban seputar keanggotaan, peminjaman koleksi, dan layanan OPAC',
            'items'    => [],
        ]);

        $items = is_array($json['items'] ?? null) ? $json['items'] : [];
        $categories = [];
        foreach ($items as $item) {
            $kat = trim((string) ($item['kategori'] ?? ''));
            if ($kat !== '' && !in_array($kat, $categories, true)) {
                $categories[] = $kat;
            }
        }

        $this->data['title']             = $json['judul'] ?? 'FAQ';
        $this->data['nama_perpustakaan'] = get_setting_parameter('NamaPerpustakaan') ?? 'Perpustakaan';
        $this->data['faq']               = $json;
        $this->data['faq_items']         = $items;
        $this->data['faq_categories']    = $categories;

        return view('Informasi\Views\faq', $this->data);
    }

    public function kontak()
    {
        $json = $this->loadJsonData('kontak.json', [
            'judul'           => 'Kontak Kami',
            'subjudul'        => 'Informasi alamat, jam operasional, dan saluran komunikasi resmi perpustakaan',
            'whatsapp'        => '',
            'catatan_layanan' => '',
            'maps_embed_url'  => '',
            'maps_link'       => '',
            'sosial_media'    => [],
        ]);

        $this->data['title']             = $json['judul'] ?? 'Kontak Kami';
        $this->data['nama_perpustakaan'] = get_setting_parameter('NamaPerpustakaan') ?? 'Perpustakaan';
        $this->data['alamat']            = get_setting_parameter('Alamat') ?? '-';
        $this->data['phone']             = get_setting_parameter('Phone') ?? '-';
        $this->data['email']             = get_setting_parameter('Email') ?? '-';
        $this->data['jam_operasional']   = get_setting_parameter('JamOperasional') ?? '-';
        $this->data['kontak']            = $json;

        return view('Informasi\Views\kontak', $this->data);
    }

    /**
     * Membaca file JSON dari writable/informasi/ dengan fallback aman.
     */
    private function loadJsonData(string $filename, array $fallback): array
    {
        $path = WRITEPATH . 'informasi' . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($path)) {
            return $fallback;
        }

        $raw = file_get_contents($path);
        if ($raw === false || $raw === '') {
            return $fallback;
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return $fallback;
        }

        return array_merge($fallback, $decoded);
    }
}
