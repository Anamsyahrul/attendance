<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../web/bootstrap.php';

class HelpersTest extends TestCase
{
    public function testWeeklyOffDaysParsing()
    {
        $_ENV['WEEKLY_OFF_DAYS'] = '5, 7';
        $GLOBALS['ENV']['WEEKLY_OFF_DAYS'] = '5,7';
        $days = weekly_off_days();
        sort($days);
        $this->assertEquals([5,7], $days);
    }
}
