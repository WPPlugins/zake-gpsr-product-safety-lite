<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Zake_GPSR_Lite {

	public static function boot() {
		$pro = 'gpsr-woocommerce/gpsr-woocommerce.php';
		$network = (array) get_site_option( 'active_sitewide_plugins', array() );
		if ( class_exists( 'GPSR_WOO_Product_Fields', false ) || in_array( $pro, (array) get_option( 'active_plugins', array() ), true ) || isset( $network[ $pro ] ) ) {
			add_action( 'admin_notices', array( __CLASS__, 'pro_notice' ) );
			return;
		}
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( __CLASS__, 'dependency_notice' ) );
			return;
		}
		new self();
	}

	private function __construct() {
		add_filter( 'woocommerce_product_data_tabs', array( $this, 'product_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( $this, 'panel' ) );
		add_action( 'woocommerce_process_product_meta', array( $this, 'save' ) );
		add_action( 'woocommerce_single_product_summary', array( $this, 'render_block' ), 35 );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_menu', array( $this, 'menu' ) );
	}

	private static function fields() {
		return array(
			'manufacturer_name'    => array( 'label' => __( 'Manufacturer name', 'zake-gpsr-product-safety-lite' ), 'type' => 'text' ),
			'manufacturer_address' => array( 'label' => __( 'Manufacturer postal address', 'zake-gpsr-product-safety-lite' ), 'type' => 'textarea' ),
			'manufacturer_email'   => array( 'label' => __( 'Manufacturer email or website', 'zake-gpsr-product-safety-lite' ), 'type' => 'text' ),
			'rp_name'              => array( 'label' => __( 'EU responsible person name', 'zake-gpsr-product-safety-lite' ), 'type' => 'text' ),
			'rp_address'           => array( 'label' => __( 'EU responsible person postal address', 'zake-gpsr-product-safety-lite' ), 'type' => 'textarea' ),
			'rp_email'             => array( 'label' => __( 'EU responsible person email or website', 'zake-gpsr-product-safety-lite' ), 'type' => 'text' ),
			'warnings'             => array( 'label' => __( 'Safety warnings (one per line)', 'zake-gpsr-product-safety-lite' ), 'type' => 'textarea' ),
		);
	}

	public function product_tab( $tabs ) {
		$tabs['zake_gpsr_lite'] = array(
			'label' => __( 'GPSR (EU Safety)', 'zake-gpsr-product-safety-lite' ),
			'target' => 'zake_gpsr_lite_data',
			'priority' => 65,
		);
		return $tabs;
	}

	public function panel() {
		global $post;
		if ( ! $post || 'product' !== $post->post_type || ! current_user_can( 'edit_post', $post->ID ) ) {
			return;
		}
		echo '<div id="zake_gpsr_lite_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		wp_nonce_field( 'zake_gpsr_lite_product_' . $post->ID, 'zake_gpsr_lite_nonce' );
		echo '<p class="form-field">' . esc_html__( 'Lite displays the information entered on this product. Pro shop defaults and display settings are preserved but are not applied by Lite.', 'zake-gpsr-product-safety-lite' ) . '</p>';
		foreach ( self::fields() as $field => $definition ) {
			$args = array( 'id' => '_gpsr_' . $field, 'label' => $definition['label'] );
			if ( 'textarea' === $definition['type'] ) {
				$args['rows'] = 'warnings' === $field ? 4 : 2;
				woocommerce_wp_textarea_input( $args );
			} else {
				woocommerce_wp_text_input( $args );
			}
		}
		echo '</div></div>';
	}

	public function save( $post_id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id )
			|| 'product' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['zake_gpsr_lite_nonce'] ) || ! is_string( $_POST['zake_gpsr_lite_nonce'] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zake_gpsr_lite_nonce'] ) ), 'zake_gpsr_lite_product_' . $post_id ) ) {
			return;
		}
		foreach ( self::fields() as $field => $definition ) {
			$key = '_gpsr_' . $field;
			if ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
				$value = 'textarea' === $definition['type'] ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				update_post_meta( $post_id, $key, $value );
			}
		}
	}

	public static function resolve( $product_id ) {
		$values = array();
		foreach ( self::fields() as $field => $definition ) {
			$value = get_post_meta( $product_id, '_gpsr_' . $field, true );
			$values[ $field ] = is_scalar( $value ) ? (string) $value : '';
		}
		return $values;
	}

	public static function render_html( $product_id ) {
		if ( 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) {
			return '';
		}
		$info = self::resolve( $product_id );
		if ( '' === trim( implode( '', $info ) ) ) {
			return '';
		}
		$html = '<section class="zake-gpsr-lite" aria-label="' . esc_attr__( 'Product safety information', 'zake-gpsr-product-safety-lite' ) . '"><h2>' . esc_html__( 'Product safety information', 'zake-gpsr-product-safety-lite' ) . '</h2><div class="zake-gpsr-lite-grid">';
		foreach ( array( 'manufacturer' => __( 'Manufacturer', 'zake-gpsr-product-safety-lite' ), 'rp' => __( 'EU responsible person', 'zake-gpsr-product-safety-lite' ) ) as $prefix => $label ) {
			if ( '' === trim( $info[ $prefix . '_name' ] . $info[ $prefix . '_address' ] . $info[ $prefix . '_email' ] ) ) {
				continue;
			}
			$html .= '<div><h3>' . esc_html( $label ) . '</h3>';
			foreach ( array( 'name', 'address' ) as $field ) {
				if ( '' !== $info[ $prefix . '_' . $field ] ) {
					$html .= '<p class="zake-gpsr-lite-address">' . esc_html( $info[ $prefix . '_' . $field ] ) . '</p>';
				}
			}
			$contact = $info[ $prefix . '_email' ];
			if ( '' !== $contact ) {
				$html .= '<p>';
				if ( is_email( $contact ) ) {
					$html .= '<a href="mailto:' . esc_attr( $contact ) . '">' . esc_html( $contact ) . '</a>';
				} elseif ( preg_match( '#^https?://#i', $contact ) && esc_url( $contact, array( 'http', 'https' ) ) ) {
					$html .= '<a href="' . esc_url( $contact, array( 'http', 'https' ) ) . '" rel="nofollow noopener">' . esc_html( $contact ) . '</a>';
				} else {
					$html .= esc_html( $contact );
				}
				$html .= '</p>';
			}
			$html .= '</div>';
		}
		$html .= '</div>';
		if ( '' !== trim( $info['warnings'] ) ) {
			$html .= '<div class="zake-gpsr-lite-warnings"><h3>' . esc_html__( 'Safety warnings', 'zake-gpsr-product-safety-lite' ) . '</h3><ul>';
			foreach ( preg_split( '/\r\n|\r|\n/', $info['warnings'] ) as $line ) {
				if ( '' !== trim( $line ) ) {
					$html .= '<li>' . esc_html( trim( $line ) ) . '</li>';
				}
			}
			$html .= '</ul></div>';
		}
		return $html . '</section>';
	}

	public function render_block() {
		global $product;
		if ( $product instanceof WC_Product ) {
			echo wp_kses_post( self::render_html( $product->get_id() ) );
		}
	}

	public function assets() {
		if ( is_product() ) {
			wp_enqueue_style( 'zake-gpsr-product-safety-lite', plugins_url( 'assets/css/gpsr-lite.css', ZAKE_GPSR_LITE_FILE ), array(), ZAKE_GPSR_LITE_VERSION );
		}
	}

	public function menu() {
		add_submenu_page( 'woocommerce', __( 'GPSR Lite', 'zake-gpsr-product-safety-lite' ), __( 'GPSR Lite', 'zake-gpsr-product-safety-lite' ), 'manage_woocommerce', 'zake-gpsr-product-safety-lite', array( $this, 'page' ) );
	}

	public function page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		echo '<div class="wrap"><h1>' . esc_html__( 'GPSR Product Safety – Lite', 'zake-gpsr-product-safety-lite' ) . '</h1>';
		echo '<p>' . esc_html__( 'Edit a WooCommerce product and open its GPSR (EU Safety) tab to enter manufacturer details, EU responsible person details and safety warnings.', 'zake-gpsr-product-safety-lite' ) . '</p>';
		echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'edit.php?post_type=product' ) ) . '">' . esc_html__( 'Edit products', 'zake-gpsr-product-safety-lite' ) . '</a></p>';
		echo '<h2>' . esc_html__( 'Your Pro options are preserved', 'zake-gpsr-product-safety-lite' ) . '</h2><p>' . esc_html__( 'Lite never changes your Pro licence, shop defaults, custom title, display position or structured-data settings. It does not change the per-product choice to use shop defaults. Shared product fields remain available when you switch editions.', 'zake-gpsr-product-safety-lite' ) . '</p>';
		echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'After switching from Pro, products relying only on shop defaults will not show those details in Lite. Enter information on each product or reactivate Pro. Pro shortcodes, custom placement and structured data are not provided by Lite.', 'zake-gpsr-product-safety-lite' ) . '</p></div>';
		echo '<h2>' . esc_html__( 'Available in GPSR Pro', 'zake-gpsr-product-safety-lite' ) . '</h2><ul>';
		foreach ( array( __( 'Shop-wide manufacturer and EU responsible person defaults', 'zake-gpsr-product-safety-lite' ), __( 'Global safety warnings and per-product overrides', 'zake-gpsr-product-safety-lite' ), __( 'Custom title, product tab placement and the [gpsr_info] shortcode', 'zake-gpsr-product-safety-lite' ), __( 'Additional product structured data', 'zake-gpsr-product-safety-lite' ) ) as $feature ) {
			echo '<li>' . esc_html( $feature ) . '</li>';
		}
		echo '</ul><p><a class="button" href="' . esc_url( 'https://www.zake.pro/gpsr-woocommerce/' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Discover GPSR Pro', 'zake-gpsr-product-safety-lite' ) . '</a></p>';
		echo '<p>' . esc_html__( 'This plugin helps display product safety information. It does not verify that the information is complete or provide a legal compliance guarantee.', 'zake-gpsr-product-safety-lite' ) . '</p></div>';
	}

	public static function pro_notice() {
		if ( current_user_can( 'manage_woocommerce' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'GPSR Lite is inactive while GPSR Pro is active. Pro keeps full control of GPSR settings and product output. You can deactivate Lite without losing product data.', 'zake-gpsr-product-safety-lite' ) . '</p></div>';
		}
	}

	public static function dependency_notice() {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'GPSR Product Safety Lite requires WooCommerce to be installed and active.', 'zake-gpsr-product-safety-lite' ) . '</p></div>';
		}
	}
}
