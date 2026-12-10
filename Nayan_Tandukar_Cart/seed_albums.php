<?php
/**
 * Bulk K-Pop Albums Seeder (2012 - 2026)
 *
 * Run via CLI:     php Nayan_Tandukar_Cart/seed_albums.php
 * Or via browser:  http://127.0.0.1:8085/Nayan_Tandukar_Cart/seed_albums.php
 */

require_once __DIR__ . '/connection.php';

$isCli = (php_sapi_name() === 'cli');
$br = $isCli ? PHP_EOL : '<br>' . PHP_EOL;

$albums = [
    ['ALIVE', 'BIGBANG (2012) — 5th Mini Album', 1850.00, 18, 'alive_bigbang_2012.jpg'],
    ['XOXO', 'EXO (2013) — 1st Studio Album', 1950.00, 22, 'xoxo_exo_2013.jpg'],
    ['Rise', 'Taeyang (2014) — 2nd Studio Album', 1750.00, 15, 'rise_taeyang_2014.jpg'],
    ['The Red', 'Red Velvet (2015) — 1st Studio Album', 2100.00, 20, 'the_red_redvelvet_2015.jpg'],
    ['Wings', 'BTS (2016) — 2nd Studio Album', 2400.00, 30, 'wings_bts_2016.jpg'],
    ['Palette', 'IU (2017) — 4th Studio Album', 2200.00, 25, 'palette_iu_2017.jpg'],
    ['Love Yourself: Tear', 'BTS (2018) — 3rd Studio Album', 2650.00, 35, 'ly_tear_bts_2018.jpg'],
    ['Square Up', 'BLACKPINK (2018) — 1st Mini Album', 2300.00, 28, 'square_up_bp_2018.jpg'],
    ['Fancy You', 'TWICE (2019) — 7th Mini Album', 2150.00, 24, 'fancy_you_twice_2019.jpg'],
    ['Obsession', 'EXO (2019) — 6th Studio Album', 2500.00, 19, 'obsession_exo_2019.jpg'],
    ['THE ALBUM', 'BLACKPINK (2020) — 1st Studio Album', 2800.00, 32, 'the_album_bp_2020.jpg'],
    ['Map of the Soul: 7', 'BTS (2020) — 4th Studio Album', 3100.00, 40, 'mots7_bts_2020.jpg'],
    ['LILAC', 'IU (2021) — 5th Studio Album', 2450.00, 27, 'lilac_iu_2021.jpg'],
    ['NOEASY', 'Stray Kids (2021) — 2nd Studio Album', 2550.00, 29, 'noeasy_skz_2021.jpg'],
    ['BORN PINK', 'BLACKPINK (2022) — 2nd Studio Album', 2950.00, 34, 'born_pink_bp_2022.jpg'],
    ['ANTIFRAGILE', 'LE SSERAFIM (2022) — 2nd Mini Album', 2250.00, 26, 'antifragile_lsf_2022.jpg'],
    ['Get Up', 'NewJeans (2023) — 2nd EP', 2700.00, 38, 'get_up_newjeans_2023.jpg'],
    ['FML', 'SEVENTEEN (2023) — 10th Mini Album', 2600.00, 31, 'fml_svt_2023.jpg'],
    ['Armageddon', 'aespa (2024) — 1st Studio Album', 2850.00, 33, 'armageddon_aespa_2024.jpg'],
    ['GOLDEN HOUR: Pt. 3', 'ATEEZ (2025) — Mini Album', 2750.00, 21, 'golden_hour_ateez_2025.jpg'],
    ['REVERB: 2026', 'IVE (2026) — Studio Album', 2900.00, 25, 'reverb_ive_2026.jpg'],
];

$checkStmt = $conn->prepare('SELECT product_id FROM products WHERE name = ? LIMIT 1');
$insertStmt = $conn->prepare('INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)');

$inserted = 0;
$skipped = 0;

foreach ($albums as [$name, $description, $price, $stock, $image]) {
    $checkStmt->bind_param('s', $name);
    $checkStmt->execute();
    $res = $checkStmt->get_result();

    if ($res && $res->num_rows > 0) {
        $skipped++;
        echo "[SKIP] {$name} already exists." . $br;
        continue;
    }

    $insertStmt->bind_param('ssdis', $name, $description, $price, $stock, $image);
    if ($insertStmt->execute()) {
        $inserted++;
        echo "[OK] Inserted {$name} ({$image})." . $br;
    } else {
        echo "[ERROR] {$name}: " . $insertStmt->error . $br;
    }
}

$checkStmt->close();
$insertStmt->close();
$conn->close();

echo "Done. Inserted: {$inserted}, Skipped: {$skipped}." . $br;
