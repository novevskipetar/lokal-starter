<?php
/**
 * DEMO plaćanje karticom, samo za prezentaciju klijentima.
 * Banke nema, nijedna kartica se stvarno ne proverava i novac se ne skida.
 * Prihvata samo test brojeve:
 *   4242 4242 4242 4242  → uspešno plaćanje
 *   4000 0000 0000 0002  → kartica odbijena
 * Broj kartice se nigde ne čuva (u porudžbini ostaju samo poslednje 4 cifre).
 * Pre puštanja sajta u rad: WooCommerce → Podešavanja → Plaćanja → isključiti
 * "Plaćanje karticom (DEMO)" i povezati pravi procesor banke.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Tekst na izabranom jeziku: [latinica, engleski]. */
function mp_dc( $lat, $en ) { return 'en' === mp_lang() ? $en : mp_conv( $lat ); }

add_action( 'plugins_loaded', 'mp_demo_card_init', 20 );
add_action( 'after_setup_theme', 'mp_demo_card_init' );
function mp_demo_card_init() {
	if ( class_exists( 'MP_Demo_Card_Gateway' ) || ! class_exists( 'WC_Payment_Gateway' ) ) return;

	class MP_Demo_Card_Gateway extends WC_Payment_Gateway {
		const OK      = '4242424242424242';
		const DECLINE = '4000000000000002';

		public function __construct() {
			$this->id                 = 'mp_demo_card';
			$this->method_title       = 'Plaćanje karticom (DEMO)';
			$this->method_description = 'Samo za prezentaciju: ne naplaćuje ništa. Test kartica 4242 4242 4242 4242 prolazi, 4000 0000 0000 0002 je odbijena. Isključiti pre puštanja sajta u rad.';
			$this->has_fields         = true;
			$this->supports           = array( 'products' );
			$this->init_form_fields();
			$this->init_settings();
			$this->enabled = $this->get_option( 'enabled', 'yes' );
			$this->title   = mp_dc( 'Platna kartica', 'Payment card' );
			$this->description = '';
			add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		}

		public function init_form_fields() {
			$this->form_fields = array(
				'enabled' => array( 'title' => 'Uključeno', 'type' => 'checkbox', 'label' => 'Prikaži demo plaćanje karticom na naplati', 'default' => 'yes' ),
			);
		}

		public function get_icon() {
			return '<span class="mp-cards" aria-hidden="true"><b>VISA</b><b>Mastercard</b><b>DinaCard</b></span>';
		}

		public function payment_fields() {
			?>
			<div class="mp-card-form">
				<p class="mp-demo-note"><strong><?php echo esc_html( mp_dc( 'Demo plaćanje', 'Demo payment' ) ); ?>:</strong>
				<?php echo esc_html( mp_dc( 'ništa se ne naplaćuje. Upiši test karticu 4242 4242 4242 4242, bilo koji budući datum i bilo koji CVC.', 'nothing is charged. Use the test card 4242 4242 4242 4242, any future date and any CVC.' ) ); ?></p>
				<p class="form-row form-row-wide"><label for="mp-cc-name"><?php echo esc_html( mp_dc( 'Ime na kartici', 'Name on card' ) ); ?> <span class="required">*</span></label>
				<input id="mp-cc-name" name="mp_cc_name" class="input-text" type="text" autocomplete="off" spellcheck="false"></p>
				<p class="form-row form-row-wide"><label for="mp-cc-number"><?php echo esc_html( mp_dc( 'Broj kartice', 'Card number' ) ); ?> <span class="required">*</span></label>
				<input id="mp-cc-number" name="mp_cc_number" class="input-text" type="text" inputmode="numeric" autocomplete="off" placeholder="4242 4242 4242 4242" maxlength="23"></p>
				<p class="form-row form-row-first"><label for="mp-cc-exp"><?php echo esc_html( mp_dc( 'Važi do (MM/GG)', 'Expiry (MM/YY)' ) ); ?> <span class="required">*</span></label>
				<input id="mp-cc-exp" name="mp_cc_exp" class="input-text" type="text" inputmode="numeric" autocomplete="off" placeholder="12/28" maxlength="5"></p>
				<p class="form-row form-row-last"><label for="mp-cc-cvc">CVC <span class="required">*</span></label>
				<input id="mp-cc-cvc" name="mp_cc_cvc" class="input-text" type="text" inputmode="numeric" autocomplete="off" placeholder="123" maxlength="4"></p>
				<div class="clear"></div>
			</div>
			<?php
		}

		private static function num() {
			return preg_replace( '/\D/', '', isset( $_POST['mp_cc_number'] ) ? wp_unslash( $_POST['mp_cc_number'] ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification
		}

		public function validate_fields() {
			// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce proverava nonce za naplatu.
			$name = isset( $_POST['mp_cc_name'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['mp_cc_name'] ) ) ) : '';
			$exp  = isset( $_POST['mp_cc_exp'] ) ? sanitize_text_field( wp_unslash( $_POST['mp_cc_exp'] ) ) : '';
			$cvc  = preg_replace( '/\D/', '', isset( $_POST['mp_cc_cvc'] ) ? wp_unslash( $_POST['mp_cc_cvc'] ) : '' );
			// phpcs:enable
			$num = self::num();
			$ok  = true;
			if ( '' === $name ) { wc_add_notice( mp_dc( 'Upiši ime na kartici.', 'Enter the name on the card.' ), 'error' ); $ok = false; }
			if ( ! in_array( $num, array( self::OK, self::DECLINE ), true ) ) {
				wc_add_notice( mp_dc( 'Ovo je demo plaćanje: upiši test karticu 4242 4242 4242 4242.', 'This is a demo payment: use the test card 4242 4242 4242 4242.' ), 'error' );
				$ok = false;
			}
			if ( ! preg_match( '/^(0[1-9]|1[0-2])\s*\/\s*(\d{2})$/', $exp, $m ) || (int) ( '20' . $m[2] . $m[1] ) < (int) gmdate( 'Ym' ) ) {
				wc_add_notice( mp_dc( 'Upiši ispravan datum važenja kartice (MM/GG).', 'Enter a valid expiry date (MM/YY).' ), 'error' );
				$ok = false;
			}
			if ( strlen( $cvc ) < 3 ) { wc_add_notice( mp_dc( 'Upiši CVC (3 cifre sa poleđine kartice).', 'Enter the CVC (3 digits on the back of the card).' ), 'error' ); $ok = false; }
			return $ok;
		}

		public function process_payment( $order_id ) {
			$order = wc_get_order( $order_id );
			$num   = self::num();
			if ( self::DECLINE === $num ) {
				$order->update_status( 'failed', 'DEMO: test kartica odbijena (…0002).' );
				wc_add_notice( mp_dc( 'vi' === mp_cfg( 'address' ) ? 'Banka je odbila karticu. Pokušajte drugom karticom ili izaberite plaćanje pouzećem.' : 'Banka je odbila karticu. Pokušaj drugom karticom ili izaberi plaćanje pouzećem.', 'The bank declined the card. Try another card or choose cash on delivery.' ), 'error' );
				return array( 'result' => 'failure' );
			}
			$order->update_meta_data( '_mp_demo_card_last4', substr( $num, -4 ) );
			$order->payment_complete( 'DEMO-' . strtoupper( wp_generate_password( 10, false ) ) );
			$order->add_order_note( 'DEMO plaćanje karticom (…' . substr( $num, -4 ) . '): ništa nije naplaćeno, porudžbina je samo za prezentaciju.' );
			WC()->cart->empty_cart();
			return array( 'result' => 'success', 'redirect' => $this->get_return_url( $order ) );
		}
	}

	add_filter( 'woocommerce_payment_gateways', function ( $g ) { $g[] = 'MP_Demo_Card_Gateway'; return $g; } );
}
