@extends('layouts.app')
@section('title', 'Ajukan Cuti')
@section('page-title', 'Ajukan Cuti')
@section('page-subtitle', 'Isi formulir pengajuan cuti berikut')

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <!-- Form -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-plus-circle" style="color:var(--primary);margin-right:8px"></i>Formulir Pengajuan Cuti</div>
        </div>
        <div class="card-body">
            <form action="{{ route('leave-requests.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Jenis Cuti <span style="color:var(--danger)">*</span></label>
                    <select name="leave_type_id" class="form-control {{ $errors->has('leave_type_id') ? 'is-invalid' : '' }}" id="leave_type_select" required>
                        <option value="">-- Pilih Jenis Cuti --</option>
                        @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}"
                            data-remaining="{{ $balances[$type->id]->remaining ?? $type->max_days }}"
                            data-color="{{ $type->color }}"
                            {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }} (Sisa: {{ $balances[$type->id]->remaining ?? '?' }} hari)
                        </option>
                        @endforeach
                    </select>
                    @error('leave_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div id="balance-info" style="display:none;padding:12px 16px;border-radius:10px;margin-bottom:16px;background:var(--primary-light);border-left:4px solid var(--primary)">
                    <div style="font-size:13px;font-weight:600;color:var(--primary)">
                        <i class="fas fa-info-circle"></i> Saldo: <span id="remaining-days">-</span> hari tersisa
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai <span style="color:var(--danger)">*</span></label>
                        <input type="date" name="start_date" class="form-control {{ $errors->has('start_date') ? 'is-invalid' : '' }}"
                               value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required id="start_date">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Akhir <span style="color:var(--danger)">*</span></label>
                        <input type="date" name="end_date" class="form-control {{ $errors->has('end_date') ? 'is-invalid' : '' }}"
                               value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required id="end_date">
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div id="days-info" style="display:none;padding:12px 16px;background:#d1fae5;border-radius:10px;margin-bottom:16px;border-left:4px solid var(--success)">
                    <div style="font-size:13px;font-weight:600;color:#065f46">
                        <i class="fas fa-calendar-check"></i> Durasi: <span id="calculated-days">0</span> hari kerja
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alasan Pengajuan <span style="color:var(--danger)">*</span></label>
                    <textarea name="reason" class="form-control {{ $errors->has('reason') ? 'is-invalid' : '' }}"
                              rows="4" placeholder="Jelaskan alasan pengajuan cuti Anda..." required>{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Kontak Darurat</label>
                        <input type="text" name="emergency_contact" class="form-control"
                               placeholder="Nama / No. Telepon" value="{{ old('emergency_contact') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Handover Ke</label>
                        <input type="text" name="handover_to" class="form-control"
                               placeholder="Nama karyawan yang menggantikan" value="{{ old('handover_to') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan Handover</label>
                    <textarea name="handover_notes" class="form-control" rows="2"
                              placeholder="Tugas-tugas yang perlu di-handover...">{{ old('handover_notes') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Lampiran Dokumen</label>
                    <div style="border:2px dashed var(--border);border-radius:10px;padding:20px;text-align:center;cursor:pointer" onclick="document.getElementById('attachment').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size:28px;color:var(--text-muted);margin-bottom:8px;display:block"></i>
                        <div style="font-size:13px;color:var(--text-muted)">Klik untuk upload (PDF/JPG/PNG, max 2MB)</div>
                        <div id="file-name" style="margin-top:8px;font-size:12px;color:var(--primary);display:none"></div>
                    </div>
                    <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png" style="display:none" onchange="showFileName(this)">
                    @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end">
                    <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Side Info -->
    <div>
        <!-- Saldo Cuti -->
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-wallet" style="color:var(--success);margin-right:8px"></i>Saldo Cuti Anda</div>
            </div>
            <div style="padding:16px">
                @foreach($leaveTypes as $type)
                @php $balance = $balances[$type->id] ?? null; $remaining = $balance ? $balance->remaining : 0; @endphp
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                        <div style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $type->color }};display:inline-block"></span>
                            {{ $type->name }}
                        </div>
                        <span style="font-size:13px;font-weight:700;color:{{ $remaining > 3 ? 'var(--success)' : ($remaining > 0 ? 'var(--warning)' : 'var(--danger)') }}">
                            {{ $remaining }}<span style="color:var(--text-muted);font-weight:400">/{{ $balance ? $balance->total_quota : $type->max_days }}</span>
                        </span>
                    </div>
                    @if($balance)
                    <div class="progress">
                        @php $pct = $balance->total_quota > 0 ? round(($balance->used_days / $balance->total_quota) * 100) : 0; @endphp
                        <div class="progress-bar" style="width:{{ $pct }}%;background:{{ $type->color }}"></div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <!-- Tips -->
        <div class="card">
            <div class="card-header">
                <div class="card-title" style="font-size:14px"><i class="fas fa-lightbulb" style="color:var(--warning);margin-right:8px"></i>Panduan Pengajuan</div>
            </div>
            <div style="padding:16px">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div style="display:flex;gap:10px">
                        <div style="width:24px;height:24px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <span style="font-size:11px;font-weight:700;color:var(--primary)">1</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-muted)">Pengajuan akan diteruskan ke <strong>atasan langsung</strong> untuk disetujui</div>
                    </div>
                    <div style="display:flex;gap:10px">
                        <div style="width:24px;height:24px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <span style="font-size:11px;font-weight:700;color:var(--primary)">2</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-muted)">Setelah atasan menyetujui, <strong>HRD</strong> akan melakukan persetujuan final</div>
                    </div>
                    <div style="display:flex;gap:10px">
                        <div style="width:24px;height:24px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <span style="font-size:11px;font-weight:700;color:var(--primary)">3</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-muted)">Setelah disetujui penuh, Anda dapat <strong>mencetak surat cuti</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showFileName(input) {
    const div = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        div.textContent = '📎 ' + input.files[0].name;
        div.style.display = 'block';
    }
}

const balances = @json($balances->map(fn($b) => ['remaining' => $b->remaining, 'total_quota' => $b->total_quota, 'used_days' => $b->used_days]));

document.getElementById('leave_type_select').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const remaining = opt.dataset.remaining;
    const balanceInfo = document.getElementById('balance-info');
    if (this.value) {
        document.getElementById('remaining-days').textContent = remaining;
        balanceInfo.style.display = 'block';
    } else {
        balanceInfo.style.display = 'none';
    }
    calculateDays();
});

function calculateDays() {
    const start = document.getElementById('start_date').value;
    const end = document.getElementById('end_date').value;
    if (!start || !end) return;

    let current = new Date(start);
    const endDate = new Date(end);
    let days = 0;

    while (current <= endDate) {
        const day = current.getDay();
        if (day !== 0 && day !== 6) days++;
        current.setDate(current.getDate() + 1);
    }

    const daysInfo = document.getElementById('days-info');
    document.getElementById('calculated-days').textContent = days;
    daysInfo.style.display = 'block';
}

document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
    calculateDays();
});
document.getElementById('end_date').addEventListener('change', calculateDays);
</script>
@endpush
@endsection
