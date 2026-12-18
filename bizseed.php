<?php
/**
 * Plugin Name: BizSeed Content Generator
 * Description: Creates WooCommerce product categories and products for a chosen business type, in the numbers you set. Persian, Arabic, English and Armenian; Polylang linking; Aurelia Gold gold-price fields; images from Pixabay, free limited AI, or a generated placeholder.
 * Version: 1.3.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: bizseed
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'BIZSEED_DIR', plugin_dir_path( __FILE__ ) );
define( 'BIZSEED_URL', plugin_dir_url( __FILE__ ) );
require_once BIZSEED_DIR . 'presets.php';

/* ---------- Admin labels (Persian when the admin language is Persian) ---------- */
function bizseed_t( $k ) {
	static $fa = null;
	if ( null === $fa ) { $fa = ( 0 === strpos( get_user_locale(), 'fa' ) ); }
	$d = array(
		'title'    => array( 'Content generator', 'تولید دسته‌بندی و محصول' ),
		'business' => array( 'Business type', 'نوع کسب‌وکار' ),
		'custom'   => array( 'Custom (my own categories)', 'سفارشی (دسته‌های خودم)' ),
		'lang'     => array( 'Language of names', 'زبان نام‌ها' ),
		'all'      => array( 'Create in all 4 languages and link translations (needs Polylang)', 'ساخت در هر ۴ زبان و اتصال ترجمه‌ها (نیازمند Polylang)' ),
		'ncats'    => array( 'Number of categories', 'تعداد دسته‌بندی' ),
		'nprods'   => array( 'Number of products', 'تعداد محصول' ),
		'pmin'     => array( 'Minimum price', 'حداقل قیمت' ),
		'pmax'     => array( 'Maximum price', 'حداکثر قیمت' ),
		'gold'     => array( 'Add gold fields (weight, karat, making fee, profit) for automatic pricing', 'افزودن فیلدهای طلا (وزن، عیار، اجرت، سود) برای قیمت‌گذاری خودکار' ),
		'ccats'    => array( 'Your categories, one per line. Optional English search word after | for photos, e.g. Rings | gold ring', 'دسته‌بندی‌های شما، هر خط یکی. برای عکس می‌توانید بعد از | کلمه‌ی جستجوی انگلیسی بنویسید، مثل: انگشتر | gold ring' ),
		'images'   => array( 'Add images. Order: Pixabay photo, then free AI, then a generated placeholder.', 'افزودن تصویر. ترتیب: عکس Pixabay، بعد هوش مصنوعی رایگان، بعد تصویر ساخته‌شده‌ی محلی.' ),
		'pbkey'    => array( 'Pixabay API key (optional, free)', 'کلید API پیکس‌بی (اختیاری، رایگان)' ),
		'pbhelp'   => array( 'Free key from pixabay.com/api/docs. Saved after the first run. Without it, AI or the placeholder is used.', 'کلید رایگان از pixabay.com/api/docs. بعد از اولین اجرا ذخیره می‌شود. بدون آن، هوش مصنوعی یا تصویر محلی استفاده می‌شود.' ),
		'ai'       => array( 'Use free AI image generation when no photo is found (limited)', 'استفاده از تولید تصویر با هوش مصنوعی رایگان وقتی عکسی پیدا نشد (محدود)' ),
		'aimax'    => array( 'Max AI images per run', 'حداکثر تصویر هوش مصنوعی در هر اجرا' ),
		'aitoken'  => array( 'AI service token (optional, only if the service asks for one)', 'توکن سرویس هوش مصنوعی (اختیاری، فقط اگر سرویس بخواهد)' ),
		'source'   => array( 'Data source', 'منبع داده' ),
		'src_builtin' => array( 'Built-in data', 'داده‌ی داخلی افزونه' ),
		'src_service' => array( 'BizFaker web service (preset businesses only)', 'وب‌سرویس BizFaker (فقط کسب‌وکارهای آماده)' ),
		'svcurl'   => array( 'Service URL, e.g. https://faker.example.com', 'آدرس سرویس، مثل https://faker.example.com' ),
		'svckey'   => array( 'Service API key (if the service has one)', 'کلید API سرویس (اگر سرویس کلید دارد)' ),
		'reviews'  => array( 'Reviews per product (0 to 5, service only)', 'تعداد نظر برای هر محصول (۰ تا ۵، فقط با سرویس)' ),
		'test'     => array( 'Test connection', 'تست اتصال' ),
		'gen'      => array( 'Generate', 'ساخت' ),
		'del'      => array( 'Delete everything generated', 'حذف همه‌ی موارد ساخته‌شده' ),
		'existing' => array( 'Generated products currently in the store:', 'محصولات ساخته‌شده‌ی فعلی در فروشگاه:' ),
		'sure'     => array( 'Delete all generated products, categories and images?', 'همه‌ی محصولات، دسته‌ها و تصاویر ساخته‌شده حذف شوند؟' ),
		'cats_done' => array( 'Categories created', 'دسته‌بندی ساخته شد' ),
		'cimgs'    => array( 'Category images', 'تصویر دسته‌ها' ),
		'prods'    => array( 'Products', 'محصول' ),
		'finished' => array( 'Finished.', 'پایان.' ),
		'deleted'  => array( 'Deleted.', 'حذف شد.' ),
		'error'    => array( 'Error', 'خطا' ),
	);
	return isset( $d[ $k ] ) ? $d[ $k ][ $fa ? 1 : 0 ] : $k;
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', bizseed_t( 'title' ), bizseed_t( 'title' ), 'manage_woocommerce', 'bizseed', 'bizseed_page' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( false === strpos( $hook, 'bizseed' ) ) { return; }
	wp_enqueue_script( 'bizseed', BIZSEED_URL . 'assets/admin.js', array(), '1.3.0', true );
	$t = array();
	foreach ( array( 'cats_done', 'cimgs', 'prods', 'finished', 'deleted', 'error', 'sure' ) as $k ) { $t[ $k ] = bizseed_t( $k ); }
	wp_localize_script( 'bizseed', 'BIZSEED', array( 'ajax' => admin_url( 'admin-ajax.php' ), 't' => $t ) );
} );

