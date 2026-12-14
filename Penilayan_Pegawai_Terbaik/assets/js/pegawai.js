// Fungsi untuk menampilkan popup tambah pegawai
function showAddPegawai() {
    Swal.fire({
        title: 'Tambah Pegawai',
        html: `
            <input type="text" id="nama" class="swal2-input" placeholder="Nama" required>
            <input type="text" id="nip" class="swal2-input" placeholder="NIP" required>
            <input type="text" id="jabatan" class="swal2-input" placeholder="Jabatan" required>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const nama = document.getElementById('nama').value;
            const nip = document.getElementById('nip').value;
            const jabatan = document.getElementById('jabatan').value;
            if (!nama || !nip || !jabatan) {
                Swal.showValidationMessage('Semua kolom harus diisi');
                return false;
            }
            return { nama, nip, jabatan };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('pegawai.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `add=1&nama=${encodeURIComponent(result.value.nama)}&nip=${encodeURIComponent(result.value.nip)}&jabatan=${encodeURIComponent(result.value.jabatan)}`
            }).then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Pegawai berhasil ditambahkan!',
                        confirmButtonColor: '#0d6efd',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal menambahkan pegawai.',
                        confirmButtonColor: '#0d6efd'
                    });
                }
            });
        }
    });
}

// Fungsi untuk menampilkan popup edit pegawai
function showEditPegawai(id, nama, nip, jabatan) {
    Swal.fire({
        title: 'Edit Pegawai',
        html: `
            <input type="text" id="nama" class="swal2-input" placeholder="Nama" value="${nama}" required>
            <input type="text" id="nip" class="swal2-input" placeholder="NIP" value="${nip}" required>
            <input type="text" id="jabatan" class="swal2-input" placeholder="Jabatan" value="${jabatan}" required>
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const nama = document.getElementById('nama').value;
            const nip = document.getElementById('nip').value;
            const jabatan = document.getElementById('jabatan').value;
            if (!nama || !nip || !jabatan) {
                Swal.showValidationMessage('Semua kolom harus diisi');
                return false;
            }
            return { nama, nip, jabatan };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('pegawai.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `edit=1&id=${id}&nama=${encodeURIComponent(result.value.nama)}&nip=${encodeURIComponent(result.value.nip)}&jabatan=${encodeURIComponent(result.value.jabatan)}`
            }).then(response => {
                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Pegawai berhasil diperbarui!',
                        confirmButtonColor: '#0d6efd',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal memperbarui pegawai.',
                        confirmButtonColor: '#0d6efd'
                    });
                }
            });
        }
    });
}

// Fungsi untuk konfirmasi hapus
function confirmDelete(event, id) {
    event.preventDefault();
    Swal.fire({
        title: 'Hapus Pegawai?',
        text: 'Apakah Anda yakin ingin menghapus pegawai ini?',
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
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('.add-button').addEventListener('click', showAddPegawai);
});