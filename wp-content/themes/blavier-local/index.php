<?php get_header(); ?>
<body>
    <header>
        <h1 class="siteTitle"><?php the_title(); ?></h1>
    </header>
    
    <main>
        <?php
        the_content()
        ?>
    </main>
<?php get_footer(); ?>