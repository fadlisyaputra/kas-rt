@extends('layouts.app')

@section('title', 'Kelola Nama Iuran')
@section('page_title', 'Manajemen Nama & Kategori Iuran')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Master Nama Iuran</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Kelompokkan jenis tagihan (master iuran) untuk pelaporan keuangan yang terstruktur.</p>
    </div>
    <a href="javascript:history.back()" class="btn btn-secondary" style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color); color: #fff; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="grid grid-3" style="gap: 24px; align-items: start;">
    <!-- Form Box (Left Panel, takes 1 column) -->
    <div class="card" style="grid-column: span 1;">
        <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 16px;">
            <div class="card-title">
                <i class="fa-solid fa-plus-circle" style="color: var(--primary);" id="form-icon"></i>
                <span id="kategori-form-title">Tambah Nama Iuran Baru</span>
            </div>
        </div>

        <form id="form-kategori" action="{{ route('tagihan.category.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Iuran</label>
                <input type="text" id="kategori-name" name="name" class="form-control" placeholder="Contoh: Sosial, Kebersihan" required>
            </div>
            <div class="form-group">
                <label>Acuan Kategori Warga (Target Penerima)</label>
                <select id="kategori-target" name="target_warga" class="form-control" required>
                    <option value="semua">Semua Warga</option>
                    <option value="tetap">Warga Tetap</option>
                    <option value="kontrak">Warga Kontrak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi Peruntukan</label>
                <textarea id="kategori-description" name="description" class="form-control" rows="4" placeholder="Keterangan mengenai peruntukan kategori..."></textarea>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" id="kategori-cancel-edit" onclick="cancelCategoryEdit()" class="btn btn-secondary" style="display: none;">Batal</button>
                <button type="submit" id="kategori-submit-btn" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-floppy-disk"></i> <span id="kategori-submit-text">Simpan Nama Iuran</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Table/List Box (Right Panel, takes 2 columns) -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 16px;">
            <div class="card-title">
                <i class="fa-solid fa-tags" style="color: var(--secondary);"></i>
                <span>Daftar Nama Iuran Aktif</span>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">#ID</th>
                        <th>Nama Iuran</th>
                        <th>Deskripsi</th>
                        <th style="text-align: center; width: 120px;">Jumlah Detail / Jenis</th>
                        @if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
                        <th style="text-align: right; width: 120px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td><strong>#{{ $cat->id }}</strong></td>
                        <td>
                            <span style="font-weight: 700; color: #fff; font-size: 14px;">{{ $cat->name }}</span>
                            <div style="margin-top: 4px;">
                                @if($cat->target_warga === 'tetap')
                                    <span class="badge" style="font-size: 9px; padding: 2px 6px; background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">Warga Tetap</span>
                                @elseif($cat->target_warga === 'kontrak')
                                    <span class="badge" style="font-size: 9px; padding: 2px 6px; background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);">Warga Kontrak</span>
                                @else
                                    <span class="badge" style="font-size: 9px; padding: 2px 6px; background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3);">Semua Warga</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span style="color: var(--text-muted); font-size: 12px; line-height: 1.4;">{{ $cat->description ?: '-' }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-success" style="font-size: 11px; padding: 4px 10px;">
                                {{ $cat->iuran_types_count }} Jenis
                            </span>
                        </td>
                        @if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
                        <td style="text-align: right; white-space: nowrap;">
                            <button onclick="editCategory({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description) }}', '{{ $cat->target_warga }}')" class="btn btn-secondary" style="padding: 6px 10px; font-size: 11px; background: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); margin-right: 4px;">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <form action="{{ route('tagihan.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $cat->name }}? Master iuran terkait akan terlepas dari kategori ini.');" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 11px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 40px;">
                            <i class="fa-solid fa-folder-open" style="font-size: 32px; color: var(--border-color); display: block; margin-bottom: 8px;"></i>
                            Belum ada nama iuran yang ditambahkan. Silakan tambahkan nama iuran baru melalui formulir di sebelah kiri.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function editCategory(id, name, description, target_warga) {
    const form = document.getElementById('form-kategori');
    const title = document.getElementById('kategori-form-title');
    const icon = document.getElementById('form-icon');
    const inputName = document.getElementById('kategori-name');
    const inputDesc = document.getElementById('kategori-description');
    const inputTarget = document.getElementById('kategori-target');
    const submitText = document.getElementById('kategori-submit-text');
    const cancelBtn = document.getElementById('kategori-cancel-edit');
 
    form.action = '/iuran/kategori/update/' + id;
    title.innerText = 'Edit Nama Iuran';
    icon.className = 'fa-solid fa-pen-to-square';
    icon.style.color = 'var(--warning)';
    inputName.value = name;
    inputDesc.value = description || '';
    inputTarget.value = target_warga || 'semua';
    submitText.innerText = 'Simpan Perubahan';
    cancelBtn.style.display = 'inline-block';
}

function cancelCategoryEdit() {
    const form = document.getElementById('form-kategori');
    const title = document.getElementById('kategori-form-title');
    const icon = document.getElementById('form-icon');
    const inputName = document.getElementById('kategori-name');
    const inputDesc = document.getElementById('kategori-description');
    const inputTarget = document.getElementById('kategori-target');
    const submitText = document.getElementById('kategori-submit-text');
    const cancelBtn = document.getElementById('kategori-cancel-edit');
 
    form.action = '{{ route("tagihan.category.store") }}';
    title.innerText = 'Tambah Nama Iuran Baru';
    icon.className = 'fa-solid fa-plus-circle';
    icon.style.color = 'var(--primary)';
    inputName.value = '';
    inputDesc.value = '';
    inputTarget.value = 'semua';
    submitText.innerText = 'Simpan Nama Iuran';
    cancelBtn.style.display = 'none';
}
</script>
@endpush
@endsection
