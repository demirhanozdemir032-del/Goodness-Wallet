<?php
/**
 * The main template file
 *
 * @package GoodnessWallet
 */

get_header();
?>

<main class="py-16 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <?php if (have_posts()): ?>

            <header class="mb-14 text-center">
                <h1 class="font-display text-4xl font-bold text-slate-900 mb-4">
                    <?php
                    if (is_home() && !is_front_page()) {
                        single_post_title();
                    } else {
                        _e('Latest News', 'goodnesswallet');
                    }
                    ?>
                </h1>
                <div class="h-1 w-20 bg-gw-sky mx-auto rounded-full"></div>
            </header>

            <div class="grid gap-12">
                <?php
                while (have_posts()):
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('border-b border-slate-100 pb-12 last:border-0'); ?>>
                        <header class="mb-4">
                            <?php
                            if (is_singular()):
                                the_title('<h1 class="text-3xl font-display font-medium text-slate-900 mb-2">', '</h1>');
                            else:
                                the_title('<h2 class="text-2xl font-display font-medium text-slate-900 mb-2"><a href="' . esc_url(get_permalink()) . '" rel="bookmark" class="hover:text-gw-sky transition-colors">', '</a></h2>');
                            endif;
                            ?>
                            <div class="text-sm text-gw-slate-light flex items-center gap-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>
                        </header>

                        <div class="prose prose-slate max-w-none text-gw-slate-light">
                            <?php
                            the_excerpt();
                            ?>
                        </div>

                        <div class="mt-4">
                            <a href="<?php echo esc_url(get_permalink()); ?>"
                                class="inline-flex items-center text-sm font-medium text-gw-sky hover:text-gw-sky-dark transition-colors">
                                Read more
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <div class="mt-12">
                <?php
                the_posts_navigation(array(
                    'prev_text' => '<span class="mr-2">←</span> ' . __('Older posts', 'goodnesswallet'),
                    'next_text' => __('Newer posts', 'goodnesswallet') . ' <span class="ml-2">→</span>',
                ));
                ?>
            </div>

        <?php else: ?>

            <div class="text-center py-20">
                <h2 class="text-2xl font-display font-medium text-slate-900 mb-2">
                    <?php _e('Nothing Found', 'goodnesswallet'); ?></h2>
                <p class="text-gw-slate-light">
                    <?php _e('It seems we can&rsquo;t find what you&rsquo;re looking for.', 'goodnesswallet'); ?></p>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php
get_footer();
