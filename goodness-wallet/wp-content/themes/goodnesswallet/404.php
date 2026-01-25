<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package GoodnessWallet
 */

get_header();
?>

<main class="py-20 lg:py-32 bg-white min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        <div class="mb-8">
            <div class="w-24 h-24 mx-auto bg-gw-cloud rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h1 class="font-display text-6xl lg:text-8xl font-bold text-gw-slate-dark mb-4">404</h1>
            <h2 class="font-display text-2xl lg:text-3xl font-semibold text-slate-700 mb-4">
                Page Not Found
            </h2>
            <p class="text-lg text-gw-slate-light mb-8">
                The page you're looking for doesn't exist or has been moved. Let's get you back on track.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo home_url('/'); ?>"
                class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-gw-sky to-gw-sky-dark text-white font-semibold rounded-2xl hover:shadow-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Go Home</span>
            </a>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"
                class="inline-flex items-center gap-2 px-8 py-4 bg-white border-2 border-gw-sky/20 text-gw-slate font-semibold rounded-2xl hover:border-gw-sky/40 hover:bg-gw-cloud transition-all">
                <svg class="w-5 h-5 text-gw-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Browse Shop</span>
            </a>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-100">
            <p class="text-sm text-gw-slate-light mb-4">Looking for something specific?</p>
            <form role="search" method="get" action="<?php echo home_url('/'); ?>" class="max-w-md mx-auto">
                <div class="relative">
                    <input type="search" name="s" placeholder="Search..."
                        class="w-full px-6 py-4 pr-12 bg-gw-frost border border-slate-200 rounded-2xl text-slate-700 placeholder-gw-slate-light focus:outline-none focus:border-gw-sky focus:ring-2 focus:ring-gw-sky/20 transition-all">
                    <button type="submit"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gw-slate-light hover:text-gw-sky transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>

<?php
get_footer();
