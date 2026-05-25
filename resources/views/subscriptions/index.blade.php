@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Subscriptions</h4>
    <button type="button" class="btn btn-dark rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addSubscriptionModal">
        <i class="fa-solid fa-plus me-2"></i> Add Data
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary small fw-bold">
                <tr>
                    <th class="py-3 px-4">Customer Name</th>
                    <th class="py-3">Services</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-dark small">
                @php
                    $subs = [
                        ['name' => 'Alice Johnson', 'service' => 'Service A', 'status' => 'Active'],
                        ['name' => 'Bob Smith', 'service' => 'Service B', 'status' => 'Trial'],
                        ['name' => 'Carol White', 'service' => 'Service C', 'status' => 'Isolir'],
                        ['name' => 'David Brown', 'service' => 'Service A', 'status' => 'Dismantle']
                    ];
                @endphp

                @foreach($subs as $s)
                <tr>
                    <td class="py-3 px-4 fw-bold">{{ $s['name'] }}</td>
                    <td class="py-3 text-secondary">{{ $s['service'] }}</td>
                    <td class="py-3">
                        <span class="badge status-badge border rounded-pill px-3 py-1 
                            {{ $s['status'] == 'Active' ? 'bg-success-subtle text-success border-success-subtle' : 
                               ($s['status'] == 'Trial' ? 'bg-warning-subtle text-warning border-warning-subtle' : 
                               ($s['status'] == 'Isolir' ? 'bg-secondary-subtle text-secondary border-secondary-subtle' : 'bg-danger-subtle text-danger border-danger-subtle')) }}">
                            {{ $s['status'] }}
                        </span>
                    </td>
                    <td class="py-3 text-center">
                        @if($s['status'] != 'Dismantle')
                        <div class="dropdown">
                            <button class="btn btn-sm btn-link text-dark" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                @foreach(['Active', 'Trial', 'Isolir', 'Dismantle'] as $opt)
                                    @if($opt != $s['status'])
                                        <li><a class="dropdown-item py-2 small fw-semibold" href="#" onclick="updateSubStatus(this, '{{ $opt }}')">{{ $opt }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        @else
                            <span class="text-muted small">Locked</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addSubscriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-3 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 justify-content-center">
                <h5 class="modal-title fw-bold text-dark">Add Subscription</h5>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Customer</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option selected>Select Customer</option>
                            <option>Alice Johnson</option>
                            <option>Bob Smith</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Service</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option selected>Select Service</option>
                            <option>Service A</option>
                            <option>Service B</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-secondary small">Start Date</label>
                            <input type="date" class="form-control bg-light border-0 py-2 rounded-3">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-secondary small">End Date</label>
                            <input type="date" class="form-control bg-light border-0 py-2 rounded-3">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Status</label>
                        <select class="form-select bg-light border-0 py-2 rounded-3 text-secondary">
                            <option>Select Status</option>
                            <option>Active</option>
                            <option>Trial</option>
                            <option>Isolir</option>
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

<script>
    function updateSubStatus(button, newStatus) {
        const row = button.closest('tr');
        const badge = row.querySelector('.status-badge');
        badge.innerText = newStatus;
        
        badge.className = 'badge status-badge border rounded-pill px-3 py-1 ' + 
            (newStatus === 'Active' ? 'bg-success-subtle text-success border-success-subtle' : 
            (newStatus === 'Trial' ? 'bg-warning-subtle text-warning border-warning-subtle' : 
            (newStatus === 'Isolir' ? 'bg-secondary-subtle text-secondary border-secondary-subtle' : 'bg-danger-subtle text-danger border-danger-subtle')));

        if (newStatus === 'Dismantle') {
            button.closest('td').innerHTML = '<span class="text-muted small">Locked</span>';
        } else {
            const dropdown = button.closest('.dropdown');
            let newHtml = '';
            ['Active', 'Trial', 'Isolir', 'Dismantle'].forEach(opt => {
                if (opt !== newStatus) {
                    newHtml += `<li><a class="dropdown-item py-2 small fw-semibold" href="#" onclick="updateSubStatus(this, '${opt}')">${opt}</a></li>`;
                }
            });
            dropdown.querySelector('ul').innerHTML = newHtml;
        }
    }
</script>
@endsection