<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penilaian Dosen Pembimbing TA | SIDAMU</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page { margin: 0; padding: 0; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; padding: 0; margin: 0; background-color: #fff; }
        .header-banner { position: fixed; top: 0; left: 0; right: 0; height: 130px; display: flex; align-items: center; background: linear-gradient(135deg, #ffffff 0%, #d4ebfa 100%); padding: 0 40px; overflow: hidden; z-index: 1000; }
        .header-banner::after { content: ''; position: absolute; right: -30px; top: -50px; width: 250px; height: 250px; background-size: contain; background-repeat: no-repeat; opacity: 0.1; pointer-events: none; }
        .header-banner img { height: 90px; position: relative; z-index: 10; }
        .header-title { color: #0b227a; font-size: 34px; font-weight: 800; line-height: 1.1; margin-left: 20px; position: relative; z-index: 10; }
        .footer-banner { position: fixed; bottom: 0; left: 0; right: 0; height: 45px; display: flex; align-items: center; background-color: #0c509f; color: white; font-size: 11px; z-index: 1000; }
        .footer-banner .contact-info { display: flex; flex: 1; justify-content: space-evenly; padding: 0 20px; padding-right: 120px; height: 100%; align-items: center; }
        .footer-banner .contact-item { display: flex; align-items: center; gap: 8px; font-weight: 500; letter-spacing: 0.3px; }
        .footer-banner .red-block { background-color: #d1121c; width: 100px; position: absolute; right: 0; top: 0; bottom: 0; }
        .content-wrapper { padding: 20px 40px; margin-top: 150px; margin-bottom: 80px; }
        .page-title { text-align: center; font-size: 16px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; margin-top: 0; }
        .page-subtitle { text-align: center; font-size: 12px; margin-top: 0; margin-bottom: 30px; color: #555; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; font-size: 12px; border: 1px solid #ddd; padding: 15px; background-color: #f9fafb; border-radius: 6px; }
        .info-item { display: flex; }
        .info-label { font-weight: bold; width: 130px; color: #555; }
        .info-value { flex: 1; font-weight: 600; color: #111; }
        .header-space { height: 130px; }
        .footer-space { height: 45px; }
        .main-container { width: 100%; border: none !important; border-collapse: collapse; }
        .main-container > thead > tr > td, .main-container > tbody > tr > td, .main-container > tfoot > tr > td { border: none !important; padding: 0 !important; background: transparent !important; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 12px; margin-bottom: 30px; }
        table.data-table, table.data-table th, table.data-table td { border: 1px solid #ddd; }
        table.data-table th { background-color: #f9fafb; padding: 12px 8px; text-align: center; font-weight: bold; color: #444; font-size: 11px; text-transform: uppercase; }
        table.data-table td { padding: 10px 8px; text-align: center; }
        table.data-table td.text-left { text-align: left; }
        table.data-table tr { page-break-inside: avoid; }
        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 10px; border: 1px solid #ddd; }
        .status-sangat-baik { color: #059669; border-color: #a7f3d0; background: #ecfdf5; }
        .status-baik { color: #2563eb; border-color: #bfdbfe; background: #eff6ff; }
        .status-cukup { color: #d97706; border-color: #fde68a; background: #fffbeb; }
        .status-kurang { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
        .status-default { color: #4b5563; border-color: #e5e7eb; background: #f9fafb; }
        .signature-area { margin-top: 50px; text-align: right; width: 300px; float: right; font-size: 13px; margin-bottom: 20px; page-break-inside: avoid; }
        .signature-area p { margin-bottom: 60px; }
        .dosen-header { font-size: 14px; font-weight: bold; color: #fff; padding: 8px 12px; margin-top: 20px; margin-bottom: 0; display: inline-block; border-radius: 4px 4px 0 0; }
        .bg-p1 { background-color: #059669; }
        .bg-p2 { background-color: #2563eb; }
        @media print {
            .no-print { display: none; }
            * { -webkit-print-color-adjust: exact !important; color-adjust: exact !important; print-color-adjust: exact !important; }
            .content-wrapper { margin: 0 !important; padding: 10px 40px !important; }
            table.data-table tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    @php
        $allJawaban = $kuesioner->jawabanKuesioner;
        $urutanPembimbing1 = [4, 5, 6, 7, 8];
        $urutanPembimbing2 = [9, 10, 11, 12, 13];
        $allPertanyaan = $kuesioner->pertanyaan()->orderBy("urutan")->get();
        $pembimbing1Ids = $allPertanyaan->whereIn("urutan", $urutanPembimbing1)->pluck("id")->toArray();
        $pembimbing2Ids = $allPertanyaan->whereIn("urutan", $urutanPembimbing2)->pluck("id")->toArray();

        $namaDosenP1Question = $allPertanyaan->firstWhere("urutan", 4);
        $namaDosenP2Question = $allPertanyaan->firstWhere("urutan", 9);

        $jawabanGrouped = $allJawaban->groupBy("responden_id");
        $dosenData = [];

        foreach ($jawabanGrouped as $respondenId => $jawabanResponden) {
            $namaP1 = null;
            if ($namaDosenP1Question) {
                $jawabanNamaP1 = $jawabanResponden->firstWhere("pertanyaan_id", $namaDosenP1Question->id);
                if ($jawabanNamaP1) {
                    $namaP1 = trim($jawabanNamaP1->teks_jawaban ?? "");
                }
            }
            if (empty($namaP1)) $namaP1 = "Dosen Pembimbing I (Belum diisi)";

            $namaP2 = null;
            if ($namaDosenP2Question) {
                $jawabanNamaP2 = $jawabanResponden->firstWhere("pertanyaan_id", $namaDosenP2Question->id);
                if ($jawabanNamaP2) {
                    $namaP2 = trim($jawabanNamaP2->teks_jawaban ?? "");
                }
            }
            if (empty($namaP2)) $namaP2 = "Dosen Pembimbing II (Belum diisi)";

            $scoresP1 = $jawabanResponden->whereIn("pertanyaan_id", $pembimbing1Ids)
                ->whereNotNull("nilai_jawaban")
                ->pluck("nilai_jawaban")
                ->map(fn($v) => floatval($v))
                ->filter(fn($v) => $v > 0);

            if ($scoresP1->isNotEmpty()) {
                if (!isset($dosenData[$namaP1])) {
                    $dosenData[$namaP1] = ["tipe" => "Pembimbing I", "allScores" => collect(), "jumlahResponden" => 0, "pertanyaanIds" => $pembimbing1Ids];
                }
                $dosenData[$namaP1]["allScores"] = $dosenData[$namaP1]["allScores"]->concat($scoresP1);
                $dosenData[$namaP1]["jumlahResponden"]++;
            }

            $scoresP2 = $jawabanResponden->whereIn("pertanyaan_id", $pembimbing2Ids)
                ->whereNotNull("nilai_jawaban")
                ->pluck("nilai_jawaban")
                ->map(fn($v) => floatval($v))
                ->filter(fn($v) => $v > 0);

            if ($scoresP2->isNotEmpty()) {
                if (!isset($dosenData[$namaP2])) {
                    $dosenData[$namaP2] = ["tipe" => "Pembimbing II", "allScores" => collect(), "jumlahResponden" => 0, "pertanyaanIds" => $pembimbing2Ids];
                }
                $dosenData[$namaP2]["allScores"] = $dosenData[$namaP2]["allScores"]->concat($scoresP2);
                $dosenData[$namaP2]["jumlahResponden"]++;
            }
        }

        $dosenResults = [];
        foreach ($dosenData as $nama => $data) {
            $totalNilai = $data["allScores"]->sum();
            $totalJawaban = $data["allScores"]->count();
            $totalMaks = $totalJawaban * 5;
            $rataRata = $totalJawaban > 0 ? $totalNilai / $totalJawaban : 0;
            $persentase = $totalMaks > 0 ? ($totalNilai / $totalMaks) * 100 : 0;

            if ($persentase >= 81) { $kategori = "Sangat Baik"; $kategoriClass = "status-sangat-baik"; }
            elseif ($persentase >= 66) { $kategori = "Baik"; $kategoriClass = "status-baik"; }
            elseif ($persentase >= 51) { $kategori = "Cukup"; $kategoriClass = "status-cukup"; }
            elseif ($persentase >= 35) { $kategori = "Kurang"; $kategoriClass = "status-kurang"; }
            else { $kategori = "Sangat Kurang"; $kategoriClass = "status-kurang"; }

            $dosenResults[] = [
                "nama" => $nama,
                "tipe" => $data["tipe"],
                "jumlahResponden" => $data["jumlahResponden"],
                "rataRata" => $rataRata,
                "persentase" => $persentase,
                "kategori" => $kategori,
                "kategoriClass" => $kategoriClass,
                "pertanyaanIds" => $data["pertanyaanIds"]
            ];
        }

        usort($dosenResults, function($a, $b) {
            if ($a["tipe"] !== $b["tipe"]) return $a["tipe"] === "Pembimbing I" ? -1 : 1;
            return $b["persentase"] <=> $a["persentase"];
        });
    @endphp

    <div class="no-print" style="margin-bottom: 20px; text-align: center; padding-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background: #0c509f; color: white; border: none; border-radius: 5px;">Print / Simpan PDF</button>
    </div>
    <div class="header-banner">
        <img src="{{ asset('assets/images/logo-metamedia.png') }}" alt="Logo Universitas Metamedia">
        <div class="header-title">Universitas<br>Metamedia</div>
    </div>
    <div class="footer-banner">
        <div class="contact-info">
            <div class="contact-item"><i class="fa-solid fa-location-dot"></i> Jln. Khatib Sulaiman Dalam No.1 Padang 25136</div>
            <div class="contact-item"><i class="fa-solid fa-phone"></i> Telp. (0751) 7056199</div>
            <div class="contact-item"><i class="fa-solid fa-globe"></i> www.metamedia.ac.id</div>
            <div class="contact-item"><i class="fa-regular fa-envelope"></i> rektorat@metamedia.ac.id</div>
        </div>
        <div class="red-block"></div>
    </div>

<table class="main-container">
    <thead><tr><td><div class="header-space"></div></td></tr></thead>
    <tbody>
        <tr><td>
    <div class="content-wrapper" style="margin-top: 0; margin-bottom: 0;">
        <div class="address-header" style="text-align: center; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 15px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: bold; text-transform: uppercase;">Lembaga Penjaminan Mutu (LPM)</h3>
            <p style="margin: 5px 0 0; font-size: 14px;">Jln. Khatib Sulaiman Dalam No.1 Padang 25136</p>
        </div>

        <h2 class="page-title">REKAP PENILAIAN DOSEN PEMBIMBING TUGAS AKHIR</h2>
        <p class="page-subtitle">Dicetak pada: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>

        <div class="info-grid">
            <div>
                <div class="info-item">
                    <div class="info-label">Judul Kuesioner</div>
                    <div class="info-value">: {{ $kuesioner->judul_kuesioner ?? '-' }}</div>
                </div>
                <div class="info-item" style="margin-top: 8px;">
                    <div class="info-label">Kategori / Metode</div>
                    <div class="info-value">: {{ $kuesioner->jenis_evaluasi ?? '-' }} ({{ $kuesioner->metode_hitung ?? '-' }})</div>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <div class="info-label">Periode Akademik</div>
                    <div class="info-value">: {{ $kuesioner->periodeEvaluasi->tahun_akademik ?? '-' }}</div>
                </div>
            </div>
        </div>

        @if(count($dosenResults) > 0)
            <table class="data-table" style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th width="5%">NO</th>
                        <th width="40%">NAMA DOSEN</th>
                        <th width="15%">SEBAGAI</th>
                        <th width="10%">RATA-RATA</th>
                        <th width="15%">PERSENTASE</th>
                        <th width="15%">PREDIKAT</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($dosenResults as $dosen)
                        <tr>
                            <td><strong>{{ $no++ }}</strong></td>
                            <td class="text-left font-semibold" style="font-size: 13px;">{{ $dosen['nama'] }}</td>
                            <td>
                                <span class="status-badge {{ $dosen['tipe'] === 'Pembimbing I' ? 'status-sangat-baik' : 'status-baik' }}" style="background: transparent;">
                                    {{ strtoupper($dosen['tipe']) }}
                                </span>
                            </td>
                            <td><strong>{{ number_format($dosen['rataRata'], 2) }}</strong></td>
                            <td><strong>{{ number_format($dosen['persentase'], 2) }}%</strong></td>
                            <td>
                                <span class="status-badge {{ $dosen['kategoriClass'] }}">{{ $dosen['kategori'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 30px; border: 1px solid #ddd; background: #f9fafb; margin-bottom: 30px;">
                Belum ada data penilaian dosen pembimbing.
            </div>
        @endif

        <div class="signature-area">
            Padang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Penanggung Jawab,<br>
            Ketua LPM,
            <br><br><br><br>
            <strong>(.......................................)</strong><br>
            NIDN. 
        </div>
        <div style="clear: both;"></div>
    </div>
        </td></tr>
    </tbody>
    <tfoot><tr><td><div class="footer-space"></div></td></tr></tfoot>
</table>
</body>
</html>
