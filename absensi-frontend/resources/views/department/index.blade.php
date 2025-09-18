@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 flex justify-between items-center">
            <h3 class="text-xl font-semibold">Manajemen Departemen</h3>
            <button id="btnAddDep" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Departemen
            </button>
        </div>
        <div class="p-6">
            <table class="w-full border-collapse" id="tblDep">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Nama</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Max Clock In</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Max Clock Out</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal untuk Tambah/Edit -->
<div class="modal fade" id="modalDep" tabindex="-1" aria-labelledby="modalDepLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formDep" class="modal-content rounded-xl">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 rounded-t-xl">
                <h5 class="text-lg font-semibold" id="modalDepLabel">Form Departemen</h5>
                <button type="button" class="text-white opacity-70 hover:opacity-100 transition" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 bg-gray-50">
                <input type="hidden" id="dep_id">
                <div class="mb-4">
                    <label for="departement_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Departemen</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" id="departement_name" placeholder="Masukkan Nama Departemen" required>
                </div>
                <div class="mb-4">
                    <label for="max_clock_in_time" class="block text-sm font-medium text-gray-700 mb-1">Max Clock In (HH:MM:SS)</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition timepicker" id="max_clock_in_time" placeholder="08:30:00">
                </div>
                <div class="mb-4">
                    <label for="max_clock_out_time" class="block text-sm font-medium text-gray-700 mb-1">Max Clock Out (HH:MM:SS)</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition timepicker" id="max_clock_out_time" placeholder="17:00:00">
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
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<style>
    #tblDep tbody td {
        border: 1px solid #e5e7eb;
        padding: 12px 16px;
    }
    #tblDep tbody tr:hover {
        background-color: #f9fafb;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

const backend = window.backendUrl;

function formatTime(time) {
    if (!time) return null;
    const parts = time.split(':');
    if (parts.length !== 3) return null;
    const hours = parts[0].padStart(2, '0');
    const minutes = parts[1].padStart(2, '0');
    const seconds = parts[2].padStart(2, '0');
    return `${hours}:${minutes}:${seconds}`;
}

flatpickr('.timepicker', {
    enableTime: true,
    noCalendar: true,
    dateFormat: 'H:i:s',
    time_24hr: true,
    placeholder: 'HH:MM:SS',
    minuteIncrement: 1,
    onChange: function(selectedDates, dateStr, instance) {
        instance.element.value = formatTime(dateStr);
    }
});

const table = $('#tblDep').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 5,  // Set default length
    lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],  // Opsi length
    ajax: {
        url: backend + '/api/departements',
        type: 'GET',
        dataSrc: function(json) {
            return json.data && Array.isArray(json.data) ? json.data : [];
        }
    },
    columns: [
        { data: 'id' },
        { data: 'departement_name' },
        { 
            data: 'max_clock_in_time',
            render: function(data) {
                return data || '-';
            }
        },
        { 
            data: 'max_clock_out_time',
            render: function(data) {
                return data || '-';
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

$('#btnAddDep').click(function() {
    $('#formDep')[0].reset();
    $('#dep_id').val('');
    $('#modalDep').modal('show');
    $('#modalDepLabel').text('Tambah Departemen');
});

$('#formDep').submit(function(e) {
    e.preventDefault();
    const id = $('#dep_id').val();
    const data = {
        departement_name: $('#departement_name').val(),
        max_clock_in_time: formatTime($('#max_clock_in_time').val()),
        max_clock_out_time: formatTime($('#max_clock_out_time').val())
    };
    if (!data.departement_name) {
        showError('Nama Departemen wajib diisi.');
        return;
    }
    const timeRegex = /^([0-1][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/;
    if (data.max_clock_in_time && !timeRegex.test(data.max_clock_in_time)) {
        showError('Format Max Clock In harus HH:MM:SS (contoh: 08:30:00).');
        return;
    }
    if (data.max_clock_out_time && !timeRegex.test(data.max_clock_out_time)) {
        showError('Format Max Clock Out harus HH:MM:SS (contoh: 17:00:00).');
        return;
    }
    const url = id ? `${backend}/api/departements/${id}` : `${backend}/api/departements`;
    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        method: method,
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function(res) {
            $('#modalDep').modal('hide');
            table.ajax.reload(null, false);
            Swal.fire({
                icon: 'success',
                title: id ? 'Data Diperbarui!' : 'Data Ditambahkan!',
                text: `Departemen ${data.departement_name} berhasil ${id ? 'diperbarui' : 'ditambahkan'}.`,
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
    Swal.fire({ title: 'Memuat...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    const id = $(this).data('id');
    $.get(backend + '/api/departements/' + id, function(res) {
        Swal.close();
        const data = res.data;
        $('#dep_id').val(data.id);
        $('#departement_name').val(data.departement_name);
        $('#max_clock_in_time').val(data.max_clock_in_time || '');
        $('#max_clock_out_time').val(data.max_clock_out_time || '');
        $('#modalDep').modal('show');
        $('#modalDepLabel').text('Edit Departemen');
    }).fail(function(xhr) {
        Swal.close();
        showError('Gagal memuat data departemen: ' + (xhr.responseJSON?.message || 'Kesalahan server'));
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
                url: `${backend}/api/departements/${id}`,
                method: 'DELETE',
                success: function() {
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Data Dihapus!',
                        text: 'Departemen berhasil dihapus.',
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
</script>
@endpush