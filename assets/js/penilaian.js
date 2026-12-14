// Fungsi untuk mengaktifkan input di tabel
function enableInputs() {
    const inputs = document.querySelectorAll('#penilaian-form input[type="number"]');
    inputs.forEach(input => input.disabled = false);
    const saveButton = document.querySelector('.save-button');
    if (saveButton) saveButton.disabled = false;
}

// Fungsi untuk menyimpan semua penilaian
function savePenilaian(event) {
    event.preventDefault();

    const form = document.getElementById('penilaian-form');
    if (!form) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Form penilaian tidak ditemukan.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    const inputs = form.querySelectorAll('input[type="number"]');
    const bulan = parseInt(form.querySelector('input[name="bulan"]').value);
    const tahun = parseInt(form.querySelector('input[name="tahun"]').value);
    const data = [];
    let isValid = true;

    // Validasi periode
    if (bulan < 1 || bulan > 12 || tahun < 2000) {
        Swal.fire({
            icon: 'error',
            title: 'Periode Tidak Valid',
            text: 'Bulan harus antara 1-12 dan tahun harus >= 2000.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    // Validasi input
    inputs.forEach(input => {
        const value = parseFloat(input.value);
        if (input.value !== '' && (isNaN(value) || value < 0 || value > 100)) {
            isValid = false;
            Swal.fire({
                icon: 'error',
                title: 'Nilai Tidak Valid',
                text: `Nilai untuk ${input.getAttribute('data-kriteria')} (Pegawai: ${input.getAttribute('data-pegawai')}) harus antara 0 dan 100.`,
                confirmButtonColor: '#0d6efd'
            });
            return;
        }

        if (input.value !== '') {
            data.push({
                pegawai_id: input.name.split('_')[1],
                kriteria_id: input.name.split('_')[2],
                nilai: value
            });
        }
    });

    if (!isValid || data.length === 0) return;

    Swal.fire({
        title: 'Simpan Penilaian?',
        text: `Apakah Anda yakin ingin menyimpan semua penilaian untuk ${bulan}/${tahun}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            sendRequest(`save=1&bulan=${bulan}&tahun=${tahun}`, data, 'Penilaian berhasil disimpan!');
        }
    });
}

// Fungsi untuk menampilkan popup tambah penilaian per pegawai
function showAddPenilaian(pegawaiId, pegawaiNama, kriteria) {
    const bulan = parseInt(document.querySelector('input[name="bulan"]').value);
    const tahun = parseInt(document.querySelector('input[name="tahun"]').value);

    if (bulan < 1 || bulan > 12 || tahun < 2000) {
        Swal.fire({
            icon: 'error',
            title: 'Periode Tidak Valid',
            text: 'Bulan harus antara 1-12 dan tahun harus >= 2000.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    const inputs = kriteria.map(k => `
        <input 
            type="number" 
            id="k${k.id}" 
            class="swal2-input" 
            placeholder="${k.nama_kriteria}" 
            step="0.01" 
            value="${k.nilai || ''}" 
            required
        >
    `).join('');

    Swal.fire({
        title: `Tambah Penilaian: ${pegawaiNama} (${bulan}/${tahun})`,
        html: inputs,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const values = kriteria.map(k => {
                const value = parseFloat(document.getElementById(`k${k.id}`).value);
                if (isNaN(value) || value < 0 || value > 100) {
                    Swal.showValidationMessage(`Nilai untuk ${k.nama_kriteria} harus antara 0 dan 100`);
                    return null;
                }
                return { kriteria_id: k.id, nilai: value };
            });

            if (values.includes(null)) return false;
            return values;
        }
    }).then(result => {
        if (result.isConfirmed) {
            const data = result.value.map(v => ({
                pegawai_id: pegawaiId,
                kriteria_id: v.kriteria_id,
                nilai: v.nilai
            }));
            sendRequest(`save=1&bulan=${bulan}&tahun=${tahun}`, data, 'Penilaian berhasil ditambahkan!');
        }
    });
}

// Fungsi untuk menampilkan popup edit penilaian per pegawai
function showEditPenilaian(pegawaiId, pegawaiNama, kriteria) {
    const bulan = parseInt(document.querySelector('input[name="bulan"]').value);
    const tahun = parseInt(document.querySelector('input[name="tahun"]').value);

    if (bulan < 1 || bulan > 12 || tahun < 2000) {
        Swal.fire({
            icon: 'error',
            title: 'Periode Tidak Valid',
            text: 'Bulan harus antara 1-12 dan tahun harus >= 2000.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    const inputs = kriteria.map(k => `
        <input 
            type="number" 
            id="k${k.id}" 
            class="swal2-input" 
            placeholder="${k.nama_kriteria}" 
            step="0.01" 
            value="${k.nilai || ''}" 
            required
        >
    `).join('');

    Swal.fire({
        title: `Edit Penilaian: ${pegawaiNama} (${bulan}/${tahun})`,
        html: inputs,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        preConfirm: () => {
            const values = kriteria.map(k => {
                const value = parseFloat(document.getElementById(`k${k.id}`).value);
                if (isNaN(value) || value < 0 || value > 100) {
                    Swal.showValidationMessage(`Nilai untuk ${k.nama_kriteria} harus antara 0 dan 100`);
                    return null;
                }
                return { kriteria_id: k.id, nilai: value };
            });

            if (values.includes(null)) return false;
            return values;
        }
    }).then(result => {
        if (result.isConfirmed) {
            const data = result.value.map(v => ({
                pegawai_id: pegawaiId,
                kriteria_id: v.kriteria_id,
                nilai: v.nilai
            }));
            sendRequest(`save=1&bulan=${bulan}&tahun=${tahun}`, data, 'Penilaian berhasil diperbarui!');
        }
    });
}

// Fungsi untuk menghapus semua penilaian untuk periode tertentu
function deleteAllPenilaian() {
    const bulan = parseInt(document.querySelector('input[name="bulan"]').value);
    const tahun = parseInt(document.querySelector('input[name="tahun"]').value);

    if (bulan < 1 || bulan > 12 || tahun < 2000) {
        Swal.fire({
            icon: 'error',
            title: 'Periode Tidak Valid',
            text: 'Bulan harus antara 1-12 dan tahun harus >= 2000.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    Swal.fire({
        title: 'Hapus Semua Penilaian?',
        text: `Apakah Anda yakin ingin menghapus semua penilaian untuk ${bulan}/${tahun}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            sendRequest(`delete_all=1&bulan=${bulan}&tahun=${tahun}`, [], 'Semua penilaian berhasil dihapus!');
        }
    });
}

// Fungsi untuk menghapus penilaian per pegawai untuk periode tertentu
function deletePenilaian(pegawaiId, pegawaiNama) {
    const bulan = parseInt(document.querySelector('input[name="bulan"]').value);
    const tahun = parseInt(document.querySelector('input[name="tahun"]').value);

    if (bulan < 1 || bulan > 12 || tahun < 2000) {
        Swal.fire({
            icon: 'error',
            title: 'Periode Tidak Valid',
            text: 'Bulan harus antara 1-12 dan tahun harus >= 2000.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    Swal.fire({
        title: `Hapus Penilaian: ${pegawaiNama}?`,
        text: `Apakah Anda yakin ingin menghapus penilaian untuk pegawai ini pada ${bulan}/${tahun}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#e74c3c',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            sendRequest(`delete_pegawai=1&pegawai_id=${pegawaiId}&bulan=${bulan}&tahun=${tahun}`, [], 'Penilaian pegawai berhasil dihapus!');
        }
    });
}

// Fungsi untuk mengirim request ke server
function sendRequest(action, data, successMessage) {
    const saveButton = document.querySelector('.save-button');
    if (saveButton) saveButton.disabled = true; // Nonaktifkan tombol simpan untuk mencegah klik ganda

    const body = data.length > 0 ? `${action}&data=${encodeURIComponent(JSON.stringify(data))}` : action;
    fetch('penilaian.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: body
    })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error(text || `HTTP error! Status: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(result => {
            if (result.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: successMessage,
                    confirmButtonColor: '#0d6efd',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                throw new Error(result.message || 'Gagal memproses permintaan');
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: `Terjadi kesalahan: ${error.message}`,
                confirmButtonColor: '#0d6efd'
            });
        })
        .finally(() => {
            if (saveButton) saveButton.disabled = false; // Aktifkan kembali tombol simpan
        });
}

// Event listener untuk tombol aksi
document.addEventListener('DOMContentLoaded', () => {
    const editAllButton = document.querySelector('.edit-all-button');
    const saveButton = document.querySelector('.save-button');
    const deleteAllButton = document.querySelector('.delete-all-button');
    const addLinks = document.querySelectorAll('.add-penilaian');
    const editLinks = document.querySelectorAll('.edit-penilaian');
    const deleteLinks = document.querySelectorAll('.delete-penilaian');

    // Hapus event listener yang sudah ada untuk mencegah duplikasi
    if (editAllButton) {
        editAllButton.removeEventListener('click', enableInputs);
        editAllButton.addEventListener('click', enableInputs);
    } else {
        console.warn('Elemen .edit-all-button tidak ditemukan.');
    }

    if (saveButton) {
        saveButton.removeEventListener('click', savePenilaian);
        saveButton.addEventListener('click', savePenilaian);
    } else {
        console.warn('Elemen .save-button tidak ditemukan.');
    }

    if (deleteAllButton) {
        deleteAllButton.removeEventListener('click', deleteAllPenilaian);
        deleteAllButton.addEventListener('click', deleteAllPenilaian);
    } else {
        console.warn('Elemen .delete-all-button tidak ditemukan.');
    }

    addLinks.forEach(link => {
        link.removeEventListener('click', showAddPenilaian);
        link.addEventListener('click', event => {
            event.preventDefault();
            const pegawaiId = link.dataset.pegawaiId;
            const pegawaiNama = link.dataset.pegawaiNama;
            const kriteria = JSON.parse(link.dataset.kriteria);
            showAddPenilaian(pegawaiId, pegawaiNama, kriteria);
        });
    });

    editLinks.forEach(link => {
        link.removeEventListener('click', showEditPenilaian);
        link.addEventListener('click', event => {
            event.preventDefault();
            const pegawaiId = link.dataset.pegawaiId;
            const pegawaiNama = link.dataset.pegawaiNama;
            const kriteria = JSON.parse(link.dataset.kriteria);
            showEditPenilaian(pegawaiId, pegawaiNama, kriteria);
        });
    });

    deleteLinks.forEach(link => {
        link.removeEventListener('click', deletePenilaian);
        link.addEventListener('click', event => {
            event.preventDefault();
            const pegawaiId = link.dataset.pegawaiId;
            const pegawaiNama = link.dataset.pegawaiNama;
            deletePenilaian(pegawaiId, pegawaiNama);
        });
    });
});