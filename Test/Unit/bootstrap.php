<?php
/**
 * CoullWorks Banner Slider for Magento 2.
 *
 * @author    danrcoull <ttechitsolutions@gmail.com>
 * @copyright Copyright (c) 2020-2026 CoullWorks
 * @license   Proprietary — see LICENSE.txt
 * @link      https://github.com/CoullWorks/magento2-hero-banner-slider
 */

/**
 * PHPUnit bootstrap for the standalone unit suite.
 *
 * The suite runs against the Composer autoloader of this module, not a full
 * Magento install, so two things the application normally provides are missing:
 * the global __() helper and a Phrase renderer. Without them any code path that
 * builds a message (__('Delete %1', ...)) or casts a Phrase to string asks the
 * ObjectManager, which is not initialised here, and the test errors out.
 * Magento's own dev/tests/unit bootstrap does the same two things.
 */

declare(strict_types=1);

$autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    fwrite(
        STDERR,
        "vendor/autoload.php is missing. Run `composer install` in the module root"
        . " (the CI workflow shows the Magento repository and dev packages it needs)." . PHP_EOL
    );
    exit(1);
}
require $autoload;

if (!function_exists('__')) {
    /**
     * Create a translatable Phrase, as app/functions.php does in a Magento install.
     *
     * @param mixed ...$arguments
     * @return \Magento\Framework\Phrase
     */
    function __(...$arguments): \Magento\Framework\Phrase
    {
        $text = (string) array_shift($arguments);
        if (isset($arguments[0]) && is_array($arguments[0])) {
            $arguments = $arguments[0];
        }

        return new \Magento\Framework\Phrase($text, $arguments);
    }
}

\Magento\Framework\Phrase::setRenderer(new \Magento\Framework\Phrase\Renderer\Placeholder());
