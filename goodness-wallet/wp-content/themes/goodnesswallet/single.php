<?php
/**
 * The template for displaying single posts
 *
 * @package GoodnessWallet
 */

get_header();
?>

<main class="py-16 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <?php while (have_posts()):
            the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="mb-10">
                    <h1 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-4">
                        <?php the_title(); ?>
                    </h1>
                    <div class="text-sm text-gw-slate-light flex flex-wrap items-center gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <?php echo get_the_date(); ?>
                        </span>
                        <?php if (has_category()): ?>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                                <?php the_category(', '); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail()): ?>
                    <div class="mb-10 rounded-2xl overflow-hidden">
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-auto']); ?>
                    </div>
                <?php endif; ?>

                <div class="prose prose-lg prose-slate mx-auto">
                    <?php the_content(); ?>
                </div>

                <footer class="mt-12 pt-8 border-t border-slate-100">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <?php echo get_avatar(get_the_author_meta('ID'), 48, '', '', ['class' => 'rounded-full']); ?>
                            <div>
                                <p class="font-medium text-slate-900"><?php the_author(); ?></p>
                                <p class="text-sm text-gw-slate-light">Author</p>
                            </div>
                        </div>
                        <?php if (has_tag()): ?>
                            <div class="flex flex-wrap gap-2">
                                <?php the_tags('<span class="px-3 py-1 bg-gw-cloud text-gw-slate text-sm rounded-full">', '</span><span class="px-3 py-1 bg-gw-cloud text-gw-slate text-sm rounded-full">', '</span>'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </footer>
            </article>

            <nav class="mt-12 pt-8 border-t border-slate-100">
                <div class="flex flex-wrap justify-between gap-4">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    <?php if ($prev_post): ?>
                        <a href="<?php echo get_permalink($prev_post); ?>"
                            class="flex items-center gap-2 text-gw-slate-light hover:text-gw-sky transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                            </svg>
                            <span>Previous Post</span>
                        </a>
                    <?php endif; ?>
                    <?php if ($next_post): ?>
                        <a href="<?php echo get_permalink($next_post); ?>"
                            class="flex items-center gap-2 text-gw-slate-light hover:text-gw-sky transition-colors ml-auto">
                            <span>Next Post</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

        <?php endwhile; ?>

    </div>
</main>

<?php
get_footer();
