<?php
/**
 * Sidebar Sticky AdSense (300x600)
 */
?>
<aside id="secondary" class="widget-area">
	<div class="gambar-sticky-kanan">
		<?php if ( ! ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) ) : ?>
			<ins class="adsbygoogle"
				 style="display:inline-block;width:300px;height:600px"
				 data-ad-client="ca-pub-6030498522100828"
				 data-ad-slot="4696322169"
				 data-full-width-responsive="true"></ins>
			<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
			</script>
		<?php endif; ?>
	</div>
</aside>