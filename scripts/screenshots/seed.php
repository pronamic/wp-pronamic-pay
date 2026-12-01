<?php
/**
 * Demo data for the screenshots.
 *
 * Creates fictitious gateway configurations, payments and subscriptions, so
 * the screenshots show a realistic site without real credentials. Nothing
 * here talks to a payment provider: HTTP requests and emails are blocked
 * while seeding.
 *
 * Usage, through `wp-env`:
 *
 *     wp eval-file scripts/screenshots/seed.php seed [core|woocommerce|gravityforms]
 *     wp eval-file scripts/screenshots/seed.php clean [core|woocommerce|gravityforms|all]
 *     wp eval-file scripts/screenshots/seed.php state
 *
 * Everything that is created gets the `_pronamic_pay_screenshots_seed` post
 * meta, the changed options are remembered in the
 * `pronamic_pay_screenshots_seed` option, `clean` removes and restores it all.
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-2.0-or-later
 * @package   Pronamic\WordPress\Pay
 */

namespace Pronamic\WordPress\Pay\Screenshots;

use Pronamic\WordPress\DateTime\DateTime;
use Pronamic\WordPress\DateTime\DateTimeImmutable;
use Pronamic\WordPress\Money\Money;
use Pronamic\WordPress\Money\TaxedMoney;
use Pronamic\WordPress\Pay\Address;
use Pronamic\WordPress\Pay\Banks\BankAccountDetails;
use Pronamic\WordPress\Pay\ContactName;
use Pronamic\WordPress\Pay\Customer;
use Pronamic\WordPress\Pay\Payments\Payment;
use Pronamic\WordPress\Pay\Payments\PaymentLines;
use Pronamic\WordPress\Pay\Subscriptions\Subscription;
use WP_CLI;

/**
 * Seed state: the IDs and URLs the screenshots need and the previous option values.
 *
 * @return array<string, mixed>
 */
function get_state() {
	$state = \get_option( 'pronamic_pay_screenshots_seed', [] );

	return \is_array( $state ) ? $state : [];
}

/**
 * Update a part of the seed state.
 *
 * @param string               $part Part.
 * @param array<string, mixed> $data Data.
 * @return void
 */
function update_state( $part, $data ) {
	$state = get_state();

	$state[ $part ] = \array_merge( $state[ $part ] ?? [], $data );

	\update_option( 'pronamic_pay_screenshots_seed', $state, false );
}

/**
 * Mark a post as seeded, so `clean` can find it.
 *
 * @param string $part    Part.
 * @param int    $post_id Post ID.
 * @return void
 */
function mark( $part, $post_id ) {
	\update_post_meta( $post_id, '_pronamic_pay_screenshots_seed', $part );
}

/**
 * Set an option and remember the previous value.
 *
 * @param string $part  Part.
 * @param string $name  Option name.
 * @param mixed  $value Option value.
 * @return void
 */
function set_option( $part, $name, $value ) {
	$state = get_state();

	if ( ! isset( $state[ $part ]['options'][ $name ] ) ) {
		$previous = \get_option( $name, null );

		update_state(
			$part,
			[
				'options' => \array_merge(
					$state[ $part ]['options'] ?? [],
					[
						$name => [
							'exists' => null !== $previous,
							'value'  => $previous,
						],
					]
				),
			]
		);
	}

	\update_option( $name, $value );
}

/**
 * Fictitious customers.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function get_customers() {
	return [
		[ 'Sanne', 'de Vries' ],
		[ 'Daan', 'Jansen' ],
		[ 'Emma', 'Bakker' ],
		[ 'Lucas', 'Visser' ],
		[ 'Julia', 'Smit' ],
		[ 'Noah', 'Meijer' ],
		[ 'Lotte', 'de Boer' ],
		[ 'Finn', 'Mulder' ],
		[ 'Sophie', 'Peeters' ],
		[ 'Milan', 'Bos' ],
		[ 'Eva', 'Hendriks' ],
		[ 'Thijs', 'Dekker' ],
		[ 'Anna', 'Janssens' ],
		[ 'Ruben', 'van Dijk' ],
		[ 'Lieke', 'Maes' ],
		[ 'Jesse', 'Vermeulen' ],
	];
}

/**
 * New customer.
 *
 * @param int $index Index in the list of customers.
 * @return Customer
 */
function new_customer( $index ) {
	$customers = get_customers();

	[ $first_name, $last_name ] = $customers[ $index % \count( $customers ) ];

	$name = new ContactName();

	$name->set_first_name( $first_name );
	$name->set_last_name( $last_name );

	$customer = new Customer();

	$customer->set_name( $name );
	$customer->set_email( \strtolower( \str_replace( ' ', '', $first_name . '.' . $last_name ) ) . '@example.com' );

	return $customer;
}

