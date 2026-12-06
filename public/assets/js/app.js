document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Hapus data ini?">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!confirm(form.dataset.confirm)) { ev.preventDefault(); }
        });
    });

    // Notifikasi sukses hilang otomatis
    document.querySelectorAll('.alert-success').forEach(function (el) {
        setTimeout(function () {
            if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(el).close(); }
        }, 4000);
    });

    // Tanggal minimal hari ini: <input type="date" data-min-today>
    document.querySelectorAll('input[type=date][data-min-today]').forEach(function (input) {
        var t = new Date();
        input.min = t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
    });

    // Jam selesai harus setelah jam mulai (form pengajuan)
    var bform = document.getElementById('borrowing-form');
    if (bform) {
        bform.addEventListener('submit', function (ev) {
            var s = bform.elements['start_time'].value, e = bform.elements['end_time'].value;
            if (s && e && e <= s) {
                ev.preventDefault();
                alert('Jam selesai harus setelah jam mulai.');
            }
        });
    }

    // Pratinjau foto fasilitas
    var photo = document.getElementById('photo-input'), preview = document.getElementById('photo-preview');
    if (photo && preview) {
        photo.addEventListener('change', function () {
            if (photo.files[0]) {
                preview.src = URL.createObjectURL(photo.files[0]);
                preview.classList.remove('d-none');
            }
        });
    }

    // Filter status di tabel riwayat: <select data-status-filter> + <tr data-status="...">
    document.querySelectorAll('select[data-status-filter]').forEach(function (sel) {
        sel.addEventListener('change', function () {
            document.querySelectorAll('tr[data-status]').forEach(function (tr) {
                tr.style.display = (!sel.value || tr.dataset.status === sel.value) ? '' : 'none';
            });
        });
    });
});