function bizseed_page() {
	if ( ! class_exists( 'WooCommerce' ) ) { echo '<div class="notice notice-error"><p>WooCommerce is required.</p></div>'; return; }
	$fa    = ( 0 === strpos( get_user_locale(), 'fa' ) ) ? 'fa' : 'en';
	$count = new WP_Query( array( 'post_type' => 'product', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_bizseed', 'lang' => '' ) );
	$pll   = function_exists( 'pll_save_post_translations' );
	?>
	<div class="wrap" <?php echo 'fa' === $fa ? 'dir="rtl"' : ''; ?>>
		<h1><?php echo esc_html( bizseed_t( 'title' ) ); ?></h1>
		<p><?php echo esc_html( bizseed_t( 'existing' ) ); ?> <strong id="bizseed-existing"><?php echo (int) $count->found_posts; ?></strong></p>
		<form id="bizseed-form" onsubmit="return false">
			<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'bizseed' ) ); ?>">
			<table class="form-table" role="presentation">
				<tr><th><label for="bz-business"><?php echo esc_html( bizseed_t( 'business' ) ); ?></label></th><td>
					<select id="bz-business" name="business">
						<?php foreach ( bizseed_presets() as $k => $p ) { printf( '<option value="%s">%s</option>', esc_attr( $k ), esc_html( $p['label'][ $fa ] ) ); } ?>
						<option value="custom"><?php echo esc_html( bizseed_t( 'custom' ) ); ?></option>
					</select></td></tr>
				<tr id="bz-custom-row" style="display:none"><th><label for="bz-ccats"><?php echo esc_html( bizseed_t( 'ccats' ) ); ?></label></th><td><textarea id="bz-ccats" name="custom_cats" rows="6" class="large-text"></textarea></td></tr>
				<tr><th><label for="bz-lang"><?php echo esc_html( bizseed_t( 'lang' ) ); ?></label></th><td>
					<select id="bz-lang" name="lang"><option value="fa">فارسی</option><option value="ar">العربية</option><option value="en">English</option><option value="hy">Հայերեն</option></select>
					<?php if ( $pll ) : ?><p><label><input type="checkbox" name="all_langs" value="1"> <?php echo esc_html( bizseed_t( 'all' ) ); ?></label></p><?php endif; ?>
				</td></tr>
				<tr><th><label for="bz-cats"><?php echo esc_html( bizseed_t( 'ncats' ) ); ?></label></th><td><input id="bz-cats" type="number" min="1" max="200" name="cats" value="7"></td></tr>
				<tr><th><label for="bz-prods"><?php echo esc_html( bizseed_t( 'nprods' ) ); ?></label></th><td><input id="bz-prods" type="number" min="1" max="2000" name="products" value="24"></td></tr>
				<tr><th><?php echo esc_html( bizseed_t( 'pmin' ) ); ?> / <?php echo esc_html( bizseed_t( 'pmax' ) ); ?></th><td><input type="number" min="0" name="min" value="1000000"> &nbsp;–&nbsp; <input type="number" min="0" name="max" value="30000000"></td></tr>
				<tr id="bz-gold-row"><th></th><td><label><input type="checkbox" name="gold" value="1" checked> <?php echo esc_html( bizseed_t( 'gold' ) ); ?></label></td></tr>
				<tr><th></th><td>
					<label><input type="checkbox" name="images" value="1" checked> <?php echo esc_html( bizseed_t( 'images' ) ); ?></label>
					<p><label><?php echo esc_html( bizseed_t( 'pbkey' ) ); ?><br><input type="password" name="pixabay_key" class="regular-text" autocomplete="off" placeholder="<?php echo get_option( 'bizseed_pixabay_key' ) ? '••••••••' : ''; ?>"></label></p>
					<p class="description"><?php echo esc_html( bizseed_t( 'pbhelp' ) ); ?></p>
					<p><label><input type="checkbox" name="ai" value="1" checked> <?php echo esc_html( bizseed_t( 'ai' ) ); ?></label>
					&nbsp; <label><?php echo esc_html( bizseed_t( 'aimax' ) ); ?> <input type="number" min="0" max="200" name="ai_max" value="12" style="width:70px"></label></p>
					<p><label><?php echo esc_html( bizseed_t( 'aitoken' ) ); ?><br><input type="password" name="ai_token" class="regular-text" autocomplete="off" placeholder="<?php echo get_option( 'bizseed_ai_token' ) ? '••••••••' : ''; ?>"></label></p>
				</td></tr>
				<tr><th><label for="bz-source"><?php echo esc_html( bizseed_t( 'source' ) ); ?></label></th><td>
					<select id="bz-source" name="source">
						<option value="builtin"><?php echo esc_html( bizseed_t( 'src_builtin' ) ); ?></option>
						<option value="service"><?php echo esc_html( bizseed_t( 'src_service' ) ); ?></option>
					</select>
					<div id="bz-svc" style="display:none">
						<p><label><?php echo esc_html( bizseed_t( 'svcurl' ) ); ?><br><input type="url" name="svc_url" class="regular-text" value="<?php echo esc_attr( get_option( 'bizseed_svc_url', '' ) ); ?>" dir="ltr"></label></p>
						<p><label><?php echo esc_html( bizseed_t( 'svckey' ) ); ?><br><input type="password" name="svc_key" class="regular-text" autocomplete="off" placeholder="<?php echo get_option( 'bizseed_svc_key' ) ? '••••••••' : ''; ?>"></label></p>
						<p><label><?php echo esc_html( bizseed_t( 'reviews' ) ); ?> <input type="number" min="0" max="5" name="reviews" value="3" style="width:70px"></label>
						&nbsp; <button type="button" class="button" id="bz-test"><?php echo esc_html( bizseed_t( 'test' ) ); ?></button></p>
					</div>
				</td></tr>
			</table>
			<p>
				<button type="button" class="button button-primary" id="bz-gen"><?php echo esc_html( bizseed_t( 'gen' ) ); ?></button>
				<button type="button" class="button" id="bz-del"><?php echo esc_html( bizseed_t( 'del' ) ); ?></button>
			</p>
			<progress id="bizseed-bar" value="0" max="100" style="width:100%;max-width:480px;display:none"></progress>
			<pre id="bizseed-log" style="max-width:480px;white-space:pre-wrap"></pre>
		</form>
	</div>
	<?php
}

