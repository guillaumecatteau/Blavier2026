<?php get_header(); ?>
<body>
    <header>
        <h1 class="siteTitle">Article - <?php the_title(); ?></h1>
    </header>

    <main>
        <?php
        the_content()
        ?>
    </main>
</body>
<?php get_footer(); ?>*