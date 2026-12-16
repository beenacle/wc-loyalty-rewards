<?php

namespace WCLR\Emails;

use WCLR\Helpers\Settings_Cache;

defined( 'ABSPATH' ) || exit;

/**
 * Customer email sent when staff add points by hand on the user profile.
 *
 * Extends WC_Email, so it must only be loaded through the WooCommerce mailer
 * (see {@see \WCLR\Services\Email_Service}).
 */
class Points_Added_Email extends \WC_Email {

    /**
     * Data for the email being sent. Null outside a send, which is when
     * WooCommerce previews the email: sample data is used then.
     *
     * @var array<string, mixed>|null
     */
    private ?array $points_data = null;

    public function __construct() {
        $this->id             = 'wclr_points_added';
        $this->customer_email = true;
        $this->title          = __( 'Points added', 'wc-loyalty-rewards' );
        $this->description    = __( 'Sent to a customer when staff add loyalty points on their user profile. Automatic points, deductions and CSV imports never send it.', 'wc-loyalty-rewards' );
        $this->template_base  = WCLR_PLUGIN_DIR . 'templates/';
        $this->template_html  = 'emails/points-added.php';
        $this->template_plain = 'emails/plain/points-added.php';

        $this->set_placeholders( $this->get_sample_data() );

        parent::__construct();
    }

    public function get_default_subject(): string {
        return __( "You've got {points} points", 'wc-loyalty-rewards' );
    }

    public function get_default_heading(): string {
        return __( 'Points added to your account', 'wc-loyalty-rewards' );
    }

    public function get_default_additional_content(): string {
        return '';
    }

    /**
     * Same fields as other WooCommerce emails, but off until the store turns it on.
     */
    public function init_form_fields(): void {
        parent::init_form_fields();
        $this->form_fields['enabled']['default'] = 'no';
    }

    /**
     * Send the email.
     *
     * @param int    $user_id Customer.
     * @param int    $points  Points added.
     * @param int    $balance Balance after the change.
     * @param string $reason  Reason typed by staff, shown to the customer. May be empty.
     * @return bool Whether the email was handed to the mailer.
     */
    public function trigger( int $user_id, int $points, int $balance, string $reason = '' ): bool {
        $user = get_userdata( $user_id );
        if ( ! $user || $points <= 0 ) {
            return false;
        }

        $this->setup_locale();

        $first_name = (string) $user->first_name;
        if ( '' === $first_name ) {
            $first_name = (string) get_user_meta( $user_id, 'billing_first_name', true );
        }

        $this->object    = $user;
        $this->recipient = $user->user_email;
        $this->points_data      = [
            'first_name' => $first_name,
            'points'     => $points,
            'balance'    => $balance,
            'reason'     => trim( $reason ),
        ];
        $this->set_placeholders( $this->points_data );

        try {
            if ( ! $this->is_enabled() || ! $this->get_recipient() ) {
                return false;
            }
            return (bool) $this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
        } finally {
            // Never keep one customer's details for whatever uses this object next.
            $this->points_data = null;
            $this->set_placeholders( $this->get_sample_data() );
            $this->restore_locale();
        }
    }

    public function get_content_html(): string {
        return wc_get_template_html( $this->template_html, $this->get_template_args( false ), '', $this->template_base );
    }

    public function get_content_plain(): string {
        return wc_get_template_html( $this->template_plain, $this->get_template_args( true ), '', $this->template_base );
    }

    /**
     * @return array<string, mixed>
     */
    private function get_template_args( bool $plain_text ): array {
        $data = $this->points_data ?? $this->get_sample_data();

        return [
            'first_name'         => $data['first_name'],
            'points'             => number_format_i18n( $data['points'] ),
            'points_count'       => $data['points'],
            'points_value'       => $this->get_points_value( $data['points'] ),
            'balance'            => number_format_i18n( $data['balance'] ),
            'reason'             => $data['reason'],
            'can_redeem'         => $this->can_redeem(),
            'email_heading'      => $this->get_heading(),
            'additional_content' => $this->get_additional_content(),
            'sent_to_admin'      => false,
            'plain_text'         => $plain_text,
            'email'              => $this,
        ];
    }

    /**
     * @param array<string, mixed> $data Email data.
     */
    private function set_placeholders( array $data ): void {
        $this->placeholders = array_merge(
            $this->placeholders,
            [
                '{first_name}'   => $data['first_name'],
                '{points}'       => number_format_i18n( $data['points'] ),
                '{points_value}' => $this->get_points_value( $data['points'] ),
                '{balance}'      => number_format_i18n( $data['balance'] ),
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function get_sample_data(): array {
        return [
            'first_name' => __( 'Alex', 'wc-loyalty-rewards' ),
            'points'     => 1500,
            'balance'    => 2000,
            'reason'     => __( 'Thank you for your patience', 'wc-loyalty-rewards' ),
        ];
    }

    private function can_redeem(): bool {
        return ! empty( Settings_Cache::get_path( 'redemption.enabled' ) ) && (float) Settings_Cache::get_path( 'redemption.unit_value', 1 ) > 0;
    }

    /**
     * Redemption value of the points as plain text, e.g. "$15". Empty when points
     * cannot be redeemed.
     */
    private function get_points_value( int $points ): string {
        if ( ! $this->can_redeem() ) {
            return '';
        }

        $per_unit = max( 1, (int) Settings_Cache::get_path( 'redemption.points_per_unit', 100 ) );
        $value    = $points / $per_unit * (float) Settings_Cache::get_path( 'redemption.unit_value', 1 );
        $decimals = floor( $value ) === $value ? 0 : wc_get_price_decimals();

        return html_entity_decode( wp_strip_all_tags( wc_price( $value, [ 'decimals' => $decimals ] ) ), ENT_QUOTES, 'UTF-8' );
    }
}
