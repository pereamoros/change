<?php include_once BASE_PATH . '/dades/footer.php'; ?>

<footer>
    <div class="to-top">
        <a href="#top" aria-label="Back to top">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <polyline points="6 15 12 9 18 15" />
            </svg>
        </a>
    </div>
    <script>
        const toTop = document.querySelector('.to-top');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 200) {
                toTop.classList.add('active');
            } else {
                toTop.classList.remove('active');
            }
        });
    </script>
    <div class="container">
        <ul>
            <li>© <?= date("Y") ?> <a href="https://www.elmeetingpoint.com" target="_blank"
                    rel="noopener">elmeetingpoint</a></li>
            <?php foreach ($menu_footer as $item): ?>
                <li><a href="<?= $item["link"] ?>" title="<?= $item["title"] ?>"><?= $item["text"] ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</footer>