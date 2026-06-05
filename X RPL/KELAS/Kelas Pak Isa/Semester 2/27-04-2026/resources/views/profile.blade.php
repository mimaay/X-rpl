<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yemima - Music Career</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
        }

        /* Wrapper Utama */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* LOGO NAV KIRI ATAS */
        .logo-nav {
            position: fixed;
            top: 25px;
            left: 30px;
            z-index: 100;
            cursor: pointer;
            background: linear-gradient(135deg, #e29fff, #c26bc2);
            padding: 10px 25px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
            text-decoration: none;
        }

        .logo-nav:hover {
            transform: scale(1.05);
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        /* SIDEBAR KANAN */
        .sidebar-right {
            position: fixed;
            right: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 100px 20px 30px 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 90;
            overflow-y: auto;
            border-left: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar-card {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .sidebar-card h3 {
            color: #6a1b6e;
            margin-bottom: 15px;
            font-size: 1.2rem;
            border-bottom: 2px solid #e29fff;
            display: inline-block;
            padding-bottom: 5px;
        }

        .sidebar-card p {
            color: #555;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .quote-author {
            margin-top: 10px;
            text-align: right;
            font-style: italic;
            color: #e29fff;
            font-weight: bold;
        }

        .sidebar-btn {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            cursor: pointer;
            background: #f0f0f0;
            color: #333;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .sidebar-btn:hover {
            background: #e29fff;
            color: white;
            transform: translateX(-5px);
        }

        .sidebar-btn.active {
            background: linear-gradient(135deg, #e29fff, #c26bc2);
            color: white;
            box-shadow: 0 5px 15px rgba(226,159,255,0.3);
        }

        /* Progress Bar */
        .progress-item {
            margin: 15px 0;
        }

        .progress-item span {
            font-size: 0.85rem;
            color: #555;
            display: inline-block;
            margin-bottom: 5px;
        }

        .progress-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(135deg, #e29fff, #c26bc2);
            height: 100%;
            border-radius: 10px;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            margin-right: 280px;
            padding: 20px;
        }

        /* PROFIL PAGE */
        .profile-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .profile-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }

        .profile-image {
            background: linear-gradient(135deg, #e29fff, #c26bc2, #9b4d96);
            padding: 40px;
            text-align: center;
        }

        .profile-image img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .profile-info {
            padding: 40px;
        }

        .profile-name {
            font-size: 2.2rem;
            color: #6a1b6e;
            margin-bottom: 20px;
            text-align: center;
        }

        .profile-bio, .profile-career, .music-dream {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
        }

        .profile-bio h2, .profile-career h2, .music-dream h2 {
            color: #e29fff;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .profile-bio p, .profile-career p, .music-dream p {
            color: #555;
            line-height: 1.6;
            font-size: 1rem;
        }

        .music-dream {
            background: linear-gradient(135deg, #f5e6f5, #f0e0f0);
            border-left: 5px solid #e29fff;
        }

        /* ROADMAP PAGE */
        .roadmap-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .roadmap-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 30px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .roadmap-header h1 {
            font-size: 2rem;
            color: #e29fff;
            margin-bottom: 15px;
        }

        .roadmap-header p {
            color: #555;
            font-size: 1rem;
        }

        .roadmap-steps {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .step-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            gap: 20px;
            align-items: flex-start;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .step-card:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .step-card.completed {
            border-left: 5px solid #28a745;
            background: #f0fff4;
        }

        .step-number {
            font-size: 2rem;
            font-weight: bold;
            color: #e29fff;
            min-width: 60px;
            text-align: center;
        }

        .step-content {
            flex: 1;
        }

        .step-content h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: #333;
        }

        .step-content p {
            color: #666;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .step-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            background: #f0f0f0;
            color: #888;
        }

        .step-card.completed .step-status {
            background: #28a745;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar-right {
                width: 250px;
            }
            .main-content {
                margin-right: 250px;
            }
            .profile-name {
                font-size: 1.5rem;
            }
            .step-card {
                flex-direction: column;
                text-align: center;
            }
            .logo-text {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 600px) {
            .sidebar-right {
                display: none;
            }
            .main-content {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>

<?php
    // Ambil data profile dari database
    $profile = App\Models\Profile::first();
    
    // Data roadmap
    $roadmapSteps = [
        ['num' => '01', 'title' => '🎵 Belajar Dasar Musik', 'desc' => 'Belajar teori musik, mengenal nada, chord, dan ritme. Mulai eksplor alat musik seperti piano atau gitar.', 'status' => '✅ Sedang Dijalani', 'completed' => true],
        ['num' => '02', 'title' => '🎹 Menguasai Digital Audio Workstation (DAW)', 'desc' => 'Belajar menggunakan FL Studio, Ableton, atau Logic Pro untuk mulai membuat beat dan aransemen lagu.', 'status' => '✅ Sedang Dijalani', 'completed' => true],
        ['num' => '03', 'title' => '📝 Belajar Menulis Lirik', 'desc' => 'Belajar menuangkan ide dan perasaan menjadi kata-kata yang puitis dan bermakna dalam sebuah lagu.', 'status' => '✅ Sedang Dijalani', 'completed' => true],
        ['num' => '04', 'title' => '🎤 Merekam Demo Lagu', 'desc' => 'Merekam lagu pertama di home studio, belajar mixing dan mastering dasar.', 'status' => '🔒 Belum Dimulai', 'completed' => false],
        ['num' => '05', 'title' => '📢 Upload Karya ke Platform Musik', 'desc' => 'Mengunggah lagu ke Spotify, Apple Music, YouTube Music, dan SoundCloud.', 'status' => '🔒 Belum Dimulai', 'completed' => false],
        ['num' => '06', 'title' => '🎬 Membangun Personal Branding', 'desc' => 'Aktif di media sosial, membuat konten di TikTok/Instagram tentang proses berkarya.', 'status' => '🔒 Belum Dimulai', 'completed' => false],
        ['num' => '07', 'title' => '🤝 Kolaborasi dengan Musisi Lain', 'desc' => 'Mulai berkolaborasi dengan musisi, producer, atau songwriter lain untuk memperluas jaringan.', 'status' => '🔒 Belum Dimulai', 'completed' => false],
        ['num' => '08', 'title' => '🏆 Merilis Album Pertama & Mangung', 'desc' => 'Puncak karir: merilis album original pertama dan tampil di panggung musik!', 'status' => '✨ Mimpi Besar ✨', 'completed' => false],
    ];
?>

<div class="app-wrapper">
    <!-- Navigasi Kiri Atas - MIMOYA -->
    <a href="?page=profile" class="logo-nav">
        <span class="logo-text">MIMOYA</span>
    </a>

    <!-- Sidebar Kanan -->
    <div class="sidebar-right">
        <div class="sidebar-card">
            <h3>📌 Menu Navigasi</h3>
            <a href="?page=profile" style="text-decoration: none;">
                <button class="sidebar-btn <?php echo (!isset($_GET['page']) || $_GET['page'] == 'profile') ? 'active' : ''; ?>">
                    👤 Profil Saya
                </button>
            </a>
            <a href="?page=roadmap" style="text-decoration: none;">
                <button class="sidebar-btn <?php echo (isset($_GET['page']) && $_GET['page'] == 'roadmap') ? 'active' : ''; ?>">
                    🎯 Rencana Karirku
                </button>
            </a>
        </div>

        <div class="sidebar-card">
            <h3>🎵 Quote Hari Ini</h3>
            <p>"Musik adalah cara jiwaku berbicara. Ekspresikan musikmu dengan penuh semangat!"</p>
            <p class="quote-author">- Yemima</p>
        </div>

        <div class="sidebar-card">
            <h3>📊 Progress</h3>
            <div class="progress-item">
                <span>Belajar DAW</span>
                <div class="progress-bar"><div class="progress-fill" style="width: 40%"></div></div>
                <span>40%</span>
            </div>
            <div class="progress-item">
                <span>Menulis Lirik</span>
                <div class="progress-bar"><div class="progress-fill" style="width: 20%"></div></div>
                <span>20%</span>
            </div>
            <div class="progress-item">
                <span>Mixing & Mastering</span>
                <div class="progress-bar"><div class="progress-fill" style="width: 10%"></div></div>
                <span>10%</span>
            </div>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <?php if (!isset($_GET['page']) || $_GET['page'] == 'profile'): ?>
            <!-- Halaman Profil -->
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-image">
                        <img src="http://127.0.0.1:8000/images/foto-yemima.jpeg" alt="Foto Yemima">
                    </div>
                    <div class="profile-info">
                        <h1 class="profile-name"><?php echo $profile->name ?: 'Yemima Oktavia Satoko'; ?></h1>
                        <div class="music-dream">
                            <h2>🎵 Tentang Aku 🎵</h2>
                            <p><?php echo $profile->bio ?: 'Saya Yemima, seorang remaja yang bersemangat dalam dunia musik.'; ?></p>
                        </div>
                        <div class="music-dream">
                            <h2>✨ Cita-Citaku ✨</h2>
                            <p><?php echo $profile->dream_career ?: 'Menjadi Music Producer dan Songwriter.'; ?></p>
                        </div>
                        <div class="music-dream">
                            <h2>🎶 Mimpi Musikku 🎶</h2>
                            <p>"Bermimpi untuk menciptakan melodi yang menginspirasi. Musik adalah tujuanku."</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Halaman Roadmap -->
            <div class="roadmap-container">
                <div class="roadmap-header">
                    <h1>🎮 Rencana & Jalur Karirku</h1>
                    <p>Menjadi seorang Music Producer dan Songwriter tidak instan! Berikut adalah tangga kesuksesan yang telah aku rencanakan:</p>
                </div>
                <div class="roadmap-steps">
                    <?php foreach ($roadmapSteps as $step): ?>
                        <div class="step-card <?php echo $step['completed'] ? 'completed' : ''; ?>">
                            <div class="step-number"><?php echo $step['num']; ?></div>
                            <div class="step-content">
                                <h3><?php echo $step['title']; ?></h3>
                                <p><?php echo $step['desc']; ?></p>
                                <div class="step-status"><?php echo $step['status']; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>