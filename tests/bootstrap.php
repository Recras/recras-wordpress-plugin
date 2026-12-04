<?php

$recras_tests_dir = getenv('WP_TESTS_DIR');
if (!$recras_tests_dir) {
	// Same lookup as bin/install-wp-tests.sh: macOS sets TMPDIR to a per-user folder instead of /tmp
	$recras_tmp_dir = rtrim(getenv('TMPDIR') ?: '/tmp', '/');
	$recras_tests_dir = $recras_tmp_dir . '/wordpress-tests-lib';
}

require_once $recras_tests_dir . '/includes/functions.php';
//require_once $recras_tests_dir . '/includes/testcase.php';
require_once $recras_tests_dir . '/includes/bootstrap.php';
require_once __DIR__ . '/Fixtures.php';
require_once __DIR__ . '/FakeRecrasApi.php';
require_once __DIR__ . '/WordPressUnitTestCase.php';

// Never talk to a real Recras instance during tests
\Recras\FakeRecrasApi::install();
require dirname(__DIR__) . '/recras-wordpress-plugin.php';

update_option('recras_currency', '€');
update_option('recras_domain', 'demo.recras.nl');
update_option('recras_decimal', '.');
