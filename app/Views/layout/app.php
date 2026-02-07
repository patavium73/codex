<?php
// Layout principale con sidebar e supporto dark mode.
$navigation = [
    ['label' => 'Dashboard', 'path' => '/', 'icon' => 'bi-speedometer2'],
    ['label' => 'Asset', 'path' => '/assets', 'icon' => 'bi-box-seam'],
    ['label' => 'Work Orders', 'path' => '/work-orders', 'icon' => 'bi-clipboard-check'],
    ['label' => 'Ricambi', 'path' => '/spare-parts', 'icon' => 'bi-gear-wide-connected'],
    ['label' => 'Tecnici', 'path' => '/technicians', 'icon' => 'bi-people'],
    ['label' => 'Scheduler', 'path' => '/schedules', 'icon' => 'bi-calendar-event'],
    ['label' => 'Report', 'path' => '/reports', 'icon' => 'bi-graph-up'],
    ['label' => 'Notifiche', 'path' => '/notifications', 'icon' => 'bi-bell'],
];
$isAuthPage = $isAuthPage ?? false;
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'OpenCMMS') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fb;
        }
        body.dark-mode {
            background-color: #0b1220;
            color: #f8f9fa;
        }
        body.dark-mode .card {
            background-color: #14213d;
            color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #0d1b2a;
        }
        .sidebar .nav-link {
            color: #e0e1dd;
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .card {
            border-radius: 1rem;
        }
        .badge-priority-high {
            background: #d90429;
        }
        .badge-priority-medium {
            background: #fca311;
        }
        .badge-priority-low {
            background: #2a9d8f;
        }
    </style>
</head>
<body>
<?php if (!$isAuthPage): ?>
<div class="d-flex">
    <aside class="sidebar p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="text-white mb-0">OpenCMMS</h4>
            <button class="btn btn-sm btn-outline-light" id="themeToggle" type="button">
                <i class="bi bi-moon"></i>
            </button>
        </div>
        <nav class="nav flex-column">
            <?php foreach ($navigation as $item): ?>
                <a class="nav-link <?= ($_SERVER['REQUEST_URI'] === $item['path']) ? 'active' : '' ?>" href="<?= $item['path'] ?>">
                    <i class="bi <?= $item['icon'] ?> me-2"></i><?= $item['label'] ?>
                </a>
            <?php endforeach; ?>
            <a class="nav-link mt-4" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </nav>
    </aside>
    <main class="flex-grow-1 p-4">
        <?= $content ?? '' ?>
    </main>
</div>
<?php else: ?>
    <?= $content ?? '' ?>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggle = document.getElementById('themeToggle');
    if (toggle) {
        toggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
        });
    }
</script>
</body>
</html>