/**
 * Date in the site timezone.
 *
 * @param string $value Date string.
 * @return DateTime
 */
function new_date( $value ) {
	return new DateTime( $value, \wp_timezone() );
}

/**
 * Deterministic number for an index, the same data in every run.
 *
 * @param int $index Index.
 * @param int $salt  Salt.
 * @param int $max   Exclusive maximum.
 * @return int
 */
function pick( $index, $salt, $max ) {
	return \hexdec( \substr( \md5( $index . '-' . $salt ), 0, 6 ) ) % $max;
}

/**
 * Block HTTP requests and emails and unhook the integrations, seeding must not have side effects.
 *
 * @return void
 */
function prevent_side_effects() {
	\add_filter(
		'pre_http_request',
		function () {
			return new \WP_Error( 'pronamic_pay_screenshots', 'HTTP requests are disabled while seeding.' );
		}
	);

	\add_filter( 'pre_wp_mail', '__return_false' );

	// The integrations would update orders, entries and memberships with the IDs of the fictitious sources.
	\remove_all_actions( 'pronamic_pay_new_payment' );
	\remove_all_actions( 'pronamic_pay_update_payment' );

	$sources = [
		'woocommerce',
		'gravityformsideal',
		'block_payment_form',
		'give',
		'memberpress_transaction',
		'memberpress_subscription',
	];

	foreach ( $sources as $source ) {
		\remove_all_actions( 'pronamic_payment_status_update_' . $source );
		\remove_all_actions( 'pronamic_subscription_status_update_' . $source );
	}
}

/**
 * Seed the configurations, payments and subscriptions.
 *
 * @return void
 */
