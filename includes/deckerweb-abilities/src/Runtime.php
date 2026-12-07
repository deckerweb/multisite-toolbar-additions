<?php
/** Shared ability execution. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_1_0;
defined( 'ABSPATH' ) || exit;

/** Owns definitions and proposal state machines; the host owns all domain decisions and mutations. */
final class Runtime {
	public const VERSION = '0.1.0';
	private array $hosts = array();
	private array $definitions = array();
	private array $routes = array();
	/** @var array<string, \WP_Ability> Successfully registered objects owned by this runtime. */
	private array $registered = array();
	private array $blocked = array();
	private bool $prepared = false;
	private ?Confirmation $confirmation = null;
	private Store $store;
	/** @return void Initializes a stateless database adapter; performs no query. */
	public function __construct() { $this->store = new Store(); }
	/**
	 * Accept a host contract; duplicate ownership disables that host rather than overwriting it.
	 * @param array $host Validated bootstrap metadata and mandatory access callbacks.
	 * @return bool Whether the host was accepted.
	 */
	public function add_host( array $host ): bool {
		$id = $host['id'] ?? '';
		if ( $this->prepared || ! is_string( $id ) || ! preg_match( '/^[a-z0-9-]{1,80}$/D', $id ) || ( $host['contract'] ?? 0 ) !== 1 ) { return false; }
		if ( isset( $this->hosts[$id] ) || isset( $this->blocked[$id] ) ) { unset( $this->hosts[$id] ); $this->blocked[$id] = true; return false; }
		if ( isset( $host['requires'] ) ) {
			if ( ! is_array( $host['requires'] ) || ! array_is_list( $host['requires'] ) || count( $host['requires'] ) > 3 ) { return false; }
			foreach ( $host['requires'] as $feature ) { if ( ! is_string( $feature ) || ! in_array( $feature, array( 'read', 'preview', 'confirmed-apply' ), true ) ) { return false; } }
		}
		foreach ( array( 'definitions', 'enabled', 'authorize', 'authorize_target', 'translate' ) as $key ) { if ( ! is_callable( $host[$key] ?? null ) ) { return false; } }
		$this->hosts[$id] = $host;
		return true;
	}
	/** @return void Registers only lazy native hooks and the separate cookie-authenticated review channel. */
	public function hooks(): void {
		add_action( 'wp_abilities_api_categories_init', array( $this, 'categories' ) );
		add_action( 'wp_abilities_api_init', array( $this, 'register' ) );
		$confirmation = new Confirmation( $this ); $this->confirmation = $confirmation;
		add_action( 'admin_post_ddwa_review_v1', array( $confirmation, 'review' ) );
		add_action( 'admin_post_ddwa_confirm_v1', array( $confirmation, 'submit' ) );
	}
	/** @return void Removes only this runtime's exact callbacks after an initialization failure. */
	public function detach(): void {
		remove_action( 'wp_abilities_api_categories_init', array( $this, 'categories' ) );
		remove_action( 'wp_abilities_api_init', array( $this, 'register' ) );
		if ( $this->confirmation ) {
			remove_action( 'admin_post_ddwa_review_v1', array( $this->confirmation, 'review' ) );
			remove_action( 'admin_post_ddwa_confirm_v1', array( $this->confirmation, 'submit' ) );
		}
	}

