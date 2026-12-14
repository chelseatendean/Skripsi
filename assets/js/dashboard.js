// Fungsi untuk menampilkan detail pegawai terbaik
function showBestEmployeeDetails(data) {
    if (!data.id) {
        Swal.fire({
            icon: 'info',
            title: 'Tidak Ada Data',
            text: 'Belum ada pegawai yang dinilai.',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    // Ambil detail penilaian dari server
    fetch(`dashboard.php?get_details=${data.id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data');
            }
            return response.json();
        })
        .then(details => {
            let html = `
                <p><strong>Nama:</strong> ${data.nama}</p>
                <p><strong>NIP:</strong> ${data.nip}</p>
                <p><strong>Jabatan:</strong> ${data.jabatan}</p>
                <p><strong>Rata-rata Nilai:</strong> ${data.rata}</p>
                <h4>Penilaian per Kriteria:</h4>
                <ul style="text-align: left;">
                    ${details.map(d => `<li>${d.nama_kriteria}: ${d.nilai}</li>`).join('')}
                </ul>
            `;
            Swal.fire({
                title: 'Detail Pegawai Terbaik',
                html: html,
                icon: 'info',
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Tutup'
            });
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Gagal mengambil detail penilaian: ' + error.message,
                confirmButtonColor: '#0d6efd'
            });
        });
}

// Grafik Chart.js
document.addEventListener('DOMContentLoaded', function () {
    if (typeof chartData === 'undefined') {
        console.error('chartData is not defined');
        return;
    }

    const ctx = document.getElementById('chartPegawai').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Rata-rata Nilai',
                data: chartData.data,
                backgroundColor: [
                    'rgba(13, 110, 253, 0.7)',
                    'rgba(46, 204, 113, 0.7)',
                    'rgba(241, 196, 15, 0.7)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(46, 204, 113, 1)',
                    'rgba(241, 196, 15, 1)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: [
                    'rgba(13, 110, 253, 0.9)',
                    'rgba(46, 204, 113, 0.9)',
                    'rgba(241, 196, 15, 0.9)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#2c3e50',
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 12 },
                    padding: 10,
                    cornerRadius: 6,
                    callbacks: {
                        label: function(context) {
                            return `Nilai: ${context.raw.toFixed(2)}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Top 3 Pegawai Berdasarkan Penilaian',
                    font: { size: 18, weight: 'bold' },
                    color: '#2c3e50',
                    padding: { top: 10, bottom: 20 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Nilai Rata-rata',
                        font: { size: 14 },
                        color: '#2c3e50'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        color: '#2c3e50',
                        font: { size: 12 }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Nama Pegawai',
                        font: { size: 14 },
                        color: '#2c3e50'
                    },
                    ticks: {
                        color: '#2c3e50',
                        font: { size: 12 },
                        maxRotation: 0,
                        minRotation: 0
                    }
                }
            },
            animation: {
                duration: 1500,
                easing: 'easeOutQuart'
            }
        }
    });
});