function seed_core() {
	global $wpdb;

	if ( ! \function_exists( 'pronamic_pay_plugin' ) ) {
		WP_CLI::error( 'Pronamic Pay is not active.' );
	}

	$foreign = $wpdb->get_col(
		<<<SQL
		SELECT
			ID
		FROM
			$wpdb->posts
		WHERE
			post_type IN ( 'pronamic_gateway', 'pronamic_payment', 'pronamic_pay_subscr' )
				AND
			post_status NOT IN ( 'trash', 'auto-draft' )
		SQL
	);

	$foreign = \array_map( 'intval', $foreign );

	if ( [] !== $foreign ) {
		WP_CLI::warning(
			\sprintf(
				'This site already has %d configurations, payments and subscriptions, the screenshots hide these in the lists, but the reports include them.',
				\count( $foreign )
			)
		);
	}

	update_state(
		'core',
		[
			'foreign' => $foreign,
		]
	);

	/**
	 * Configurations.
	 */
	$configurations = [
		'Mollie'         => [
			'_pronamic_gateway_id'                => 'mollie',
			'_pronamic_gateway_mollie_api_key'    => 'test_dHar4XY7LxsDOtmnkVtjNVWXLSlXsM',
			'_pronamic_gateway_mollie_profile_id' => 'pfl_QkEhN94Ba',
		],
		'Rabo Smart Pay' => [
			'_pronamic_gateway_id'                        => 'rabobank-omnikassa-2',
			'_pronamic_gateway_omnikassa_2_refresh_token' => 'screenshots',
			'_pronamic_gateway_omnikassa_2_signing_key'   => 'screenshots',
		],
		'Buckaroo'       => [
			'_pronamic_gateway_id'                   => 'buckaroo',
			'_pronamic_gateway_buckaroo_website_key' => 'K3BZ9QF2MD',
			'_pronamic_gateway_buckaroo_secret_key'  => 'screenshots',
		],
		'MultiSafepay'   => [
			'_pronamic_gateway_id'                      => 'multisafepay-connect',
			'_pronamic_gateway_multisafepay_account_id' => '10428731',
			'_pronamic_gateway_multisafepay_site_id'    => '48206',
			'_pronamic_gateway_multisafepay_site_code'  => 'screenshots',
		],
	];

	WP_CLI::log( \sprintf( 'Creating %d configurations…', \count( $configurations ) ) );

	$config_ids = [];

	$number = 0;

	foreach ( $configurations as $title => $meta ) {
		++$number;

		$post_id = \wp_insert_post(
			[
				'post_type'   => 'pronamic_gateway',
				'post_title'  => $title,
				'post_status' => 'publish',
				'post_date'   => new_date( '-' . ( 400 - 60 * $number ) . ' days' )->format( 'Y-m-d H:i:s' ),
				'meta_input'  => $meta,
			],
			true
		);

		if ( \is_wp_error( $post_id ) ) {
			WP_CLI::error( $post_id );
		}

		mark( 'core', $post_id );

		$config_ids[ $title ] = $post_id;

		WP_CLI::log( \sprintf( '[%d/%d] Configuration %d (%s): added.', $number, \count( $configurations ), $post_id, $title ) );
	}

	$config_id = $config_ids['Mollie'];

	/*
	 * Mollie payment methods, cached like `Gateway::maybe_enrich_payment_methods()`
	 * does, so the admin does not request them from Mollie.
	 */
	$transient = 'pronamic_pay_mollie_payment_methods_' . \md5(
		(string) \wp_json_encode(
			(object) [
				'@type'   => 'Pronamic\WordPress\Pay\Gateways\Mollie\Config',
				'api_key' => $configurations['Mollie']['_pronamic_gateway_mollie_api_key'],
			]
		)
	);

	$mollie_methods = [ 'ideal', 'bancontact', 'creditcard', 'paypal', 'applepay', 'banktransfer', 'directdebit', 'klarna' ];

	\set_transient(
		$transient,
		(object) [
			'_embedded' => (object) [
				'methods' => \array_map(
					function ( $id ) {
						return (object) [
							'id'     => $id,
							'status' => 'activated',
						];
					},
					$mollie_methods
				),
			],
		],
		\DAY_IN_SECONDS
	);

	update_state(
		'core',
		[
			'config_id'  => $config_id,
			'transients' => [ $transient ],
		]
	);

	set_option( 'core', 'pronamic_pay_config_id', $config_id );

	set_option(
		'core',
		'pronamic_pay_active_payment_methods',
		\array_fill_keys(
			[ 'ideal', 'bancontact', 'credit_card', 'card', 'paypal', 'apple_pay', 'bank_transfer', 'direct_debit', 'klarna' ],
			[ $config_id ]
		)
	);

	// The frontend screenshots are logged out and use the site language.
	set_option( 'core', 'WPLANG', '' );

	// Instead of the directory name `wp-env` uses.
	set_option( 'core', 'blogname', 'Pronamic Pay' );

	/**
	 * Subscriptions, with a payment for every period up to now.
	 */
	$subscriptions = [
		[
			'description' => 'Premium membership',
			'source'      => 'memberpress_subscription',
			'method'      => 'credit_card',
			'amount'      => '19.00',
			'months'      => 9,
			'trial'       => '9.50',
		],
		[
			'description' => 'Monthly donation',
			'source'      => 'gravityformsideal',
			'method'      => 'direct_debit',
			'amount'      => '10.00',
			'months'      => 11,
		],
		[
			'description' => 'Basic membership',
			'source'      => 'memberpress_subscription',
			'method'      => 'credit_card',
			'amount'      => '9.00',
			'months'      => 7,
		],
		[
			'description' => 'Monthly donation',
			'source'      => 'gravityformsideal',
			'method'      => 'direct_debit',
			'amount'      => '25.00',
			'months'      => 6,
			'status'      => 'On Hold',
		],
		[
			'description' => 'Premium membership',
			'source'      => 'memberpress_subscription',
			'method'      => 'paypal',
			'amount'      => '19.00',
			'months'      => 5,
		],
		[
			'description' => 'Online course in 6 terms',
			'source'      => 'gravityformsideal',
			'method'      => 'direct_debit',
			'amount'      => '49.00',
			'months'      => 8,
			'periods'     => 6,
		],
		[
			'description' => 'Monthly donation',
			'source'      => 'gravityformsideal',
			'method'      => 'direct_debit',
			'amount'      => '15.00',
			'months'      => 4,
		],
		[
			'description' => 'Basic membership',
			'source'      => 'memberpress_subscription',
			'method'      => 'credit_card',
			'amount'      => '9.00',
			'months'      => 5,
			'status'      => 'Cancelled',
		],
		[
			'description' => 'Premium membership',
			'source'      => 'memberpress_subscription',
			'method'      => 'credit_card',
			'amount'      => '19.00',
			'months'      => 2,
		],
	];

	WP_CLI::log( \sprintf( 'Creating %d subscriptions…', \count( $subscriptions ) ) );

	$now = new DateTimeImmutable( 'now', \wp_timezone() );

	// Next payments between 5 and 12 or 17 and 26 days ahead, so no follow-up payment or renewal notice is due.
	$offsets = [ 6, 19, 9, 23, 11, 17, 5, 21, 8 ];

	$payment_number = 0;

	$subscription_payments = 0;

	$hero_subscription_id = null;

	foreach ( $subscriptions as $index => $data ) {
		$next = $now->modify( '+' . $offsets[ $index ] . ' days' );

		// Not on a day that not every month has.
		if ( (int) $next->format( 'j' ) > 28 ) {
			$next = $next->modify( '+4 days' );
		}

		$start = $next->modify( '-' . $data['months'] . ' months' )->setTime( 8 + $index, pick( $index, 1, 60 ) );

		$subscription = new Subscription();

		$subscription->set_date( new_date( $start->format( 'Y-m-d H:i:s' ) ) );
		$subscription->set_description( $data['description'] );
		$subscription->set_config_id( $config_id );
		$subscription->set_payment_method( $data['method'] );
		$subscription->set_source( $data['source'] );
		$subscription->set_source_id( (string) ( 200 + $index ) );
		$subscription->set_customer( new_customer( $index + 3 ) );
		$subscription->set_status( 'Active' );

		$regular_start = $start;

		if ( isset( $data['trial'] ) ) {
			// Introductory first month.
			$trial = $subscription->new_phase( $start, 'P1M', new Money( $data['trial'], 'EUR' ) );

			$trial->set_total_periods( 1 );

			$regular_start = $start->modify( '+1 month' );
		}

		$phase = $subscription->new_phase( $regular_start, 'P1M', new Money( $data['amount'], 'EUR' ) );

		if ( isset( $data['periods'] ) ) {
			$phase->set_total_periods( $data['periods'] );
		}

		$subscription->set_next_payment_date( $start );

		$subscription->save();

		$subscription_id = (int) $subscription->get_id();

		mark( 'core', $subscription_id );

		$status = $data['status'] ?? 'Active';

		$periods = 0;

		while ( true ) {
			$period = $subscription->get_next_period();

			if ( null === $period || $period->get_start_date() > $now ) {
				break;
			}

			$period = $subscription->next_period();

			++$periods;

			// A cancelled subscription has no payments for the last two periods.
			if ( 'Cancelled' === $status && $periods > $data['months'] - 1 ) {
				continue;
			}

			$is_last = $period->get_end_date() > $now;

			++$payment_number;

			$payment = $period->new_payment();

			$payment->key = \sprintf( 'pay_screenshots_%03d', $payment_number );

			$payment->set_date( new_date( $period->get_start_date()->format( 'Y-m-d H:i:s' ) ) );
			$payment->set_status( ( 'On Hold' === $status && $is_last ) ? 'Failure' : 'Success' );
			$payment->set_transaction_id( 'tr_' . \substr( \md5( 'transaction-' . $payment_number ), 0, 10 ) );

			if ( 'memberpress_subscription' === $data['source'] ) {
				$payment->set_source( 'memberpress_transaction' );
				$payment->set_source_id( (string) ( 600 + $payment_number ) );
			}

			$payment->save();

			mark( 'core', (int) $payment->get_id() );

			++$subscription_payments;
		}

		if ( isset( $data['periods'] ) ) {
			$status = 'Completed';
		}

		if ( 'Cancelled' === $status ) {
			$subscription->set_next_payment_date( null );
		}

		$subscription->set_status( $status );

		$subscription->save();

		if ( null === $hero_subscription_id ) {
			$hero_subscription_id = $subscription_id;
		}

		WP_CLI::log(
			\sprintf(
				'[%d/%d] Subscription %d (%s): added with %d periods, %s.',
				$index + 1,
				\count( $subscriptions ),
				$subscription_id,
				$data['description'],
				$periods,
				$status
			)
		);
	}

	/**
	 * Payments, more every month of this year, so the reports show growth.
	 */
	$sources = [
		[ 'woocommerce', 'Order %d', [ '24.95', '39.00', '59.90', '74.50', '89.00', '129.00', '146.00', '219.00' ] ],
		[ 'woocommerce', 'Order %d', [ '19.95', '34.50', '49.00', '64.95', '99.00', '159.00' ] ],
		[ 'gravityformsideal', 'Workshop registration %d', [ '45.00', '75.00', '90.00' ] ],
		[ 'block_payment_form', 'Bookcase %d', [ '400.00', '440.00', '482.00', '507.00' ] ],
		[ 'give', 'Donation %d', [ '10.00', '25.00', '50.00', '100.00' ] ],
	];

	$methods = [ 'ideal', 'ideal', 'ideal', 'bancontact', 'credit_card', 'ideal', 'paypal', 'apple_pay', 'bancontact', 'ideal', 'credit_card', 'bank_transfer' ];

	$dates = [];

	$year  = (int) $now->format( 'Y' );
	$month = (int) $now->format( 'n' );

	for ( $m = 1; $m <= $month; $m++ ) {
		$count = 4 + \intdiv( $m * 2, 3 );

		$days = (int) \gmdate( 't', (int) \gmmktime( 0, 0, 0, $m, 1, $year ) );

		if ( $m === $month ) {
			// The current month is not over yet.
			$elapsed = (int) $now->format( 'j' );

			$count = \max( 3, (int) \round( $count * $elapsed / $days ) );
			$days  = $elapsed;
		}

		for ( $i = 0; $i < $count; $i++ ) {
			$day = 1 + \intdiv( $i * $days, $count );

			$date = $now->setDate( $year, $m, $day )->setTime( 8 + pick( $m * 100 + $i, 2, 13 ), pick( $m * 100 + $i, 3, 60 ), pick( $m * 100 + $i, 4, 60 ) );

			if ( $date > $now ) {
				$date = $now->modify( '-' . ( 10 + 37 * $i ) . ' minutes' );
			}

			$dates[] = $date;
		}
	}

	\sort( $dates );

	$total = \count( $dates );

	WP_CLI::log( \sprintf( 'Creating %d payments…', $total ) );

	$hero_payment_id = null;

	foreach ( $dates as $index => $date ) {
		$number = $index + 1;

		++$payment_number;

		[ $source, $description, $amounts ] = $sources[ pick( $index, 5, \count( $sources ) ) ];

		$amount = $amounts[ pick( $index, 6, \count( $amounts ) ) ];
		$method = $methods[ pick( $index, 7, \count( $methods ) ) ];

		$status = 'Success';

		if ( 5 === $index % 11 ) {
			$status = 'Cancelled';
		} elseif ( 9 === $index % 17 ) {
			$status = 'Expired';
		} elseif ( 13 === $index % 23 ) {
			$status = 'Failure';
		}

		// The last payment is still open, the one before is the payment of the details screenshot.
		$is_hero = ( $number === $total - 1 );

		if ( $number === $total ) {
			$status = 'Open';
			$method = 'bank_transfer';
		}

		if ( $is_hero ) {
			$status      = 'Success';
			$method      = 'ideal';
			$source      = 'woocommerce';
			$description = 'Order %d';
			$amount      = '146.00';
		}

		$source_id = 1000 + $number;

		$payment = new Payment();

		$payment->key      = \sprintf( 'pay_screenshots_%03d', $payment_number );
		$payment->order_id = (string) $source_id;

		$payment->set_date( new_date( $date->format( 'Y-m-d H:i:s' ) ) );
		$payment->set_status( $status );
		$payment->set_total_amount( new Money( $amount, 'EUR' ) );
		$payment->set_payment_method( $method );
		$payment->set_config_id( $config_id );
		$payment->set_description( \sprintf( $description, $source_id ) );
		$payment->set_source( $source );
		$payment->set_source_id( (string) $source_id );
		$payment->set_transaction_id( 'tr_' . \substr( \md5( 'transaction-' . $payment_number ), 0, 10 ) );

		$customer = new_customer( pick( $index, 8, 16 ) );

		$payment->set_customer( $customer );

		if ( 'Success' === $status && 40 === $index ) {
			$payment->set_refunded_amount( new Money( $amount, 'EUR' ) );
		}

		if ( $is_hero ) {
			$customer->set_phone( '+31 20 555 01 42' );

			$address = new Address();

			$address->set_name( $customer->get_name() );
			$address->set_email( $customer->get_email() );
			$address->set_line_1( 'Voorbeeldstraat 12' );
			$address->set_postal_code( '1234 AB' );
			$address->set_city( 'Amsterdam' );
			$address->set_country_code( 'NL' );

			$payment->set_billing_address( $address );
			$payment->set_shipping_address( $address );

			$lines = new PaymentLines();

			$items = [
				[ 'Oak desk organizer', 2, '39.00' ],
				[ 'Wool felt laptop sleeve', 1, '59.90' ],
				[ 'Shipping', 1, '8.10' ],
			];

			foreach ( $items as $item_index => [ $name, $quantity, $price ] ) {
				$line = $lines->new_line();

				$line->set_id( (string) ( $item_index + 1 ) );
				$line->set_name( $name );
				$line->set_quantity( $quantity );
				$line->set_unit_price( new TaxedMoney( $price, 'EUR', null, 21 ) );
				$line->set_total_amount( new TaxedMoney( \number_format( $quantity * (float) $price, 2, '.', '' ), 'EUR', null, 21 ) );

				if ( 'Shipping' === $name ) {
					$line->set_type( 'shipping_fee' );
				}
			}

			$payment->set_lines( $lines );

			$bank_details = new BankAccountDetails();

			$bank_details->set_name( (string) $customer->get_name() );
			$bank_details->set_iban( 'NL91ABNA0417164300' );
			$bank_details->set_bic( 'ABNANL2A' );

			$payment->set_consumer_bank_details( $bank_details );
		}

		$payment->save();

		$payment_id = (int) $payment->get_id();

		mark( 'core', $payment_id );

		if ( $is_hero ) {
			$hero_payment_id = $payment_id;
		}

		WP_CLI::log(
			\sprintf(
				'[%d/%d] Payment %d (%s): added, %s, %s, %s.',
				$number,
				$total,
				$payment_id,
				$payment->get_description(),
				$date->format( 'Y-m-d' ),
				$status,
				$amount
			)
		);
	}

	update_state(
		'core',
		[
			'payment_id'      => $hero_payment_id,
			'subscription_id' => $hero_subscription_id,
		]
	);

	WP_CLI::success(
		\sprintf(
			'Seeded %d configurations, %d subscriptions with %d payments and %d other payments.',
			\count( $configurations ),
			\count( $subscriptions ),
			$subscription_payments,
			$total
		)
	);
}

