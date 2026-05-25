@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Layanan</h4>
    <button type="button" class="btn btn-dark rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        <i class="fa-solid fa-plus me-2"></i> Tambahkan Data
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary small fw-bold">
                <tr>
                    <th class="py-3 px-4">Nama Layanan</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="text-dark small">
                @php
                    $services = [
                        ['name' => 'Layanan A', 'price' => '100000', 'status' => 'Active'],
                        ['name' => 'Layanan B', 'price' => '250000', 'status' => 'Inactive'],
                        ['name' => 'Layanan C', 'price' => '450000', 'status' => 'Active']
                    ];
                @endphp

                @foreach($services as $s)
                <tr>
                    <td class="py-3 px-4 fw-bold">{{ $s['name'] }}</td>
                    <td class="py-3 text-secondary">Rp{{ number_format($s['price'], 2, ',', '.') }}</td>
                    <td class="py-3">
                        <span class="badge {{ $s['status'] == 'Active' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle' }} border rounded-pill px-3 py-1">
                            {{ $s['status'] }}
                        </span>
                    </td>
                    <td class="py-3 text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-link text-dark" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                @if($s['status'] == 'Active')
                                    <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, 'Inactive')"><i class="fa-solid fa-eye-slash me-2"></i> Nonaktifkan</a></li>
                                @else
                                    <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, 'Active')"><i class="fa-solid fa-key me-2"></i> Aktifkan</a></li>
                                @endif
                                <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" data-bs-toggle="modal" data-bs-target="#editServiceModal"><i class="fa-solid fa-pen-to-square me-2"></i> Edit</a></li>
                                @if($s['status'] != 'Active')
                                    <li><a class="dropdown-item py-2 small fw-semibold text-danger" href="#" onclick="deleteRow(this)"><i class="fa-solid fa-trash me-2"></i> Menghapus</a></li>
                                @else
                                    <li><span class="dropdown-item py-2 small text-muted"><i class="fa-solid fa-ban me-2"></i> Locked</span></li>
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 justify-content-center">
                <h5 class="modal-title fw-bold text-dark">Add Services</h5>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Service Name</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter your name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Price</label>
                        <input type="number" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter your price">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Description</label>
                        <textarea class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter your description"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option selected>Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 border-0 text-dark fw-bold rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark px-4 fw-bold rounded-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDIT LAYANAN --}}
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 justify-content-center">
                <h5 class="modal-title fw-bold text-dark">Edit Layanan</h5>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Nama Layanan</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" value="Layanan A">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Harga (Rp)</label>
                        <input type="number" class="form-control bg-light border-0 py-2 rounded-3" value="100000">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 border-0 text-dark fw-bold rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark px-4 fw-bold rounded-3">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateStatus(button, newStatus) {
        const row = button.closest('tr');
        const badge = row.querySelector('.badge');
        badge.innerText = newStatus;
        badge.className = 'badge ' + (newStatus === 'Active' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle') + ' border rounded-pill px-3 py-1';
        
        const dropdown = button.closest('.dropdown');
        const list = dropdown.querySelector('ul');
        list.innerHTML = (newStatus === 'Active' ? 
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, \'Inactive\')"><i class="fa-solid fa-eye-slash me-2"></i> Nonaktifkan</a></li>' :
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, \'Active\')"><i class="fa-solid fa-key me-2"></i> Aktifkan</a></li>') +
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" data-bs-toggle="modal" data-bs-target="#editServiceModal"><i class="fa-solid fa-pen-to-square me-2"></i> Edit</a></li>' +
            (newStatus !== 'Active' ? '<li><a class="dropdown-item py-2 small fw-semibold text-danger" href="#" onclick="deleteRow(this)"><i class="fa-solid fa-trash me-2"></i> Menghapus</a></li>' : 
            '<li><span class="dropdown-item py-2 small text-muted"><i class="fa-solid fa-ban me-2"></i> Locked</span></li>');
    }

    function deleteRow(button) {
        if (confirm('Apakah Anda yakin ingin menghapus data layanan ini?')) {
            button.closest('tr').remove();
        }
    }
</script>
@endsection