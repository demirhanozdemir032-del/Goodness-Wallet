<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextcore
 */

?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e('Hiçbir Şey Bulunamadı', 'nextcore'); ?></h1>
	</header><!-- .page-header -->

	<div class="page-content">
		<?php
		if (is_home() && current_user_can('publish_posts')):

			printf(
				'<p>' . wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__('İlk yazınızı yayınlamaya hazır mısınız? <a href="%1$s">Buradan başlayın</a>.', 'nextcore'),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				) . '</p>',
				esc_url(admin_url('post-new.php'))
			);

		elseif (is_search()):
			?>

			<p><?php esc_html_e('Üzgünüz, arama terimlerinizle eşleşen bir sonuç bulunamadı. Lütfen farklı anahtar kelimelerle tekrar deneyin.', 'nextcore'); ?>
			</p>
			<?php
			get_search_form();

		else:
			?>

			<p><?php esc_html_e('Aradığınızı bulamıyoruz gibi görünüyor. Belki arama yapmak yardımcı olabilir.', 'nextcore'); ?>
			</p>
			<?php
			get_search_form();

		endif;
		?>
	</div><!-- .page-content -->
</section><!-- .no-results -->