/* ---------- Helpers ---------- */
function bizseed_guard() {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_ajax_referer( 'bizseed', 'nonce', false ) ) {
		wp_send_json_error( 'forbidden', 403 );
	}
}

function bizseed_settings() {
	$p    = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification -- checked in bizseed_guard().
	$lang = isset( $p['lang'] ) && in_array( $p['lang'], array( 'fa', 'ar', 'en', 'hy' ), true ) ? $p['lang'] : 'en';
	$biz  = isset( $p['business'] ) ? sanitize_key( $p['business'] ) : 'jewelry';
	$pres = bizseed_presets();
	if ( 'custom' !== $biz && ! isset( $pres[ $biz ] ) ) { $biz = 'jewelry'; }
	$min = max( 0, (int) ( isset( $p['min'] ) ? $p['min'] : 0 ) );
	$max = max( $min, (int) ( isset( $p['max'] ) ? $p['max'] : $min ) );
	$custom   = array();
	$custom_q = array();
	if ( ! empty( $p['custom_cats'] ) ) {
		foreach ( preg_split( '/\r\n|\r|\n/', $p['custom_cats'] ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$name  = sanitize_text_field( $parts[0] );
			if ( '' === $name ) { continue; }
			$custom[]   = $name;
			$custom_q[] = ( isset( $parts[1] ) && '' !== $parts[1] ) ? sanitize_text_field( $parts[1] ) : $name;
		}
	}
	$pb_new = isset( $p['pixabay_key'] ) ? sanitize_text_field( trim( $p['pixabay_key'] ) ) : '';
	$ai_new = isset( $p['ai_token'] ) ? sanitize_text_field( trim( $p['ai_token'] ) ) : '';
	$s = array(
		'business' => $biz, 'lang' => $lang, 'custom' => $custom, 'custom_q' => $custom_q,
		'cats'     => min( 200, max( 1, (int) ( isset( $p['cats'] ) ? $p['cats'] : 1 ) ) ),
		'products' => min( 2000, max( 1, (int) ( isset( $p['products'] ) ? $p['products'] : 1 ) ) ),
		'min' => $min, 'max' => $max, 'gold' => ! empty( $p['gold'] ), 'all' => ! empty( $p['all_langs'] ),
		'images'   => ! empty( $p['images'] ),
		'pb_key'   => $pb_new ? $pb_new : (string) get_option( 'bizseed_pixabay_key', '' ), 'pb_new' => $pb_new,
		'ai'       => ! empty( $p['ai'] ), 'ai_max' => min( 200, max( 0, (int) ( isset( $p['ai_max'] ) ? $p['ai_max'] : 12 ) ) ),
		'ai_token' => $ai_new ? $ai_new : (string) get_option( 'bizseed_ai_token', '' ), 'ai_new' => $ai_new,
	);
	$su_new = isset( $p['svc_url'] ) ? esc_url_raw( trim( $p['svc_url'] ) ) : '';
	$sk_new = isset( $p['svc_key'] ) ? sanitize_text_field( trim( $p['svc_key'] ) ) : '';
	$s['svc_url']  = $su_new ? $su_new : (string) get_option( 'bizseed_svc_url', '' );
	$s['svc_key']  = $sk_new ? $sk_new : (string) get_option( 'bizseed_svc_key', '' );
	$s['svc_new']  = array( $su_new, $sk_new );
	$s['reviews']  = min( 5, max( 0, (int) ( isset( $p['reviews'] ) ? $p['reviews'] : 3 ) ) );
	$s['service']  = ( isset( $p['source'] ) && 'service' === $p['source'] && $s['svc_url'] && 'custom' !== $biz );
	if ( 'custom' === $biz ) { $s['cats'] = max( 1, count( $custom ) ); }
	return $s;
}

function bizseed_langs( $s ) {
	if ( $s['all'] && 'custom' !== $s['business'] && function_exists( 'pll_languages_list' ) ) {
		$have = array_values( array_intersect( array( 'fa', 'ar', 'en', 'hy' ), pll_languages_list() ) );
		if ( $have ) { return $have; }
	}
	return array( $s['lang'] );
}

function bizseed_pll_ok( $lang ) {
	return function_exists( 'pll_set_post_language' ) && function_exists( 'pll_languages_list' ) && in_array( $lang, pll_languages_list(), true );
}

/* ---------- Images: Pixabay photo -> free AI -> generated placeholder ---------- */
function bizseed_img_cached( $key ) {
	$map = get_option( 'bizseed_imgmap', array() );
	if ( ! empty( $map[ $key ] ) && 'attachment' === get_post_type( $map[ $key ] ) ) { return (int) $map[ $key ]; }
	return 0;
}

/** Saves image bytes into the media library and remembers them under $key. */
function bizseed_store_bytes( $bytes, $name, $post_id, $credit, $key ) {
	if ( ! $bytes ) { return 0; }
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $name );
	if ( ! $tmp || false === file_put_contents( $tmp, $bytes ) ) { return 0; }
	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), (int) $post_id, $credit );
	if ( is_wp_error( $id ) ) { @unlink( $tmp ); return 0; } // phpcs:ignore
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => $credit ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $credit );
	update_post_meta( $id, '_bizseed', 1 );
	$map         = get_option( 'bizseed_imgmap', array() );
	$map[ $key ] = $id;
	update_option( 'bizseed_imgmap', $map, false );
	return (int) $id;
}

