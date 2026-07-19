<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Rincian Evaluasi | SIDAMU</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            color: #333; 
            line-height: 1.5; 
            padding: 0; 
            margin: 0; 
            background-color: #fff;
        }
        
        /* Header Banner */
        .header-banner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 130px;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #d4ebfa 100%);
            padding: 0 40px;
            overflow: hidden;
            z-index: 1000;
        }
        .header-banner::after {
            content: '';
            position: absolute;
            right: -30px;
            top: -50px;
            width: 250px;
            height: 250px;
            background-image: url('{{ asset("assets/images/logo-metamedia.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0.1;
            pointer-events: none;
        }
        .header-banner img {
            height: 90px;
            position: relative;
            z-index: 10;
        }
        .header-title {
            color: #0b227a;
            font-size: 34px;
            font-weight: 800;
            line-height: 1.1;
            margin-left: 20px;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            position: relative;
            z-index: 10;
        }

        /* Footer Banner */
        .footer-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 45px;
            display: flex;
            align-items: center;
            background-color: #0c509f;
            color: white;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            overflow: hidden;
            z-index: 1000;
        }
        .footer-banner .contact-info {
            display: flex;
            flex: 1;
            justify-content: space-evenly;
            padding: 0 20px;
            padding-right: 120px;
            height: 100%;
            align-items: center;
        }
        .footer-banner .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .footer-banner .contact-item i {
            font-size: 14px;
        }
        .footer-banner .red-block {
            background-color: #d1121c;
            width: 100px;
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
        }

        /* Content Wrapper */
        .content-wrapper { 
            padding: 20px 40px; 
            margin-top: 150px;
            margin-bottom: 80px;
        }
        
        .page-title { text-align: center; font-size: 16px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; margin-top: 0; }
        .page-subtitle { text-align: center; font-size: 12px; margin-top: 0; margin-bottom: 30px; color: #555; }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
            font-size: 12px;
            border: 1px solid #ddd;
            padding: 15px;
            background-color: #f9fafb;
            border-radius: 6px;
        }
        .info-item {
            display: flex;
        }
        .info-label {
            font-weight: bold;
            width: 130px;
            color: #555;
        }
        .info-value {
            flex: 1;
            font-weight: 600;
            color: #111;
        }

        .header-space { height: 130px; }
        .footer-space { height: 45px; }

        .main-container { width: 100%; border: none !important; border-collapse: collapse; }
        .main-container > thead > tr > td, .main-container > tbody > tr > td, .main-container > tfoot > tr > td { border: none !important; padding: 0 !important; background: transparent !important; }

        table.data-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 12px; }
        table.data-table, table.data-table th, table.data-table td { border: 1px solid #ddd; }
        table.data-table th { background-color: #f9fafb; padding: 12px 8px; text-align: center; font-weight: bold; color: #444; font-size: 11px; text-transform: uppercase; }
        table.data-table td { padding: 10px 8px; text-align: center; }
        table.data-table td.text-left { text-align: left; }
        table.data-table tr { page-break-inside: avoid; }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #ddd;
        }
        .status-sangat-baik { color: #059669; border-color: #a7f3d0; background: #ecfdf5; }
        .status-baik { color: #2563eb; border-color: #bfdbfe; background: #eff6ff; }
        .status-cukup { color: #d97706; border-color: #fde68a; background: #fffbeb; }
        .status-kurang { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
        .status-default { color: #4b5563; border-color: #e5e7eb; background: #f9fafb; }

        .signature-area { margin-top: 50px; text-align: right; width: 300px; float: right; font-size: 13px; margin-bottom: 20px; page-break-inside: avoid; }
        .signature-area p { margin-bottom: 60px; }

        @media print {
            .no-print { display: none; }
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .content-wrapper {
                margin: 0 !important;
                padding: 10px 40px !important;
            }
            table.data-table tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: center; padding-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background: #0c509f; color: white; border: none; border-radius: 5px;">Print / Simpan PDF</button>
    </div>

    <!-- Header Banner -->
    <div class="header-banner">
        <img src="{{ asset('assets/images/logo-metamedia.png') }}" alt="Logo Universitas Metamedia">
        <div class="header-title">
            Universitas<br>Metamedia
        </div>
    </div>

    <!-- Footer Banner -->
    <div class="footer-banner">
        <div class="contact-info">
            <div class="contact-item">
                <i class="fa-solid fa-location-dot"></i> Jln. Khatib Sulaiman Dalam No.1 Padang 25136
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-phone"></i> Telp. (0751) 7056199
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-globe"></i> www.metamedia.ac.id
            </div>
            <div class="contact-item">
                <i class="fa-regular fa-envelope"></i> rektorat@metamedia.ac.id
            </div>
        </div>
        <div class="red-block"></div>
    </div>

<table class="main-container">
    <thead>
        <tr><td><div class="header-space"></div></td></tr>
    </thead>
    <tbody>
        <tr><td>
    <div class="content-wrapper" style="margin-top: 0; margin-bottom: 0;">
        <div class="address-header" style="text-align: center; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 15px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: bold; text-transform: uppercase;">Lembaga Penjaminan Mutu (LPM)</h3>
            <p style="margin: 5px 0 0; font-size: 14px;">Jln. Khatib Sulaiman Dalam No.1 Padang 25136</p>
        </div>

        <h2 class="page-title">RINCIAN HASIL EVALUASI MUTU</h2>
        <p class="page-subtitle">
            Dicetak pada: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
        </p>

        <!-- Informasi Kuesioner -->
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <div class="info-label">Judul Kuesioner</div>
                    <div class="info-value">: {{ $hasilEvaluasi->kuesioner->judul_kuesioner ?? '-' }}</div>
                </div>
                <div class="info-item" style="margin-top: 8px;">
                    <div class="info-label">Kategori / Metode</div>
                    <div class="info-value">: {{ $hasilEvaluasi->kuesioner->jenis_evaluasi ?? '-' }} ({{ $hasilEvaluasi->kuesioner->metode_hitung ?? '-' }})</div>
                </div>
                <div class="info-item" style="margin-top: 8px;">
                    <div class="info-label">Periode Akademik</div>
                    <div class="info-value">: {{ $hasilEvaluasi->kuesioner->periodeEvaluasi->tahun_akademik ?? '-' }}</div>
                </div>
            </div>
            <div>
                <div class="info-item">
                    @if(strtolower($hasilEvaluasi->kuesioner->metode_hitung ?? '') === 'saw')
                        <div class="info-label">Total Karyawan yang di Nilai</div>
                        <div class="info-value">: {{ $hasilEvaluasi->total_karyawan_dinilai ?? 0 }} Orang</div>
                    @else
                        <div class="info-label">Total Responden</div>
                        <div class="info-value">: {{ $hasilEvaluasi->total_responden_aktual ?? $hasilEvaluasi->total_responden }} Orang</div>
                    @endif
                </div>
                <div class="info-item" style="margin-top: 8px;">
                    <div class="info-label">Nilai Akhir</div>
                    <div class="info-value">: 
                        @if(isset($hasilEvaluasi->indeks_csi_dinamis))
                            {{ number_format($hasilEvaluasi->indeks_csi_dinamis, 2) }}%
                        @elseif($hasilEvaluasi->indeks_csi)
                            {{ number_format($hasilEvaluasi->indeks_csi, 2) }}%
                        @elseif($hasilEvaluasi->rata_rata)
                            {{ number_format(($hasilEvaluasi->rata_rata / 5) * 100, 2) }}%
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="info-item" style="margin-top: 8px;">
                    <div class="info-label">Status Mutu</div>
                    <div class="info-value">: 
                        @php
                            $status = $hasilEvaluasi->status_dinamis ?? '-';
                            $statusClass = 'status-default';
                            if(in_array($status, ['SANGAT PUAS', 'SANGAT BAIK', 'SANGAT MEMUASKAN'])) $statusClass = 'status-sangat-baik';
                            elseif(in_array($status, ['PUAS', 'BAIK', 'MEMUASKAN'])) $statusClass = 'status-baik';
                            elseif(in_array($status, ['CUKUP PUAS', 'CUKUP', 'CUKUP MEMUASKAN'])) $statusClass = 'status-cukup';
                            elseif(in_array($status, ['KURANG PUAS', 'KURANG', 'SANGAT KURANG', 'TIDAK PUAS', 'KURANG MEMUASKAN', 'TIDAK MEMUASKAN'])) $statusClass = 'status-kurang';
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Pertanyaan -->
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">NO</th>
                    <th width="55%">PERNYATAAN / PERTANYAAN</th>
                    <th width="15%">RATA-RATA</th>
                    <th width="10%">SKALA MAX</th>
                    <th width="15%">PERSENTASE</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPertanyaan as $index => $p)
                <tr>
                    <td><strong>{{ $index + 1 }}</strong></td>
                    <td class="text-left">
                        @php
                            $teksAsli = preg_replace('/^\d+\.\s*/', '', $p->teks);
                            $judulBaris = $teksAsli;
                            $deskripsiBaris = null;
                            
                            // Gunakan Regex untuk memisahkan judul dari sisa teks
                            if (preg_match('/^(.*?)(?:\s+-\s+Deskripsi:|\s+Deskripsi:|\n)(.*)$/isu', $teksAsli, $m)) {
                                $judulBaris = trim($m[1]);
                                $sisa = trim($m[2]);
                                
                                // Hapus jika judul terulang di dalam sisa teks
                                $sisa = str_ireplace($judulBaris, '', $sisa);
                                // Hapus kata 'Deskripsi', tanda baca yang tertinggal di awal
                                $sisa = trim(preg_replace('/^(Deskripsi|:|-|\s)+/i', '', $sisa));
                                
                                // Ekstrak dan hapus kalimat yang berulang ganda
                                $sentences = array_map('trim', explode('.', $sisa));
                                $sentences = array_filter($sentences, function($val) { return strlen($val) > 2; });
                                $sentences = array_unique($sentences);
                                
                                $desk = implode('. ', $sentences);
                                if (!empty($desk)) {
                                    $deskripsiBaris = $desk . '.';
                                }
                            }
                        @endphp
                        <div class="font-semibold">{{ $judulBaris }}</div>
                        @if($deskripsiBaris)
                            <div style="font-weight: normal; margin-top: 4px; color: #555;">{{ $deskripsiBaris }}</div>
                        @endif
                    </td>
                    <td><strong>{{ number_format($p->rata_rata, 2) }}</strong></td>
                    <td>{{ $p->skala_max }}</td>
                    <td>
                        @php
                            $persenClass = '';
                            if($p->persentase >= 81) $persenClass = 'color: #059669;'; // Hijau
                            elseif($p->persentase >= 66) $persenClass = 'color: #2563eb;'; // Biru
                            elseif($p->persentase >= 51) $persenClass = 'color: #d97706;'; // Kuning
                            else $persenClass = 'color: #dc2626;'; // Merah
                        @endphp
                        <span style="font-weight: bold; {{ $persenClass }}">{{ number_format($p->persentase, 2) }}%</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Belum ada rincian data pertanyaan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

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
    <tfoot>
        <tr><td><div class="footer-space"></div></td></tr>
    </tfoot>
</table>

</body>
</html>
