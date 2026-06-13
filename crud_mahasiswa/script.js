// ==========================================
// CRUD MAHASISWA
// ==========================================
document.addEventListener('DOMContentLoaded', loadData);

const mModal = new bootstrap.Modal(document.getElementById('mahasiswaModal'));

function loadData() {
    fetch('api.php?action=list')
        .then(response => response.json())
        .then(data => {
            let html = '';

            if (data.length === 0) {
                html = `
                    <tr>
                        <td colspan="6" class="text-center text-muted p-4">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                `;
            } else {
                data.forEach((mhs, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${mhs.nim}</td>
                            <td>${mhs.nama}</td>
                            <td>${mhs.jurusan}</td>
                            <td>${mhs.email}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="siapkanEdit(${mhs.id})">
                                    Edit
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="hapusData(${mhs.id})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            document.getElementById('tempat-data-mahasiswa').innerHTML = html;
        });
}

function siapkanTambah() {
    document.getElementById('modalTitle').innerText = 'Tambah Data Mahasiswa';
    document.getElementById('formMahasiswa').reset();
    document.getElementById('mahasiswa_id').value = '';
}

function siapkanEdit(id) {
    document.getElementById('modalTitle').innerText = 'Edit Data Mahasiswa';

    fetch(`api.php?action=get_single&id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('mahasiswa_id').value = data.id;
            document.getElementById('nim').value = data.nim;
            document.getElementById('nama').value = data.nama;
            document.getElementById('jurusan').value = data.jurusan;
            document.getElementById('email').value = data.email;

            mModal.show();
        });
}

function simpanData(event) {
    event.preventDefault();

    const form = document.getElementById('formMahasiswa');
    const formData = new FormData(form);

    fetch('api.php?action=save', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                alert('Data berhasil disimpan!');
                mModal.hide();
                loadData();
            } else {
                alert('Error: ' + res.message);
            }
        });
}

function hapusData(id) {
    if (confirm('Yakin ingin menghapus data mahasiswa ini?')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api.php?action=delete', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    alert('Data berhasil dihapus!');
                    loadData();
                } else {
                    alert('Error: ' + res.message);
                }
            });
    }
}

// ==========================================
// CRUD DOSEN
// ==========================================

const dModal = new bootstrap.Modal(document.getElementById('dosenModal'));

document.addEventListener('DOMContentLoaded', loadDataDosen);

function loadDataDosen() {
    fetch('api.php?action=list_dosen')
        .then(response => response.json())
        .then(data => {
            let html = '';

            if (data.length === 0) {
                html = `
                    <tr>
                        <td colspan="4" class="text-center text-muted p-4">
                            Belum ada data dosen.
                        </td>
                    </tr>
                `;
            } else {
                data.forEach((dsn, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${dsn.nama}</td>
                            <td>${dsn.alamat}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="siapkanEditDosen(${dsn.id})">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm" onclick="hapusDataDosen(${dsn.id})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            document.getElementById('tempat-data-dosen').innerHTML = html;
        });
}

function siapkanTambahDosen() {
    document.getElementById('modalTitleDosen').innerText = 'Tambah Data Dosen';
    document.getElementById('formDosen').reset();
    document.getElementById('dosen_id').value = '';
}

function siapkanEditDosen(id) {
    document.getElementById('modalTitleDosen').innerText = 'Edit Data Dosen';

    fetch(`api.php?action=get_single_dosen&id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('dosen_id').value = data.id;
            document.getElementById('nama_dosen').value = data.nama;
            document.getElementById('alamat_dosen').value = data.alamat;

            dModal.show();
        });
}

function simpanDataDosen(event) {
    event.preventDefault();

    const form = document.getElementById('formDosen');
    const formData = new FormData(form);

    fetch('api.php?action=save_dosen', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                alert('Data dosen berhasil disimpan!');
                dModal.hide();
                loadDataDosen();
            } else {
                alert('Error: ' + res.message);
            }
        });
}

function hapusDataDosen(id) {
    if (confirm('Yakin ingin menghapus data dosen ini?')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api.php?action=delete_dosen', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    alert('Data dosen berhasil dihapus!');
                    loadDataDosen();
                } else {
                    alert('Error: ' + res.message);
                }
            });
    }
}

// ==========================================
// CRUD MATKUL
// ==========================================

const matkulModal = new bootstrap.Modal(document.getElementById('matkulModal'));

document.addEventListener('DOMContentLoaded', loadDataMatkul);

