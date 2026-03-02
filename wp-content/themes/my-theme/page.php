<?php get_header(); ?> <!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php the_title(); ?> | OSAKA BLUE WAVE</title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=Oswald:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="page-contact">

    <header class="site-header" style="position:relative; background:#fff;">
        <div class="container">
            <h1 class="site-logo">
                <a href="<?php echo home_url(); ?>">
                    <span class="logo-text-en">OSAKA</span>
                    <span class="logo-text-jp">BLUE WAVE</span>
                </a>
            </h1>
            <nav class="site-nav">
                <ul>
                    <li><a href="<?php echo home_url(); ?>">ホーム</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            
            <section class="section">
                <h2 class="section-title"><?php the_title(); ?></h2>
                
                <div class="page-content">
                    <?php
                    // ▼▼ 固定ページの中身（ショートコード）を出力するループ ▼▼
                    if ( have_posts() ) :
                        while ( have_posts() ) : the_post();
                            the_content(); // ★ここでフォームが表示されます
                        endwhile;
                    endif;
                    ?>
                </div>
            </section>

        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p class="footer-copy">&copy; 2024 OSAKA BLUE WAVE Baseball Team. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>