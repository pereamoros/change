<?php
include_once(BASE_PATH . '/dades/icons.php');

if ($idioma == "esp") {
    include_once(BASE_PATH . '/content/es_home.php');
} else if ($idioma == "eng") {
    include_once(BASE_PATH . '/content/en_home.php');
}

$hero = [
    'h1' => $h1,
    'p' => $hero_p,
    'cta' => $hero_cta
];

$what = [
    'span' => $what_span,
    'h2' => $what_h2,
    'p' => $what_p,
    'content' => $what_content,
    'img-alt' => $what_img_alt,
    'aria-label' => $what_aria_label
];

$how = [
    'span' => $how_span,
    'h2' => $how_h2,
    'content' => $how_content,
    'images' => $how_images
];

$video = [
    'h2' => $video_h2,
    'p' => $video_p,
    'video' => $video_source,
    'cta' => $video_cta
];

$why = [
    'span' => $why_span,
    'h2' => $why_h2,
    'content' => [
        [
            'svg' => $svg_world,
            'title' => $why_content[0]['title'],
            'text' => $why_content[0]['text']
        ],
        [
            'svg' => $svg_recycle,
            'title' => $why_content[1]['title'],
            'text' => $why_content[1]['text']
        ],
        [
            'svg' => $svg_sprout,
            'title' => $why_content[2]['title'],
            'text' => $why_content[2]['text']
        ],
        [
            'svg' => $svg_arrows,
            'title' => $why_content[3]['title'],
            'text' => $why_content[3]['text']
        ],
        [
            'svg' => $svg_fun,
            'title' => $why_content[4]['title'],
            'text' => $why_content[4]['text']
        ],
        [
            'svg' => $svg_badge,
            'title' => $why_content[5]['title'],
            'text' => $why_content[5]['text']
        ]
    ]
];

$faq = [
    'span' => $faq_span,
    'h2' => $faq_h2,
    'p' => $faq_p,
    'column-1' => $faq_content_1,
    'column-2' => $faq_content_2
];

$reviews = [
    'span' => $reviews_span,
    'h2' => $reviews_h2,
    'p' => $reviews_p,
    'reviews' => $reviews_content
];

$contact = [
    'h2' => $contact_h2,
    'p' => $contact_p,
    'span' => $contact_span,
    'form' => $contact_form,
    'content' => [
        [
            'svg' => $svg_phone,
            'title' => $contact_content_1['title'],
            'text' => $contact_content_1['text']
        ],
        [
            'svg' => $svg_mail,
            'title' => $contact_content_2['title'],
            'text' => $contact_content_2['text']
        ]
    ]
];

?>