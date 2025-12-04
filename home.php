<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.html');
    exit;
}

$tweets = getTweets($pdo);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio / Twitter Clone</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/feed.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-menu">
                <div class="logo" style="padding: 12px;">
                    <svg viewBox="0 0 24 24" aria-hidden="true" style="width: 30px; fill: white;">
                        <g>
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z">
                            </path>
                        </g>
                    </svg>
                </div>
                <a href="#" class="menu-item active">
                    <svg viewBox="0 0 24 24">
                        <g>
                            <path
                                d="M23 3c-6.62-.1-10.38 2.421-13.05 6.03C7.29 12.61 6 17.331 6 22h2c0-1.007.07-2.012.19-3H12c4.1 0 7.48-3.082 7.94-7.054C22.79 10.147 23.17 6.359 23 3zm-7 8h-1.5v2H16c.63-.016 1.2-.08 1.72-.188C16.95 15.24 14.68 17 12 17H8.55c.57-2.512 1.57-4.851 3-6.78 2.16-2.912 5.29-4.911 9.45-5.187C20.95 8.079 19.9 11 16 11zM4 9V6H1V4h3V1h2v3h3v2H6v3H4z">
                            </path>
                        </g>
                    </svg>
                    <span>Inicio</span>
                </a>
                <a href="#" class="menu-item">
                    <svg viewBox="0 0 24 24">
                        <g>
                            <path
                                d="M10.25 3.75c-3.59 0-6.5 2.91-6.5 6.5s2.91 6.5 6.5 6.5c1.795 0 3.419-.726 4.596-1.904 1.178-1.177 1.904-2.801 1.904-4.596 0-3.59-2.91-6.5-6.5-6.5zm-8.5 6.5c0-4.694 3.806-8.5 8.5-8.5s8.5 3.806 8.5 8.5c0 1.986-.73 3.815-1.945 5.207l6.878 6.879-1.414 1.414-6.879-6.878C14.065 18.27 12.236 19 10.25 19c-4.694 0-8.5-3.806-8.5-8.5z">
                            </path>
                        </g>
                    </svg>
                    <span>Explorar</span>
                </a>
                <a href="logout.php" class="menu-item">
                    <svg viewBox="0 0 24 24">
                        <g>
                            <path
                                d="M13.5 8.5c0 .83-.67 1.5-1.5 1.5s-1.5-.67-1.5-1.5S11.17 7 12 7s1.5.67 1.5 1.5zM13 17v-5h-2v5h2zm-1 5.25c5.66 0 10.25-4.59 10.25-10.25S17.66 1.75 12 1.75 1.75 6.34 1.75 12 6.34 22.25 12 22.25zM12 20c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z">
                            </path>
                        </g>
                    </svg>
                    <span>Cerrar sesión</span>
                </a>
                <button class="tweet-btn-side">Postear</button>
            </div>

            <div class="user-profile">
                <div class="avatar"></div>
                <div class="user-info">
                    <div class="name"><?php echo htmlspecialchars($_SESSION['nombre']); ?></div>
                    <div class="handle">@<?php echo htmlspecialchars($_SESSION['nombre']); ?></div>
                </div>
            </div>
        </div>

        <!-- Feed -->
        <div class="feed">
            <div class="feed-header">
                <h2>Inicio</h2>
            </div>

            <!-- Tweet Box -->
            <div class="tweet-box">
                <div class="avatar"></div>
                <div class="tweet-input-area">
                    <form id="tweetForm">
                        <textarea name="content" placeholder="¿Qué está pasando?" rows="2"></textarea>
                        <div class="tweet-actions">
                            <button type="submit" class="tweet-btn-small">Postear</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Timeline -->
            <div id="timeline">
                <?php foreach ($tweets as $tweet): ?>
                    <div class="post">
                        <div class="avatar"></div>
                        <div class="post-content">
                            <div class="post-header">
                                <span class="name"><?php echo htmlspecialchars($tweet['nombre']); ?></span>
                                <span class="handle">@<?php echo htmlspecialchars($tweet['nombre']); ?></span>
                                <span class="time">· <?php echo time_elapsed_string($tweet['fecha_publicacion']); ?></span>
                            </div>
                            <div class="post-text">
                                <?php echo nl2br(htmlspecialchars($tweet['contenido'])); ?>
                            </div>
                            <div class="post-actions">
                                <div class="action-btn">
                                    <svg viewBox="0 0 24 24">
                                        <g>
                                            <path
                                                d="M1.751 10c0-4.42 3.584-8 8.005-8h4.366c4.49 0 8.129 3.64 8.129 8.13 0 2.96-1.607 5.68-4.196 7.11l-8.054 4.46v-3.69h-.067c-4.49.1-8.183-3.51-8.183-8.01zm8.005-6c-3.317 0-6.005 2.69-6.005 6 0 3.37 2.77 6.08 6.138 6.01l.351-.01h1.761v2.3l5.087-2.81c1.951-1.08 3.163-3.13 3.163-5.36 0-3.39-2.744-6.13-6.129-6.13H9.756z">
                                            </path>
                                        </g>
                                    </svg>
                                    <span>0</span>
                                </div>
                                <div class="action-btn">
                                    <svg viewBox="0 0 24 24">
                                        <g>
                                            <path
                                                d="M4.5 3.88l4.432 4.14-1.364 1.46L5.5 7.55V16c0 1.1.896 2 2 2H13v2H7.5c-2.209 0-4-1.79-4-4V7.55L1.32 9.48.046 8.02 4.5 3.88zM16.5 6H11V4h5.5c2.209 0 4 1.79 4 4v8.45l2.18-1.93 1.274 1.46L19.5 20.12l-4.432-4.14 1.364-1.46 2.068 1.93V8c0-1.1-.896-2-2-2z">
                                            </path>
                                        </g>
                                    </svg>
                                    <span>0</span>
                                </div>
                                <div class="action-btn">
                                    <svg viewBox="0 0 24 24">
                                        <g>
                                            <path
                                                d="M16.697 5.5c-1.222-.06-2.679.51-3.89 2.16l-.805 1.09-.806-1.09C9.984 6.01 8.526 5.44 7.304 5.5c-1.243.07-2.349.78-2.91 1.91-.552 1.12-.633 2.78.479 4.82 1.074 1.97 3.257 4.27 7.129 6.61 3.87-2.34 6.052-4.64 7.126-6.61 1.111-2.04 1.03-3.7.477-4.82-.561-1.13-1.666-1.84-2.908-1.91zm4.187 7.69c-1.351 2.48-4.001 5.12-8.379 7.67l-.503.3-.504-.3c-4.379-2.55-7.029-5.19-8.382-7.67-1.36-2.5-1.41-4.86-.514-6.67.887-1.79 2.647-2.91 4.601-3.01 1.651-.09 3.368.56 4.798 2.01 1.429-1.45 3.146-2.1 4.796-2.01 1.954.1 3.714 1.22 4.605 3.01.894 1.81.846 4.17-.514 6.67z">
                                            </path>
                                        </g>
                                    </svg>
                                    <span>0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Widgets (Right Sidebar) -->
        <div class="widgets">
            <!-- Search, Trends, etc. (Future) -->
        </div>
    </div>

    <script>
        document.getElementById('tweetForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const btn = form.querySelector('button');

            if (!formData.get('content').trim()) return;

            btn.disabled = true;

            try {
                const response = await fetch('api/tweets/create.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error(error);
            } finally {
                btn.disabled = false;
            }
        });
    </script>
</body>

</html>