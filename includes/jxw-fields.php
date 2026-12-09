<?php
/**
 * Shared JXW field model for butiksside, erhvervsside and foreningsside.
 *
 * @package Dianalund_CPT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'JXW_FIELDS_VERSION' ) ) {
	define( 'JXW_FIELDS_VERSION', '1' );
}

/**
 * Post types that receive the shared field set.
 *
 * @return string[]
 */
function jxw_supported_post_types() {
	return array( 'butiksside', 'erhvervsside', 'foreningsside' );
}

/**
 * Returns whether a post type is in the shared field set.
 *
 * @param string $post_type Post type slug.
 * @return bool
 */
function jxw_is_supported_post_type( $post_type ) {
	return in_array( $post_type, jxw_supported_post_types(), true );
}

/**
 * Legacy meta-key prefix for a CPT.
 *
 * @param string $post_type Post type slug.
 * @return string butik|bizz|fritid or empty.
 */
function jxw_legacy_prefix( $post_type ) {
	$map = array(
		'butiksside'    => 'butik',
		'erhvervsside'  => 'bizz',
		'foreningsside' => 'fritid',
	);

	return isset( $map[ $post_type ] ) ? $map[ $post_type ] : '';
}

/**
 * Field definitions for register_post_meta and helpers.
 *
 * @return array<string, array<string, mixed>>
 */
function jxw_field_definitions() {
	return array(
		'jxw_name'            => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_text',
			'legacy_suffix'  => 'payed_name',
			'description'    => 'Offentligt navn',
		),
		'jxw_street'          => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_text',
			'legacy_suffix'  => 'payed_adress',
			'description'    => 'Gade og husnummer',
		),
		'jxw_postal'          => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_postal',
			'legacy_suffix'  => 'payed_postal',
			'description'    => 'Postnummer, 4 cifre',
		),
		'jxw_city'            => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_text',
			'legacy_suffix'  => 'payed_city',
			'description'    => 'By',
		),
		'jxw_phone'           => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_phone',
			'legacy_suffix'  => 'payed_phone',
			'description'    => 'Telefon',
		),
		'jxw_email'           => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_email_field',
			'legacy_suffix'  => 'payed_mail',
			'description'    => 'E-mail',
		),
		'jxw_web'             => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_url_field',
			'legacy_suffix'  => 'payed_web',
			'description'    => 'Hjemmeside',
		),
		'jxw_facebook'        => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_url_field',
			'legacy_suffix'  => 'payed_fb',
			'description'    => 'Facebook-URL',
		),
		'jxw_instagram'       => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_url_field',
			'legacy_suffix'  => 'payed_insta',
			'description'    => 'Instagram-URL',
		),
		'jxw_hours'           => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_hours',
			'legacy_suffix'  => '',
			'description'    => 'Åbningstider som JSON',
		),
		'jxw_paid'            => array(
			'type'           => 'integer',
			'sanitize'       => 'jxw_sanitize_paid',
			'legacy_suffix'  => '',
			'description'    => 'Indeks i jxw_paid_options for annonceabonnement',
		),
		'jxw_holidays_closed' => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_flag',
			'legacy_suffix'  => '',
			'description'    => 'Lukket på danske helligdage: 1 eller tom',
		),
		'jxw_lat'             => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_lat',
			'legacy_suffix'  => '',
			'description'    => 'Breddegrad',
		),
		'jxw_lng'             => array(
			'type'           => 'string',
			'sanitize'       => 'jxw_sanitize_lng',
			'legacy_suffix'  => '',
			'description'    => 'Længdegrad',
		),
	);
}

/**
 * Normalizes a field argument to a jxw_* meta key.
 *
 * @param string $field Field name or full key.
 * @return string
 */
function jxw_normalize_field_key( $field ) {
	$field = (string) $field;
	if ( 0 !== strpos( $field, 'jxw_' ) ) {
		$field = 'jxw_' . $field;
	}

	return $field;
}

/**
 * Auth callback for registered post meta. Requires edit_post on the object.
 *
 * @param bool   $allowed   Whether allowed.
 * @param string $meta_key  Meta key.
 * @param int    $object_id Post ID.
 * @return bool
 */
function jxw_meta_auth_callback( $allowed, $meta_key, $object_id ) {
	unset( $allowed, $meta_key );

	return current_user_can( 'edit_post', (int) $object_id );
}

