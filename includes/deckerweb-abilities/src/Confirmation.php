<?php
/** Native review channel. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_1_0;
defined( 'ABSPATH' ) || exit;

/** Renders exact proposal data separately from tool invocation; never registers a confirmation ability. */
final class Confirmation {
	private Runtime $runtime;
	/** @param Runtime $runtime Elected component runtime. @return void No side effects. */
	public function __construct( Runtime $runtime ) { $this->runtime = $runtime; }
	/**
	 * Require a genuine logged-in cookie session and a native admin-post request.
	 * @param string $method Exact permitted HTTP method.
	 * @return bool False for REST, AJAX, XML-RPC, application-password-only and CLI calls.
	 */
	public static function trusted( string $method ): bool {
		return is_admin() && ! wp_doing_ajax() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && ! ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) && ! ( defined( 'WP_CLI' ) && WP_CLI ) && sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) === $method && basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ?? '' ) ) ) === 'admin-post.php' && get_current_user_id() > 0 && wp_validate_auth_cookie( '', 'logged_in' ) === get_current_user_id() && '' !== wp_get_session_token();
	}
	/**
	 * Render a no-script review form through the native administrator endpoint.
	 * @return void Ends the HTTP request with escaped markup and private/no-store headers.
	 */
	public function review(): void {
		if ( ! self::trusted( 'GET' ) ) { $this->respond( new \WP_Error( 'rest_forbidden', $this->runtime->text( '', 'rest_forbidden' ), array( 'status' => 403 ) ) ); return; }
		$id = isset( $_GET['proposal_id'] ) && is_string( $_GET['proposal_id'] ) ? sanitize_text_field( wp_unslash( $_GET['proposal_id'] ) ) : '';
		$r = $this->runtime->review( $id );
		if ( is_wp_error( $r ) ) { $this->respond( $r ); return; }
		$host = $r['binding']['host'];
		if ( 'pending' !== $r['state'] || $r['immutable']['expires'] <= time() ) { $this->respond( new \WP_Error( 'ddwa_confirmation_invalid', $this->runtime->text( $host, 'ddwa_confirmation_invalid' ), array( 'status' => 409 ) ) ); return; }
		$this->headers();
		$view = $r['immutable']['view'];
		wp_enqueue_style( 'ddwa-confirmation-v1', plugins_url( 'assets/confirmation.css', dirname( __DIR__ ) . '/runtime.php' ), array(), Runtime::VERSION );
		ob_start(); wp_print_styles( array( 'ddwa-confirmation-v1' ) ); $styles = ob_get_clean();
		$html = '<h1>' . esc_html( $view['title'] ) . '</h1><p>' . esc_html( $this->runtime->text( $host, 'review_help' ) ) . '</p>';
		$html .= '<table><thead><tr><th scope="col">' . esc_html( $this->runtime->text( $host, 'setting' ) ) . '</th><th scope="col">' . esc_html( $this->runtime->text( $host, 'before' ) ) . '</th><th scope="col">' . esc_html( $this->runtime->text( $host, 'after' ) ) . '</th></tr></thead><tbody>';
		foreach ( $view['changes'] as $change ) { $html .= '<tr><th scope="row">' . esc_html( $change['label'] ) . '</th><td>' . esc_html( $change['before'] ) . '</td><td>' . esc_html( $change['after'] ) . '</td></tr>'; }
		$html .= '</tbody></table>';
		foreach ( array( 'effects', 'warnings' ) as $section ) {
			if ( ! $view[$section] ) { continue; }
			$html .= '<h2>' . esc_html( $this->runtime->text( $host, $section ) ) . '</h2><ul>';
			foreach ( $view[$section] as $line ) { $html .= '<li>' . esc_html( $line ) . '</li>'; } $html .= '</ul>';
		}
		$html .= '<p>' . esc_html( $this->runtime->text( $host, 'website' ) ) . ': ' . esc_html( get_site_url() ) . '<br>' . esc_html( $this->runtime->text( $host, 'expires' ) ) . ': ' . esc_html( wp_date( 'Y-m-d H:i:s T', $r['immutable']['expires'] ) ) . '</p>';

		$html .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="ddwa_confirm_v1"><input type="hidden" name="proposal_id" value="' . esc_attr( $id ) . '"><input type="hidden" name="digest" value="' . esc_attr( $r['digest'] ) . '">';
		$html .= wp_nonce_field( 'ddwa_confirm_' . $id . '_' . $r['digest'], '_wpnonce', false, false );
		$html .= '<p><label><input type="checkbox" name="approve" value="yes" required> ' . esc_html( $this->runtime->text( $host, 'approve' ) ) . '</label></p><p><button type="submit" name="decision" value="confirm">' . esc_html( $this->runtime->text( $host, 'confirm' ) ) . '</button> <button type="submit" name="decision" value="cancel" formnovalidate>' . esc_html( $this->runtime->text( $host, 'cancel' ) ) . '</button></p></form>';
		wp_die( wp_kses( $styles . $html, self::allowed_html() ), esc_html( $this->runtime->text( $host, 'review' ) ), array( 'response' => 200 ) );
	}
	/** @return void Processes only the exact explicit admin form; confirmation never applies the change. */
	public function submit(): void {
		$values = array();
		foreach ( array( 'proposal_id', 'digest', '_wpnonce', 'decision', 'approve' ) as $key ) { $values[$key] = isset( $_POST[$key] ) && is_string( $_POST[$key] ) ? sanitize_text_field( wp_unslash( $_POST[$key] ) ) : ''; }
		if ( ! in_array( $values['decision'], array( 'confirm', 'cancel' ), true ) || 'confirm' === $values['decision'] && 'yes' !== $values['approve'] ) { $this->respond( new \WP_Error( 'rest_forbidden', $this->runtime->text( '', 'rest_forbidden' ), array( 'status' => 403 ) ) ); return; }
		if ( ! self::trusted( 'POST' ) || ! wp_verify_nonce( $values['_wpnonce'], 'ddwa_confirm_' . $values['proposal_id'] . '_' . $values['digest'] ) ) { $this->respond( new \WP_Error( 'rest_forbidden', $this->runtime->text( '', 'rest_forbidden' ), array( 'status' => 403 ) ) ); return; }
		$result = $this->runtime->confirm_from_admin( $values['proposal_id'], $values['digest'], $values['_wpnonce'], 'confirm' === $values['decision'] );
		if ( is_wp_error( $result ) ) { $this->respond( $result ); return; }
		$this->headers();
		$r = $this->runtime->review( $values['proposal_id'] ); $host = is_array( $r ) ? $r['binding']['host'] : '';
		wp_die( esc_html( $this->runtime->text( $host, 'confirm' === $values['decision'] ? 'confirmed' : 'cancelled' ) ), '', array( 'response' => 200 ) );
	}
	/** @return array Exact review markup allowlist; no script, inline style or event handlers. */
	private static function allowed_html(): array {
		return array( 'link' => array( 'rel' => true, 'id' => true, 'href' => true, 'media' => true ), 'h1' => array(), 'h2' => array(), 'p' => array(), 'br' => array(), 'strong' => array(), 'ul' => array(), 'li' => array(),
			'table' => array(), 'thead' => array(), 'tbody' => array(), 'tr' => array(), 'th' => array( 'scope' => true ), 'td' => array(),
			'form' => array( 'method' => true, 'action' => true ), 'label' => array(), 'input' => array( 'type' => true, 'id' => true, 'name' => true, 'value' => true, 'required' => true ),
			'button' => array( 'type' => true, 'name' => true, 'value' => true, 'formnovalidate' => true ) );
	}

	/** @return void Prevents caching and framing of sensitive review pages; no external resources. */
	private function headers(): void { nocache_headers(); if ( ! headers_sent() ) { header( 'X-Frame-Options: DENY' ); header( "Content-Security-Policy: frame-ancestors 'none'; form-action 'self'; base-uri 'none'" ); header( 'Referrer-Policy: no-referrer' ); } }
	/** @param \WP_Error $error Fixed safe error. @return void Ends the request without leaking proposal data. */
	private function respond( \WP_Error $error ): void { $this->headers(); wp_die( esc_html( $error->get_error_message() ), '', array( 'response' => (int) ( $error->get_error_data()['status'] ?? 500 ) ) ); }
}
