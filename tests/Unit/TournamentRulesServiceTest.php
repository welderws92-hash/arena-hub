<?php

namespace Tests\Unit;
use App\Services\TournamentRuleService;
use PHPUnit\Framework\TestCase;

class TournamentRulesServiceTest extends TestCase
{
    public function testReturnsTrueForSomeoneAged16(): void
    {
        $service = new TournamentRuleService();

        $result = $service->isElegibleAge('2010-05-10', '2026-11-26');

        $this->assertTrue($result);
    }

    public function testReturnsFalseForSomeoneAged15(): void
    {

        $service = new TournamentRuleService();

        $result = $service->isElegibleAge('2011-05-10', '2026-11-26');

        $this->assertFalse($result);
    }

    public function testReturnsFalseForSomeoneBornInTheFuture(): void
    {
        $service = new TournamentRuleService();

        $result = $service->isElegibleAge('2027-01-01', '2026-11-26');

        $this->assertFalse($result);
    }

    public function testReturnsFalseForSomeoneOneDayBeforeTheir16thBirthday(): void
    {
        $service = new TournamentRuleService();

        $result = $service->isElegibleAge('2010-11-27', '2026-11-26');

        $this->assertFalse($result);
    }

    public function testCalculatesThePrizeDistribution(): void
    {
        $service = new TournamentRuleService();

        $result = $service->calculatePrizeDistribution(50.00, 8);

        $this->assertSame(400.00, $result['gross_total']);
        $this->assertSame(40.00, $result['platform_fee']);
        $this->assertSame(360.00, $result['net_prize_pool']);
        $this->assertSame(252.00, $result['first_place']);
        $this->assertSame(108.00, $result['second_place']);
    }

    public function testCalculatesTheRanking(): void
    {
        $service = new TournamentRuleService();

        $winnerPoints = $service->calculateUpdateRanking(100, true);
        $loserPoints = $service->calculateUpdateRanking(100, false);

        $this->assertSame(125, $winnerPoints);
        $this->assertSame(90, $loserPoints);
    }
}
