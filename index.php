<?php
require_once 'config.php';
require_once 'src/Database.php';
require_once 'src/OpenRouter.php';

$db = new Database();
$pdo = $db->getPdo();
$ai = new OpenRouter();

$message = '';
$result = null;

// 1. Cek apakah user sudah ada
$stmt = $pdo->query("SELECT * FROM users LIMIT 1");
$user = $stmt->fetch();

// 2. Handle Form Profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_profile') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $goal = $_POST['goal'];

    $stmt = $pdo->prepare("INSERT INTO users (name, age, weight, height, fitness_goal) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $age, $weight, $height, $goal])) {
        // Refresh page to load user
        header("Location: index.php");
        exit;
    }
}

// 3. Handle Generate Workout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'generate') {
    if (!$user)
        die("Error: User not found");

    $activity = $_POST['activity'];

    // Siapkan User Context
    $userContext = "Nama: {$user['name']}, Umur: {$user['age']}, Berat: {$user['weight']}kg, Tinggi: {$user['height']}cm, Tujuan: {$user['fitness_goal']}";

    // Panggil AI
    $apiResult = $ai->generateWorkout($userContext, $activity);

    if (isset($apiResult['error'])) {
        $message = "<div style='color: red; margin-bottom: 1rem;'>Error: " . $apiResult['error'] . "</div>";
    } else {
        // Simpan ke DB
        $stmt = $pdo->prepare("INSERT INTO workouts (user_id, activity_context, ai_recommendation, duration_minutes) VALUES (?, ?, ?, ?)");
        // Asumsi durasi default atau ambil dari JSON jika ada, di sini kita set 0 atau parse nanti
        $stmt->execute([$user['id'], $activity, json_encode($apiResult), 15]);
        $result = $apiResult;
    }
}

// 4. Handle Reset Profile (Optional for debugging)
if (isset($_GET['reset'])) {
    $pdo->exec("DELETE FROM users");
    $pdo->exec("DELETE FROM workouts");
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Home Workout</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="container">
        <header>
            <h1>AI Home Workout</h1>
        </header>

        <?= $message ?>

        <?php if (!$user): ?>
            <!-- Onboarding View -->
            <div class="card fade-in">
                <h2 class="text-center">👋 Selamat Datang!</h2>
                <p class="text-center">Mari mulai dengan melengkapi profil Anda agar AI dapat memberikan saran yang tepat.
                </p>

                <form method="POST">
                    <input type="hidden" name="action" value="save_profile">
                    <div class="form-group">
                        <label>Nama Panggilan</label>
                        <input type="text" name="name" required placeholder="Contoh: Budi">
                    </div>
                    <div class="form-group">
                        <label>Umur (tahun)</label>
                        <input type="number" name="age" required placeholder="20">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Berat (kg)</label>
                            <input type="number" name="weight" step="0.1" required placeholder="60">
                        </div>
                        <div class="form-group">
                            <label>Tinggi (cm)</label>
                            <input type="number" name="height" required placeholder="170">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tujuan Fitness</label>
                        <select name="goal">
                            <option value="stay_active">Tetap Aktif & Sehat</option>
                            <option value="lose_weight">Menurunkan Berat Badan</option>
                            <option value="muscle_gain">Menambah Massa Otot</option>
                            <option value="flexibility">Meningkatkan Fleksibilitas</option>
                            <option value="stress_relief">Mengurangi Stres</option>
                        </select>
                    </div>
                    <button type="submit">Mulai Perjalanan Sehat 🚀</button>
                </form>
            </div>

        <?php else: ?>
            <!-- Dashboard View -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h2 style="margin: 0;">Halo,
                        <?= htmlspecialchars($user['name']) ?>! 💪
                    </h2>
                    <a href="?reset=1" style="color: var(--text-secondary); font-size: 0.8rem; text-decoration: none;">Reset
                        Profil</a>
                </div>

                <p>Apa aktivitas fisik yang sudah (atau belum) kamu lakukan hari ini?</p>

                <form method="POST">
                    <input type="hidden" name="action" value="generate">
                    <div class="form-group">
                        <label>Ceritakan aktivitasmu hari ini</label>
                        <textarea name="activity" rows="3" required
                            placeholder="Contoh: Saya duduk depan laptop seharian selama 8 jam dan merasa pegal di punggung."></textarea>
                    </div>
                    <button type="submit">Dapatkan Rekomendasi Workout ✨</button>
                </form>
            </div>

            <?php if ($result): ?>
                <!-- Result View -->
                <div class="result-box">
                    <h3 style="margin-bottom: 1rem;">Rekomendasi Hari Ini</h3>

                    <?php if (isset($result['summary'])): ?>
                        <div class="card" style="background: rgba(56, 189, 248, 0.1); border-color: var(--accent);">
                            <p style="margin: 0; font-size: 1.1rem;">
                                <?= $result['summary'] ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($result['exercises']) && is_array($result['exercises'])): ?>
                        <?php foreach ($result['exercises'] as $ex): ?>
                            <div class="exercise-item">
                                <div style="display: flex; justify-content: space-between;">
                                    <strong style="font-size: 1.2rem; color: var(--text-primary);">
                                        <?= $ex['name'] ?? 'Latihan' ?>
                                    </strong>
                                    <span class="tag">
                                        <?= $ex['duration'] ?? '1 min' ?>
                                    </span>
                                </div>
                                <p style="color: var(--text-secondary); margin-top: 0.5rem;">
                                    <?= $ex['instruction'] ?? '' ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php elseif (isset($result['raw_text'])): ?>
                        <!-- Fallback if JSON parsing failed -->
                        <div class="card">
                            <?= nl2br(htmlspecialchars($result['raw_text'])) ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>

</body>

</html>