function bizseed_cat_query( $s, $c ) {
	if ( ! empty( $s['service'] ) ) {
		$q = get_option( 'bizseed_catq', array() );
		return isset( $q[ $c ] ) ? $q[ $c ] : '';
	}
	if ( 'custom' === $s['business'] ) { return isset( $s['custom_q'][ $c ] ) ? $s['custom_q'][ $c ] : ''; }
	$cats = bizseed_presets()[ $s['business'] ]['cats'];
	$keys = array_keys( $cats );
	return $cats[ $keys[ $c % count( $keys ) ] ]['q'];
}

function bizseed_pixabay( $query, $key ) {
	if ( '' === $query || '' === $key ) { return array(); }
	$tk = 'bizseed_pb_' . md5( $query );
	$c  = get_transient( $tk ); // Pixabay requires results to be cached for 24 hours.
	if ( false !== $c ) { return $c; }
	$r = wp_remote_get( add_query_arg( array( 'key' => $key, 'q' => $query, 'image_type' => 'photo', 'per_page' => 30, 'safesearch' => 'true', 'min_width' => 800 ), 'https://pixabay.com/api/' ), array( 'timeout' => 20 ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) { return array(); }
	$j   = json_decode( wp_remote_retrieve_body( $r ), true );
	$out = array();
	foreach ( (array) ( isset( $j['hits'] ) ? $j['hits'] : array() ) as $h ) {
		if ( empty( $h['largeImageURL'] ) ) { continue; }
		$out[] = array( 'id' => 'pb-' . (int) $h['id'], 'url' => $h['largeImageURL'], 'by' => isset( $h['user'] ) ? $h['user'] : '' );
	}
	if ( $out ) { set_transient( $tk, $out, DAY_IN_SECONDS ); }
	return $out;
}

function bizseed_fetch_photo( $photo, $post_id ) {
	$have = bizseed_img_cached( $photo['id'] );
	if ( $have ) { return $have; }
	$r = wp_remote_get( $photo['url'], array( 'timeout' => 40 ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) { return 0; }
	return bizseed_store_bytes( wp_remote_retrieve_body( $r ), $photo['id'] . '.jpg', $post_id, 'Photo by ' . $photo['by'] . ' on Pixabay', $photo['id'] );
}

function bizseed_prompt( $s, $c, $j, $kind ) {
	if ( ! empty( $s['service'] ) ) {
		return 'Studio product photo of ' . bizseed_cat_query( $s, $c ) . ', soft beige background, soft natural light, high detail, no text, no watermark';
	}
	if ( 'custom' === $s['business'] ) {
		return 'Studio product photo of ' . bizseed_cat_query( $s, $c ) . ', clean soft background, high detail, no text, no watermark';
	}
	$P    = bizseed_presets()[ $s['business'] ];
	$keys = array_keys( $P['cats'] );
	$key  = $keys[ $c % count( $keys ) ];
	if ( 'cat' === $kind ) {
		return 'Elegant 18k gold ' . strtolower( $P['cats'][ $key ]['p']['en'] ) . ' jewelry collection, soft beige background, soft natural light, high detail, no text, no watermark';
	}
	return 'Luxury studio product photo of a ' . $P['styles'][ $j % count( $P['styles'] ) ]['en'] . ' ' . strtolower( $P['cats'][ $key ]['s']['en'] ) . ' in 18k gold, soft beige background, soft natural light, high detail, no text, no watermark';
}

/** Free, limited AI image (Pollinations by default; change the endpoint with the bizseed_ai_url filter). Stops for 5 minutes after any failure. */
function bizseed_ai_image( $s, $c, $j, $kind, $post_id ) {
	if ( ! $s['ai'] || get_transient( 'bizseed_ai_off' ) ) { return 0; }
	$used = (int) get_transient( 'bizseed_ai_used' );
	if ( $used >= $s['ai_max'] ) { return 0; }
	$prompt = bizseed_prompt( $s, $c, $j, $kind );
	$key    = 'ai-' . md5( $prompt );
	$have   = bizseed_img_cached( $key );
	if ( $have ) { return $have; }
	$url     = apply_filters( 'bizseed_ai_url', 'https://gen.pollinations.ai/image/' . rawurlencode( $prompt ) . '?model=flux&width=900&height=900&nologo=true&seed=' . ( $c * 100 + $j ), $prompt );
	$headers = $s['ai_token'] ? array( 'Authorization' => 'Bearer ' . $s['ai_token'] ) : array();
	$r       = wp_remote_get( $url, array( 'timeout' => 60, 'headers' => $headers ) );
	$ct      = is_wp_error( $r ) ? '' : (string) wp_remote_retrieve_header( $r, 'content-type' );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) || 0 !== strpos( $ct, 'image/' ) ) {
		set_transient( 'bizseed_ai_off', 1, 300 );
		return 0;
	}
	$ext = ( false !== strpos( $ct, 'png' ) ) ? 'png' : 'jpg';
	$id  = bizseed_store_bytes( wp_remote_retrieve_body( $r ), $key . '.' . $ext, $post_id, 'AI-generated image', $key );
	if ( $id ) { set_transient( 'bizseed_ai_used', $used + 1, HOUR_IN_SECONDS ); }
	return $id;
}

