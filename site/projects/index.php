<?php
$projectsFile = __DIR__ . '/../assets/components/projects.php';
require $projectsFile;
$projectCategories = array_values(array_unique(array_column($projects, 'category')));
$projectDates = array_values(array_unique(array_column($projects, 'date')));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hi, if you're seeing this then I'd like to welcome you to my portfolio website.">
    <title>JJ // Projects</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="logo" href="#top">
                <picture>
                    <source media="(max-width: 600px)" srcset="/assets/images/logo2.png">
                    <img src="/assets/images/logo.png" alt="J.J. De Bastos">
                </picture>
            </a>
            <?php require __DIR__ . '/../assets/components/navbar.php'; ?>
        </header>

        <div id="projectslist">
            <h1>Projects</h1>
            <p>Here you'll see some projects I've listed on my website.</p>

            <details class="project-filters">
                <summary>Filter projects</summary>
                <div class="project-filter-options">
                    <fieldset>
                        <legend>Category</legend>
                        <?php foreach ($projectCategories as $category): ?>
                            <label>
                                <input type="checkbox" data-project-filter="category" value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>" checked>
                                <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                    <fieldset>
                        <legend>Date</legend>
                        <?php foreach ($projectDates as $date): ?>
                            <label>
                                <input type="checkbox" data-project-filter="date" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>" checked>
                                <?= $date !== '' ? htmlspecialchars($date, ENT_QUOTES, 'UTF-8') : 'Undated' ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </div>
            </details>
            <p class="project-filter-status" data-project-filter-status aria-live="polite"></p>
            <div class="projects-grid" data-project-list>
                <?php foreach ($projects as $project): ?>
                    <?php $projectCardHref = ''; ?>
                    <?php require __DIR__ . '/../assets/components/project-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <p class="project-empty-state" data-project-empty hidden>No projects match these filters.</p>
        </div>

        <?php require __DIR__ . '/../assets/components/footer.php'; ?>
    </div>
    <script src="/assets/js/project-filters.js" defer></script>
</body>
</html>