	/** @return void Materializes host definitions at native registry initialization, without storage writes. */
	private function prepare(): void {
		if ( $this->prepared ) { return; } $this->prepared = true;
		foreach ( $this->hosts as $id => $host ) {
			try {
				$definitions = ( $host['definitions'] )();
				if ( ! is_array( $definitions ) || count( $definitions ) > 50 ) { continue; }
				$batch = array(); $names = array();
				foreach ( $definitions as $name => $d ) {
					if ( ! is_string( $name ) || ! preg_match( '~^' . preg_quote( $id, '~' ) . '/[a-z0-9-]{1,100}$~D', $name ) || ! is_array( $d ) || ! $this->valid_definition( $d ) ) { throw new \InvalidArgumentException( 'definition' ); }
					$routes = 'write' === $d['mode'] ? array( $name, $name . '-apply', $name . '-result' ) : array( $name );
					foreach ( $routes as $route ) { if ( isset( $names[$route] ) || isset( $this->routes[$route] ) ) { throw new \InvalidArgumentException( 'duplicate' ); } $names[$route] = $name; }
					$batch[$name] = $d + array( 'host' => $id );
				}
				$this->definitions += $batch; $this->routes += $names;
			} catch ( \Throwable $error ) { $this->blocked[$id] = true; }
		}
	}
	/**
	 * Validate callbacks and explicit exposure before native registration.
	 * @param array $d Host definition.
	 * @return bool Whether the supported contract is complete.
	 */
	private function valid_definition( array $d ): bool {
		if ( ! in_array( $d['mode'] ?? '', array( 'read', 'preview', 'write' ), true ) || ! is_string( $d['label'] ?? null ) || ! is_string( $d['description'] ?? null ) || ! is_array( $d['input_schema'] ?? null ) || ! is_array( $d['output_schema'] ?? null ) || ! is_callable( $d['resolve'] ?? null ) || ! is_bool( $d['rest'] ?? null ) || ! is_bool( $d['mcp'] ?? null ) ) { return false; }
		if ( 'write' !== $d['mode'] ) { return is_callable( $d['execute'] ?? null ); }
		foreach ( array( 'plan', 'revision', 'commit', 'recover' ) as $callback ) { if ( ! is_callable( $d[$callback] ?? null ) ) { return false; } }
		return is_array( $d['payload_schema'] ?? null ) && is_string( $d['contract_version'] ?? null ) && strlen( $d['contract_version'] ) <= 80;
	}
	/** @return void Registers one category per accepted host; existing foreign categories are not overwritten. */
	public function categories(): void {
		$this->prepare();
		foreach ( $this->hosts as $id => $host ) {
			if ( isset( $this->blocked[$id] ) || wp_has_ability_category( $id ) ) { continue; }
			wp_register_ability_category( $id, array( 'label' => $id, 'description' => $id ) );
		}
	}
	/** @return void Registers native abilities with wrapped callbacks and exact exposure flags. */
	public function register(): void {
		$this->prepare();
		$conflicts = array();
		foreach ( $this->routes as $route => $name ) { if ( wp_has_ability( $route ) ) { $conflicts[$name] = true; } }
		foreach ( $this->routes as $route => $name ) {
			if ( isset( $conflicts[$name] ) ) { unset( $this->routes[$route] ); continue; }
			$d = $this->definitions[$name];
			if ( isset( $this->blocked[$d['host']] ) || wp_has_ability( $route ) ) { unset( $this->routes[$route] ); continue; }
			$apply = $route !== $name;
			$result_route = $route === $name . '-result';
			$input = $apply ? self::apply_schema() : $d['input_schema'];
			$output = 'write' === $d['mode'] ? array( 'type' => 'object' ) : $d['output_schema'];
			$result = wp_register_ability( $route, array(
				'label' => $d['label'] . ( $apply ? ' · ' . $this->text( $d['host'], $result_route ? 'result_label' : 'apply' ) : '' ),
				'description' => $d['description'] . ( 'write' === $d['mode'] ? ' ' . $this->text( $d['host'], $result_route ? 'result_description' : ( $apply ? 'apply_description' : 'proposal_description' ) ) : '' ), 'category' => $d['host'], 'input_schema' => $input, 'output_schema' => $output,
				'permission_callback' => fn( $input = null ) => $this->permission( $route ),
				'execute_callback' => fn( $input = null ) => $this->execute( $route, $input ),
				'meta' => array( 'public' => false, 'show_in_rest' => $d['rest'], 'mcp' => array( 'public' => $d['mcp'] ), 'annotations' => array( 'readonly' => ! $result_route && 'write' !== $d['mode'], 'destructive' => $apply && ! $result_route, 'idempotent' => $apply || 'write' !== $d['mode'] ) ),
			) );
			if ( ! $result ) { unset( $this->routes[$route] ); } else { $this->registered[$route] = $result; }
		}
	}
	/**
	 * Supply a host settings screen with local connection facts and its own function catalog.
	 * This does not create credentials, install plugins, contact providers or prove cloud connectivity.
	 * @param string $host_id Registered host requesting its own diagnostic view.
	 * @return array|\WP_Error Local facts, or a denial without exposing installation information.
	 */
	public function integration_status( string $host_id ): array|\WP_Error {
		$this->prepare(); $this->refresh();
		$host = $this->hosts[$host_id] ?? null;
		try { $allowed = $host && ! isset( $this->blocked[$host_id] ) && get_current_user_id() && is_callable( $host['diagnostics'] ?? null ) && true === ( $host['diagnostics'] )( $this->context() ); } catch ( \Throwable $error ) { $allowed = false; }
		if ( ! $allowed ) { return $this->error( '', 'rest_forbidden', 403 ); }
		// Resolve lazy registration only after authorizing this diagnostic request.
		wp_get_abilities();
		$catalog = array();
		foreach ( $this->definitions as $name => $d ) {
			if ( $d['host'] !== $host_id ) { continue; }
			$grants = array();
			foreach ( 'write' === $d['mode'] ? array( 'write', 'confirm', 'apply', 'recover' ) : array( $d['mode'] ) as $phase ) { $grants[$phase] = true === $this->gate( $name, $phase, $this->context() ); }
			$exposure = array();
			foreach ( 'write' === $d['mode'] ? array( $name, $name . '-apply', $name . '-result' ) : array( $name ) as $route ) {
				$ability = isset( $this->routes[$route] ) ? wp_get_ability( $route ) : null;
				if ( $ability !== ( $this->registered[$route] ?? null ) ) { $ability = null; }
				$meta = $ability ? $ability->get_meta() : array();
				$mcp_meta = $meta['mcp'] ?? array();
				$rest = $ability && ! empty( $meta['show_in_rest'] );
				$mcp = $ability && is_array( $mcp_meta ) && ( isset( $mcp_meta['public'] ) ? (bool) $mcp_meta['public'] : true === ( $meta['public'] ?? false ) );
				$exposure[$route] = array( 'registered' => null !== $ability, 'rest' => $rest, 'mcp' => $mcp, 'wpvibe' => $rest || $mcp );
			}
			// Legacy rest/mcp fields remain declarations; filtered metadata is separate.
			$catalog[] = array( 'name' => $name, 'label' => $d['label'], 'description' => $d['description'], 'mode' => $d['mode'], 'rest' => $d['rest'], 'mcp' => $d['mcp'], 'grants' => $grants, 'effective_exposure' => $exposure );
		}
		return array( 'component_version' => self::VERSION, 'site' => get_current_blog_id(), 'abilities_available' => function_exists( 'wp_register_ability' ),
			'mcp_adapter' => array( 'loaded' => defined( 'WP_MCP_VERSION' ), 'version' => defined( 'WP_MCP_VERSION' ) ? WP_MCP_VERSION : null, 'endpoint' => rest_url( 'mcp/mcp-adapter-default-server' ) ),
			'wpvibe' => array( 'loaded' => defined( 'WPVIBE_VERSION' ), 'version' => defined( 'WPVIBE_VERSION' ) ? WPVIBE_VERSION : null, 'cloud_connection_verified' => false ), 'functions' => $catalog );
	}
	/** @return array Shared human-readable proposal view, containing only host-approved display text. */
	public static function view_schema(): array {
		$text = array( 'type' => 'string', 'maxLength' => 2000 );
		return array( 'type' => 'object', 'additionalProperties' => false, 'required' => array( 'title', 'changes', 'effects', 'warnings' ), 'properties' => array(
			'title' => array( 'type' => 'string', 'minLength' => 1, 'maxLength' => 190 ),
			'changes' => array( 'type' => 'array', 'minItems' => 1, 'maxItems' => 50, 'items' => array( 'type' => 'object', 'additionalProperties' => false, 'required' => array( 'label', 'before', 'after' ), 'properties' => array( 'label' => $text, 'before' => $text, 'after' => $text ) ) ),
			'effects' => array( 'type' => 'array', 'maxItems' => 20, 'items' => $text ), 'warnings' => array( 'type' => 'array', 'maxItems' => 20, 'items' => $text ),
		) );
	}

