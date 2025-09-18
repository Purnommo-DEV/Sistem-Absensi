@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="row">
        
        <!-- Absen Masuk -->
        <div class="col-md-6">
            <div class="card mb-3 bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="card-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4">
                    <h3 class="text-lg font-semibold">Absen Masuk</h3>
                </div>
                <div class="card-body p-6 bg-gray-50">
                    <div class="mb-4">
                        <label for="in_employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID (Cari & Pilih)</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition ui-autocomplete-input" id="in_employee_id" placeholder="Ketik Employee ID atau Nama (contoh: EMP001 atau Joni)" required>
                    </div>
                    <div class="mb-4">
                        <label for="in_employee_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Employee</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-100" id="in_employee_name" placeholder="Nama akan terisi otomatis" readonly>
                    </div>
                    <div class="mb-4">
                        <label for="in_desc" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="in_desc" placeholder="Masukkan Deskripsi">
                    </div>
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition flex items-center" id="btnClockIn">
                        <i class="fas fa-sign-in-alt mr-2"></i> Clock In
                    </button>
                </div>
            </div>
        </div>

        <!-- Absen Keluar -->
        <div class="col-md-6">
            <div class="card mb-3 bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="card-header bg-gradient-to-r from-red-600 to-pink-600 text-white p-4">
                    <h3 class="text-lg font-semibold">Absen Keluar</h3>
                </div>
                <div class="card-body p-6 bg-gray-50">
                    <div class="mb-4">
                        <label for="out_employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID (Cari & Pilih)</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition ui-autocomplete-input" id="out_employee_id" placeholder="Ketik Employee ID atau Nama (contoh: EMP001 atau Joni)" required>
                    </div>
                    <div class="mb-4">
                        <label for="out_employee_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Employee</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-100" id="out_employee_name" placeholder="Nama akan terisi otomatis" readonly>
                    </div>
                    <div class="mb-4">
                        <label for="out_desc" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="out_desc" placeholder="Masukkan Deskripsi">
                    </div>
                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition flex items-center" id="btnClockOut">
                        <i class="fas fa-sign-out-alt mr-2"></i> Clock Out
                    </button>
                </div>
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
    .card-body input {
        border: 1px solid #e5e7eb;
    }
    .ui-autocomplete {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 0;
        margin: 0;
        list-style: none;
        background-color: #fff;
        border: 1px solid #ccc;
        border-top: none;
        z-index: 1051;
    }
    .ui-menu-item {
        padding: 8px 12px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
    }
    .ui-menu-item:hover {
        background-color: #f0f0f0;
    }
</style>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>>

<script>

// Konfigurasi base URL utk API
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

// Fungsi untuk validasi employee_id dan update nama
function validateAndUpdateName(inputId, nameId) {
    const employeeId = $(`#${inputId}`).val();
    if (employeeId) {
        $.ajax({
            url: `${backend}/api/employees/search?q=${employeeId}`,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                const employee = res.data.find(emp => emp.employee_id === employeeId);
                if (employee) {
                    $(`#${nameId}`).val(employee.name);
                } else {
                    $(`#${inputId}`).val('');
                    $(`#${nameId}`).val('');
                    showError('Employee ID tidak valid. Silakan pilih dari daftar.');
                }
            },
            error: function(xhr) {
                $(`#${inputId}`).val('');
                $(`#${nameId}`).val('');
                showError('Gagal memvalidasi Employee ID.');
            }
        });
    } else {
        $(`#${nameId}`).val('');
    }
}

// Autocomplete untuk Absen Masuk
$('#in_employee_id').autocomplete({
    source: function(request, response) {
        $.ajax({
            url: `${backend}/api/employees/search?q=${request.term}`,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                const suggestions = res.data.map(emp => ({
                    label: `${emp.employee_id} - ${emp.name}`,
                    value: emp.employee_id,
                    name: emp.name
                }));
                response(suggestions);
            },
            error: function(xhr) {
                response([]);
            }
        });
    },
    minLength: 1,
    delay: 300,
    select: function(event, ui) {
        $('#in_employee_id').val(ui.item.value);
        $('#in_employee_name').val(ui.item.name);
        return false;
    }
}).on('change', function() {
    // Validasi saat input berubah (misal diketik manual)
    validateAndUpdateName('in_employee_id', 'in_employee_name');
});

// Autocomplete untuk Absen Keluar
$('#out_employee_id').autocomplete({
    source: function(request, response) {
        $.ajax({
            url: `${backend}/api/employees/search?q=${request.term}`,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                const suggestions = res.data.map(emp => ({
                    label: `${emp.employee_id} - ${emp.name}`,
                    value: emp.employee_id,
                    name: emp.name
                }));
                response(suggestions);
            },
            error: function(xhr) {
                response([]);
            }
        });
    },
    minLength: 1,
    delay: 300,
    select: function(event, ui) {
        $('#out_employee_id').val(ui.item.value);
        $('#out_employee_name').val(ui.item.name);
        return false;
    }
}).on('change', function() {
    // Validasi saat input berubah (misal diketik manual)
    validateAndUpdateName('out_employee_id', 'out_employee_name');
});

$('#btnClockIn').click(function() {
    const data = {
        employee_id: $('#in_employee_id').val(),
        description: $('#in_desc').val() || null
    };
    if (!data.employee_id) {
        showError('Employee ID wajib diisi.');
        return;
    }
    $.ajax({
        url: `${backend}/api/attendance/clock-in`,
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function(res) {
            showSuccess(res.message || 'Clock in berhasil disimpan.');
            $('#in_employee_id').val('');
            $('#in_employee_name').val('');
            $('#in_desc').val('');
        },
        error: function(xhr) {
            showError(xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan clock in.');
        }
    });
});

$('#btnClockOut').click(function() {
    const data = {
        employee_id: $('#out_employee_id').val(),
        description: $('#out_desc').val() || null
    };
    if (!data.employee_id) {
        showError('Employee ID wajib diisi.');
        return;
    }
    $.ajax({
        url: `${backend}/api/attendance/clock-out`,
        method: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function(res) {
            showSuccess(res.message || 'Clock out berhasil disimpan.');
            $('#out_employee_id').val('');
            $('#out_employee_name').val('');
            $('#out_desc').val('');
        },
        error: function(xhr) {
            showError(xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan clock out.');
        }
    });
});
</script>
@endpush