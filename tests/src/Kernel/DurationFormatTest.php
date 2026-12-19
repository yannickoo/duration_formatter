<?php

namespace Drupal\Tests\duration_formatter\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests duration_formatter_format().
 *
 * @group duration_formatter
 */
#[RunTestsInSeparateProcesses]
class DurationFormatTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['duration_formatter'];

  /**
   * Tests formatting of integer and float values.
   *
   * @dataProvider provider
   */
  public function testFormat($value, string $expected): void {
    $this->assertSame($expected, duration_formatter_format($value));
  }

  /**
   * Data provider.
   */
  public static function provider(): array {
    return [
      [0, '00:00'],
      [59, '00:59'],
      [61, '01:01'],
      [3661, '01:01:01'],
      // Fractional values (float/decimal fields) must not raise implicit
      // float to int conversion deprecations on PHP 8.1+.
      [90.5, '01:30'],
      [3661.9, '01:01:01'],
      ['125', '02:05'],
    ];
  }

}
