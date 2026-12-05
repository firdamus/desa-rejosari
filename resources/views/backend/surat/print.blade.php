<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Cetak {{ $surat->jenis_surat }} — {{ $surat->tracking_code }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; color: #111; margin: 0; padding: 32px; background: #f8fafc; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; padding: 48px 56px; border: 1px solid #e2e8f0; }
        .kop { display: flex; align-items: center; gap: 18px; border-bottom: 3px double #111; padding-bottom: 14px; margin-bottom: 24px; }
        .kop img { width: 72px; height: 72px; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2, .kop-text h3, .kop-text p { margin: 2px 0; }
        .kop-text h2 { font-size: 16px; text-transform: uppercase; letter-spacing: .5px; }
        .kop-text h3 { font-size: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .kop-text p { font-size: 12px; }
        .title { text-align: center; margin: 20px 0 24px; }
        .title h4 { margin: 0; font-size: 16px; text-decoration: underline; text-transform: uppercase; }
        .title p { margin: 4px 0 0; font-size: 13px; }
        .body-text { font-size: 14px; line-height: 1.7; text-align: justify; }
        table.data { width: 100%; border-collapse: collapse; margin: 16px 0 20px; font-size: 14px; }
        table.data td { padding: 5px 4px; vertical-align: top; }
        table.data td:first-child { width: 180px; }
        table.data td:nth-child(2) { width: 14px; }
        .sign { margin-top: 44px; display: flex; justify-content: flex-end; }
        .sign-box { width: 260px; text-align: center; font-size: 14px; }
        .sign-space { height: 76px; }
        .print-actions { max-width: 780px; margin: 0 auto 16px; display: flex; gap: 8px; justify-content: flex-end; }
        .btn { padding: 8px 16px; border-radius: 8px; border: 0; cursor: pointer; font-family: sans-serif; font-size: 12px; font-weight: 700; }
        .btn-primary { background: #1a5c2a; color: #fff; }
        .btn-muted { background: #e2e8f0; color: #1e293b; text-decoration: none; }
        @media print {
            body { padding: 0; background: #fff; }
            .sheet { border: 0; padding: 12px 20px; }
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <a href="{{ route('admin.surat.index') }}" class="btn btn-muted">&larr; Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="kop">
            <img src="{{ asset(ltrim($siteSettings['logo'] ?? '/images/logo.png', '/')) }}" alt="Logo Desa" />
            <div class="kop-text">
                <h2>Pemerintah {{ $siteSettings['regency_name'] }}</h2>
                <h2>{{ $siteSettings['district_name'] }}</h2>
                <h3>Pemerintah {{ $siteSettings['village_name'] }}</h3>
                <p>{{ $siteSettings['address'] }} &bull; Email: {{ $siteSettings['email'] }}</p>
            </div>
        </div>

        <div class="title">
            <h4>{{ $surat->jenis_surat }}</h4>
            <p>Nomor: {{ $surat->nomor_surat ?: '....../PEM-RJS/'.date('Y') }}</p>
        </div>

        <div class="body-text">
            <p>Yang bertanda tangan di bawah ini Kepala {{ $siteSettings['village_name'] }}, {{ $siteSettings['district_name'] }}, {{ $siteSettings['regency_name'] }}, Provinsi {{ $siteSettings['province_name'] }}, menerangkan dengan sebenarnya bahwa:</p>

            <table class="data">
                <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $surat->nama_pemohon }}</strong></td></tr>
                <tr><td>NIK</td><td>:</td><td>{{ $surat->nik }}</td></tr>
                <tr><td>Wilayah Dusun</td><td>:</td><td>{{ $surat->dusun }}</td></tr>
                <tr><td>Alamat</td><td>:</td><td>{{ $surat->alamat }}</td></tr>
                <tr><td>Keperluan</td><td>:</td><td>{{ $surat->keperluan }}</td></tr>
                @if($surat->keterangan)
                    <tr><td>Keterangan Tambahan</td><td>:</td><td>{{ $surat->keterangan }}</td></tr>
                @endif
            </table>

            <p>Berdasarkan catatan administrasi kependudukan kami, yang bersangkutan benar berdomisili di wilayah {{ $siteSettings['village_name'] }}, {{ $siteSettings['district_name'] }}. Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="sign">
            <div class="sign-box">
                <p>{{ str_replace('Desa ', '', $siteSettings['village_name']) }}, {{ now()->translatedFormat('d F Y') }}</p>
                <p>Kepala {{ $siteSettings['village_name'] }}</p>
                <div class="sign-space"></div>
                <p><strong><u>{{ $kades?->name ?? 'Bapak Sriono' }}</u></strong></p>
            </div>
        </div>
    </div>
</body>
</html>
