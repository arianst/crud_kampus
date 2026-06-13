<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Akses ditolak. Silakan login.'
    ]);
    exit;
}

include 'koneksi.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");

    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

if ($action == 'get_single') {
    $id = intval($_GET['id'] ?? 0);

    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

if ($action == 'save') {
    $id = $_POST['id'] ?? '';

    $nim = mysqli_real_escape_string($conn, $_POST['nim'] ?? '');
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');

    if (empty($id)) {
        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, email)
                VALUES ('$nim', '$nama', '$jurusan', '$email')";
    } else {
        $id = intval($id);

        $sql = "UPDATE mahasiswa 
                SET nim='$nim', nama='$nama', jurusan='$jurusan', email='$email'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

if ($action == 'delete') {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM mahasiswa WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// DOSEN: READ
// ==========================================
if ($action == 'list_dosen') {
    $query = mysqli_query($conn, "SELECT * FROM dosen ORDER BY id DESC");

    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

// ==========================================
// DOSEN: GET SINGLE
// ==========================================
if ($action == 'get_single_dosen') {
    $id = intval($_GET['id'] ?? 0);

    $query = mysqli_query($conn, "SELECT * FROM dosen WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

// ==========================================
// DOSEN: CREATE & UPDATE
// ==========================================
if ($action == 'save_dosen') {
    $id = $_POST['id'] ?? '';

    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');

    if (empty($id)) {
        $sql = "INSERT INTO dosen (nama, alamat)
                VALUES ('$nama', '$alamat')";
    } else {
        $id = intval($id);

        $sql = "UPDATE dosen
                SET nama='$nama', alamat='$alamat'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// DOSEN: DELETE
// ==========================================
if ($action == 'delete_dosen') {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM dosen WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// MATKUL: READ
// ==========================================
if ($action == 'list_matkul') {
    $query = mysqli_query($conn, "SELECT * FROM matkul ORDER BY id DESC");

    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

// ==========================================
// MATKUL: GET SINGLE
// ==========================================
if ($action == 'get_single_matkul') {
    $id = intval($_GET['id'] ?? 0);

    $query = mysqli_query($conn, "SELECT * FROM matkul WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

// ==========================================
// MATKUL: CREATE & UPDATE
// ==========================================
if ($action == 'save_matkul') {
    $id = $_POST['id'] ?? '';

    $matkul = mysqli_real_escape_string($conn, $_POST['matkul'] ?? '');
    $sks = intval($_POST['sks'] ?? 0);

    if (empty($id)) {
        $sql = "INSERT INTO matkul (matkul, sks)
                VALUES ('$matkul', '$sks')";
    } else {
        $id = intval($id);

        $sql = "UPDATE matkul
                SET matkul='$matkul', sks='$sks'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// MATKUL: DELETE
// ==========================================
if ($action == 'delete_matkul') {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM matkul WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// JADWAL: READ
// ==========================================
if ($action == 'list_jadwal') {
    $query = mysqli_query($conn, "
        SELECT 
            jadwal.id,
            jadwal.id_dosen,
            jadwal.id_matkul,
            jadwal.waktu,
            jadwal.ruang,
            dosen.nama AS nama_dosen,
            matkul.matkul AS nama_matkul
        FROM jadwal
        JOIN dosen ON jadwal.id_dosen = dosen.id
        JOIN matkul ON jadwal.id_matkul = matkul.id
        ORDER BY jadwal.id DESC
    ");

    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

// ==========================================
// JADWAL: GET SINGLE
// ==========================================
if ($action == 'get_single_jadwal') {
    $id = intval($_GET['id'] ?? 0);

    $query = mysqli_query($conn, "SELECT * FROM jadwal WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    echo json_encode($data);
    exit;
}

// ==========================================
// JADWAL: CREATE & UPDATE
// ==========================================
if ($action == 'save_jadwal') {
    $id = $_POST['id'] ?? '';

    $id_dosen = intval($_POST['id_dosen'] ?? 0);
    $id_matkul = intval($_POST['id_matkul'] ?? 0);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu'] ?? '');
    $ruang = mysqli_real_escape_string($conn, $_POST['ruang'] ?? '');

    if (empty($id)) {
        $sql = "INSERT INTO jadwal (id_dosen, id_matkul, waktu, ruang)
                VALUES ('$id_dosen', '$id_matkul', '$waktu', '$ruang')";
    } else {
        $id = intval($id);

        $sql = "UPDATE jadwal
                SET id_dosen='$id_dosen',
                    id_matkul='$id_matkul',
                    waktu='$waktu',
                    ruang='$ruang'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}

// ==========================================
// JADWAL: DELETE
// ==========================================
if ($action == 'delete_jadwal') {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM jadwal WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }

    exit;
}
?>