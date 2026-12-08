
<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Ambil data daripada borang
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'matrik' => trim($_POST['matrik'] ?? ''),
    'kelas' => trim($_POST['kelas'] ?? ''),
    'jabatan' => trim($_POST['jabatan'] ?? ''),
    'tarikh_keluar' => $_POST['tarikh_keluar'] ?? '',
    'tarikh_kembali' => $_POST['tarikh_kembali'] ?? '',
    'sebab' => trim($_POST['sebab'] ?? '')
];

// Simpan data dalam Session
$_SESSION['permohonan'] = $data;

// Simpan data dalam Cookies selama 5 minit
setcookie(
    'permohonan',
    json_encode($data),
    time() + 300,
    '/'
);

// Semak sama ada data sudah wujud dalam MySQL
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

if ($check->num_rows > 0) {

    // Jika data wujud, UPDATE
    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama=?, matrik=?, kelas=?, jabatan=?,
        tarikh_keluar=?, tarikh_kembali=?, sebab=?
        WHERE id=1"
    );

} else {

    // Jika data belum wujud, INSERT
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, matrik, kelas, jabatan,
        tarikh_keluar, tarikh_kembali, sebab)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );
}

$stmt->bind_param(
    "sssssss",
    $data['nama'],
    $data['matrik'],
    $data['kelas'],
    $data['jabatan'],
    $data['tarikh_keluar'],
    $data['tarikh_kembali'],
    $data['sebab']
);

// Jalankan arahan SQL
$stmt->execute();

$stmt->close();
$conn->close();

// Kembali ke borang
header("Location: index.php?view=session");
exit();
?>
