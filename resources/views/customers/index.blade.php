@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Customers</h4>
    <button type="button" class="btn btn-dark rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="fa-solid fa-plus me-2"></i> Add Data
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary small fw-bold">
                <tr>
                    <th class="py-3 px-4">Customer ID</th>
                    <th class="py-3">Customer Name</th>
                    <th class="py-3">Email</th>
                    <th class="py-3">Address</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-dark small">
                @php
                    $customers = [
                        ['id' => '021423457', 'name' => 'Alice Johnson', 'email' => 'alice@gmail.com', 'address' => 'Swan Street', 'status' => 'Active'],
                        ['id' => '021423458', 'name' => 'Bob Smith', 'email' => 'bob@gmail.com', 'address' => 'Maple Avenue', 'status' => 'Inactive'],
                        ['id' => '021423459', 'name' => 'Carol White', 'email' => 'carol@gmail.com', 'address' => 'Pine Road', 'status' => 'Active']
                    ];
                @endphp

                @foreach($customers as $c)
                <tr>
                    <td class="py-3 px-4 text-secondary">{{ $c['id'] }}</td>
                    <td class="py-3 fw-bold">{{ $c['name'] }}</td>
                    <td class="py-3 text-secondary">{{ $c['email'] }}</td>
                    <td class="py-3 text-secondary">{{ $c['address'] }}</td>
                    <td class="py-3">
                        <span class="badge {{ $c['status'] == 'Active' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle' }} border rounded-pill px-3 py-1">
                            {{ $c['status'] }}
                        </span>
                    </td>
                    <td class="py-3 text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-link text-dark" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                @if($c['status'] == 'Active')
                                    <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, 'Inactive')"><i class="fa-solid fa-eye-slash me-2"></i> Deactivate</a></li>
                                @else
                                    <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, 'Active')"><i class="fa-solid fa-key me-2"></i> Active</a></li>
                                @endif
                                <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" data-bs-toggle="modal" data-bs-target="#editCustomerModal"><i class="fa-solid fa-pen-to-square me-2"></i> Edit</a></li>
                                <li><a class="dropdown-item py-2 small fw-semibold text-danger" href="#" onclick="deleteRow(this)"><i class="fa-solid fa-trash me-2"></i> Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 justify-content-center">
                <h5 class="modal-title fw-bold text-dark">Add Customer</h5>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Customer ID</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter ID">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Customer Name</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Email</label>
                        <input type="email" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter Email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Address</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" placeholder="Enter Address">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option>Select Status</option>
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

<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 justify-content-center">
                <h5 class="modal-title fw-bold text-dark">Edit Customer</h5>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Customer ID</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" value="021423457">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Customer Name</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" value="Alice Johnson">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Email</label>
                        <input type="email" class="form-control bg-light border-0 py-2 rounded-3" value="alice@gmail.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Address</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" value="Swan Street">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 border-0 text-dark fw-bold rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark px-4 fw-bold rounded-3">Save Changes</button>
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
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, \'Inactive\')"><i class="fa-solid fa-eye-slash me-2"></i> Deactivate</a></li>' :
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" onclick="updateStatus(this, \'Active\')"><i class="fa-solid fa-key me-2"></i> Active</a></li>') +
            '<li><a class="dropdown-item py-2 small fw-semibold text-dark" href="#" data-bs-toggle="modal" data-bs-target="#editCustomerModal"><i class="fa-solid fa-pen-to-square me-2"></i> Edit</a></li>' +
            '<li><a class="dropdown-item py-2 small fw-semibold text-danger" href="#" onclick="deleteRow(this)"><i class="fa-solid fa-trash me-2"></i> Delete</a></li>';
    }

    function deleteRow(button) {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            button.closest('tr').remove();
        }
    }
</script>
@endsection