/** Simple generated placeholder (gold ring on a beige gradient). Only six variants are ever made and then reused. */
function bizseed_local_image( $c, $j, $post_id ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) || ! function_exists( 'imagejpeg' ) ) { return 0; }
	$idx = ( $c + $j ) % 6;
	$key = 'local-' . $idx;
	$have = bizseed_img_cached( $key );
	if ( $have ) { return $have; }
	$tops = array( array( 244, 234, 222 ), array( 236, 220, 200 ), array( 241, 230, 218 ), array( 232, 214, 192 ), array( 246, 238, 228 ), array( 238, 224, 205 ) );
	$t    = $tops[ $idx ];
	$im   = imagecreatetruecolor( 900, 900 );
	for ( $y = 0; $y < 900; $y++ ) {
		$f   = $y / 900;
		$col = imagecolorallocate( $im, (int) ( $t[0] - 40 * $f ), (int) ( $t[1] - 50 * $f ), (int) ( $t[2] - 60 * $f ) );
		imageline( $im, 0, $y, 900, $y, $col );
	}
	$gold  = imagecolorallocate( $im, 168, 130, 78 );
	$mid   = imagecolorallocate( $im, (int) ( $t[0] - 22 ), (int) ( $t[1] - 28 ), (int) ( $t[2] - 34 ) );
	$white = imagecolorallocate( $im, 252, 250, 246 );
	imagefilledellipse( $im, 450, 520, 400, 400, $gold );
	imagefilledellipse( $im, 450, 520, 350, 350, $mid );
	imagefilledellipse( $im, 450, 322, 84, 84, $gold );
	imagefilledellipse( $im, 450, 322, 58, 58, $white );
	ob_start();
	imagejpeg( $im, null, 88 );
	$bytes = ob_get_clean();
	imagedestroy( $im );
	return bizseed_store_bytes( $bytes, 'placeholder-' . $idx . '.jpg', $post_id, 'Generated placeholder', $key );
}

/** Chain: Pixabay photo, then AI (within its cap), then generated placeholder. $kind is 'cat' or 'prod'. */
function bizseed_image_for( $s, $c, $j, $kind, $post_id ) {
	$pool = bizseed_pixabay( bizseed_cat_query( $s, $c ), $s['pb_key'] );
	if ( $pool ) {
		$att = bizseed_fetch_photo( $pool[ $j % count( $pool ) ], $post_id );
		if ( $att ) { return $att; }
	}
	$att = bizseed_ai_image( $s, $c, $j, $kind, $post_id );
	if ( $att ) { return $att; }
	return bizseed_local_image( $c, $j, $post_id );
}

