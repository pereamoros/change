<?php
include_once BASE_PATH . '/dades/home.php';

?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="ltr">

<head>
    <?php include_once BASE_PATH . '/includes/head.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function () {
            $("#form-contact").submit(function (e) {
                e.preventDefault();
                const responseContainer = document.getElementById("post-response");
                responseContainer.innerHTML = "";

                var name = document.querySelector('input[name="name"]').value,
                    email = document.querySelector('input[name="email"]').value,
                    phone = document.querySelector('input[name="phone"]').value,
                    message = document.querySelector('[name="message"]').value,
                    idioma = document.querySelector('#form-idioma').value

                $.ajax({
                    type: 'post',
                    url: '/ajax-controllers/form-contacte.php',
                    data: {
                        'name': name,
                        'email': email,
                        'phone': phone,
                        'message': message,
                        'idioma': idioma,
                        'g-recaptcha-response': grecaptcha.getResponse()
                    },
                    cache: false,
                    success: function (data) {
                        const newDiv = document.createElement("div");
                        newDiv.classList.add("form-response");
                        document.getElementById("post-response").appendChild(newDiv)

                        const response = JSON.parse(data);

                        if (response.success) {
                            document.querySelector('#form-contact').reset();
                            newDiv.innerHTML = response.message;
                        } else {
                            response.message.forEach(error => {
                                const parrafo = document.createElement("p");
                                parrafo.textContent = error;
                                newDiv.appendChild(parrafo);
                            });
                        }
                    }
                });

                return false;
            });
        });
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BCFNY59RMK"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-BCFNY59RMK');
    </script>
</head>

