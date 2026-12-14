// Fungsi untuk menampilkan popup tambah kriteria
function showAddKriteria() {
    Swal.fire({
        title: 'Tambah Kriteria',
        html: `
            <input type="text" id="nama_kriteria" class="swal2-input" placeholder="Nama Kriteria" required>
            <input type="number" id="bobot" class="swal2-input" placeholder="Bobot (contoh: 0.2)" step="0.01" required>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const nama_kriteria = document.getElementById('nama_kriteria').value;
            const bobot = document.getElementById('bobot').value;
            if (!nama_kriteria || !bobot) {
                Swal.showValidationMessage('Semua kolom harus diisi');
                return false;
            }
            if (bobot < 0 || bobot > 1) {
                Swal.showValidationMessage('Bobot harus antara 0 dan 1');
                return false;
            }
            return { nama_kriteria, bobot };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('kriteria.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `add=1&nama_kriteria=${encodeURIComponent(result.value.nama_kriteria)}&bobot=${encodeURIComponent(result.value.bobot)}`
            }).then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Kriteria berhasil ditambahkan!',
                        confirmButtonColor: '#0d6efd',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    response.text().then(text => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal menambahkan kriteria: ' + text,
                            confirmButtonColor: '#0d6efd'
                        });
                    });
                }
            }).catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan jaringan.',
                    confirmButtonColor: '#0d6efd'
                });
            });
        }
    });
}

// Fungsi untuk menampilkan popup edit kriteria
function showEditKriteria(id, nama_kriteria, bobot) {
    Swal.fire({
        title: 'Edit Kriteria',
        html: `
            <input type="text" id="nama_kriteria" class="swal2-input" placeholder="Nama Kriteria" value="${nama_kriteria}" required>
            <input type="number" id="bobot" class="swal2-input" placeholder="Bobot (contoh: 0.2)" step="0.01" value="${bobot}" required>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const nama_kriteria = document.getElementById('nama_kriteria').value;
            const bobot = document.getElementById('bobot').value;
            if (!nama_kriteria || !bobot) {
                Swal.showValidationMessage('Semua kolom harus diisi');
                return false;
            }
            if (bobot < 0 || bobot > 1) {
                Swal.showValidationMessage('Bobot harus antara 0 dan 1');
                return false;
            }
            return { nama_kriteria, bobot };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('kriteria.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `edit=1&id=${id}&nama_kriteria=${encodeURIComponent(result.value.nama_kriteria)}&bobot=${encodeURIComponent(result.value.bobot)}`
            }).then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Kriteria berhasil diperbarui!',
                        confirmButtonColor: '#0d6efd',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    response.text().then(text => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal memperbarui kriteria: ' + text,
                            confirmButtonColor: '#0d6efd'
                        });
                    });
                }
            }).catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan jaringan.',
                    confirmButtonColor: '#0d6efd'
                });
            });
        }
    });
}

// Fungsi untuk konfirmasi hapus
function confirmDelete(event, id) {
    event.preventDefault();
    Swal.fire({
        title: 'Hapus Kriteria?',
        text: 'Apakah Anda yakin ingin menghapus kriteria ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?delete=${id}`;
        }
    });
}

// Event listener untuk tombol tambah
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.add-button').addEventListener('click', showAddKriteria);
});