/**
 * Seed the WooCommerce checkout: store settings, payment gateways and a product.
 *
 * @return void
 */
function seed_woocommerce() {
	if ( ! \function_exists( 'WC' ) ) {
		WP_CLI::error( 'WooCommerce is not active.' );
	}

	$state = get_state();

	$config_id = $state['core']['config_id'] ?? null;

	if ( null === $config_id ) {
		WP_CLI::error( 'Seed `core` first.' );
	}

	// No redirect to the setup wizard.
	\delete_transient( '_wc_activation_redirect' );

	set_option( 'woocommerce', 'woocommerce_coming_soon', 'no' );
	set_option( 'woocommerce', 'woocommerce_currency', 'EUR' );
	set_option( 'woocommerce', 'woocommerce_default_country', 'NL' );
	set_option( 'woocommerce', 'woocommerce_currency_pos', 'left_space' );
	set_option( 'woocommerce', 'woocommerce_price_thousand_sep', '.' );
	set_option( 'woocommerce', 'woocommerce_price_decimal_sep', ',' );

	/*
	 * The gateway IDs of `Pronamic\WordPress\Pay\Extensions\WooCommerce\Extension`,
	 * Bancontact still has its legacy ID. The title is required, the checkout
	 * block reads the settings without the defaults.
	 */
	$gateways = [
		'pronamic_pay_ideal'       => 'iDEAL | Wero',
		'pronamic_pay_mister_cash' => 'Bancontact',
		'pronamic_pay_paypal'      => 'PayPal',
	];

	WP_CLI::log( \sprintf( 'Enabling %d WooCommerce payment gateways…', \count( $gateways ) ) );

	$number = 0;

	foreach ( $gateways as $id => $title ) {
		++$number;

		set_option(
			'woocommerce',
			'woocommerce_' . $id . '_settings',
			[
				'enabled'     => 'yes',
				'title'       => $title,
				'description' => '',
				'config_id'   => (string) $config_id,
			]
		);

		WP_CLI::log( \sprintf( '[%d/%d] Gateway %s (%s): enabled.', $number, \count( $gateways ), $id, $title ) );
	}

	set_option( 'woocommerce', 'woocommerce_gateway_order', \array_flip( \array_keys( $gateways ) ) );

	$product = new \WC_Product_Simple();

	$product->set_name( 'Online workshop' );
	$product->set_regular_price( '75.00' );
	$product->set_virtual( true );
	$product->set_sold_individually( true );
	$product->set_status( 'publish' );

	$product_id = $product->save();

	mark( 'woocommerce', $product_id );

	$checkout_id = \wc_get_page_id( 'checkout' );

	update_state(
		'woocommerce',
		[
			'product_id'     => $product_id,
			'checkout_url'   => $checkout_id > 0 ? \get_permalink( $checkout_id ) : null,
			'checkout_block' => $checkout_id > 0 && \has_block( 'woocommerce/checkout', $checkout_id ),
		]
	);

	WP_CLI::success( \sprintf( 'Seeded %d WooCommerce payment gateways and product %d.', \count( $gateways ), $product_id ) );
}

