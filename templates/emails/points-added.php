<?php
/**
 * Points added email (HTML).
 *
 * Copy to yourtheme/woocommerce/emails/points-added.php to override.
 *
 * @var string    $first_name         Customer first name, may be empty.
 * @var string    $points             Points added, formatted.
 * @var int       $points_count       Points added.
 * @var string    $points_value       Redemption value, e.g. "$15". Empty when points cannot be redeemed.
 * @var string    $balance            New balance, formatted.
 * @var string    $reason             Reason typed by staff, may be empty.
 * @var bool      $can_redeem         Whether points can be used at checkout.
 * @var string    $email_heading      Heading.
 * @var string    $additional_content Text from the email's settings.
 * @var \WC_Email $email              Email object.
 *
 * @package WCLR
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<p>
<?php
if ( '' !== $first_name ) {
    /* translators: %s: customer first name */
    printf( esc_html__( 'Hi %s,', 'wc-loyalty-rewards' ), esc_html( $first_name ) );
} else {
    esc_html_e( 'Hi there,', 'wc-loyalty-rewards' );
}
?>
</p>
<p>
<?php
if ( '' !== $points_value ) {
    /* translators: 1: points added, 2: their value at checkout */
    echo wp_kses_post( sprintf( _n( "We've added <strong>%1\$s point</strong> (%2\$s) to your account.", "We've added <strong>%1\$s points</strong> (%2\$s) to your account.", $points_count, 'wc-loyalty-rewards' ), esc_html( $points ), esc_html( $points_value ) ) );
} else {
    /* translators: %s: points added */
    echo wp_kses_post( sprintf( _n( "We've added <strong>%s point</strong> to your account.", "We've added <strong>%s points</strong> to your account.", $points_count, 'wc-loyalty-rewards' ), esc_html( $points ) ) );
}
?>
</p>
<?php if ( '' !== $reason ) : ?>
<p>
    <?php
    /* translators: %s: reason typed by staff */
    printf( esc_html__( 'Reason: %s', 'wc-loyalty-rewards' ), esc_html( $reason ) );
    ?>
</p>
<?php endif; ?>
<p>
<?php
/* translators: %s: points balance */
echo wp_kses_post( sprintf( __( 'Your new balance is <strong>%s points</strong>.', 'wc-loyalty-rewards' ), esc_html( $balance ) ) );
if ( $can_redeem ) {
    echo ' ' . esc_html__( 'You can use them at checkout.', 'wc-loyalty-rewards' );
}
?>
</p>
<?php
if ( $additional_content ) {
    echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
