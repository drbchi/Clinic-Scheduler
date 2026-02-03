<?php
// Prevent browser caching on logged-in pages
if (empty($hideSidebar)) {
    header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
    header("Pragma: no-cache"); // HTTP 1.0.
    header("Expires: 0"); // Proxies
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Clinic Scheduler' ?></title>
    <!-- Use relative paths so CSS loads correctly -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <div class="container<?= !empty($hideSidebar) ? ' full-center' : '' ?>">
        <?php if (empty($hideSidebar)): ?>
        <nav class="sidebar">

            <h2>Clinic Scheduler</h2>
            <ul>
                <li>
                    <a href="?action=patients" <?= (isset($activeMenu) && $activeMenu == 'patients') ? 'class="active"' : '' ?>>Patients</a>
                </li>
                <li>
                    <a href="?action=doctors" <?= (isset($activeMenu) && $activeMenu == 'doctors') ? 'class="active"' : '' ?>>Doctors</a>
                </li>
                <li>
                    <a href="?action=appointments" <?= (isset($activeMenu) && $activeMenu == 'appointments') ? 'class="active"' : '' ?>>Appointments</a>
                </li>
                
            </ul>

          
    <ul class="menu-bottom">
        <li>
            <a href="?action=logout" class="logout-btn">Logout</a>
        </li>
    </ul>
        </nav>
        <?php endif; ?>

        <main class="content">
            <?php            
            if (isset($content)) {
                echo $content;
            }
            ?>
        </main>
    </div>

  
    <script src="js/app.js"></script>

  
    <?php if (!empty($hideSidebar)): ?>
    <style>
        
        .full-center {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; 
            padding: 0; 
            background: #f3f4f6; 
        }
    </style>
    <?php endif; ?>
</body>
</html>
