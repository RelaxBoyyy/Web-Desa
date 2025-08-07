@extends('backend/layout/template')
@section('kontenDesa')

<div class="main-panel">
    <div class="content">
        <div class="container py-4">
            <div class="bg-primary text-white text-center py-4 rounded shadow-sm mb-4">
                <h2>Selamat Datang, Admin Desa</h2>
                <p class="mb-0">Kelola data desa Anda dengan efisien dan informatif.</p>
            </div>
        
            <div class="row text-white">
                <div class="col-md-6 mb-4">
                    <div class="bg-dark rounded p-4 shadow-sm h-100">
                        <h4>Jam Digital</h4>
                        <p id="jam" class="display-5"></p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="bg-secondary rounded p-4 shadow-sm h-100">
                        <h4>Tanggal Hari Ini</h4>
                        <p id="tanggal" class="fs-5"></p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="bg-light rounded p-3 shadow-sm">
                        <h4 class="text-dark mb-3">Kalender Nasional</h4>
                        <iframe src="https://calendar.google.com/calendar/embed?src=id.indonesian%23holiday%40group.v.calendar.google.com&ctz=Asia%2FJakarta"
                                style="border:0;" width="100%" height="300" frameborder="0" scrolling="no"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateJam() {
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('jam').textContent = `${jam}:${menit}:${detik}`;

        const hari = now.toLocaleDateString('id-ID', { weekday: 'long' });
        const tanggal = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        document.getElementById('tanggal').textContent = `${hari}, ${tanggal}`;
    }
    setInterval(updateJam, 1000);
    updateJam();
</script>

@endsection


<!-- MAIN CONTENT -->
	
<!-- END CONTENT -->
@endsection
