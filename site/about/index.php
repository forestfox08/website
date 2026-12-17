<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hi, if you're seeing this then I'd like to welcome you to my portfolio website.">
    <title>JJ // About</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body id="top">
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
        <div id="aboutme">
        <h1>About me</h1>
        <p>Hi, my name is J.J.</p>
        </div>
        <?php require __DIR__ . '/../assets/components/footer.php'; ?>
    </div>
</body>
</html>
