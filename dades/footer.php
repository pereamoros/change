<?php
if ($idioma == "esp") {
    $menu_footer = [
        ['link' => '/aviso-legal', 'text' => 'Aviso legal', 'title' => 'Aviso legal'],
        ['link' => '/politica-privacidad', 'text' => 'Política de privacidad', 'title' => 'Política de privacidad'],
        ['link' => '/politica-cookies', 'text' => 'Política de cookies', 'title' => 'Política de cookies'],
    ];

} else if ($idioma == 'eng') {
    $menu_footer = [
        ['link' => '/legal-notice', 'text' => 'Legal notice', 'title' => 'Legal notice'],
        ['link' => '/privacy-policy', 'text' => 'Privacy policy', 'title' => 'Privacy policy'],
        ['link' => '/cookies-policy', 'text' => 'Cookies policy', 'title' => 'Cookies policy'],
    ];
}

?>