function loadDataMatkul() {
    fetch('api.php?action=list_matkul')
        .then(response => response.json())
        .then(data => {
            let html = '';

            if (data.length === 0) {
                html = `
                    <tr>
                        <td colspan="4" class="text-center text-muted p-4">
                            Belum ada data mata kuliah.
                        </td>
                    </tr>
                `;
            } else {
                data.forEach((mk, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${mk.matkul}</td>
                            <td>${mk.sks}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="siapkanEditMatkul(${mk.id})">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm" onclick="hapusDataMatkul(${mk.id})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            document.getElementById('tempat-data-matkul').innerHTML = html;
        });
}

function siapkanTambahMatkul() {
    document.getElementById('modalTitleMatkul').innerText = 'Tambah Data Mata Kuliah';
    document.getElementById('formMatkul').reset();
    document.getElementById('matkul_id').value = '';
}

function siapkanEditMatkul(id) {
    document.getElementById('modalTitleMatkul').innerText = 'Edit Data Mata Kuliah';

    fetch(`api.php?action=get_single_matkul&id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('matkul_id').value = data.id;
            document.getElementById('nama_matkul').value = data.matkul;
            document.getElementById('sks').value = data.sks;

            matkulModal.show();
        });
}

function simpanDataMatkul(event) {
    event.preventDefault();

    const form = document.getElementById('formMatkul');
    const formData = new FormData(form);

    fetch('api.php?action=save_matkul', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                alert('Data mata kuliah berhasil disimpan!');
                matkulModal.hide();
                loadDataMatkul();
            } else {
                alert('Error: ' + res.message);
            }
        });
}

function hapusDataMatkul(id) {
    if (confirm('Yakin ingin menghapus data mata kuliah ini?')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api.php?action=delete_matkul', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    alert('Data mata kuliah berhasil dihapus!');
                    loadDataMatkul();
                } else {
                    alert('Error: ' + res.message);
                }
            });
    }
}

// ==========================================
// CRUD JADWAL
// ==========================================

const jadwalModal = new bootstrap.Modal(document.getElementById('jadwalModal'));

document.addEventListener('DOMContentLoaded', function () {
    loadDataJadwal();
    loadSelectJadwal();
});

function loadSelectJadwal() {
    fetch('api.php?action=list_dosen')
        .then(response => response.json())
        .then(data => {
            let html = '<option value="">Pilih Dosen</option>';

            data.forEach(dosen => {
                html += `<option value="${dosen.id}">${dosen.nama}</option>`;
            });

            document.getElementById('id_dosen').innerHTML = html;
        });

    fetch('api.php?action=list_matkul')
        .then(response => response.json())
        .then(data => {
            let html = '<option value="">Pilih Mata Kuliah</option>';

            data.forEach(matkul => {
                html += `<option value="${matkul.id}">${matkul.matkul}</option>`;
            });

            document.getElementById('id_matkul').innerHTML = html;
        });
}

function loadDataJadwal() {
    fetch('api.php?action=list_jadwal')
        .then(response => response.json())
        .then(data => {
            let html = '';

            if (data.length === 0) {
                html = `
                    <tr>
                        <td colspan="6" class="text-center text-muted p-4">
                            Belum ada data jadwal.
                        </td>
                    </tr>
                `;
            } else {
                data.forEach((jdw, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${jdw.nama_dosen}</td>
                            <td>${jdw.nama_matkul}</td>
                            <td>${jdw.waktu}</td>
                            <td>${jdw.ruang}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="siapkanEditJadwal(${jdw.id})">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm" onclick="hapusDataJadwal(${jdw.id})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }

            document.getElementById('tempat-data-jadwal').innerHTML = html;
        });
}

function siapkanTambahJadwal() {
    document.getElementById('modalTitleJadwal').innerText = 'Tambah Data Jadwal';
    document.getElementById('formJadwal').reset();
    document.getElementById('jadwal_id').value = '';
    loadSelectJadwal();
}

function siapkanEditJadwal(id) {
    document.getElementById('modalTitleJadwal').innerText = 'Edit Data Jadwal';

    loadSelectJadwal();

    fetch(`api.php?action=get_single_jadwal&id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('jadwal_id').value = data.id;
            document.getElementById('id_dosen').value = data.id_dosen;
            document.getElementById('id_matkul').value = data.id_matkul;
            document.getElementById('waktu').value = data.waktu;
            document.getElementById('ruang').value = data.ruang;

            jadwalModal.show();
        });
}

function simpanDataJadwal(event) {
    event.preventDefault();

    const form = document.getElementById('formJadwal');
    const formData = new FormData(form);

    fetch('api.php?action=save_jadwal', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                alert('Data jadwal berhasil disimpan!');
                jadwalModal.hide();
                loadDataJadwal();
            } else {
                alert('Error: ' + res.message);
            }
        });
}

function hapusDataJadwal(id) {
    if (confirm('Yakin ingin menghapus data jadwal ini?')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api.php?action=delete_jadwal', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    alert('Data jadwal berhasil dihapus!');
                    loadDataJadwal();
                } else {
                    alert('Error: ' + res.message);
                }
            });
    }
}