/**
 * Seed Gravity Forms: a form with a payment method field, a payment feed and a page.
 *
 * @return void
 */
function seed_gravityforms() {
	if ( ! \class_exists( 'GFAPI' ) ) {
		WP_CLI::error( 'Gravity Forms is not active.' );
	}

	$state = get_state();

	$config_id = $state['core']['config_id'] ?? null;

	if ( null === $config_id ) {
		WP_CLI::error( 'Seed `core` first.' );
	}

	// No setup wizard.
	set_option( 'gravityforms', 'gform_pending_installation', '' );
	set_option( 'gravityforms', 'rg_gforms_currency', 'EUR' );

	$form_id = \GFAPI::add_form(
		[
			'title'                => 'Workshop registration',
			'description'          => '',
			'labelPlacement'       => 'top_label',
			'descriptionPlacement' => 'below',
			'button'               => [
				'type' => 'text',
				'text' => 'Register and pay',
			],
			'fields'               => [
				[
					'id'         => 1,
					'type'       => 'text',
					'label'      => 'Name',
					'isRequired' => true,
				],
				[
					'id'         => 2,
					'type'       => 'email',
					'label'      => 'Email',
					'isRequired' => true,
				],
				[
					'id'          => 3,
					'type'        => 'product',
					'inputType'   => 'radio',
					'label'       => 'Workshop',
					'isRequired'  => true,
					'enablePrice' => true,
					'choices'     => [
						[
							'text'       => 'Half day (€ 45)',
							'value'      => 'Half day',
							'price'      => '45,00 €',
							'isSelected' => false,
						],
						[
							'text'       => 'Full day (€ 75)',
							'value'      => 'Full day',
							'price'      => '75,00 €',
							'isSelected' => true,
						],
						[
							'text'       => 'Full day with lunch (€ 90)',
							'value'      => 'Full day with lunch',
							'price'      => '90,00 €',
							'isSelected' => false,
						],
					],
				],
				[
					'id'         => 4,
					'type'       => 'pronamic_pay_payment_method_selector',
					'label'      => 'Payment method',
					'isRequired' => true,
					// The selected choices are the enabled payment methods.
					'choices'    => [
						[
							'text'       => 'iDEAL | Wero',
							'value'      => 'ideal',
							'isSelected' => true,
						],
						[
							'text'       => 'Bancontact',
							'value'      => 'bancontact',
							'isSelected' => true,
						],
						[
							'text'       => 'Credit card',
							'value'      => 'credit_card',
							'isSelected' => true,
						],
						[
							'text'       => 'PayPal',
							'value'      => 'paypal',
							'isSelected' => true,
						],
					],
				],
				[
					'id'    => 5,
					'type'  => 'total',
					'label' => 'Total',
				],
			],
		]
	);

	if ( \is_wp_error( $form_id ) ) {
		WP_CLI::error( $form_id );
	}

	WP_CLI::log( \sprintf( '[1/3] Form %d (Workshop registration): added.', $form_id ) );

	$feed_id = \wp_insert_post(
		[
			'post_type'   => 'pronamic_pay_gf',
			'post_title'  => 'Workshop registration',
			'post_status' => 'publish',
			'meta_input'  => [
				'_pronamic_pay_gf_form_id'                 => $form_id,
				'_pronamic_pay_gf_config_id'               => $config_id,
				'_pronamic_pay_gf_transaction_description' => 'Workshop registration {entry_id}',
				'_pronamic_pay_gf_feed_active'             => '1',
			],
		],
		true
	);

	if ( \is_wp_error( $feed_id ) ) {
		WP_CLI::error( $feed_id );
	}

	mark( 'gravityforms', $feed_id );

	WP_CLI::log( \sprintf( '[2/3] Payment feed %d (Workshop registration): added.', $feed_id ) );

	$page_id = \wp_insert_post(
		[
			'post_type'    => 'page',
			'post_title'   => 'Workshop registration',
			'post_status'  => 'publish',
			'post_content' => \sprintf(
				"<!-- wp:paragraph -->\n<p>Join our workshop. Choose your ticket and pay online right away.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[gravityform id=\"%d\" title=\"false\" description=\"false\"]\n<!-- /wp:shortcode -->",
				$form_id
			),
		],
		true
	);

	if ( \is_wp_error( $page_id ) ) {
		WP_CLI::error( $page_id );
	}

	mark( 'gravityforms', $page_id );

	WP_CLI::log( \sprintf( '[3/3] Page %d (Workshop registration): added.', $page_id ) );

	update_state(
		'gravityforms',
		[
			'form_id'  => $form_id,
			'feed_id'  => $feed_id,
			'page_url' => \get_permalink( $page_id ),
		]
	);

	WP_CLI::success( \sprintf( 'Seeded Gravity Forms form %d with payment feed %d.', $form_id, $feed_id ) );
}

