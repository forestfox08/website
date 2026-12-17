<?php
$category = $project['category'] ?? '';
$date = $project['date'] ?? '';
?>
<article class="project-card" data-project-card data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>" data-date="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">
    <h2 class="project-category"><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="project-image" aria-hidden="true"></div>
    <div class="project-copy">
        <p class="project-date"><?= $date !== '' ? htmlspecialchars($date, ENT_QUOTES, 'UTF-8') : 'Date not provided' ?></p>
        <h3><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <?php if (!empty($projectCardHref)): ?>
        <a class="project-link" href="<?= htmlspecialchars($projectCardHref, ENT_QUOTES, 'UTF-8') ?>">See all projects</a>
    <?php elseif (!empty($project['url'])): ?>
        <a class="project-link" href="<?= htmlspecialchars($project['url'], ENT_QUOTES, 'UTF-8') ?>">See more</a>
    <?php endif; ?>
</article>