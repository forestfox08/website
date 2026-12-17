<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hi, if you're seeing this then I'd like to welcome you to my portfolio website.">
    <title>JJ // Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="logo" href="/">
                <picture>
                    <source media="(max-width:520px)" srcset="/assets/images/logo2.png">
                    <img src="/assets/images/logo.png" alt="J.J. De Bastos">
                </picture>
            </a>
            <?php require __DIR__ . '/assets/components/navbar.php'; ?>
        </header>

        <main>
            <?php require __DIR__ . '/assets/components/hero.php'; ?>

            <?php require __DIR__ . '/assets/components/projects.php'; ?>
            <section class="work-grid" id="portfolio" aria-label="Portfolio">
                <?php foreach (array_slice($projects, 0, 3) as $project): ?>
                    <?php $projectCardHref = '/projects/'; ?>
                    <?php require __DIR__ . '/assets/components/project-card.php'; ?>
                <?php endforeach; ?>
                <?php require __DIR__ . '/assets/components/info-panel.php'; ?>
            </section>

            <?php require __DIR__ . '/assets/components/contact-banner.php'; ?>
        </main>

        <?php require __DIR__ . '/assets/components/footer.php'; ?>
    </div>
</body>

</html>