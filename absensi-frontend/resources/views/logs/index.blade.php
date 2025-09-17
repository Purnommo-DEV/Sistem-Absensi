@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="card mb-3 bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="card-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4">
            <h3 class="text-lg font-semibold">Laporan Ketepatan Absensi</h3>
        </div>
        <div class="card-body p-6 bg-gray-50">
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" id="start_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" id="end_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="filter_department" class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
                    <select id="filter_department" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Semua</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3 flex items-end">
                    <button id="btnFilter" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition flex items-center w-full">
                        <i class="fas fa-filter mr-2"></i> Filter
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="table table-bordered w-full bg-white rounded-lg shadow">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tanggal</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Departemen</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Clock In</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status In</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Keterangan In</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Clock Out</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status Out</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Keterangan Out</th>
                        </tr>
                    </thead>
                    <tbody id="tblReport"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link href="https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
<style>
    .card-body {
        background-color: #f9fafb;
    }
    .card-body input, .card-body select {
        border: 1px solid #e5e7eb;
    }
    .table th, .table td {
        border: 1px solid #e5e7eb;
    }
    .table tbody tr:hover {
        background-color: #f0f0f0;
    }
    .text-tepat {
        color: #10b981;
        font-weight: 500;
    }
    .text-terlambat {
        color: #ef4444;
        font-weight: 500;
    }
    .text-pulang-cepat {
        color: #f59e0b;
        font-weight: 500;
    }
</style>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>>

<script>
$(function() {
    const backend = window.backendUrl;

    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: message,
            confirmButtonText: 'OK',
            confirmButtonColor: '#3b82f6'
        });
    }

    function showSuccess(message) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: message,
            timer: 2000,
            showConfirmButton: false
        });
    }

    function loadDepartments() {
        $.ajax({
            url: `${backend}/api/departements`,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                let opt = '<option value="">Semua</option>';
                res.data.forEach(d => {
                    opt += `<option value="${d.id}">${d.departement_name}</option>`;
                });
                $('#filter_department').html(opt);
            },
            error: function(xhr) {
                showError('Gagal memuat data departemen.');
            }
        });
    }

    function loadReport() {
        const params = {
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            department_id: $('#filter_department').val()
        };

        $.ajax({
            url: `${backend}/api/logs`,
            method: 'GET',
            data: params,
            dataType: 'json',
            success: function(res) {
                const rows = res.data.map(l => `
                    <tr>
                        <td class="px-4 py-2">${l.date}</td>
                        <td class="px-4 py-2">${l.employee_name}</td>
                        <td class="px-4 py-2">${l.department}</td>
                        <td class="px-4 py-2">${l.clock_in}</td>
                        <td class="px-4 py-2 ${l.in_status === 'Tepat' ? 'text-tepat' : 'text-terlambat'}">${l.in_status}</td>
                        <td class="px-4 py-2">${l.in_description}</td>
                        <td class="px-4 py-2">${l.clock_out}</td>
                        <td class="px-4 py-2 ${l.out_status === 'Tepat' ? 'text-tepat' : 'text-pulang-cepat'}">${l.out_status}</td>
                        <td class="px-4 py-2">${l.out_description}</td>
                    </tr>
                `).join('');
                $('#tblReport').html(rows);
                showSuccess('Data laporan absensi berhasil dimuat.');
            },
            error: function(xhr) {
                showError(xhr.responseJSON?.message || 'Gagal memuat data laporan absensi.');
            }
        });
    }

    loadDepartments();
    $('#btnFilter').click(loadReport);
});
</script>
@endpush