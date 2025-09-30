<?php include_once BASE_PATH . '/dades/policies.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include_once BASE_PATH . '/includes/head.php'; ?>
</head>

<body>

    <header>
        <div class="container">
            <nav class="menu policies">
                <ul>
                    <li><a href="<?= $menu_lang[0] ?>"><?= $menu[0] ?></a></li>
                    <li class="lang"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M3.6 9h16.8" />
                            <path d="M3.6 15h16.8" />
                            <path d="M11.5 3a17 17 0 0 0 0 18" />
                            <path d="M12.5 3a17 17 0 0 1 0 18" />
                        </svg>
                        <a href="<?= $menu_lang[1] ?>"><?= $menu[1] ?></a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section id="top">
            <div class="container policies-text">
                <?= $content ?>
            </div>
        </section>
    </main>

    <?php include_once BASE_PATH . '/views/partials/footer.php'; ?>

</body>

</html>