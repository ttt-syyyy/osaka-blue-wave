<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSAKA BLUE WAVE | 大阪の草野球チーム公式サイト</title>
    
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&family=Oswald:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="home">

    <header class="site-header">
        <div class="container">
            <h1 class="site-logo">
                <a href="#">
                    <span class="logo-text-en">OSAKA</span>
                    <span class="logo-text-jp">BLUE WAVE</span>
                </a>
            </h1>
            <nav class="site-nav">
                <ul>
                    <li><a href="#">ホーム</a></li>
                    <li><a href="#news">ニュース</a></li>
                    <li><a href="#member">メンバー</a></li>
                    <li><a href="#result">試合結果</a></li>
                    <li><a href="#" class="btn-join">入部希望</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content">
            <h2 class="hero-title">「最高の一球、最高の仲間。」</h2>
            <p class="hero-subtitle">大阪市内で活動する、大人のためのガチ草野球チーム</p>
            <div class="hero-buttons">
                <a href="#result" class="btn btn-primary">最新の試合結果</a>
                <a href="#member" class="btn btn-secondary">選手一覧</a>
            </div>
        </div>
    </section>
    <?php if ( have_posts() ) : ?>
  <?php while ( have_posts() ) : the_post(); ?>

    <h2><?php the_title(); ?></h2> <div><?php the_content(); ?></div> <?php endwhile; ?>
<?php endif; ?>



    <main class="main-content">
        <div class="container">

        <section id="news" class="section news-section">
                <h3 class="section-title">LATEST NEWS</h3>
                
                <div class="news-list">
                    <?php
                    // ▼▼ ニュース取得の設定 ▼▼
                    $news_args = array(
                        'post_type'      => 'post', // 通常の「投稿」を取得
                        'posts_per_page' => 3,      // 3件だけ表示
                        'orderby'        => 'date', // 日付順
                        'order'          => 'DESC', // 新しい順（DESCending）
                    );
                    $news_query = new WP_Query( $news_args );
                    ?>

                    <?php if ( $news_query->have_posts() ) : ?>
                        <?php while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
                            
                            <article class="news-item">
                                <a href="<?php the_permalink(); ?>"> <div class="news-meta">
                                        <time class="news-date"><?php echo get_the_date('Y.m.d'); ?></time>
                                        
                                        <?php
                                            $categories = get_the_category(); // カテゴリー情報を全部取得
                                            if ( ! empty( $categories ) ) {
                                                // 1つ目のカテゴリー名を表示
                                                echo '<span class="news-category">' . esc_html( $categories[0]->name ) . '</span>';
                                            }
                                        ?>
                                    </div>
                                    
                                    <h4 class="news-item-title"><?php the_title(); ?></h4>
                                </a>
                            </article>
                            <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    
                    <?php else : ?>
                        <p>現在、ニュースはありません。</p>
                    <?php endif; ?>
                </div>
            </section>
            <section id="member" class="section member-section">
                <h3 class="section-title">FEATURED PLAYERS</h3>
                
                <div class="member-grid">
                    <?php
                    // ▼▼ メンバー取得の設定 ▼▼
                    $member_args = array(
                        'post_type'      => 'member', // CPT UIで作ったスラッグ
                        'posts_per_page' => -1,       // 「-1」は「全件表示」という意味
                        'orderby'        => 'menu_order', // 並び順（後で解説）
                        'order'          => 'ASC',
                    );
                    $member_query = new WP_Query( $member_args );
                    ?>

                    <?php if ( $member_query->have_posts() ) : ?>
                        <?php while ( $member_query->have_posts() ) : $member_query->the_post(); ?>

                        <div class="member-card">
                            <div class="member-image">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="https://via.placeholder.com/300x300?text=No+Image" alt="No Image">
                                <?php endif; ?>

                                <span class="member-number">
                                    <?php the_field('member_number'); ?>
                                </span>
                            </div>
                            
                            <div class="member-info">
                                <span class="member-position">
                                    <?php the_field('member_position'); ?>
                                </span>
                                
                                <h4 class="member-name">
                                    <?php the_title(); ?>
                                    <span class="member-name-en">
                                        <?php the_field('member_name_en'); ?>
                                    </span>
                                </h4>
                            </div>
                        </div>

                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p>現在、登録されているメンバーはいません。</p>
                    <?php endif; ?>
                </div>
            </section>

            <section id="result" class="section result-section">
          
                <h3 class="section-title">RECENT MATCH RESULT</h3>
                <div class="result-board">
                <section id="result" class="section result-section">
                <h3 class="section-title">RECENT MATCH RESULT</h3>
                
                <?php
                // ▼▼ システム部分：最新の記事を1件だけ取得する命令 ▼▼
                $args = array(
                    'posts_per_page' => 1, // 1件だけ取得
                );
                $result_query = new WP_Query( $args ); // データベースへの問い合わせ実行
                ?>

                <?php if ( $result_query->have_posts() ) : ?>
                    <?php while ( $result_query->have_posts() ) : $result_query->the_post(); ?>

                    <div class="result-board">
                        <div class="result-date">
                            <?php echo get_the_date('Y.m.d D.'); ?> / <?php the_title(); ?>
                        </div>
                        
                        <div class="result-teams">
                            <div class="team team-home">
                                <span class="team-name">OSAKA BLUE WAVE</span>
                                <span class="team-score">
                                    <?php the_field('home_score'); ?>
                                </span>
                            </div>
                            
                            <div class="result-vs">VS</div>
                            
                            <div class="team team-visitor">
                                <span class="team-score">
                                    <?php the_field('visitor_score'); ?>
                                </span>
                                <span class="team-name">難波ライオンズ</span>
                            </div>
                        </div>

                        <div class="result-meta">
                            <p class="result-summary">
                                <a href="<?php the_permalink(); ?>" style="color:#fff; text-decoration:underline;">
                                    試合詳細を見る &rarr;
                                </a>
                            </p>
                        </div>
                    </div>

                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?> <?php else : ?>
                    <p style="text-align:center;">現在、試合結果はありません。</p>
                <?php endif; ?>

            </section>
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