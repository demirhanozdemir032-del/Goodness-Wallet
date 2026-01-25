<?php
/**
 * The template for displaying all pages
 */

get_header();
?>

<main class="py-16 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <?php while (have_posts()):
            the_post(); ?>

            <header class="mb-10 text-center">
                <h1 class="font-display text-4xl font-bold text-slate-900">
                    <?php the_title(); ?>
                </h1>
            </header>

            <article class="prose prose-lg prose-slate mx-auto">
                <?php the_content(); ?>
            </article>

        <?php endwhile; ?>

    </div>
</main>

<?php
get_footer();