/**
 * Registers all shared fields on the three CPTs. Not registered on landingsside.
 *
 * @return void
 */
function jxw_register_post_meta() {
	$definitions = jxw_field_definitions();

	foreach ( jxw_supported_post_types() as $post_type ) {
		foreach ( $definitions as $key => $definition ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'single'            => true,
					'type'              => $definition['type'],
					'description'       => $definition['description'],
					'show_in_rest'      => true,
					'sanitize_callback' => $definition['sanitize'],
					'auth_callback'     => 'jxw_meta_auth_callback',
				)
			);
		}
	}
}
add_action( 'init', 'jxw_register_post_meta' );

/**
 * Whether a stored meta value counts as present.
 *
 * @param mixed $value Meta value.
 * @return bool
 */
function jxw_field_has_value( $value ) {
	if ( is_array( $value ) ) {
		return ! empty( $value );
	}

	return ( null !== $value && false !== $value && '' !== $value );
}

/**
 * Legacy meta key for a new field on a given post type.
 *
 * @param string $post_type Post type.
 * @param string $field_key jxw_* key.
 * @return string Empty when there is no legacy key.
 */
function jxw_legacy_meta_key( $post_type, $field_key ) {
	$field_key = jxw_normalize_field_key( $field_key );
	$prefix    = jxw_legacy_prefix( $post_type );

	if ( 'jxw_hours' === $field_key ) {
		if ( 'butiksside' === $post_type ) {
			return 'butik_aabentider_v2';
		}

		return '';
	}

	if ( 'jxw_paid' === $field_key ) {
		if ( 'butiksside' === $post_type ) {
			return 'butik_payed_payedbutik';
		}
		if ( 'erhvervsside' === $post_type ) {
			return 'bizz_payed_payedbizz';
		}

		return '';
	}

	$definitions = jxw_field_definitions();
	if ( ! isset( $definitions[ $field_key ]['legacy_suffix'] ) ) {
		return '';
	}

	$suffix = $definitions[ $field_key ]['legacy_suffix'];
	if ( '' === $suffix || '' === $prefix ) {
		return '';
	}

	return $prefix . '_' . $suffix;
}

/**
 * Extra HTML hours key used when butik_aabentider_v2 is missing.
 *
 * @param string $post_type Post type.
 * @return string
 */
function jxw_legacy_hours_html_key( $post_type ) {
	if ( 'butiksside' === $post_type ) {
		return 'butik_aabentider';
	}

	return '';
}

/**
 * Reads a shared field. Falls back to the CPT-prefixed legacy key when empty.
 *
 * @param int    $post_id Post ID.
 * @param string $field   Field name (name) or full key (jxw_name).
 * @return string
 */
function jxw_get_field( $post_id, $field ) {
	$post_id = (int) $post_id;
	$key     = jxw_normalize_field_key( $field );
	$value   = get_post_meta( $post_id, $key, true );

	if ( jxw_field_has_value( $value ) ) {
		if ( 'jxw_paid' === $key ) {
			return jxw_paid_resolved_index_string( $post_id, $value );
		}

		return is_string( $value ) ? $value : (string) $value;
	}

	$post_type = get_post_type( $post_id );
	$legacy    = jxw_legacy_meta_key( $post_type, $key );
	$old       = '';

	if ( '' !== $legacy ) {
		$old = get_post_meta( $post_id, $legacy, true );
	}

	if ( 'jxw_hours' === $key && ! jxw_field_has_value( $old ) ) {
		$html_key = jxw_legacy_hours_html_key( $post_type );
		if ( '' !== $html_key ) {
			$old = get_post_meta( $post_id, $html_key, true );
		}
	}

	if ( 'jxw_paid' === $key ) {
		return (string) jxw_paid_index_from_value( $old );
	}

	if ( ! jxw_field_has_value( $old ) ) {
		return '';
	}

	return is_string( $old ) ? $old : (string) $old;
}

/**
 * Whether the post has an ad subscription.
 *
 * Index 0 is no subscription. Every later index is a signed plan.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function jxw_is_paid( $post_id ) {
	return (int) jxw_get_field( (int) $post_id, 'jxw_paid' ) > 0;
}

/**
 * Default subscription labels. Index 0 means no subscription.
 *
 * @return string[]
 */
function jxw_paid_default_options() {
	return array( 'Intet', 'Sølv', 'Guld', 'Platin', 'Anden aftale' );
}

