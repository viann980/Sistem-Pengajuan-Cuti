@extends('layouts.app')
@section('title', 'Manajemen Karyawan')
@section('page-title', 'Manajemen Karyawan')
@section('page-subtitle', 'Kelola data karyawan')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-users" style="color:var(--primary);margin-right:8px"></i>Daftar Karyawan</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('add-user-modal')">
            <i class="fas fa-user-plus"></i> Tambah Karyawan
        </button>
    </div>

    <div style="overflow-x:auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>ID</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Atasan</th>
                    <th>Role</th>
                    <th>Kuota Cuti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <img src="{{ $user->avatar_url }}" class="avatar" alt="">
                            <div>
                                <div style="font-size:14px;font-weight:600">{{ $user->name }}</div>
                                <div style="font-size:12px;color:var(--text-muted)">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px">{{ $user->employee_id ?? '-' }}</td>
                    <td style="font-size:13px">{{ $user->department ?? '-' }}</td>
                    <td style="font-size:13px">{{ $user->position ?? '-' }}</td>
                    <td style="font-size:13px">{{ $user->manager?->name ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'badge-purple' : ($user->role === 'hrd' ? 'badge-blue' : ($user->role === 'manager' ? 'badge-green' : 'badge-gray')) }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="font-size:13px;font-weight:600">{{ $user->leave_quota }} hari/tahun</td>
                    <td>
                        <button class="btn btn-outline btn-sm" onclick="editUser({{ $user->id }}, {{ json_encode($user) }})">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:16px 24px">{{ $users->links() }}</div>
</div>

<!-- Add User Modal -->
<div class="modal-overlay" id="add-user-modal">
    <div class="modal" style="max-width:600px">
        <div class="modal-header">
            <div class="modal-title"><i class="fas fa-user-plus" style="color:var(--primary);margin-right:8px"></i>Tambah Karyawan</div>
            <button class="modal-close" onclick="closeModal('add-user-modal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="modal-body" style="max-height:60vh;overflow-y:auto">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ID Karyawan</label>
                        <input type="text" name="employee_id" class="form-control" placeholder="EMP-XXX">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-control" required>
                            <option value="employee">Employee</option>
                            <option value="manager">Manager</option>
                            <option value="hrd">HRD</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Departemen</label>
                        <input type="text" name="department" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="position" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Atasan Langsung</label>
                        <select name="manager_id" class="form-control">
                            <option value="">-- Tidak Ada --</option>
                            @foreach($managers as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Cuti (hari/tahun) *</label>
                        <input type="number" name="leave_quota" class="form-control" value="12" min="0" max="365" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('add-user-modal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="edit-user-modal">
    <div class="modal" style="max-width:600px">
        <div class="modal-header">
            <div class="modal-title"><i class="fas fa-user-edit" style="color:var(--warning);margin-right:8px"></i>Edit Karyawan</div>
            <button class="modal-close" onclick="closeModal('edit-user-modal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="edit-user-form" method="POST">
            @csrf @method('PUT')
            <div class="modal-body" style="max-height:60vh;overflow-y:auto">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" id="edit-name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" id="edit-role" class="form-control" required>
                            <option value="employee">Employee</option>
                            <option value="manager">Manager</option>
                            <option value="hrd">HRD</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Departemen</label>
                        <input type="text" name="department" id="edit-department" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="position" id="edit-position" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Atasan Langsung</label>
                        <select name="manager_id" id="edit-manager" class="form-control">
                            <option value="">-- Tidak Ada --</option>
                            @foreach($managers as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Cuti *</label>
                        <input type="number" name="leave_quota" id="edit-quota" class="form-control" min="0" max="365" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('edit-user-modal')">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('show'); });
});

function editUser(id, user) {
    document.getElementById('edit-user-form').action = `/admin/users/${id}`;
    document.getElementById('edit-name').value = user.name;
    document.getElementById('edit-role').value = user.role;
    document.getElementById('edit-department').value = user.department || '';
    document.getElementById('edit-position').value = user.position || '';
    document.getElementById('edit-manager').value = user.manager_id || '';
    document.getElementById('edit-quota').value = user.leave_quota;
    openModal('edit-user-modal');
}
</script>
@endpush
@endsection
