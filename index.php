
<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

// Tentukan jenis data yang hendak dipaparkan
$view = $_GET['view'] ?? 'session';

$data = [
    'nama' => '',
    'matrik' => '',
    'kelas' => '',
    'jabatan' => '',
    'tarikh_keluar' => '',
    'tarikh_kembali' => '',
    'sebab' => ''
];

// Papar data Session
if ($view == 'session' && isset($_SESSION['permohonan'])) {
    $data = $_SESSION['permohonan'];
}

// Papar data Cookies
elseif ($view == 'cookies' && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Papar data MySQL
elseif ($view == 'mysql') {
    $result = $conn->query("SELECT * FROM permohonan WHERE id = 1");

    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- Tiga butang di bahagian atas -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?view=session"
           class="btn btn-primary">Session</a>

        <a href="index.php?view=cookies"
           class="btn btn-success">Cookies</a>

        <a href="index.php?view=mysql"
           class="btn btn-dark">MySQL</a>

    </div>

    <!-- Tajuk borang -->
    <h3 class="text-center mb-4">
        BORANG PERMOHONAN KELUAR BERMALAM PELAJAR
    </h3>

    <!-- Borang permohonan -->
    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Pelajar</label>
            <input type="text" name="nama" class="form-control"
                   value="<?= e($data['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombor Matrik</label>
            <input type="text" name="matrik" class="form-control"
                   value="<?= e($data['matrik']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control"
                   value="<?= e($data['kelas']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control"
                   value="<?= e($data['jabatan']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Keluar</label>
            <input type="date" name="tarikh_keluar"
                   class="form-control"
                   value="<?= e($data['tarikh_keluar']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Kembali</label>
            <input type="date" name="tarikh_kembali"
                   class="form-control"
                   value="<?= e($data['tarikh_kembali']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan</label>
            <textarea name="sebab" class="form-control"
                      rows="3" required><?= e($data['sebab']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>

<?php
$conn->close();
?>