/* ---------- Data plans: built-in data or the BizFaker web service ---------- */
function bizseed_api( $s, $path, $args ) {
	if ( empty( $s['svc_url'] ) ) { return new WP_Error( 'bizseed', 'Service URL is empty.' ); }
	$headers = $s['svc_key'] ? array( 'X-API-Key' => $s['svc_key'] ) : array();
	$r       = wp_remote_get( add_query_arg( $args, untrailingslashit( $s['svc_url'] ) . $path ), array( 'timeout' => 30, 'headers' => $headers ) );
	if ( is_wp_error( $r ) ) { return new WP_Error( 'bizseed', 'Service unreachable: ' . $r->get_error_message() ); }
	$code = (int) wp_remote_retrieve_response_code( $r );
	$j    = json_decode( wp_remote_retrieve_body( $r ), true );
	if ( 200 !== $code || ! is_array( $j ) ) {
		$msg = ( is_array( $j ) && isset( $j['detail'] ) ) ? ( is_string( $j['detail'] ) ? $j['detail'] : wp_json_encode( $j['detail'] ) ) : 'unexpected response';
		return new WP_Error( 'bizseed', "Service error ($code): $msg" );
	}
	return $j;
}

add_action( 'wp_ajax_bizseed_test', function () {
	bizseed_guard();
	$s   = bizseed_settings();
	$res = bizseed_api( $s, '/v1/categories', array( 'count' => 1, 'lang' => 'en' ) );
	if ( is_wp_error( $res ) ) { wp_send_json_error( $res->get_error_message() ); }
	wp_send_json_success( array( 'message' => 'OK' ) );
} );

/** Category plan: index => array( slug, names per language, image query ). */
function bizseed_cat_plan( $s, $langs ) {
	$out = array();
	if ( $s['service'] ) {
		$res = bizseed_api( $s, '/v1/categories', array( 'business' => $s['business'], 'count' => $s['cats'], 'langs' => implode( ',', $langs ) ) );
		if ( is_wp_error( $res ) ) { return $res; }
		foreach ( array_values( (array) $res['items'] ) as $c => $it ) {
			$names = array();
			foreach ( $langs as $l ) {
				if ( ! empty( $it['translations'][ $l ]['name'] ) ) { $names[ $l ] = $it['translations'][ $l ]['name']; }
			}
			$out[ $c ] = array( 'slug' => isset( $it['slug'] ) ? $it['slug'] : '', 'names' => $names, 'q' => isset( $it['image_query'] ) ? $it['image_query'] : '' );
		}
		return $out;
	}
	$pres = bizseed_presets();
	$keys = 'custom' === $s['business'] ? array() : array_keys( $pres[ $s['business'] ]['cats'] );
	for ( $c = 0; $c < $s['cats']; $c++ ) {
		if ( 'custom' === $s['business'] ) {
			$out[ $c ] = array( 'slug' => '', 'names' => array( $langs[0] => $s['custom'][ $c ] ), 'q' => $s['custom_q'][ $c ] );
			continue;
		}
		$key   = $keys[ $c % count( $keys ) ];
		$cycle = intdiv( $c, count( $keys ) );
		$names = array();
		foreach ( $langs as $l ) { $names[ $l ] = $pres[ $s['business'] ]['cats'][ $key ]['p'][ $l ] . ( $cycle ? ' ' . ( $cycle + 1 ) : '' ); }
		$out[ $c ] = array( 'slug' => $key . ( $cycle ? '-' . ( $cycle + 1 ) : '' ), 'names' => $names, 'q' => $pres[ $s['business'] ]['cats'][ $key ]['q'] );
	}
	return $out;
}

/* ---------- 1. Categories ---------- */
add_action( 'wp_ajax_bizseed_cats', function () {
	bizseed_guard();
	$s = bizseed_settings();
	if ( $s['pb_new'] ) { update_option( 'bizseed_pixabay_key', $s['pb_new'], false ); }
	if ( $s['ai_new'] ) { update_option( 'bizseed_ai_token', $s['ai_new'], false ); }
	if ( $s['svc_new'][0] ) { update_option( 'bizseed_svc_url', $s['svc_new'][0], false ); }
	if ( $s['svc_new'][1] ) { update_option( 'bizseed_svc_key', $s['svc_new'][1], false ); }
	delete_transient( 'bizseed_ai_used' );
	delete_transient( 'bizseed_ai_off' );
	$langs = bizseed_langs( $s );
	$plan  = bizseed_cat_plan( $s, $langs );
	if ( is_wp_error( $plan ) ) { wp_send_json_error( $plan->get_error_message() ); }
	$multi = count( $langs ) > 1;
	$map   = array();
	$qs    = array();

	foreach ( $plan as $c => $pc ) {
		$ids = array();
		foreach ( $pc['names'] as $lang => $name ) {
			$slug = $pc['slug'] ? $pc['slug'] . ( ( $multi || 'en' !== $lang ) ? '-' . $lang : '' ) : '';
			$r    = wp_insert_term( $name, 'product_cat', $slug ? array( 'slug' => $slug ) : array() );
			if ( is_wp_error( $r ) ) {
				$tid = (int) $r->get_error_data( 'term_exists' );
				if ( ! $tid ) { continue; }
			} else {
				$tid = (int) $r['term_id'];
				update_term_meta( $tid, '_bizseed', 1 );
				if ( bizseed_pll_ok( $lang ) ) { pll_set_term_language( $tid, $lang ); }
			}
			$ids[ $lang ] = $tid;
		}
		if ( count( $ids ) > 1 && function_exists( 'pll_save_term_translations' ) ) { pll_save_term_translations( $ids ); }
		$map[ $c ] = $ids;
		$qs[ $c ]  = $pc['q'];
	}
	update_option( 'bizseed_catmap', $map, false );
	update_option( 'bizseed_catq', $qs, false );
	wp_send_json_success( array( 'created' => count( $map ) ) );
} );

