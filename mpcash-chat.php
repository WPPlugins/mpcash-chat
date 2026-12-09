<?php
/**
 * Plugin Name:       MPCash Chat
 * Plugin URI:        https://wordpress.org/plugins/mpcash-chat/
 * Description:       Adds the MPCash Chat live chat widget to your WordPress site. Paste your widget key and the chat bubble appears on every page.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            MPCash
 * Author URI:        https://maximumpublicash.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mpcash-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MPCASH_CHAT_VERSION', '1.0.0' );
define( 'MPCASH_CHAT_SCRIPT', 'https://search.maximumpublicash.com/chat-api/chat.js' );
define( 'MPCASH_CHAT_OPTION', 'mpcash_chat_key' );

/**
 * Returns the saved widget key, or an empty string if it is missing or invalid.
 */
function mpcash_chat_get_key() {
	$key = (string) get_option( MPCASH_CHAT_OPTION, '' );
	return preg_match( '/^[A-Za-z0-9]{32}$/', $key ) ? $key : '';
}

/**
 * Settings: one field, the widget key.
 */
function mpcash_chat_register_settings() {
	register_setting(
		'mpcash_chat',
		MPCASH_CHAT_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'mpcash_chat_sanitize_key',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'mpcash_chat_register_settings' );

function mpcash_chat_sanitize_key( $value ) {
	$value = trim( sanitize_text_field( (string) $value ) );
	if ( '' === $value ) {
		return '';
	}
	if ( ! preg_match( '/^[A-Za-z0-9]{32}$/', $value ) ) {
		add_settings_error(
			MPCASH_CHAT_OPTION,
			'mpcash_chat_invalid_key',
			__( 'The widget key must contain exactly 32 letters or digits.', 'mpcash-chat' )
		);
		return (string) get_option( MPCASH_CHAT_OPTION, '' );
	}
	return $value;
}

function mpcash_chat_add_menu() {
	add_options_page(
		__( 'MPCash Chat', 'mpcash-chat' ),
		__( 'MPCash Chat', 'mpcash-chat' ),
		'manage_options',
		'mpcash-chat',
		'mpcash_chat_render_settings_page'
	);
}
add_action( 'admin_menu', 'mpcash_chat_add_menu' );

function mpcash_chat_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$key = (string) get_option( MPCASH_CHAT_OPTION, '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MPCash Chat', 'mpcash-chat' ); ?></h1>
		<?php settings_errors( MPCASH_CHAT_OPTION ); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'mpcash_chat' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="mpcash_chat_key"><?php esc_html_e( 'Widget key', 'mpcash-chat' ); ?></label>
					</th>
					<td>
						<input type="text" id="mpcash_chat_key" name="<?php echo esc_attr( MPCASH_CHAT_OPTION ); ?>"
							value="<?php echo esc_attr( $key ); ?>" class="regular-text code" maxlength="32"
							autocomplete="off" spellcheck="false" />
						<p class="description">
							<?php esc_html_e( 'Paste the 32-character key of your MPCash Chat space. Leave empty to hide the chat.', 'mpcash-chat' ); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p>
			<?php if ( mpcash_chat_get_key() ) : ?>
				<strong><?php esc_html_e( 'The chat is active on your site.', 'mpcash-chat' ); ?></strong>
			<?php else : ?>
				<?php esc_html_e( 'The chat is not displayed yet: add your widget key above.', 'mpcash-chat' ); ?>
			<?php endif; ?>
		</p>
	</div>
	<?php
}

/**
 * "Settings" link on the Plugins screen.
 */
function mpcash_chat_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=mpcash-chat' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'mpcash-chat' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mpcash_chat_action_links' );

/**
 * Front end: load the widget script when a valid key is saved.
 */
function mpcash_chat_enqueue() {
	if ( is_admin() || ! mpcash_chat_get_key() ) {
		return;
	}
	wp_enqueue_script( 'mpcash-chat-widget', MPCASH_CHAT_SCRIPT, array(), MPCASH_CHAT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mpcash_chat_enqueue' );

function mpcash_chat_script_tag( $tag, $handle, $src ) {
	if ( 'mpcash-chat-widget' !== $handle ) {
		return $tag;
	}
	$key = mpcash_chat_get_key();
	return sprintf(
		'<script src="%1$s" data-key="%2$s" async></script>' . "\n",
		esc_url( $src ),
		esc_attr( $key )
	);
}
add_filter( 'script_loader_tag', 'mpcash_chat_script_tag', 10, 3 );
