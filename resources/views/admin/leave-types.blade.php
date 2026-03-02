@extends('layouts.app')
@section('title', 'Jenis Cuti')
@section('page-title', 'Jenis Cuti')
@section('page-subtitle', 'Kelola jenis-jenis cuti')

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-tags" style="color:var(--primary);margin-right:8px"></i>Daftar Jenis Cuti</div>
        </div>
        <div style="overflow-x:auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Deskripsi</th>
                        <th>Maks. Hari</th>
                        <th>Warna</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaveTypes as $type)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;font-weight:600">
                                <span style="width:12px;height:12px;border-radius:3px;background:{{ $type->color }};display:inline-block"></span>
                                {{ $type->name }}
                            </div>
                        </td>
                        <td><span class="badge badge-gray">{{ $type->code }}</span></td>
                        <td style="font-size:13px;color:var(--text-muted)">{{ $type->description ?? '-' }}</td>
                        <td style="font-weight:700">{{ $type->max_days }} hari</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:6px">
                                <span style="width:24px;height:24px;border-radius:6px;background:{{ $type->color }};display:inline-block"></span>
                                <span style="font-size:12px;font-family:monospace">{{ $type->color }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $type->is_active ? 'badge-green' : 'badge-red' }}">
                                {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title" style="font-size:14px"><i class="fas fa-plus" style="color:var(--success);margin-right:8px"></i>Tambah Jenis Cuti</div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.leave-types.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Jenis Cuti *</label>
                    <input type="text" name="name" class="form-control" placeholder="Cuti Tahunan" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kode *</label>
                    <input type="text" name="code" class="form-control" placeholder="CT" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Maksimum Hari *</label>
                    <input type="number" name="max_days" class="form-control" value="12" min="1" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna *</label>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="color" name="color" value="#6366f1" style="width:50px;height:40px;border:none;border-radius:8px;cursor:pointer">
                        <input type="text" id="color-hex" value="#6366f1" class="form-control" style="flex:1" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" name="requires_document" value="1" style="width:16px;height:16px;accent-color:var(--primary)">
                        <span class="form-label" style="margin-bottom:0">Memerlukan Dokumen</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">
                    <i class="fas fa-plus"></i> Tambah Jenis Cuti
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelector('input[type="color"]').addEventListener('input', function() {
    document.getElementById('color-hex').value = this.value;
});
</script>
@endpush
@endsection