	/** @return array Strict schema for applying an already stored exact proposal. */
	public static function apply_schema(): array {
		return array( 'type' => 'object', 'additionalProperties' => false, 'required' => array( 'proposal_id', 'request_id' ), 'properties' => array( 'proposal_id' => array( 'type' => 'string', 'pattern' => '^[a-f0-9]{64}$' ), 'request_id' => array( 'type' => 'string', 'pattern' => '^[a-f0-9]{32}$' ) ) );
	}
	/**
	 * Build an immutable server-side identity and installation binding.
	 * @return array Current account and website/network context, never request-selected.
	 */
	private function context(): array {
		return array( 'user' => get_current_user_id(), 'site' => get_current_blog_id(), 'network' => is_multisite() ? (int) get_site( get_current_blog_id() )->network_id : 0, 'installation' => hash_hmac( 'sha256', get_site_url( get_current_blog_id() ), wp_salt( 'auth' ) ) );
	}
	/**
	 * Refresh current account role data before rechecking access in long-running requests.
	 * @return void Preserves the principal and native site context; never impersonates another user.
	 */
	private function refresh(): void {
		$id = get_current_user_id();
		if ( ! $id ) { return; }
		clean_user_cache( $id );
		if ( is_multisite() ) { wp_cache_delete( get_current_network_id() . ':site_admins', 'site-options' ); }
		$GLOBALS['current_user'] = new \WP_User( $id, '', get_current_blog_id() );
	}
	/**
	 * Enforce host opt-in and coarse access without resolving private target data.
	 * @param string $route Registered native name.
	 * @return true|\WP_Error Explicit access result.
	 */
	public function permission( string $route ): true|\WP_Error {
		$this->prepare();
		$name = $this->routes[$route] ?? ''; $d = $this->definitions[$name] ?? null;
		if ( ! $d ) { return $this->error( '', 'rest_forbidden', 403 ); }
		return $this->gate( $name, $route === $name . '-result' ? 'recover' : ( $route !== $name ? 'apply' : $d['mode'] ), $this->context() );
	}
	/**
	 * Check the current principal, independent host grant and operation capability.
	 * @param string $name Base ability name.
	 * @param string $phase read, preview, write, confirm, apply or recover.
	 * @param array $context Server-resolved context.
	 * @return true|\WP_Error Denials always use the same 403 contract.
	 */
	private function gate( string $name, string $phase, array $context ): true|\WP_Error {
		$d = $this->definitions[$name]; $host = $this->hosts[$d['host']];
		try {
			if ( ! $context['user'] || isset( $this->blocked[$d['host']] ) || true !== ( $host['enabled'] )( $name, $phase, $context ) || true !== ( $host['authorize'] )( $name, $phase, $context ) ) { return $this->error( $d['host'], 'rest_forbidden', 403 ); }
		} catch ( \Throwable $error ) { return $this->error( $d['host'], 'rest_forbidden', 403 ); }
		return true;
	}
	/**
	 * Recheck concrete target rights after its safe resolution.
	 * @param string $name Base ability.
	 * @param string $phase Operation phase.
	 * @param string $target Host-stable object or configuration identity.
	 * @param array $context Server context.
	 * @return true|\WP_Error Uniform denial without target information.
	 */
	private function target_gate( string $name, string $phase, string $target, array $context ): true|\WP_Error {
		$host = $this->definitions[$name]['host'];
		try { $allowed = true === ( $this->hosts[$host]['authorize_target'] )( $name, $phase, $target, $context ); } catch ( \Throwable $error ) { $allowed = false; }
		return $allowed ? true : $this->error( $host, 'rest_forbidden', 403 );
	}
	/**
	 * Execute validated read/preview or create/apply a confirmation-bound proposal.
	 * @param string $route Registered native name.
	 * @param mixed $input Transport input, untrusted even when Core validated it.
	 * @return array|\WP_Error Bounded result or safe error; no raw exceptions leave this boundary.
	 */
	public function execute( string $route, mixed $input ): array|\WP_Error {
		$this->prepare();
		$name = $this->routes[$route] ?? ''; $d = $this->definitions[$name] ?? null;
		if ( ! $d ) { return $this->error( '', 'rest_forbidden', 403 ); }
		$host = $d['host']; $phase = $route === $name . '-result' ? 'recover' : ( $route !== $name ? 'apply' : $d['mode'] );
		try {
			$this->refresh(); $context = $this->context();
			$gate = $this->gate( $name, $phase, $context ); if ( is_wp_error( $gate ) ) { return $gate; }
			if ( ! Data::valid( $input, in_array( $phase, array( 'apply', 'recover' ), true ) ? self::apply_schema() : $d['input_schema'] ) ) { return $this->error( $host, 'rest_invalid_param', 400 ); }
			if ( 'recover' === $phase ) {
				$r = $this->load( $input['proposal_id'], 'recover' );
				if ( is_wp_error( $r ) ) { return $r; }
				if ( $r['binding']['ability'] !== $name ) { return $this->error( $host, 'rest_forbidden', 403 ); }
				return $this->result( $input['proposal_id'], $input['request_id'] );
			}
			if ( 'apply' === $phase ) { return $this->apply( $name, $input['proposal_id'], $input['request_id'] ); }
			$target = ( $d['resolve'] )( $input, $context );
			if ( ! is_string( $target ) || '' === $target || strlen( $target ) > 190 ) { return $this->error( $host, 'rest_invalid_param', 400 ); }
			$gate = $this->target_gate( $name, $phase, $target, $context ); if ( is_wp_error( $gate ) ) { return $gate; }
			if ( 'write' === $phase ) { return $this->propose( $name, $input, $target, $context ); }
			$result = ( $d['execute'] )( $input, $target, $context );
			if ( is_wp_error( $result ) ) { return $this->error( $host, 'ddwa_operation_failed', 400 ); }
			if ( $this->context() !== $context || ! is_array( $result ) || ! Data::valid( $result, $d['output_schema'] ) ) { return $this->error( $host, 'ddwa_invalid_output', 500 ); }
			$this->refresh();
			if ( true !== $this->gate( $name, $phase, $context ) || true !== $this->target_gate( $name, $phase, $target, $context ) ) { return $this->error( $host, 'rest_forbidden', 403 ); }
			$this->observe( $host, $name, $phase, 'succeeded' );
			return $result;
		} catch ( \Throwable $error ) { return $this->error( $host, 'ddwa_operation_failed', 500 ); }
	}
	/**
	 * Store one immutable, short-lived, data-minimal proposed change.
	 * @param string $name Base write ability.
	 * @param array $input Validated host input.
	 * @param string $target Authorized exact target.
	 * @param array $context Current principal and scope.
	 * @return array|\WP_Error Proposal reference and view; never a confirmation.
	 */
	private function propose( string $name, array $input, string $target, array $context ): array|\WP_Error {
		$d = $this->definitions[$name]; $host = $d['host'];
		$revision = ( $d['revision'] )( $target, $context );
		$plan = ( $d['plan'] )( $input, $target, $context );
		if ( ! is_string( $revision ) || '' === $revision || strlen( $revision ) > 190 || ! is_array( $plan ) || count( $plan ) !== 2 || ! array_key_exists( 'payload', $plan ) || ! array_key_exists( 'view', $plan ) || ! Data::valid( $plan['payload'], $d['payload_schema'] ) || ! Data::valid( $plan['view'], self::view_schema() ) ) { return $this->error( $host, 'ddwa_invalid_output', 500 ); }
		if ( $this->context() !== $context || $revision !== ( $d['revision'] )( $target, $context ) ) { return $this->error( $host, 'ddwa_conflict', 409 ); }
		if ( ! $this->store->reserve( $host, $context['user'] ) ) { return $this->error( $host, 'ddwa_rate_limited', 429 ); }
		$id = bin2hex( random_bytes( 32 ) );
		$immutable = array( 'binding' => $context + array( 'host' => $host, 'ability' => $name, 'contract' => $d['contract_version'], 'target' => $target ), 'revision' => $revision, 'payload' => $plan['payload'], 'view' => $plan['view'], 'expires' => time() + 600 );
		$record = array( 'immutable' => $immutable, 'binding' => $immutable['binding'], 'digest' => hash_hmac( 'sha256', Data::json( $immutable ), wp_salt( 'auth' ) ), 'state' => 'pending', 'request_id' => '', 'result' => null, 'retain_until' => time() + DAY_IN_SECONDS );
		if ( ! $this->store->create( $id, $record ) ) { return $this->error( $host, 'ddwa_storage_failed', 503 ); }
		$this->observe( $host, $name, 'write', 'pending' );
		return array( 'proposal_id' => $id, 'digest' => $record['digest'], 'expires' => $immutable['expires'], 'state' => 'pending', 'view' => $plan['view'], 'review_url' => add_query_arg( array( 'action' => 'ddwa_review_v1', 'proposal_id' => $id ), admin_url( 'admin-post.php' ) ) );
	}
	/**
	 * Validate stored integrity, binding, current grants and target rights before any disclosure.
	 * @param string $id Proposal ID.
	 * @param string $phase Requested phase.
	 * @return array|\WP_Error Authorized current record, including expired records for result retrieval.
	 */
	private function load( string $id, string $phase ): array|\WP_Error {
		$this->prepare();
		$this->refresh(); $r = $this->store->get( $id );
		if ( ! $r || ! is_array( $r['immutable'] ?? null ) || ! is_array( $r['binding'] ?? null ) || ! is_string( $r['digest'] ?? null ) ) { return $this->error( '', 'rest_forbidden', 403 ); }
		$b = $r['binding']; $name = $b['ability'] ?? ''; $d = $this->definitions[$name] ?? null;
		if ( ! $d || 'write' !== $d['mode'] || $b !== $r['immutable']['binding'] || ! hash_equals( hash_hmac( 'sha256', Data::json( $r['immutable'] ), wp_salt( 'auth' ) ), $r['digest'] ) || ( $b['contract'] ?? null ) !== $d['contract_version'] || ( $b['host'] ?? null ) !== $d['host'] ) { return $this->error( '', 'rest_forbidden', 403 ); }
		if ( ! Data::valid( $r['immutable']['payload'] ?? null, $d['payload_schema'] ) || ! Data::valid( $r['immutable']['view'] ?? null, self::view_schema() ) ) { return $this->error( $d['host'], 'rest_forbidden', 403 ); }
		foreach ( $this->context() as $key => $value ) { if ( ( $b[$key] ?? null ) !== $value ) { return $this->error( '', 'rest_forbidden', 403 ); } }
		$gate = $this->gate( $name, $phase, $this->context() ); if ( is_wp_error( $gate ) ) { return $gate; }
		$gate = $this->target_gate( $name, $phase, $b['target'], $this->context() ); if ( is_wp_error( $gate ) ) { return $gate; }
		return $r;
	}
	/**
	 * Return the exact authorized pending view for the separate confirmation channel.
	 * @param string $id Proposal ID.
	 * @return array|\WP_Error Record for server rendering only.
	 */
	public function review( string $id ): array|\WP_Error {
		try { return $this->load( $id, 'confirm' ); } catch ( \Throwable $error ) { return $this->error( '', 'rest_forbidden', 403 ); }
	}
	/**
	 * Confirm or cancel only within the native cookie-authenticated admin POST handler.
	 * @param string $id Exact proposal ID.
	 * @param string $digest Digest shown in the form.
	 * @param string $nonce Session-bound native CSRF token.
	 * @param bool $approve Whether the explicit form approved this exact change.
	 * @return true|\WP_Error Atomic pending-state decision; never executes the host callback.
	 */
	public function confirm_from_admin( string $id, string $digest, string $nonce, bool $approve ): true|\WP_Error {
		if ( ! Confirmation::trusted( 'POST' ) || current_action() !== 'admin_post_ddwa_confirm_v1' ) { return $this->error( '', 'rest_forbidden', 403 ); }
		try {
			$r = $this->load( $id, 'confirm' ); if ( is_wp_error( $r ) ) { return $r; }
			$host = $r['binding']['host']; $d = $this->definitions[$r['binding']['ability']];
			if ( ! hash_equals( $r['digest'], $digest ) || ! wp_verify_nonce( $nonce, 'ddwa_confirm_' . $id . '_' . $digest ) || 'pending' !== $r['state'] || $r['immutable']['expires'] <= time() ) { return $this->error( $host, 'ddwa_confirmation_invalid', 409 ); }
			if ( $r['immutable']['revision'] !== ( $d['revision'] )( $r['binding']['target'], $this->context() ) ) { return $this->error( $host, 'ddwa_conflict', 409 ); }
			$next = $r; $next['state'] = $approve ? 'confirmed' : 'cancelled';
			if ( ! $this->store->replace( $id, $r, $next ) ) { return $this->error( $host, 'ddwa_conflict', 409 ); }
			$this->observe( $host, $r['binding']['ability'], 'confirm', $next['state'] );
			return true;
		} catch ( \Throwable $error ) { return $this->error( '', 'ddwa_operation_failed', 500 ); }
	}
	/**
	 * Atomically claim an exact confirmation, then call the host's conditional mutation once.
	 * @param string $name Expected write ability, preventing cross-ability use.
	 * @param string $id Proposal ID.
	 * @param string $request Idempotency key for this single proposal.
	 * @return array|\WP_Error Proven outcome or explicit uncertainty; no automatic re-execution.
	 */
	private function apply( string $name, string $id, string $request ): array|\WP_Error {
		$r = $this->load( $id, 'apply' ); if ( is_wp_error( $r ) ) { return $r; }
		$host = $r['binding']['host']; $d = $this->definitions[$name];
		if ( $r['binding']['ability'] !== $name ) { return $this->error( $host, 'rest_forbidden', 403 ); }
		if ( in_array( $r['state'], array( 'succeeded', 'failed' ), true ) && hash_equals( $r['request_id'], $request ) ) { return $r['result']; }
		if ( 'confirmed' !== $r['state'] || $r['immutable']['expires'] <= time() ) { return $this->error( $host, 'ddwa_confirmation_invalid', 409 ); }
		if ( $r['immutable']['revision'] !== ( $d['revision'] )( $r['binding']['target'], $this->context() ) ) { return $this->error( $host, 'ddwa_conflict', 409 ); }
		$next = $r; $next['state'] = 'executing'; $next['request_id'] = $request;
		if ( ! $this->store->replace( $id, $r, $next ) ) { return $this->error( $host, 'ddwa_conflict', 409 ); }
		try {
			// Authorization is checked after the durable claim as well. The host must perform
			// an atomic revision comparison in its actual write, not a check followed by an unconditional save.
			$current = $this->load( $id, 'apply' );
			if ( is_wp_error( $current ) ) { $this->finish( $id, $next, array( 'state' => 'failed', 'data' => array() ) ); return $current; }
			$outcome = ( $d['commit'] )( $id, $next['immutable'], $this->context() );
			return $this->finish( $id, $next, $this->outcome( $outcome, $d ) );
		} catch ( \Throwable $error ) { return $this->finish( $id, $next, array( 'state' => 'indeterminate', 'data' => array() ) ); }
	}
	/**
	 * Validate host proof; invalid output after mutation must be treated as uncertain.
	 * @param mixed $value Host result.
	 * @param array $definition Write contract.
	 * @return array Safe normalized outcome, without host exception text.
	 */
	private function outcome( mixed $value, array $definition ): array {
		if ( ! is_array( $value ) || array_diff( array_keys( $value ), array( 'state', 'data' ) ) || ! in_array( $value['state'] ?? '', array( 'succeeded', 'failed' ), true ) || ! Data::valid( $value['data'] ?? null, $definition['output_schema'] ) ) { return array( 'state' => 'indeterminate', 'data' => array() ); }
		return $value;
	}
	/**
	 * Persist a bounded terminal result using exact compare-and-swap.
	 * @param string $id Proposal ID.
	 * @param array $before Claimed record.
	 * @param array $result Normalized outcome.
	 * @return array|\WP_Error Result, or storage uncertainty; never retry the write.
	 */
	private function finish( string $id, array $before, array $result ): array|\WP_Error {
		$after = $before; $after['state'] = $result['state']; $after['result'] = $result;
		if ( ! $this->store->replace( $id, $before, $after ) ) { return $this->error( $before['binding']['host'], 'ddwa_indeterminate', 503 ); }
		$this->observe( $before['binding']['host'], $before['binding']['ability'], 'apply', $result['state'] );
		return $result;
	}
	/**
	 * Read an execution result or reconcile an interrupted attempt without repeating it.
	 * @param string $id Proposal ID.
	 * @param string $request Original idempotency key.
	 * @return array|\WP_Error Authorized status; host recovery may provide durable proof only.
	 */
	public function result( string $id, string $request ): array|\WP_Error {
		try {
			$r = $this->load( $id, 'recover' ); if ( is_wp_error( $r ) ) { return $r; }
			if ( ! preg_match( '/^[a-f0-9]{32}$/D', $request ) || ! hash_equals( $r['request_id'], $request ) ) { return $this->error( $r['binding']['host'], 'rest_forbidden', 403 ); }
			if ( in_array( $r['state'], array( 'succeeded', 'failed' ), true ) ) { return $r['result']; }
			if ( ! in_array( $r['state'], array( 'executing', 'indeterminate' ), true ) ) { return $this->error( $r['binding']['host'], 'ddwa_confirmation_invalid', 409 ); }
			$d = $this->definitions[$r['binding']['ability']];
			$outcome = $this->outcome( ( $d['recover'] )( $id, $r['immutable'], $this->context() ), $d );
			if ( 'indeterminate' === $outcome['state'] ) { return $outcome; }
			return $this->finish( $id, $r, $outcome );
		} catch ( \Throwable $error ) { return $this->error( '', 'ddwa_indeterminate', 503 ); }
	}
	/**
	 * Read a fixed host-owned option without binding the host to a versioned helper class.
	 * @param string $name Host-selected constant option name, never arbitrary ability input.
	 * @return array|null Exact stored revision and value. This PHP helper is not an ability.
	 */
	public function snapshot_option( string $name ): ?array { return AtomicOption::snapshot( $name ); }
	/**
	 * Conditionally write one host-owned option after the host's own checks.
	 * @param string $name Fixed host option name.
	 * @param string $revision Expected stored revision.
	 * @param mixed $value Domain-validated JSON-compatible value.
	 * @return bool Whether the exact conditional change succeeded; no domain authorization is implied.
	 */
	public function compare_option( string $name, string $revision, mixed $value ): bool { return AtomicOption::compare( $name, $revision, $value ); }
	/**
	 * Perform bounded host-local maintenance only through an explicitly supplied host gate.
	 * @param string $host Exact active host ID.
	 * @param int $limit Maximum scanned candidates, bounded to 1–100.
	 * @param int $cursor Previous option_id cursor, or zero.
	 * @return array|\WP_Error Deletion count and cursor; never deletes unresolved executions.
	 */
	public function maintain( string $host, int $limit = 25, int $cursor = 0 ): array|\WP_Error {
		$this->refresh();
		try {
			if ( ! get_current_user_id() || ! isset( $this->hosts[$host] ) || ! is_callable( $this->hosts[$host]['maintenance'] ?? null ) || true !== ( $this->hosts[$host]['maintenance'] )( $this->context() ) ) { return $this->error( $host, 'rest_forbidden', 403 ); }
			return $this->store->prune( $host, $limit, $cursor );
		} catch ( \Throwable $error ) { return $this->error( $host, 'ddwa_storage_failed', 503 ); }
	}