/**
 * Remove the demo data of a part and restore its options.
 *
 * @param string $part Part.
 * @return void
 */
function clean( $part ) {
	global $wpdb;

	$state = get_state();

	$post_ids = $wpdb->get_col(
		$wpdb->prepare(
			<<<SQL
			SELECT
				post_id
			FROM
				$wpdb->postmeta
			WHERE
				meta_key = '_pronamic_pay_screenshots_seed'
					AND
				meta_value = %s
			ORDER BY
				post_id DESC
			SQL,
			$part
		)
	);

	$total = \count( $post_ids );

	WP_CLI::log( \sprintf( 'Deleting %d posts of `%s`…', $total, $part ) );

	foreach ( $post_ids as $index => $post_id ) {
		$post = \get_post( (int) $post_id );

		if ( null === $post ) {
			\delete_post_meta( (int) $post_id, '_pronamic_pay_screenshots_seed' );

			WP_CLI::log( \sprintf( '[%d/%d] Post %d: skipped, already deleted.', $index + 1, $total, $post_id ) );

			continue;
		}

		$result = \wp_delete_post( $post->ID, true );

		WP_CLI::log(
			\sprintf(
				'[%d/%d] Post %d (%s, %s): %s.',
				$index + 1,
				$total,
				$post->ID,
				$post->post_type,
				$post->post_title,
				$result ? 'deleted' : 'failed'
			)
		);
	}

	$form_id = $state[ $part ]['form_id'] ?? null;

	if ( null !== $form_id ) {
		if ( \class_exists( 'GFAPI' ) ) {
			\GFAPI::delete_form( $form_id );

			WP_CLI::log( \sprintf( 'Gravity Forms form %d: deleted.', $form_id ) );
		} else {
			WP_CLI::warning( \sprintf( 'Gravity Forms is not active, form %d is not deleted.', $form_id ) );
		}
	}

	foreach ( $state[ $part ]['transients'] ?? [] as $transient ) {
		\delete_transient( $transient );
	}

	$options = $state[ $part ]['options'] ?? [];

	foreach ( $options as $name => $previous ) {
		if ( $previous['exists'] ) {
			\update_option( $name, $previous['value'] );
		} else {
			\delete_option( $name );
		}
	}

	unset( $state[ $part ] );

	if ( [] === $state ) {
		\delete_option( 'pronamic_pay_screenshots_seed' );
	} else {
		\update_option( 'pronamic_pay_screenshots_seed', $state, false );
	}

	WP_CLI::success( \sprintf( 'Cleaned `%s`: %d posts deleted, %d options restored.', $part, $total, \count( $options ) ) );
}

