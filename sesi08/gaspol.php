<?php
const MOTOR = [
    'matic' => ['Motor Matic', 70000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9Khr9BQV4iVQJsy-n4kCHybIDVLssJMlJ5aEa4ziL6w&s=1024'],
    'bebek' => ['Motor Bebek', 60000, 'https://momotor.id/news/wp-content/uploads/2024/01/Yamaha-Jupiter-MX-King-150.jpg'],
    'sport' => ['Motor Sport', 150000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBelAReLAjd3Tg-OELu5l8_cBBZb6yryP3DPIDW9cTGg&s=1024'],
];
const HARI_DISKON = 3;  
const DISKON = 15;     

function hitungBiaya(string $jenis, int $hari): array {
    $harga    = MOTOR[$jenis][1];
    $subtotal = $harga * $hari;
    $persen   = $hari > HARI_DISKON ? DISKON : 0;
    $diskon   = $subtotal * $persen / 100;
    $total    = $subtotal - $diskon;
    return compact('harga', 'subtotal', 'persen', 'diskon', 'total');
}
function rupiah(float $x): string { return 'Rp' . number_format($x, 0, ',', '.'); }
function e($s): string { return htmlspecialchars((string)$s); }

$in = $_POST + ['nama' => '', 'motor' => $_GET['motor'] ?? 'matic', 'durasi' => 1];
$error = $hasil = null;

if ($_POST) {
    $error = match (true) {
        trim($in['nama']) === '' => 'Isi nama penyewa dulu.',
        !in_array($in['motor'], array_keys(MOTOR), true) => 'Pilih salah satu tipe motor.',
        !ctype_digit((string)$in['durasi']) || $in['durasi'] < 1 => 'Durasi minimal 1 hari, tulis dengan angka.',
        default => null,
    };
    $error or $hasil = hitungBiaya($in['motor'], (int)$in['durasi']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GasPol</title>
    <style>
        :root { --g:#1c1c1e; --r:#6f7480; --b:#e3e4e8; --l:#f4f5f7; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font: 16px/1.5 system-ui, sans-serif; color: #2a2d34; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 3px solid #f0a000; outline-offset: 2px; }
        h2 { text-align: center; margin: 0 0 32px; }
        h3 { margin: 0 0 4px; font-size: 18px; }
        section { padding: 56px 0; }
        footer { padding: 28px; text-align: center; }
        .container { max-width: 1040px; margin: auto; padding: 0 24px; }
        .kecil { margin: 0; font-size: 13px; color: var(--r); }
        .header { padding-bottom: 72px; color: #fff; background: linear-gradient(120deg, #14151a); }
        .nav { display: flex; justify-content: space-between; align-items: center; padding: 22px 0; }
        .nav ul { display: flex; gap: 28px; list-style: none; margin: 0; padding: 0; font-size: 14px; }
        .logo { font-size: 24px; font-weight: 900; }
        .header h1 { max-width: 560px; margin: 56px 0 14px; font-size: clamp(34px, 6vw, 52px); font-weight: 400; line-height: 1.1; }
        .header p { max-width: 480px; margin: 0 0 24px; opacity: .8; }
        .pil { display: block; padding: 11px 26px; border: 0; border-radius: 99px; background: var(--g); color: #fff; font: 700 14px system-ui; text-align: center; cursor: pointer; }
        .terang { display: inline-block; background: #fff; color: var(--g); }
        .grid { display: grid; gap: 24px; }
        .tiga { grid-template-columns: repeat(3, 1fr); }
        .dua { grid-template-columns: 1fr 1fr; align-items: start; }
        .motor-item img { display: block; width: 100%; aspect-ratio: 4/3; margin-bottom: 16px; object-fit: cover; border-radius: 12px; background: var(--l); }
        .motor-item .pil { margin-top: 14px; }
        #sewa { background: var(--l); }
        .sewa-grid { max-width: 520px; margin: auto; }
        .sewa-grid.dua { max-width: none; }
        .panel { padding: 28px; border: 1px solid var(--b); border-radius: 14px; background: #fff; }
        .panel h3 { margin-bottom: 18px; }
        .galat { margin-bottom: 18px; padding: 10px 14px; border-left: 4px solid #b3261e; border-radius: 6px; background: #fceae8; color: #b3261e; font-weight: 700; font-size: 14px; }
        label, legend { display: block; margin-bottom: 8px; padding: 0; font-weight: 700; font-size: 14px; }
        .kolom { min-width: 0; margin: 0 0 20px; padding: 0; border: 0; }
        input[type=text], input[type=number] { width: 100%; padding: 12px 14px; font: inherit; border: 1px solid var(--b); border-radius: 10px; }
        .kolom .kecil { margin-top: 6px; }
        .baris-pil { display: flex; gap: 8px; flex-wrap: wrap; }
        .pilih-pil { position: relative; margin: 0; }
        .pilih-pil input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .pilih-pil span { display: block; padding: 9px 18px; border: 1px solid var(--b); border-radius: 99px; font-size: 14px; font-weight: 700; }
        .pilih-pil input:checked + span { background: var(--g); border-color: var(--g); color: #fff; }
        .baris { display: flex; justify-content: space-between; gap: 16px; margin: 0; padding: 11px 0; border-bottom: 1px solid var(--b); }
        .baris span { color: var(--r); }
        .hijau, .hijau span { color: #1e7a4f; }
        .total { margin-top: 18px; padding: 16px 18px; border: 0; border-radius: 12px; background: var(--g); color: #fff; }
        .total span { color: inherit; }
        .total b { font-size: 26px; }
        @media (max-width: 800px) { .tiga, .dua { grid-template-columns: 1fr; } }
    </style>

</head>
<body>
    <header class="header" id="beranda">
        <div class="container">
            <nav class="nav" aria-label="Main Navigation">
                <a href="#beranda" class="logo">GasPol</a>
                <ul>
                    <li><a href="#beranda">Home</a></li>
                    <li><a href="#motor">Motor</a></li>
                    <li><a href="#sewa">Sewa</a></li>
                </ul>
            </nav>
            <h1>GasPol Rental Motor di Semarang</h1>
            <p>Sewa motor dengan mudah dan cepat di GasPol Rental Motor Semarang. Temukan berbagai pilihan motor terbaik untuk kebutuhan Anda.</p>
            <a href="#sewa" class="pil terang">Sewa Sekarang</a>
        </div>
    </header>

    <main>
        <section id="motor">
            <div class="container">
                <h2>Pilih Tipe Motor</h2>
                <div class="grid tiga">
                    <?php foreach (MOTOR as $kode => [$nama, $harga, $img]): ?>
                        <div class="motor-item">
                            <img src="<?= $img ?>" alt="<?= $nama ?>" loading="lazy">
                            <h3><?= $nama ?></h3>
                            <p class="kecil"><?= rupiah($harga) ?>/hari</p>
                            <p class="kecil"><?= rupiah(hitungBiaya($kode, 7)['total']) ?>/minggu (diskon <?= DISKON ?>%)</p>
                            <a href="?motor=<?= $kode ?>#sewa" class="pil">Pilih Motor</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="sewa">
            <div class="container">
                <h2>Formulir Sewa Motor</h2>
                <div class="grid sewa-grid <?= $hasil ? 'dua' : '' ?>">
                    <div class="panel">
                        <?php if ($error): ?><div class="galat" role="alert"><?= e($error) ?></div><?php endif; ?>
                        <form action="#sewa" method="POST" novalidate>
                            <div class="kolom">
                                <label for="nama">Nama:</label>
                                <input type="text" id="nama" name="nama" value="<?= e($in['nama']) ?>" placeholder="Contoh: Budi Galaxy">
                            </div>  
                            <fieldset class="kolom">
                                <legend>Pilih Tipe Motor:</legend>
                                <div class="baris-pil">
                                    <?php foreach (MOTOR as $kode => [$nama, $harga]): ?>
                                        <label class="pilih-pil">
                                            <input type="radio" name="motor" value="<?= $kode ?>" <?= $in['motor'] === $kode ? 'checked' : '' ?>>
                                            <span><?= $nama ?> · <?= rupiah($harga) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>
                            <div class="kolom">
                                <label for="durasi">Durasi Sewa (hari):</label>
                                <input type="number" id="durasi" name="durasi" min="1" value="<?= e($in['durasi']) ?>">
                                <p class="kecil">Diskon <?= DISKON ?>% berlaku mulai hari ke-<?= HARI_DISKON + 1 ?>.</p>
                            </div>
                            <button type="submit" class="pil" style="width:100%">Hitung Biaya</button>
                        </form>
                    </div>
                    <?php if ($hasil): ?>
                    <div class="panel" aria-live="polite">
                        <h3>Rincian sewa</h3>
                        <p class="kecil">atas nama <?= e($in['nama']) ?></p>
                        <?php foreach (['Tipe motor' => MOTOR[$in['motor']][0], 'Harga per hari' => rupiah($hasil['harga']),
                                        'Durasi sewa' => (int)$in['durasi'] . ' hari', 'Subtotal' => rupiah($hasil['subtotal'])] as $k => $v): ?>
                            <p class="baris"><span><?= $k ?></span><b><?= $v ?></b></p>
                        <?php endforeach; ?>
                        <p class="baris <?= $hasil['persen'] ? 'hijau' : '' ?>">
                            <span>Diskon <?= $hasil['persen'] ? $hasil['persen'] . '%' : '' ?></span>
                            <b><?= $hasil['persen'] ? '-' . rupiah($hasil['diskon']) : 'Tidak ada' ?></b>
                        </p>
                        <p class="baris total"><span>Total bayar</span><b><?= rupiah($hasil['total']) ?></b></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>&copy; 2026 - GasPol Rental Motor.</footer>
</body>
</html>