	/**
	 * Return a fixed host-translated message, never arbitrary callback errors.
	 * @param string $host Host ID, empty for unresolved access failures.
	 * @param string $key Fixed catalog key.
	 * @return string Current-locale host text or English fallback.
	 */
	public function text( string $host, string $key ): string {
		$source = Messages::english()[$key] ?? Messages::english()['ddwa_operation_failed'];
		try { $text = isset( $this->hosts[$host] ) ? ( $this->hosts[$host]['translate'] )( $source ) : $source; } catch ( \Throwable $error ) { return $source; }
		return is_string( $text ) && '' !== $text && strlen( $text ) <= 2000 ? $text : $source;
	}
	/**
	 * Construct the fixed error contract.
	 * @param string $host Host ID, possibly unresolved.
	 * @param string $code Fixed error identifier.
	 * @param int $status HTTP status.
	 * @return \WP_Error Safe message with no raw input or target detail.
	 */
	private function error( string $host, string $code, int $status ): \WP_Error { return new \WP_Error( $code, $this->text( $host, $code ), array( 'status' => $status ) ); }
	/**
	 * Emit sparse request-local observations without inputs, outputs or target data.
	 * @param string $host Host identity.
	 * @param string $name Ability name.
	 * @param string $phase Fixed operation phase.
	 * @param string $state Fixed result state.
	 * @return void Observer failure never changes the completed operation.
	 */
	private function observe( string $host, string $name, string $phase, string $state ): void {
		static $count = 0;
		if ( ++$count > 20 || ! is_callable( $this->hosts[$host]['observe'] ?? null ) ) { return; }
		try { ( $this->hosts[$host]['observe'] )( array( 'ability' => $name, 'phase' => $phase, 'state' => $state ) ); } catch ( \Throwable $error ) { /* Optional host observation cannot alter authorization or outcomes. */ }
	}
}
