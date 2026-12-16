<?php
/**
 * Points added email (plain text).
 *
 * Copy to yourtheme/woocommerce/emails/plain/points-added.php to override.
 * Same variables as emails/points-added.php.
 *
 * @package WCLR
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text email, tags are stripped.
echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo wp_strip_all_tags( $email_heading );
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

/* translators: %s: customer first name */
echo '' !== $first_name ? sprintf( __( 'Hi %s,', 'wc-loyalty-rewards' ), wp_strip_all_tags( $first_name ) ) : __( 'Hi there,', 'wc-loyalty-rewards' );
echo "\n\n";

if ( '' !== $points_value ) {
    /* translators: 1: points added, 2: their value at checkout */
    echo wp_strip_all_tags( sprintf( _n( "We've added <strong>%1\$s point</strong> (%2\$s) to your account.", "We've added <strong>%1\$s points</strong> (%2\$s) to your account.", $points_count, 'wc-loyalty-rewards' ), $points, $points_value ) );
} else {
    /* translators: %s: points added */
    echo wp_strip_all_tags( sprintf( _n( "We've added <strong>%s point</strong> to your account.", "We've added <strong>%s points</strong> to your account.", $points_count, 'wc-loyalty-rewards' ), $points ) );
}
echo "\n\n";

if ( '' !== $reason ) {
    /* translators: %s: reason typed by staff */
    echo sprintf( __( 'Reason: %s', 'wc-loyalty-rewards' ), wp_strip_all_tags( $reason ) ) . "\n\n";
}

/* translators: %s: points balance */
echo wp_strip_all_tags( sprintf( __( 'Your new balance is <strong>%s points</strong>.', 'wc-loyalty-rewards' ), $balance ) );
if ( $can_redeem ) {
    echo ' ' . __( 'You can use them at checkout.', 'wc-loyalty-rewards' );
}
echo "\n\n----------------------------------------\n\n";

if ( $additional_content ) {
    echo wp_strip_all_tags( wptexturize( $additional_content ) );
    echo "\n\n----------------------------------------\n\n";
}

echo wp_strip_all_tags( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