/**
 * Run.
 *
 * @param string[] $arguments Command and part.
 * @return void
 */
function run( $arguments ) {
	$command = $arguments[0] ?? '';
	$part    = $arguments[1] ?? ( 'clean' === $command ? 'all' : 'core' );

	$parts = [ 'gravityforms', 'woocommerce', 'core' ];

	if ( 'state' === $command ) {
		// One line of JSON, for `seedState()` in `scripts/shared/wp.js`.
		WP_CLI::line(
			(string) \wp_json_encode(
				\array_merge(
					get_state(),
					[
						'home' => \home_url(),
					]
				)
			)
		);

		return;
	}

	if ( ! \in_array( $command, [ 'seed', 'clean' ], true ) || ! \in_array( $part, [ ...$parts, 'all' ], true ) ) {
		WP_CLI::error( 'Usage: wp eval-file seed.php <seed|clean|state> [core|woocommerce|gravityforms|all]' );
	}

	prevent_side_effects();

	if ( 'clean' === $command ) {
		foreach ( 'all' === $part ? $parts : [ $part ] as $item ) {
			clean( $item );
		}

		return;
	}

	if ( 'all' === $part ) {
		WP_CLI::error( 'Seed one part at a time, `woocommerce` and `gravityforms` need their plugin to be active.' );
	}

	// Start clean, so seeding twice does not duplicate the data.
	clean( $part );

	switch ( $part ) {
		case 'core':
			seed_core();

			break;
		case 'woocommerce':
			seed_woocommerce();

			break;
		case 'gravityforms':
			seed_gravityforms();

			break;
	}
}

run( $args );
