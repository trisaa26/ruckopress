<?php
/**
 * Getting Started
 *
 */

if( ! function_exists( 'flex_fast_food_getting_started_menu' ) ) :
/**
 * Adding Getting Started Page in admin menu
 */
function flex_fast_food_getting_started_menu(){

	add_theme_page(
		__( 'Get Started', 'flex-fast-food' ),
		__( 'Getting Started', 'flex-fast-food' ),
		'manage_options',
		'flex-fast-food-getting-started',
		'flex_fast_food_getting_started_page'
	);
}
endif;
add_action( 'admin_menu', 'flex_fast_food_getting_started_menu' );

if( ! function_exists( 'flex_fast_food_getting_started_admin_scripts' ) ) :
/**
 * Load Getting Started styles in the admin
 */
function flex_fast_food_getting_started_admin_scripts(){
    wp_enqueue_style( 'flex-fast-food-getting-started', get_template_directory_uri() . '/inc/dashboard/css/getting-started.css', false);
    wp_enqueue_script( 'updates' );
    // Admin notice code START
	wp_register_script('flex-fast-food-notice', esc_url(get_stylesheet_directory_uri()) . '/inc/dashboard/js/notice.js', array('jquery'), time(), true);
	wp_enqueue_script('flex-fast-food-notice');
	// Admin notice code END
}
endif;
add_action( 'admin_enqueue_scripts', 'flex_fast_food_getting_started_admin_scripts' );

if( ! function_exists( 'flex_fast_food_getting_started_page' ) ) :
/**
 * Callback function for admin page.
*/
function flex_fast_food_getting_started_page(){ ?>
	<div class="wrap getting-started">
		<h2 class="notices"></h2>
		<div class="flex-dashboard-container">
			<div class="inner-tab-box">
				<?php require get_theme_file_path() . '/inc/dashboard/tabs/start-dashboard.php'; ?>
			</div>
		</div><!-- flex-container -->
	</div><!-- .getting-started -->
	<?php
}
endif;

/**
 * Banner Notice
 */

/**
 * Banner Notice
 */
function flex_fast_food_admin_notice_activation() {

    $flex_fast_food_screen  = get_current_screen();
    global $pagenow;

    if (
        $pagenow === 'themes.php' &&
        isset($_GET['page']) &&
        $_GET['page'] === 'flex-fast-food-getting-started'
    ) {
        return;
    }

    if ( ! $flex_fast_food_screen ) {
        return;
    }
    ?>  
    <div id="flex-fast-food-welcome-notice" class="notice is-dismissible notice-getstarted-flex" data-notice="get-start">
        <div class="inner-notice">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/inc/dashboard/images/responsive-img.png'); ?>" />
            
            <div class="inner-content">
                <h2><?php esc_html_e('🎉 Thank you for activating the ', 'flex-fast-food'); ?><span><?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?></span></h2>
                
                <p><?php esc_html_e('Get started quickly by importing the demo content or explore more powerful options below.', 'flex-fast-food'); ?></p>
                
				<div class="notice-button">
					<a href="javascript:void(0);" id="install-activate-getstarted" class="button admin-button info-button">
						<?php echo __('Import Demo', 'flex-fast-food'); ?>
					</a>

					<script type="text/javascript">
					document.addEventListener('DOMContentLoaded', function () {
						const btn = document.getElementById('install-activate-getstarted');
						if (!btn) return;

						btn.addEventListener('click', function () {
							const button = this;
							const redirectUrl = '<?php echo esc_url(admin_url("admin.php?page=fleximp-template-importer")); ?>';

							jQuery.post(ajaxurl, { action: 'check_flex_import_activation' }, function (response) {

								if (response.success && response.data.active) {
									window.location.href = redirectUrl;
								} else {
									button.textContent = 'Installing & Activating...';

									jQuery.post(ajaxurl, {
										action: 'install_and_activate_flex_import_plugin_lite',
										nonce: '<?php echo wp_create_nonce("install_activate_nonce"); ?>'
									}, function (response) {

										if (response.success) {
											window.location.href = redirectUrl;
										} else {
											alert('Failed to activate the plugin.');
											button.textContent = 'Try Again';
										}

									});
								}

							});
						});
					});
					</script>

					<a href="<?php echo esc_url( FLEX_FAST_FOOD_BUY_NOW ); ?>" target="_blank" class="button admin-button buy-now-button">
						<?php echo __('Upgrade Pro', 'flex-fast-food'); ?>
					</a>

					<a href="<?php echo esc_url( FLEX_FAST_FOOD_LIVE_DEMO ); ?>" target="_blank" class="button admin-button bundle-button">
						<?php echo __('Live Demo', 'flex-fast-food'); ?>
					</a>

					<a href="<?php echo esc_url( FLEX_FAST_FOOD_DOCUMENTATION ); ?>" target="_blank" class="button admin-button bundle-button">
						<?php echo __('Documentation', 'flex-fast-food'); ?>
					</a>
				</div>

                <p><?php esc_html_e('Build faster. Look better. Go Pro with Flex!', 'flex-fast-food'); ?></p>
            </div>
        </div>
    </div>

    <?php
}


/**
 * Theme Setup
 */
if ( ! function_exists( 'flex_fast_food_admin_notice_setup' ) ) :

function flex_fast_food_admin_notice_setup() {

    if ( is_admin() ) {
        add_action('admin_notices', 'flex_fast_food_admin_notice_activation');
    }
}

endif;

add_action( 'after_setup_theme', 'flex_fast_food_admin_notice_setup' );