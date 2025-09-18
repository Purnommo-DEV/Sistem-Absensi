@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-blue-600 text-white rounded-xl shadow-lg p-6 flex items-center">
            <i class="fas fa-building text-4xl mr-4"></i>
            <div>
                <h4 class="text-lg font-semibold">Departemen</h4>
                <p class="text-2xl font-bold" id="countDepartments">0</p>
            </div>
        </div>
        <div class="bg-green-600 text-white rounded-xl shadow-lg p-6 flex items-center">
            <i class="fas fa-users text-4xl mr-4"></i>
            <div>
                <h4 class="text-lg font-semibold">Karyawan</h4>
                <p class="text-2xl font-bold" id="countEmployees">0</p>
            </div>
        </div>
        <div class="bg-yellow-500 text-white rounded-xl shadow-lg p-6 flex items-center">
            <i class="fas fa-calendar-check text-4xl mr-4"></i>
            <div>
                <h4 class="text-lg font-semibold">Hadir Hari Ini</h4>
                <p class="text-2xl font-bold" id="countAttendance">0</p>
            </div>
        </div>
        <div class="bg-purple-600 text-white rounded-xl shadow-lg p-6 flex items-center">
            <i class="fas fa-clock text-4xl mr-4"></i>
            <div>
                <h4 class="text-lg font-semibold">Tepat Waktu</h4>
                <p class="text-2xl font-bold" id="percentOnTime">0%</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold mb-4">Log Absensi Hari Ini</h3>
        <table id="tblLogs" class="table table-bordered table-striped">
            <thead class="bg-gray-100">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Departemen</th>
                    <th>Clock In</th>
                    <th>Keterangan In</th>
                    <th>Clock Out</th>
                    <th>Keterangan Out</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.43/moment-timezone.min.js"></script>
<script>
const backend = window.backendUrl;

function getTodayDate() {
    const today = new Date();
    const date = today.toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
    console.log('Frontend today date:', date); // Debug
    return date;
}

// Ambil ringkasan data
function loadSummary() {
    const today = getTodayDate();
    console.log('loadSummary today:', today);

    $.get(backend + '/api/departements', function(res) {
        $('#countDepartments').text(res.data && Array.isArray(res.data) ? res.data.length : 0);
    }).fail(function(xhr) {
        console.error('Error fetching departments:', xhr.responseJSON);
        $('#countDepartments').text('Error');
    });

    // Karyawan
    $.get(backend + '/api/employees', function(res) {
        $('#countEmployees').text(res.data && Array.isArray(res.data) ? res.data.length : 0);
    }).fail(function(xhr) {
        console.error('Error fetching employees:', xhr.responseJSON);
        $('#countEmployees').text('Error');
    });

    // Log Absensi
    $.get(backend + '/api/getLogs?date=' + today, function(res) {
        let data = res.data && Array.isArray(res.data) ? res.data : [];
        console.log('Log data:', data); // Debug
        $('#countAttendance').text(data.length);

        // Asumsi status tepat waktu ada di properti 'in_status' (sesuaikan jika berbeda)
        let onTime = data.filter(item => item.in_status === 'Tepat').length;
        let percent = data.length > 0 ? Math.round((onTime / data.length) * 100) : 0;
        $('#percentOnTime').text(percent + '%');
    }).fail(function(xhr) {
        console.error('Error fetching logs:', xhr.responseJSON);
        $('#countAttendance').text('Error');
        $('#percentOnTime').text('Error');
    });
}

// Load DataTable log absensi
$('#tblLogs').DataTable({
    ajax: {
        url: backend + '/api/logs?date={{ date("Y-m-d") }}',
        type: 'GET',
        dataSrc: function(json) {
            console.log(json.data);
            return json.data && Array.isArray(json.data) ? json.data : [];
        }
    },
    columns: [
        { data: 'date' },
        { data: 'employee_name' },
        { data: 'department' },
        { data: 'clock_in' },
        { data: 'in_status' },
        { data: 'clock_out' },
        { data: 'out_status' },
    ]
});

// Load saat halaman dibuka
$(document).ready(function() {
    loadSummary();
});
</script>
@endpush
