<?php

namespace WCLR\Services;

use WCLR\Emails\Points_Added_Email;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's emails with WooCommerce and sends them.
 */
class Email_Service {

    private const POINTS_ADDED = 'WCLR_Points_Added_Email';

    public function register(): void {
        add_filter( 'woocommerce_email_classes', [ $this, 'add_email_classes' ] );
    }

    /**
     * @param array<string, \WC_Email> $emails WooCommerce emails.
     * @return array<string, \WC_Email>
     */
    public function add_email_classes( $emails ) {
        $emails[ self::POINTS_ADDED ] = new Points_Added_Email();
        return $emails;
    }

    /**
     * Whether the store has turned the "Points added" email on.
     */
    public function is_points_added_enabled(): bool {
        $email = $this->get_points_added_email();
        return $email && $email->is_enabled();
    }

    /**
     * Tell a customer that staff added points to their account.
     *
     * @return bool Whether the email was handed to the mailer.
     */
    public function send_points_added( int $user_id, int $points, int $balance, string $reason ): bool {
        // The points are already saved, so a broken email must not end in a fatal error
        // page that makes staff add them a second time.
        try {
            $email = $this->get_points_added_email();
            return $email ? $email->trigger( $user_id, $points, $balance, $reason ) : false;
        } catch ( \Throwable $e ) {
            wc_get_logger()->error( sprintf( 'Points added email failed for user %d: %s', $user_id, $e->getMessage() ), [ 'source' => 'wc-loyalty-rewards' ] );
            return false;
        }
    }

    /**
     * Settings screen of the "Points added" email.
     */
    public function get_points_added_settings_url(): string {
        return admin_url( 'admin.php?page=wc-settings&tab=email&section=' . strtolower( self::POINTS_ADDED ) );
    }

    private function get_points_added_email(): ?Points_Added_Email {
        $emails = WC()->mailer()->get_emails();
        $email  = $emails[ self::POINTS_ADDED ] ?? null;
        return $email instanceof Points_Added_Email ? $email : null;
    }
}
