<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CRUD Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#">
            CRUD Mahasiswa
        </a>

        <div>
            <span class="text-white me-3">
                Halo,
                <strong>
                    <?= htmlspecialchars($_SESSION['username']); ?>
                </strong>
            </span>

            <a href="logout.php"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin logout?')">
                Logout
            </a>
        </div>

    </div>
</nav>

<!-- Content -->
<div class="container my-5">

    <ul class="nav nav-tabs mb-4" id="crudTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="mahasiswa-tab" data-bs-toggle="tab" data-bs-target="#mahasiswa-pane" type="button">
                Mahasiswa
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" id="dosen-tab" data-bs-toggle="tab" data-bs-target="#dosen-pane" type="button">
                Dosen
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" id="matkul-tab" data-bs-toggle="tab" data-bs-target="#matkul-pane" type="button">
                Mata Kuliah
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" id="jadwal-tab" data-bs-toggle="tab" data-bs-target="#jadwal-pane" type="button">
                Jadwal
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- TAB MAHASISWA -->
        <div class="tab-pane fade show active" id="mahasiswa-pane">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Mahasiswa</h2>

                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#mahasiswaModal"
                        onclick="siapkanTambah()">
                    Tambah Mahasiswa
                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tempat-data-mahasiswa"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB DOSEN -->
        <div class="tab-pane fade" id="dosen-pane">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Dosen</h2>

                <button class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#dosenModal"
                        onclick="siapkanTambahDosen()">
                    Tambah Dosen
                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-success">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Dosen</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tempat-data-dosen"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB MATKUL -->
        <div class="tab-pane fade" id="matkul-pane">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Mata Kuliah</h2>

                <button class="btn btn-info text-white"
                        data-bs-toggle="modal"
                        data-bs-target="#matkulModal"
                        onclick="siapkanTambahMatkul()">

                    Tambah Mata Kuliah

                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-striped table-hover mb-0">

                            <thead class="table-info">

                                <tr>
                                    <th>No</th>
                                    <th>Mata Kuliah</th>
                                    <th>SKS</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody id="tempat-data-matkul">

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>
        </div>

        <!-- TAB JADWAL -->
        <div class="tab-pane fade" id="jadwal-pane">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Jadwal</h2>

                <button class="btn btn-warning"
                        data-bs-toggle="modal"
                        data-bs-target="#jadwalModal"
                        onclick="siapkanTambahJadwal()">
                    Tambah Jadwal
                </button>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-warning">
                                <tr>
                                    <th>No</th>
                                    <th>Dosen</th>
                                    <th>Mata Kuliah</th>
                                    <th>Waktu</th>
                                    <th>Ruang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="tempat-data-jadwal"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modal Mahasiswa -->
<div class="modal fade"
     id="mahasiswaModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="modalTitle">
                    Form Mahasiswa
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form id="formMahasiswa"
                  onsubmit="simpanData(event)">

                <div class="modal-body">

                    <input type="hidden"
                           id="mahasiswa_id"
                           name="id">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>

                        <input type="text"
                               id="nim"
                               name="nim"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>

                        <input type="text"
                               id="nama"
                               name="nama"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>

                        <input type="text"
                               id="jurusan"
                               name="jurusan"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

    <!-- Modal Dosen -->
<div class="modal fade" id="dosenModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleDosen">Form Dosen</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form id="formDosen" onsubmit="simpanDataDosen(event)">
                <div class="modal-body">

                    <input type="hidden" id="dosen_id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Nama Dosen</label>
                        <input type="text"
                               id="nama_dosen"
                               name="nama"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea id="alamat_dosen"
                                  name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-success">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- MODAL MATKUL -->
<div class="modal fade" id="matkulModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleMatkul">
                    Form Mata Kuliah
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form id="formMatkul"
                  onsubmit="simpanDataMatkul(event)">

                <div class="modal-body">

                    <input type="hidden"
                           id="matkul_id"
                           name="id">

                    <div class="mb-3">
                        <label class="form-label">
                            Mata Kuliah
                        </label>

                        <input type="text"
                               id="nama_matkul"
                               name="matkul"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            SKS
                        </label>

                        <input type="number"
                               id="sks"
                               name="sks"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-info text-white">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- MODAL JADWAL -->
<div class="modal fade" id="jadwalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleJadwal">
                    Form Jadwal
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form id="formJadwal" onsubmit="simpanDataJadwal(event)">
                <div class="modal-body">

                    <input type="hidden" id="jadwal_id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Dosen</label>
                        <select id="id_dosen" name="id_dosen" class="form-select" required>
                            <option value="">Pilih Dosen</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah</label>
                        <select id="id_matkul" name="id_matkul" class="form-select" required>
                            <option value="">Pilih Mata Kuliah</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu</label>
                        <input type="text"
                               id="waktu"
                               name="waktu"
                               class="form-control"
                               placeholder="Contoh: Senin, 08:00 - 10:00"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ruang</label>
                        <input type="text"
                               id="ruang"
                               name="ruang"
                               class="form-control"
                               placeholder="Contoh: Lab 1"
                               required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-warning">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="script.js"></script>

</body>
</html>