<?php
// Run with: php tests/browser-return.php
define('ABSPATH', __DIR__);
class WC_Payment_Gateway {}
class ReturnRejected extends RuntimeException {}
class OrderLookup extends RuntimeException {}

function wp_salt($scheme) { return 'test-only-wordpress-salt'; }
function wp_unslash($value) { return $value; }
function sanitize_key($value) { return $value; }
function esc_html__($message, $domain) { return $message; }
function site_url($path) { return 'https://shop.example' . $path; }
function add_query_arg($args, $url) { return $url . '?' . http_build_query($args); }
function wp_die($message, $title, $args) {
	throw new ReturnRejected($message, $args['response']);
}
function wc_get_order($id) { throw new OrderLookup('Order lookup', $id); }

require __DIR__ . '/../includes/class-wc-gateway-paydo.php';

$class = new ReflectionClass(WC_Gateway_Paydo::class);
$gateway = $class->newInstanceWithoutConstructor();
$return_url = $class->getMethod('get_browser_return_url');
if (PHP_VERSION_ID < 80100) {
	$return_url->setAccessible(true);
}
$_SERVER['REQUEST_METHOD'] = 'GET';

foreach (['success', 'fail'] as $type) {
	parse_str(parse_url($return_url->invoke($gateway, 42, $type), PHP_URL_QUERY), $valid);
	$invalid_queries = [
		array_diff_key($valid, ['paydoToken' => true]),
		array_replace($valid, ['paydoToken' => str_repeat('0', 64)]),
		array_replace($valid, ['paydoToken' => [$valid['paydoToken']]]),
		array_replace($valid, ['orderId' => '43']),
		array_replace($valid, ['paydo' => $type === 'success' ? 'fail' : 'success']),
	];

	foreach ($invalid_queries as $_GET) {
		try {
			$gateway->check_ipn_response();
			throw new RuntimeException('Expected a rejected browser return');
		} catch (ReturnRejected $error) {
			if ($error->getCode() !== 403 || strpos($error->getMessage(), 'key=') !== false) {
				throw $error;
			}
		}
	}

	$_GET = $valid;
	try {
		$gateway->check_ipn_response();
		throw new RuntimeException('Expected a valid return to reach order lookup');
	} catch (OrderLookup $lookup) {
		if ($lookup->getCode() !== 42) {
			throw $lookup;
		}
	}
}

echo "Browser return regression checks passed.\n";
