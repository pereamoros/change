<?php
// print errors
// ini_set('display_errors', 1);

define('NOTFOUND_BASE_PATH', __DIR__ . '/..');
require_once NOTFOUND_BASE_PATH . '/config/config.php';

if (!isset($idioma)) {
    $idioma = 'esp';
}
$t_error404 = ($idioma === 'esp') ? 'Error 404 - La página que buscas no existe' : 'Error 404 - Page not found';
$t_error404_link = ($idioma === 'esp') ? '/' : '/sustainable-team-building';
$t_error404_link_text = ($idioma === 'esp') ? 'Volver a la página principal' : 'Back to home page';

?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 404 - Page not found</title>
    <meta name="description" content="Error 404 - Page not found">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="/favicon.ico" sizes="any" type="image/x-icon">
    <link rel="stylesheet" href="/styles/main.min.css">
</head>

<body>
    <style>
        .e404 {
            padding-top: 6rem;
            display: grid;
            place-items: center;
            gap: 2rem;
        }
    </style>
    <main>
        <section>
            <div class="container e404">
                <h1>error 404</h1>
                <p><?= $t_error404 ?></p>
                <a href="<?= $t_error404_link ?>" style="text-decoration:underline"><?= $t_error404_link_text ?></a>
            </div>
        </section>
    </main>

</body>

</html>