<?php
/**
 * Offer Links → Add-ons: turn each one on, and get the browser extension.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns\Admin;

use BignallOL\Links;
use BignallOLAddOns\App;
use BignallOLAddOns\Settings;

final class AddOnsPage {

	public const SLUG = 'bignall-ol-add-ons';

	public static function init(): void {
		// After Offer Links' own pages, before its Setup Checklist, Help and About.
		add_action( 'admin_menu', array( self::class, 'menu' ), 90 );
		add_filter( 'plugin_action_links_' . plugin_basename( BIGNALL_OL_ADD_ONS_FILE ), array( self::class, 'actionLinks' ) );
	}

	public static function url(): string {
		return admin_url( 'edit.php?post_type=' . Links::POST_TYPE . '&page=' . self::SLUG );
	}

	public static function menu(): void {
		add_submenu_page( 'edit.php?post_type=' . Links::POST_TYPE, __( 'Offer Links Add-ons', 'bignall-offer-links-add-ons' ), __( 'Add-ons', 'bignall-offer-links-add-ons' ), 'manage_options', self::SLUG, array( self::class, 'render' ) );
	}

	/**
	 * @param array<int|string, string> $links Links under the plugin's name on the Plugins screen.
	 * @return array<int|string, string>
	 */
	public static function actionLinks( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'bignall-offer-links-add-ons' ) . '</a>' );
		return $links;
	}

	public static function render(): void {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Offer Links Add-ons', 'bignall-offer-links-add-ons' ); ?></h1>
			<?php settings_errors(); ?>
			<p>
				<?php esc_html_e( 'Extras that save typing when you add links. Read the guide before you turn one on.', 'bignall-offer-links-add-ons' ); ?>
				<?php self::link( App::GUIDE, __( 'Read the guide', 'bignall-offer-links-add-ons' ) ); ?>
			</p>

			<h2><?php esc_html_e( 'Product names', 'bignall-offer-links-add-ons' ); ?></h2>
			<form method="post" action="options.php">
				<?php settings_fields( Settings::GROUP ); ?>
				<table class="form-table" role="presentation">
					<?php foreach ( App::lookups() as $slug => $lookup ) : ?>
						<?php $id = 'bignall-ola-names-' . $slug; ?>
						<tr>
							<th scope="row"><?php echo esc_html( $lookup->label() ); ?></th>
							<td>
								<label for="<?php echo esc_attr( $id ); ?>">
									<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( Settings::OPTION ); ?>[names][]" value="<?php echo esc_attr( $slug ); ?>" aria-describedby="<?php echo esc_attr( $id ); ?>-about" <?php checked( Settings::looksUpNames( $slug ) ); ?> />
									<?php
									/* translators: %s: network */
									echo esc_html( sprintf( __( 'Look up the product’s name when I add a %s link without one', 'bignall-offer-links-add-ons' ), $lookup->label() ) );
									?>
								</label>
								<p class="description" id="<?php echo esc_attr( $id ); ?>-about">
									<?php echo esc_html( $lookup->caution() ); ?>
								</p>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<?php submit_button(); ?>
			</form>

			<h2><?php esc_html_e( 'Browser extension', 'bignall-offer-links-add-ons' ); ?></h2>
			<p><?php esc_html_e( 'Sends the products on your JVZoo Approved Products page to this site as links, with their names, while you’re signed in there. The same JVZoo terms apply. It’s a separate download for Chrome, Edge and Brave.', 'bignall-offer-links-add-ons' ); ?></p>
			<p>
				<?php self::link( App::RELEASES, __( 'Download the extension', 'bignall-offer-links-add-ons' ), 'button' ); ?>
				<?php self::link( App::GUIDE . '#extension', __( 'How to set it up', 'bignall-offer-links-add-ons' ) ); ?>
			</p>
		</div>
		<?php
	}

	/** Print a link that opens in a new tab. */
	private static function link( string $url, string $text, string $css_class = '' ): void {
		printf(
			'<a href="%1$s" class="%2$s" target="_blank" rel="noopener">%3$s<span class="screen-reader-text"> %4$s</span></a> ',
			esc_url( $url ),
			esc_attr( $css_class ),
			esc_html( $text ),
			esc_html__( '(opens in a new tab)', 'bignall-offer-links-add-ons' )
		);
	}
}
