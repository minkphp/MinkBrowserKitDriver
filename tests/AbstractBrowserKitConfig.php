<?php

namespace Behat\Mink\Tests\Driver;

use Behat\Mink\Tests\Driver\Basic\IFrameTest;
use Behat\Mink\Tests\Driver\Basic\ScreenshotTest;
use Behat\Mink\Tests\Driver\Form\SelectTest;
use Composer\InstalledVersions;

abstract class AbstractBrowserKitConfig extends AbstractConfig
{

    private const SELECT_TESTS_WITH_DISABLED_OPTIONS = [
        'testMultiselect',
        'testWithDisabledPreSelectedDoesNotSubmitByDefault',
        'testMultiWithDisabledPreSelectedDoesNotSubmitByDefault',
        'testMultiWithDisabledPreSelectedSubmitsWhenChanged',
    ];

    final public function __construct()
    {
    }

    /**
     * @return static
     */
    public static function getInstance()
    {
        return new static();
    }

    public function skipMessage($testCase, $test): ?string
    {
        if ($testCase === IFrameTest::class) {
            return 'iFrames management is not supported.';
        }

        if ($testCase === ScreenshotTest::class) {
            return 'Screenshots are not supported.';
        }

        if ($testCase === SelectTest::class && in_array($test, self::SELECT_TESTS_WITH_DISABLED_OPTIONS)) {
            // See https://github.com/minkphp/MinkBrowserKitDriver/issues/189
            // and https://github.com/symfony/symfony/pull/67397
            // and https://github.com/symfony/symfony/pull/67489
            $domCrawlerVersion = InstalledVersions::getVersion('symfony/dom-crawler');
            if ($this->isDomCrawlerWithoutSelectDisabledFix($domCrawlerVersion)) {
                return sprintf('symfony/dom-crawler %s incorrectly submits <select> with disabled option', $domCrawlerVersion);
            }
        }

        return parent::skipMessage($testCase, $test);
    }

    private function isDomCrawlerWithoutSelectDisabledFix(?string $version): bool
    {
        if ($version === null) {
            // Can't detect / parse the installed version - most likely it's a dev branch, assume it is recent.
            return false;
        }

        return (
            version_compare($version, '6.4.49', '<')
            || (version_compare($version, '7.0', '>=') && version_compare($version, '7.4.22', '<'))
            || (version_compare($version, '8.0', '>=') && version_compare($version, '8.1.10', '<'))
        );
    }

    protected function supportsJs(): bool
    {
        return false;
    }
}