/**
 * Subscription labels edited under Værktøjer → JXW feltmigrering.
 *
 * jxw_paid stores the index into this list.
 *
 * @return string[]
 */
function jxw_paid_options() {
	$stored  = get_option( 'jxw_paid_options', array() );
	$options = jxw_sanitize_paid_options( $stored );
	if ( empty( $options ) ) {
		return jxw_paid_default_options();
	}

	return $options;
}

/**
 * Keeps non-empty labels and their order. Order is the stored index.
 *
 * @param mixed $raw Posted or stored list.
 * @return string[]
 */
function jxw_sanitize_paid_options( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$options = array();
	foreach ( $raw as $label ) {
		if ( ! is_scalar( $label ) ) {
			continue;
		}
		$text = sanitize_text_field( (string) $label );
		if ( function_exists( 'mb_substr' ) ) {
			$text = mb_substr( $text, 0, 80 );
		} else {
			$text = substr( $text, 0, 80 );
		}
		if ( '' === $text ) {
			continue;
		}
		$options[] = $text;
	}

	return $options;
}

/**
 * Maps a label or stored index onto jxw_paid_options.
 *
 * @param mixed $value Raw meta, legacy label, or index.
 * @return int
 */
function jxw_paid_index_from_value( $value ) {
	$options = jxw_paid_options();
	$last    = count( $options ) - 1;
	if ( $last < 0 ) {
		return 0;
	}

	if ( is_bool( $value ) ) {
		return $value ? min( 1, $last ) : 0;
	}

	if ( is_int( $value ) ) {
		return jxw_paid_clamp_index( $value, $last );
	}

	if ( ! is_scalar( $value ) ) {
		return 0;
	}

	$string = trim( (string) $value );
	if ( '' === $string ) {
		return 0;
	}

	if ( preg_match( '/^-?\d+$/', $string ) ) {
		return jxw_paid_clamp_index( (int) $string, $last );
	}

	foreach ( $options as $index => $label ) {
		if ( 0 === strcasecmp( (string) $label, $string ) ) {
			return (int) $index;
		}
	}

	$falsy = array( 'false', 'no', 'off', 'intet' );
	if ( in_array( strtolower( $string ), $falsy, true ) ) {
		return 0;
	}

	return min( 1, $last );
}

/**
 * Keeps an index inside the option list. Unknown indexes are no subscription.
 *
 * @param int $index Candidate index.
 * @param int $last  Last valid index.
 * @return int
 */
function jxw_paid_clamp_index( $index, $last ) {
	$index = (int) $index;
	if ( $index < 0 || $index > (int) $last ) {
		return 0;
	}

	return $index;
}

/**
 * Resolves jxw_paid for display.
 *
 * A stored "1" is the old boolean flag. When the legacy label points at
 * another plan, that plan wins until migration rewrites the index.
 *
 * @param int   $post_id Post ID.
 * @param mixed $stored  Stored jxw_paid.
 * @return string Index as a string, matching the other field readers.
 */
function jxw_paid_resolved_index_string( $post_id, $stored ) {
	$index = jxw_paid_index_from_value( $stored );
	if ( '1' === (string) $stored ) {
		$legacy_index = jxw_paid_legacy_index( $post_id );
		if ( null !== $legacy_index && 1 !== $legacy_index ) {
			$index = $legacy_index;
		}
	}

	return (string) $index;
}

/**
 * Index stored on the CPT-prefixed paid key, when that key has a value.
 *
 * @param int $post_id Post ID.
 * @return int|null Null when the post type has no legacy paid key or it is empty.
 */
function jxw_paid_legacy_index( $post_id ) {
	$post_id   = (int) $post_id;
	$post_type = get_post_type( $post_id );
	$legacy    = jxw_legacy_meta_key( is_string( $post_type ) ? $post_type : '', 'jxw_paid' );
	if ( '' === $legacy ) {
		return null;
	}

	$old = get_post_meta( $post_id, $legacy, true );
	if ( ! jxw_field_has_value( $old ) ) {
		return null;
	}

	return jxw_paid_index_from_value( $old );
}

/**
 * Label for the post's subscription index.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function jxw_paid_label( $post_id ) {
	$options = jxw_paid_options();
	$index   = (int) jxw_get_field( (int) $post_id, 'jxw_paid' );
	if ( isset( $options[ $index ] ) ) {
		return $options[ $index ];
	}

	return isset( $options[0] ) ? $options[0] : '';
}

/**
 * Normalizes a paid value to its option index.
 *
 * @param mixed $value Stored value.
 * @return int
 */
