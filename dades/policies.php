<?php
if ($idioma == "esp") {
    include_once(BASE_PATH . '/content/es_policies.php');
    $menu = ['Change Team Building Sostenible', 'English'];
    $menu_lang_pp = ['/', '/privacy-policy'];
    $menu_lang_ln = ['/', '/legal-notice'];
    $menu_lang_cp = ['/', '/cookies-policy'];
} else if ($idioma == "eng") {
    include_once(BASE_PATH . '/content/en_policies.php');
    $menu = ['Change Sustainable Team Building', 'Español'];
    $menu_lang_pp = ['/sustainable-team-building', '/politica-privacidad'];
    $menu_lang_ln = ['/sustainable-team-building', '/aviso-legal'];
    $menu_lang_cp = ['/sustainable-team-building', '/politica-cookies'];
}

switch ($policy_token) {
    case 'privacy-policy':
        $meta_title = ($idioma == "esp") ? "Política de privacidad - Change Team Building Sostenible" : "Privacy Policy - Change Sustainable Team Building";
        $menu_lang = $menu_lang_pp;
        $content = $content_privacy;
        break;
    case 'legal-notice':
        $meta_title = ($idioma == "esp") ? "Aviso legal - Change Team Building Sostenible" : "Legal Notice - Change Sustainable Team Building";
        $menu_lang = $menu_lang_ln;
        $content = $content_legal;
        break;
    case 'cookies-policy':
        $meta_title = ($idioma == "esp") ? "Política de cookies - Change Team Building Sostenible" : "Cookies Policy - Change Sustainable Team Building";
        $menu_lang = $menu_lang_cp;
        $content = $content_cookies;
        break;
    default:
        $meta_title = ($idioma == "esp") ? "Política de privacidad - Change Team Building Sostenible" : "Privacy Policy - Change Sustainable Team Building";
        $menu_lang = $menu_lang_pp;
        $content = $content_privacy;
        break;
}
?>