<body>
    <header>
        <div class="container">
            <nav class="menu">
                <ul>
                    <li><a href="#change"><?= $menu[0] ?></a></li>
                    <li><a href="#faq"><?= $menu[1] ?></a></li>
                    <li><a href="#contact"><?= $menu[2] ?></a></li>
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
                        <a href="<?= $menu_lang ?>"><?= $menu[3] ?></a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section id="top">
            <div class="container">
                <div class="hero">

                    <div class="hero__content">
                        <h1><?= $hero['h1'] ?></h1>
                        <p><?= $hero['p'] ?></p>
                        <a class="btn-cta" href="#contact"><?= $hero['cta'] ?></a>
                    </div>
                </div>
            </div>
        </section>

        <section id="change">
            <div class="container">
                <div class="what">
                    <div class="header">
                        <span><?= $what['span'] ?></span>
                        <h2><?= $what['h2'] ?></h2>
                        <p><?= $what['p'] ?></p>
                    </div>
                    <div class="flex-parent">
                        <div class="what__img">
                            <img src="/images/change-teambuilding-game-sdg-2030.webp" alt="<?= $what['img-alt'] ?>">
                        </div>
                        <div class="what__content">
                            <?php foreach ($what['content'] as $item): ?>
                                <div class="accordion__item" aria-expanded="true">
                                    <div class="accordion__title" aria-label="<?= $what['aria-label'] ?>">
                                        <h3><?= $item['title'] ?></h3>
                                        <div><span class="open"></span></div>
                                    </div>
                                    <p><?= $item['text'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="how">
                    <div class="flex-parent">
                        <div class="how__content">
                            <div class="header">
                                <span><?= $how['span'] ?></span>
                                <h2><?= $how['h2'] ?></h2>
                            </div>
                            <div class="text">
                                <?php foreach ($how['content'] as $item): ?>
                                    <p><?= $item ?></p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="how__img">
                            <?php foreach ($how['images'] as $image): ?>
                                <div>
                                    <img src="<?= $image['src'] ?>" alt="<?= $image['alt'] ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="video">
                    <div class="header">
                        <h2><?= $video['h2'] ?></h2>
                        <p><?= $video['p'] ?></p>
                    </div>
                    <div class="video__content">
                        <video controls preload="metadata" poster="<?= $video['video']['poster'] ?>"
                            title="<?= $video['video']['title'] ?>" aria-label="<?= $video['video']['aria_label'] ?>"
                            role="video">
                            <source src="<?= $video['video']['url_mp4'] ?>" type="video/mp4" />
                            <source src="<?= $video['video']['url_webm'] ?>" type="video/webm" />
                            <?= $video['video']['error'] ?>
                        </video>
                    </div>
                    <a class="btn-cta btn-cta--full" href="#contact"><?= $video['cta'] ?></a>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="why">
                    <div class="header">
                        <span><?= $why['span'] ?></span>
                        <h2><?= $why['h2'] ?></h2>
                    </div>
                    <div class="why__content">
                        <?php foreach ($why['content'] as $item): ?>
                            <div class="card">
                                <div class="card__icon">
                                    <?= $item['svg'] ?>
                                </div>
                                <span><?= $item['title'] ?></span>
                                <p><?= $item['text'] ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq">
            <div class="container">
                <div class="faq">
                    <div class="header u-text-align-center">
                        <span><?= $faq['span'] ?></span>
                        <h2><?= $faq['h2'] ?></h2>
                        <p><?= $faq['p'] ?></p>
                    </div>

                    <div class="flex-parent">
                        <div class="faq-content">
                            <?php foreach ($faq['column-1'] as $item): ?>
                                <div class="faq-item">
                                    <h3><?= $item['question'] ?></h3>
                                    <p><?= $item['answer'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="faq-content">
                            <?php foreach ($faq['column-2'] as $item): ?>
                                <div class="faq-item">
                                    <h3><?= $item['question'] ?></h3>
                                    <p><?= $item['answer'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
        </section>

        <section>
            <div class="container">
                <div class="testimonials">
                    <div class="header">
                        <span><?= $reviews['span'] ?></span>
                        <h2><?= $reviews['h2'] ?></h2>
                        <p><?= $reviews['p'] ?></p>
                    </div>
                    <div class="reviews">
                        <?php foreach ($reviews['reviews'] as $item): ?>
                            <div class="review-card">
                                <div class="stars"><?= $svg_stars ?></div>
                                <p><?= $item['text'] ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="gallery-img">
                <div class="gallery-img__slider" id="gallery-slide">
                    <?php
                    $dir = 'images/reviews';
                    $images = scandir($dir);
                    $array_ignore = ['.', '..'];
                    $images_clean = array_diff($images, $array_ignore);
                    foreach ($images_clean as $image) {
                        if (!is_dir($image)) {
                            ?><img src="/images/reviews/<?= $image ?>" alt="<?= $image ?>" />
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <script>
                const slider = document.querySelector("#gallery-slide");
                const sliderImgs = document.querySelectorAll("#gallery-slide img");

                sliderImgs.forEach(element => {
                    let newElement = element.cloneNode(true);
                    newElement.classList.add("clon");
                    slider.appendChild(newElement);
                });
            </script>
        </section>

        <section id="contact">
            <div class="contact__bg-1"></div>
            <div class="container">
                <div class="contact">
                    <div class="contact__content">
                        <div class="header">
                            <span><?= $contact['span'] ?></span>
                            <h2><?= $contact['h2'] ?></h2>
                            <p><?= $contact['p'] ?></p>
                        </div>
                        <div class="contact__info">
                            <?php foreach ($contact['content'] as $item): ?>
                                <div class="contact__card">
                                    <?= $item['svg'] ?>
                                    <div>
                                        <h3><?= $item['title'] ?></h3>
                                        <p><?= $item['text'] ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="contact__form">
                        <h3><?= $contact['form']['title'] ?></h3>
                        <form method="POST" id="form-contact">
                            <input type="hidden" name="idioma" id="form-idioma" value="<?= $idioma ?>">
                            <div>
                                <label for="name"><?= $contact['form']['name'] ?>:</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div>
                                <label for="email"><?= $contact['form']['email'] ?>:</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div>
                                <label for="phone"><?= $contact['form']['phone'] ?>:</label>
                                <input type="text" id="phone" name="phone" required>
                            </div>
                            <div>
                                <label for="message"><?= $contact['form']['message'] ?>:</label>
                                <textarea id="message" name="message" rows="5" required></textarea>
                            </div>
                            <div>
                                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                                <div class="g-recaptcha" data-sitekey="<?= $_ENV['CAPTCHA_CLIENT'] ?>"></div>
                            </div>
                            <div class="form-policy"><?= $contact['form']['policy'] ?></div>
                            <button type="submit"><?= $contact['form']['submit'] ?></button>
                            <div id="post-response"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once BASE_PATH . '/views/partials/footer.php'; ?>


</body>

</html>