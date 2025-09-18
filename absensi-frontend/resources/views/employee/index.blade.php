@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 flex justify-between items-center">
            <h3 class="text-xl font-semibold">Manajemen Data Karyawan</h3>
            <button id="btnAdd" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Karyawan
            </button>
        </div>
        <div class="p-6">
            <table class="w-full border-collapse" id="tblEmployees">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Employee ID</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Nama</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Departemen</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Alamat</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal untuk Tambah/Edit -->
<div class="modal fade" id="modalEmployee" tabindex="-1" aria-labelledby="modalEmployeeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEmployee" class="modal-content rounded-xl">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 rounded-t-xl">
                <h5 class="text-lg font-semibold" id="modalEmployeeLabel">Form Karyawan</h5>
                <button type="button" class="text-white opacity-70 hover:opacity-100 transition" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 bg-gray-50">
                <input type="hidden" id="emp_db_id">
                <div class="mb-4">
                    <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="employee_id" placeholder="Masukkan Employee ID" required>
                </div>
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="name" placeholder="Masukkan Nama" required>
                </div>
                <div class="mb-4">
                    <label for="departement_id" class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="departement_id">
                        <option value="">-- Pilih Departemen --</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="address" rows="4" placeholder="Masukkan Alamat"></textarea>
                </div>
            </div>
            <div class="p-4 bg-gray-100 rounded-b-xl flex justify-end gap-2">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition flex items-center" data-bs-dismiss="modal">
                    <i class="fas fa-times mr-2"></i> Tutup
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<style>
    #tblEmployees tbody td {
        border: 1px solid #e5e7eb;
        padding: 12px 16px;
    }
    #tblEmployees tbody tr:hover {
        background-color: #f9fafb;
    }
</style>
<script>

const backend = window.backendUrl;

const table = $('#tblEmployees').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 5,
    lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
    ajax: {
        url: backend + '/api/employees',
        type: 'GET',
        dataSrc: function(json) {
            return json.data && Array.isArray(json.data) ? json.data : [];
        }
    },
    columns: [
        { data: 'employee_id' },
        { data: 'name' },
        { 
            data: 'departement',
            render: function(data) {
                return data && data.departement_name ? data.departement_name : '-';
            }
        },
        { 
            data: 'address',
            render: function(data) {
                return data || '';
            }
        },
        {
            data: null,
            render: function(data) {
                return `
                    <div class="flex gap-2">
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg transition btn-edit" data-id="${data.id}">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition btn-delete" data-id="${data.id}">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                `;
            }
        }
    ],
    language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data per halaman",
        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Selanjutnya",
            previous: "Sebelumnya"
        },
        processing: "Memuat data...",
        emptyTable: "Tidak ada data yang tersedia"
    },
    dom: '<"flex justify-between items-center mb-4"lf>rt<"flex justify-between items-center mt-4"ip>',
    drawCallback: function() {
    }
});

function loadDepartments() {
    $.ajax({
        url: backend + '/api/departements',
        method: 'GET',
        success: function(res) {
            let options = '<option value="">-- Pilih Departemen --</option>';
            if (res.data && Array.isArray(res.data)) {
                res.data.forEach(dep => {
                    options += `<option value="${dep.id}">${dep.departement_name}</option>`;
                });
                $('#departement_id').html(options);
            } else {
                showError('Format data departemen tidak valid.');
            }
        },
        error: function(xhr) {
            showError('Gagal memuat data departemen: ' + (xhr.responseJSON?.message || 'Kesalahan server'));
        }
    });
}

$('#btnAdd').click(function() {
    $('#formEmployee')[0].reset();
    $('#emp_db_id').val('');
    $('#employee_id').prop('readonly', false);
    $('#modalEmployee').modal('show');
    $('#modalEmployeeLabel').text('Tambah Karyawan');
});

$('#formEmployee').submit(function(e) {
    e.preventDefault();
    const id = $('#emp_db_id').val();
    const data = {
        employee_id: $('#employee_id').val(),
        name: $('#name').val(),
        departement_id: $('#departement_id').val() || null,
        address: $('#address').val()
    };
    const url = id ? `${backend}/api/employees/${id}` : `${backend}/api/employees`;
    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        method: method,
        data: data,
        success: function(res) {
            $('#modalEmployee').modal('hide');
            table.ajax.reload(null, false);
            Swal.fire({
                icon: 'success',
                title: id ? 'Data Diperbarui!' : 'Data Ditambahkan!',
                text: `Karyawan ${data.name} berhasil ${id ? 'diperbarui' : 'ditambahkan'}.`,
                timer: 2000,
                showConfirmButton: false
            });
        },
        error: function(xhr) {
            showError(xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data.');
        }
    });
});

$(document).on('click', '.btn-edit', function() {
    const id = $(this).data('id');
    $.get(backend + '/api/employees/' + id, function(res) {
        const data = res.data;
        $('#emp_db_id').val(data.id);
        $('#employee_id').val(data.employee_id).prop('readonly', true);
        $('#name').val(data.name);
        $('#departement_id').val(data.departement_id || '');
        $('#address').val(data.address || '');
        $('#modalEmployee').modal('show');
        $('#modalEmployeeLabel').text('Edit Karyawan');
    }).fail(function(xhr) {
        showError('Gagal memuat data karyawan: ' + (xhr.responseJSON?.message || 'Kesalahan server'));
    });
});

$(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${backend}/api/employees/${id}`,
                method: 'DELETE',
                success: function() {
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Data Dihapus!',
                        text: 'Karyawan berhasil dihapus.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    showError('Gagal menghapus data: ' + (xhr.responseJSON?.message || 'Kesalahan server'));
                }
            });
        }
    });
});

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: message,
        confirmButtonText: 'OK',
        confirmButtonColor: '#3b82f6'
    });
}

$(document).ready(function() {
    loadDepartments();
});
</script>
@endpush