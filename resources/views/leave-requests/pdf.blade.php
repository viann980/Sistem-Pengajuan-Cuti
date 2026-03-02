<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Izin Cuti - {{ $leaveRequest->request_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Times+New+Roman&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; background: white; }
        .page { max-width: 794px; margin: 0 auto; padding: 40px 60px; min-height: 1123px; position: relative; }

        /* Kop Surat */
        .kop { display: flex; align-items: center; border-bottom: 3px solid #1a1a6e; padding-bottom: 16px; margin-bottom: 16px; }
        .kop-logo { width: 80px; height: 80px; border: 2px solid #1a1a6e; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 32px; color: #1a1a6e; margin-right: 20px; }
        .kop-text { flex: 1; }
        .kop-company { font-size: 20pt; font-weight: 900; color: #1a1a6e; letter-spacing: 1px; }
        .kop-address { font-size: 10pt; color: #333; margin-top: 4px; line-height: 1.5; }
        .kop-contact { font-size: 10pt; color: #333; }

        /* Judul Surat */
        .surat-title { text-align: center; margin: 24px 0; }
        .surat-title h2 { font-size: 14pt; font-weight: 900; text-decoration: underline; letter-spacing: 2px; text-transform: uppercase; }
        .nomor-surat { font-size: 11pt; margin-top: 6px; }

        /* Isi Surat */
        .pembuka { text-align: justify; line-height: 1.8; margin-bottom: 16px; }
        .data-table { width: 100%; margin: 16px 0; border-collapse: collapse; }
        .data-table td { padding: 5px 0; vertical-align: top; }
        .data-table td:first-child { width: 180px; font-weight: normal; }
        .data-table td:nth-child(2) { width: 20px; text-align: center; }
        .data-table .value { font-weight: bold; }

        .kotak-info { border: 1px solid #333; padding: 16px; margin: 16px 0; background: #f9f9f9; }
        .kotak-info h4 { font-size: 11pt; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 6px; }
        .kotak-info table { width: 100%; }
        .kotak-info table td { padding: 4px 0; font-size: 11pt; }
        .kotak-info table td:first-child { width: 150px; }

        .penutup { text-align: justify; line-height: 1.8; margin: 16px 0; }

        /* TTD */
        .ttd-section { display: flex; justify-content: space-between; margin-top: 32px; }
        .ttd-box { text-align: center; width: 30%; }
        .ttd-title { font-size: 11pt; margin-bottom: 80px; }
        .ttd-name { font-weight: bold; font-size: 11pt; text-decoration: underline; }
        .ttd-position { font-size: 10pt; }

        /* Status Badge */
        .approved-stamp {
            position: absolute;
            top: 180px;
            right: 80px;
            width: 130px;
            height: 130px;
            border: 4px solid #16a34a;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(-15deg);
            color: #16a34a;
            opacity: 0.7;
        }
        .stamp-text { font-size: 16pt; font-weight: 900; text-align: center; letter-spacing: 3px; line-height: 1.3; }
        .stamp-date { font-size: 8pt; text-align: center; margin-top: 4px; }

        .print-btn {
            position: fixed; bottom: 24px; right: 24px;
            background: #6366f1; color: white;
            padding: 12px 24px; border-radius: 10px;
            font-family: Arial, sans-serif; font-size: 14px;
            border: none; cursor: pointer; font-weight: 600;
            box-shadow: 0 4px 12px rgba(99,102,241,0.4);
        }
        @media print {
            .print-btn { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body>
<div class="page">
    <!-- Kop Surat -->
    <div class="kop">
        <div class="kop-logo">🏢</div>
        <div class="kop-text">
            <div class="kop-company">PT MAJU BERSAMA</div>
            <div class="kop-address">Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220</div>
            <div class="kop-contact">Telp: (021) 1234-5678 | Email: info@majubersama.co.id | www.majubersama.co.id</div>
        </div>
    </div>

    <!-- Approved Stamp -->
    <div class="approved-stamp">
        <div class="stamp-text">DISETUJUI</div>
        <div class="stamp-date">{{ $leaveRequest->hrd_approved_at ? $leaveRequest->hrd_approved_at->format('d/m/Y') : now()->format('d/m/Y') }}</div>
    </div>

    <!-- Judul -->
    <div class="surat-title">
        <h2>Surat Izin Cuti Karyawan</h2>
        <div class="nomor-surat">Nomor: {{ $leaveRequest->request_number }}/HRD/{{ $leaveRequest->created_at->format('Y') }}</div>
    </div>

    <!-- Pembuka -->
    <div class="pembuka">
        Yang bertanda tangan di bawah ini, selaku pejabat yang berwenang pada PT Maju Bersama,
        dengan ini memberikan izin cuti kepada karyawan:
    </div>

    <!-- Data Karyawan -->
    <table class="data-table">
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td class="value">{{ $leaveRequest->user->name }}</td>
        </tr>
        <tr>
            <td>ID Karyawan</td>
            <td>:</td>
            <td class="value">{{ $leaveRequest->user->employee_id ?? '-' }}</td>
        </tr>
        <tr>
            <td>Departemen</td>
            <td>:</td>
            <td class="value">{{ $leaveRequest->user->department ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td class="value">{{ $leaveRequest->user->position ?? '-' }}</td>
        </tr>
    </table>

    <!-- Detail Cuti -->
    <div class="kotak-info">
        <h4>Detail Izin Cuti</h4>
        <table>
            <tr>
                <td>Jenis Cuti</td>
                <td>: <strong>{{ $leaveRequest->leaveType->name }}</strong></td>
            </tr>
            <tr>
                <td>Tanggal Mulai</td>
                <td>: <strong>{{ $leaveRequest->start_date->isoFormat('D MMMM Y') }}</strong></td>
            </tr>
            <tr>
                <td>Tanggal Akhir</td>
                <td>: <strong>{{ $leaveRequest->end_date->isoFormat('D MMMM Y') }}</strong></td>
            </tr>
            <tr>
                <td>Jumlah Hari</td>
                <td>: <strong>{{ $leaveRequest->total_days }} ({{ $leaveRequest->total_days == 1 ? 'Satu' : ($leaveRequest->total_days == 2 ? 'Dua' : ($leaveRequest->total_days == 3 ? 'Tiga' : $leaveRequest->total_days)) }}) Hari Kerja</strong></td>
            </tr>
            <tr>
                <td>Alasan</td>
                <td>: {{ $leaveRequest->reason }}</td>
            </tr>
            @if($leaveRequest->handover_to)
            <tr>
                <td>Pejabat Pengganti</td>
                <td>: <strong>{{ $leaveRequest->handover_to }}</strong></td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Penutup -->
    <div class="penutup">
        Selama melaksanakan cuti, yang bersangkutan wajib menjaga nama baik perusahaan dan tetap dapat
        dihubungi jika diperlukan untuk kepentingan mendesak. Apabila masa cuti berakhir, yang bersangkutan
        diharapkan kembali masuk kerja sesuai jadwal yang telah ditentukan.
        <br><br>
        Demikian surat izin cuti ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
    </div>

    <!-- Tempat dan Tanggal -->
    <p style="margin-top:20px">Jakarta, {{ now()->isoFormat('D MMMM Y') }}</p>

    <!-- TTD -->
    <div class="ttd-section">
        <div class="ttd-box">
            <div class="ttd-title">Pemohon,</div>
            <div class="ttd-name">{{ $leaveRequest->user->name }}</div>
            <div class="ttd-position">{{ $leaveRequest->user->position }}</div>
        </div>
        <div class="ttd-box">
            <div class="ttd-title">Disetujui Atasan,</div>
            <div class="ttd-name">{{ $leaveRequest->managerApprover?->name ?? '............................' }}</div>
            <div class="ttd-position">{{ $leaveRequest->managerApprover?->position ?? 'Manager' }}</div>
        </div>
        <div class="ttd-box">
            <div class="ttd-title">Mengetahui HRD,</div>
            <div class="ttd-name">{{ $leaveRequest->hrdApprover?->name ?? '............................' }}</div>
            <div class="ttd-position">{{ $leaveRequest->hrdApprover?->position ?? 'HRD Manager' }}</div>
        </div>
    </div>

    <div style="margin-top:40px;border-top:1px dashed #ccc;padding-top:12px;font-size:9pt;color:#666;text-align:center">
        Dokumen ini dicetak secara otomatis oleh Sistem E-Leave PT Maju Bersama | {{ now()->format('d/m/Y H:i') }} | {{ $leaveRequest->request_number }}
    </div>
</div>

<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

<script>
window.onload = function() {
    // Auto-show print dialog on load
}
</script>
</body>
</html>