/* ---------- 1b. Category images (batches) ---------- */
add_action( 'wp_ajax_bizseed_catimgs', function () {
	bizseed_guard();
	@set_time_limit( 180 ); // phpcs:ignore
	$s   = bizseed_settings();
	$off = isset( $_POST['offset'] ) ? max( 0, (int) $_POST['offset'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$map = get_option( 'bizseed_catmap', array() );
	$K   = ( $s['service'] || 'custom' === $s['business'] ) ? 0 : count( bizseed_presets()[ $s['business'] ]['cats'] );
	$end = min( $off + 2, count( $map ) );
	if ( $s['images'] ) {
		for ( $c = $off; $c < $end; $c++ ) {
			if ( empty( $map[ $c ] ) ) { continue; }
			$att = bizseed_image_for( $s, $c, $K ? intdiv( $c, $K ) : $c, 'cat', 0 );
			if ( $att ) { foreach ( $map[ $c ] as $tid ) { update_term_meta( (int) $tid, 'thumbnail_id', $att ); } }
		}
	}
	wp_send_json_success( array( 'done' => $end, 'total' => count( $map ) ) );
} );

/* ---------- 2. Products (batches) ---------- */
/** Built-in product plan, same shape as the service's /v1/products items. */
function bizseed_builtin_plan( $s, $i, $K, $langs ) {
	$c    = $i % $K;
	$j    = intdiv( $i, $K );
	$pres = bizseed_presets();
	$P    = 'custom' === $s['business'] ? null : $pres[ $s['business'] ];
	$keys = $P ? array_keys( $P['cats'] ) : array();
	$price = mt_rand( $s['min'], $s['max'] );
	$mag   = pow( 10, max( 0, strlen( (string) $s['max'] ) - 3 ) );
	$plan  = array( 'index' => $i, 'sku' => '', 'category_index' => $c, 'price' => max( 0, (int) ( round( $price / $mag ) * $mag ) ), 'gold' => null, 'translations' => array() );
	foreach ( $langs as $lang ) {
		if ( $P ) {
			$key    = $keys[ $c % count( $keys ) ];
			$style  = $P['styles'][ $j % count( $P['styles'] ) ][ $lang ];
			$cycle  = intdiv( $j, count( $P['styles'] ) );
			$noun   = $P['cats'][ $key ]['s'][ $lang ];
			$name   = ( 'en' === $lang ) ? "$style $noun" : "$noun $style";
			$name  .= $cycle ? ' ' . ( $cycle + 1 ) : '';
			$plan['translations'][ $lang ] = array( 'name' => $name, 'short_description' => $P['desc'][ $lang ] );
		} else {
			$plan['translations'][ $lang ] = array( 'name' => $s['custom'][ $c ] . ' ' . ( $j + 1 ), 'short_description' => '' );
		}
	}
	if ( $P ) {
		$w = $P['cats'][ $keys[ $c % count( $keys ) ] ]['w'];
		mt_srand( $i * 7919 ); // same values in every language of one item
		$plan['gold'] = array( 'weight' => mt_rand( (int) ( $w[0] * 10 ), (int) ( $w[1] * 10 ) ) / 10, 'karat' => 18, 'making_percent' => mt_rand( 8, 20 ), 'profit_percent' => mt_rand( 4, 10 ) );
		mt_srand();
	}
	return $plan;
}

/** Creates the product in every language of the plan. Returns array( lang => product id ). */
function bizseed_create_product( $s, $plan, $map ) {
	$K     = count( $map );
	$c     = (int) $plan['category_index'];
	$multi = count( $plan['translations'] ) > 1;
	$ids   = array();
	foreach ( $plan['translations'] as $lang => $tr ) {
		if ( empty( $map[ $c ][ $lang ] ) || empty( $tr['name'] ) ) { continue; }
		$p = new WC_Product_Simple();
		$p->set_name( $tr['name'] );
		$p->set_status( 'publish' );
		$p->set_regular_price( (string) (int) $plan['price'] );
		$p->set_short_description( isset( $tr['short_description'] ) ? $tr['short_description'] : '' );
		$p->set_category_ids( array( (int) $map[ $c ][ $lang ] ) );
		$p->update_meta_data( '_bizseed', '1' );
		if ( ! empty( $plan['sku'] ) ) {
			try { $p->set_sku( $plan['sku'] . ( $multi ? '-' . $lang : '' ) ); } catch ( Exception $e ) { unset( $e ); } // duplicate SKU: skip it
		}
		if ( $s['gold'] && ! empty( $plan['gold'] ) ) {
			$g = $plan['gold'];
			$p->update_meta_data( '_gold_weight', (float) $g['weight'] );
			$p->update_meta_data( '_gold_karat', (string) (int) $g['karat'] );
			$p->update_meta_data( '_gold_making', (float) $g['making_percent'] );
			$p->update_meta_data( '_gold_profit', (float) $g['profit_percent'] );
		}
		$id = $p->save();
		if ( bizseed_pll_ok( $lang ) ) { pll_set_post_language( $id, $lang ); }
		$ids[ $lang ] = $id;
	}
	if ( count( $ids ) > 1 && function_exists( 'pll_save_post_translations' ) ) { pll_save_post_translations( $ids ); }
	if ( $s['images'] && $ids ) {
		$att = bizseed_image_for( $s, $c, intdiv( (int) $plan['index'], max( 1, $K ) ), 'prod', reset( $ids ) );
		if ( $att ) { foreach ( $ids as $pid ) { set_post_thumbnail( $pid, $att ); } }
	}
	return $ids;
}

/** Adds service-generated reviews (WooCommerce product reviews with a star rating) to the given products. */
function bizseed_add_reviews( $s, $lang, $pids, $seed ) {
	$per = (int) $s['reviews'];
	if ( $per < 1 || ! $pids ) { return; }
	$res = bizseed_api( $s, '/v1/reviews', array( 'count' => min( 500, $per * count( $pids ) ), 'lang' => $lang, 'seed' => $seed ) );
	if ( is_wp_error( $res ) ) { return; }
	$items = array_values( (array) $res['items'] );
	$k     = 0;
	foreach ( $pids as $pid ) {
		for ( $n = 0; $n < $per && isset( $items[ $k ] ); $n++, $k++ ) {
			$r  = $items[ $k ];
			$ts = strtotime( isset( $r['date'] ) ? $r['date'] : 'now' );
			wp_insert_comment( array(
				'comment_post_ID'      => $pid,
				'comment_author'       => $r['author'],
				'comment_author_email' => 'demo' . substr( md5( $r['author'] . $pid . $n ), 0, 8 ) . '@example.com',
				'comment_content'      => $r['content'],
				'comment_type'         => 'review',
				'comment_approved'     => 1,
				'comment_date'         => gmdate( 'Y-m-d H:i:s', $ts ? $ts : time() ),
				'comment_meta'         => array( 'rating' => (int) $r['rating'], 'verified' => empty( $r['verified'] ) ? 0 : 1, '_bizseed' => 1 ),
			) );
		}
		if ( class_exists( 'WC_Comments' ) ) { WC_Comments::clear_transients( $pid ); }
	}
}

add_action( 'wp_ajax_bizseed_products', function () {
	bizseed_guard();
	@set_time_limit( 180 ); // phpcs:ignore
	$s     = bizseed_settings();
	$off   = isset( $_POST['offset'] ) ? max( 0, (int) $_POST['offset'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$ai_on = $s['ai'] && ! get_transient( 'bizseed_ai_off' ) && (int) get_transient( 'bizseed_ai_used' ) < $s['ai_max'];
	$step  = $s['images'] ? ( $ai_on ? 1 : 3 ) : 5;
	$end   = min( $off + $step, $s['products'] );
	$map   = get_option( 'bizseed_catmap', array() );
	$langs = bizseed_langs( $s );
	$K     = count( $map );
	if ( ! $K ) { wp_send_json_error( 'No categories found. Run again.' ); }

	if ( $s['service'] ) {
		$res = bizseed_api( $s, '/v1/products', array( 'business' => $s['business'], 'count' => $end - $off, 'offset' => $off, 'categories' => $K, 'langs' => implode( ',', $langs ), 'min' => $s['min'], 'max' => $s['max'], 'seed' => 1 ) );
		if ( is_wp_error( $res ) ) { wp_send_json_error( $res->get_error_message() ); }
		$plans = array_values( (array) $res['items'] );
	} else {
		$plans = array();
		for ( $i = $off; $i < $end; $i++ ) { $plans[] = bizseed_builtin_plan( $s, $i, $K, $langs ); }
	}

	$by_lang = array();
	foreach ( $plans as $plan ) {
		foreach ( bizseed_create_product( $s, $plan, $map ) as $lang => $pid ) { $by_lang[ $lang ][] = $pid; }
	}
	if ( $s['service'] ) {
		$li = 0;
		foreach ( $by_lang as $lang => $pids ) { bizseed_add_reviews( $s, $lang, $pids, $off * 10 + ( ++$li ) ); }
	}
	wp_send_json_success( array( 'done' => $end, 'total' => $s['products'] ) );
} );

/* ---------- 3. Delete generated content ---------- */
add_action( 'wp_ajax_bizseed_delete', function () {
	bizseed_guard();
	$q = new WP_Query( array( 'post_type' => 'product', 'post_status' => 'any', 'posts_per_page' => 30, 'fields' => 'ids', 'meta_key' => '_bizseed', 'lang' => '' ) );
	foreach ( $q->posts as $id ) { wp_delete_post( $id, true ); }
	$left = max( 0, $q->found_posts - count( $q->posts ) );
	if ( 0 === $left ) { // products gone: remove the generated images
		$a = new WP_Query( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 30, 'fields' => 'ids', 'meta_key' => '_bizseed', 'lang' => '' ) );
		foreach ( $a->posts as $id ) { wp_delete_attachment( $id, true ); }
		$left = max( 0, $a->found_posts - count( $a->posts ) );
	}
	if ( 0 === $left ) {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'meta_key' => '_bizseed', 'fields' => 'ids', 'lang' => '' ) );
		if ( ! is_wp_error( $terms ) ) { foreach ( $terms as $t ) { wp_delete_term( $t, 'product_cat' ); } }
		delete_option( 'bizseed_catmap' );
		delete_option( 'bizseed_imgmap' );
	}
	wp_send_json_success( array( 'left' => $left ) );
} );