function jxw_normalize_paid_value( $value ) {
	return jxw_paid_index_from_value( $value );
}

/**
 * Sanitize callbacks.
 */

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_text( $value ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	return sanitize_text_field( (string) $value );
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_postal( $value ) {
	$text = jxw_sanitize_text( $value );
	if ( '' === $text ) {
		return '';
	}

	if ( preg_match( '/\d{4}/', $text, $matches ) ) {
		return $matches[0];
	}

	return '';
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_phone( $value ) {
	$text = jxw_sanitize_text( $value );
	if ( '' === $text ) {
		return '';
	}

	return preg_replace( '/[^0-9 +\-]/', '', $text );
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_email_field( $value ) {
	$text = jxw_sanitize_text( $value );
	if ( '' === $text ) {
		return '';
	}

	$email = sanitize_email( $text );

	return is_email( $email ) ? $email : '';
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_url_field( $value ) {
	$text = jxw_sanitize_text( $value );
	if ( '' === $text ) {
		return '';
	}

	if ( ! preg_match( '#^https?://#i', $text ) ) {
		$text = 'https://' . $text;
	}

	$url = esc_url_raw( $text );

	return $url ? $url : '';
}

/**
 * @param mixed $value Raw value.
 * @return int
 */
function jxw_sanitize_paid( $value ) {
	if ( is_array( $value ) ) {
		return 0;
	}

	return jxw_paid_index_from_value( $value );
}

/**
 * Checkbox-style flag stored as "1" or empty. Used by fields other than jxw_paid.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_flag( $value ) {
	if ( is_bool( $value ) ) {
		return $value ? '1' : '';
	}

	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$string = trim( (string) $value );
	if ( '' === $string ) {
		return '';
	}

	$falsy = array( '0', 'false', 'no', 'off', 'intet' );
	if ( in_array( strtolower( $string ), $falsy, true ) ) {
		return '';
	}

	return '1';
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_lat( $value ) {
	return jxw_sanitize_coordinate( $value, -90, 90 );
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function jxw_sanitize_lng( $value ) {
	return jxw_sanitize_coordinate( $value, -180, 180 );
}

/**
 * @param mixed $value Raw value.
 * @param float $min   Inclusive minimum.
 * @param float $max   Inclusive maximum.
 * @return string
 */
function jxw_sanitize_coordinate( $value, $min, $max ) {
	$text = jxw_sanitize_text( $value );
	if ( '' === $text ) {
		return '';
	}

	$text = str_replace( ',', '.', $text );
	if ( ! is_numeric( $text ) ) {
		return '';
	}

	$number = (float) $text;
	if ( $number < $min || $number > $max ) {
		return '';
	}

	return $text;
}

/**
 * Sanitizes opening-hours JSON. Full structural validation lives in jxw-hours.php.
 *
 * @param mixed $value Raw JSON or array.
 * @return string JSON string or empty.
 */
function jxw_sanitize_hours( $value ) {
	if ( function_exists( 'jxw_sanitize_hours_payload' ) ) {
		return jxw_sanitize_hours_payload( $value );
	}

	if ( is_array( $value ) ) {
		$encoded = wp_json_encode( $value );

		return is_string( $encoded ) ? $encoded : '';
	}

	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$raw = trim( (string) $value );
	if ( '' === $raw ) {
		return '';
	}

	$decoded = json_decode( $raw, true );
	if ( ! is_array( $decoded ) ) {
		return '';
	}

	$encoded = wp_json_encode( $decoded );

	return is_string( $encoded ) ? $encoded : '';
}

/**
 * Maps a CVR field name to the shared jxw_* key.
 *
 * @param string $cvr_key CVR map key (navn, adresse, …).
 * @return string
 */
function jxw_cvr_to_field_key( $cvr_key ) {
	$map = array(
		'navn'    => 'jxw_name',
		'adresse' => 'jxw_street',
		'postnr'  => 'jxw_postal',
		'by'      => 'jxw_city',
		'telefon' => 'jxw_phone',
		'email'   => 'jxw_email',
		'website' => 'jxw_web',
	);

	return isset( $map[ $cvr_key ] ) ? $map[ $cvr_key ] : '';
}

/**
 * Subscription labels. jxw_paid stores the index into this list.
 *
 * @return string[]
 */
function jxw_subscription_tiers() {
	return jxw_paid_options();
}

/**
 * Contact field labels for a post type.
 *
 * @param string $post_type Post type.
 * @return array<string, string>
 */
function jxw_contact_field_labels( $post_type ) {
	$name = __( 'Navn', 'dianalund_txtdomain' );
	if ( 'butiksside' === $post_type ) {
		$name = __( 'Butiksnavn', 'dianalund_txtdomain' );
	} elseif ( 'erhvervsside' === $post_type ) {
		$name = __( 'Virksomhedsnavn', 'dianalund_txtdomain' );
	} elseif ( 'foreningsside' === $post_type ) {
		$name = __( 'Foreningsnavn', 'dianalund_txtdomain' );
	}

	return array(
		'jxw_name'      => $name,
		'jxw_street'    => __( 'Adresse', 'dianalund_txtdomain' ),
		'jxw_postal'    => __( 'Postnr', 'dianalund_txtdomain' ),
		'jxw_city'      => __( 'By', 'dianalund_txtdomain' ),
		'jxw_phone'     => __( 'Telefon', 'dianalund_txtdomain' ),
		'jxw_email'     => __( 'Email', 'dianalund_txtdomain' ),
		'jxw_web'       => __( 'Hjemmeside', 'dianalund_txtdomain' ),
		'jxw_facebook'  => __( 'Facebook', 'dianalund_txtdomain' ),
		'jxw_instagram' => __( 'Instagram', 'dianalund_txtdomain' ),
	);
}

/**
 * Renders shared contact inputs. Saves to jxw_* keys only.
 *
 * @param WP_Post $post Post.
 * @return void
 */
function jxw_render_contact_metabox( $post ) {
	wp_nonce_field( 'jxw_save_meta_' . $post->ID, 'jxw_meta_nonce' );

	$labels = jxw_contact_field_labels( $post->post_type );
	echo '<table class="jxw-contact-fields">';
	foreach ( $labels as $key => $label ) {
		$value = jxw_get_field( $post->ID, $key );
		$input_type = 'jxw_email' === $key ? 'email' : 'text';
		if ( in_array( $key, array( 'jxw_web', 'jxw_facebook', 'jxw_instagram' ), true ) ) {
			$input_type = 'url';
		}
		printf(
			'<tr><td><label for="%1$s">%2$s</label><br /><input type="%3$s" name="%1$s" id="%1$s" value="%4$s" class="widefat" /></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $input_type ),
			esc_attr( $value )
		);
	}

	$block_editor = function_exists( 'use_block_editor_for_post' ) && use_block_editor_for_post( $post );
	if ( ! $block_editor ) {
		$index   = (int) jxw_get_field( $post->ID, 'jxw_paid' );
		$options = jxw_paid_options();
		echo '<tr><td><label for="jxw_paid">' . esc_html__( 'Annonceabonnement', 'dianalund_txtdomain' ) . '</label><br />';
		echo '<select name="jxw_paid" id="jxw_paid">';
		foreach ( $options as $option_index => $option ) {
			printf(
				'<option value="%1$d"%2$s>%3$s</option>',
				(int) $option_index,
				selected( $index, (int) $option_index, false ),
				esc_html( $option )
			);
		}
		echo '</select>';
		echo '<p class="description">' . esc_html__( 'Indeks 0 er intet abonnement. Listen redigeres under Værktøjer → JXW feltmigrering → Abonnementer.', 'dianalund_txtdomain' ) . '</p>';
		echo '</td></tr>';
	}

	echo '</table>';
}

/**
 * Saves shared contact fields from the metabox. Old mapped keys are not written.
 * jxw_paid stores the subscription index. The legacy label is synced from that index.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @return void
 */
function jxw_save_shared_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $post->post_type ) || ! jxw_is_supported_post_type( $post->post_type ) ) {
		return;
	}

	if ( ! isset( $_POST['jxw_meta_nonce'] ) ) {
		return;
	}

	$posted = wp_unslash( $_POST );
	$nonce  = isset( $posted['jxw_meta_nonce'] ) ? $posted['jxw_meta_nonce'] : '';
	if ( ! wp_verify_nonce( $nonce, 'jxw_save_meta_' . $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$map = array(
		'jxw_name'      => 'jxw_sanitize_text',
		'jxw_street'    => 'jxw_sanitize_text',
		'jxw_postal'    => 'jxw_sanitize_postal',
		'jxw_city'      => 'jxw_sanitize_text',
		'jxw_phone'     => 'jxw_sanitize_phone',
		'jxw_email'     => 'jxw_sanitize_email_field',
		'jxw_web'       => 'jxw_sanitize_url_field',
		'jxw_facebook'  => 'jxw_sanitize_url_field',
		'jxw_instagram' => 'jxw_sanitize_url_field',
	);

	foreach ( $map as $key => $callback ) {
		if ( ! isset( $posted[ $key ] ) ) {
			continue;
		}
		update_post_meta( $post_id, $key, call_user_func( $callback, $posted[ $key ] ) );
	}

	if ( isset( $posted['jxw_paid'] ) && ! is_array( $posted['jxw_paid'] ) ) {
		update_post_meta( $post_id, 'jxw_paid', jxw_sanitize_paid( $posted['jxw_paid'] ) );
	} elseif ( isset( $posted['jxw_subscription'] ) && ! is_array( $posted['jxw_subscription'] ) ) {
		update_post_meta( $post_id, 'jxw_paid', jxw_paid_index_from_value( sanitize_text_field( $posted['jxw_subscription'] ) ) );
	}

	if ( 'butiksside' === $post->post_type ) {
		jxw_save_hours_from_request( $post_id );
	}
}
add_action( 'save_post', 'jxw_save_shared_meta', 20, 2 );

/**
 * Copies the chosen subscription label onto the legacy paid key.
 *
 * Templates and list sorting still read that label. Migration sets
 * jxw_skip_paid_legacy_sync so a copy never rewrites the old key.
 *
 * @param int    $meta_id    Meta row ID.
 * @param int    $post_id    Post ID.
 * @param string $meta_key   Meta key.
 * @param mixed  $meta_value Stored index.
 * @return void
 */
function jxw_sync_legacy_paid_label( $meta_id, $post_id, $meta_key, $meta_value ) {
	unset( $meta_id );

	if ( 'jxw_paid' !== $meta_key || ! empty( $GLOBALS['jxw_skip_paid_legacy_sync'] ) ) {
		return;
	}

	if ( ! is_scalar( $meta_value ) ) {
		return;
	}

	$post_type = get_post_type( (int) $post_id );
	if ( ! is_string( $post_type ) || ! jxw_is_supported_post_type( $post_type ) ) {
		return;
	}

	$legacy = jxw_legacy_meta_key( $post_type, 'jxw_paid' );
	if ( '' === $legacy ) {
		return;
	}

	$index   = jxw_paid_index_from_value( $meta_value );
	$options = jxw_paid_options();
	$label   = isset( $options[ $index ] ) ? $options[ $index ] : '';
	$current = get_post_meta( (int) $post_id, $legacy, true );
	if ( (string) $current === $label ) {
		return;
	}

	update_post_meta( (int) $post_id, $legacy, $label );
}
add_action( 'added_post_meta', 'jxw_sync_legacy_paid_label', 10, 4 );
add_action( 'updated_post_meta', 'jxw_sync_legacy_paid_label', 10, 4 );

/**
 * Sidebar dropdown in the block editor. Classic editor keeps the metabox select.
 *
 * @return void
 */
function jxw_enqueue_paid_editor_assets() {
	if ( ! function_exists( 'get_current_screen' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! jxw_is_supported_post_type( $screen->post_type ) ) {
		return;
	}

	$edited  = get_post();
	$post_id = ( $edited instanceof WP_Post ) ? (int) $edited->ID : 0;
	if ( ! $post_id && isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$post_id = absint( wp_unslash( $_GET['post'] ) );
	}

	wp_enqueue_script(
		'jxw-paid-editor',
		plugins_url( '../js/jxw-paid-editor.js', __FILE__ ),
		array( 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data' ),
		JXW_FIELDS_VERSION,
		true
	);
	wp_localize_script(
		'jxw-paid-editor',
		'jxwPaidEditor',
		array(
			'options'       => jxw_paid_options(),
			'postTypes'     => jxw_supported_post_types(),
			'resolvedIndex' => $post_id ? (int) jxw_get_field( $post_id, 'jxw_paid' ) : 0,
			'title'         => __( 'Annonceabonnement', 'dianalund_txtdomain' ),
			'label'         => __( 'Annonceabonnement', 'dianalund_txtdomain' ),
			'help'          => __( 'Indeks 0 er intet abonnement. Listen redigeres under Værktøjer → JXW feltmigrering → Abonnementer.', 'dianalund_txtdomain' ),
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'jxw_enqueue_paid_editor_assets' );
