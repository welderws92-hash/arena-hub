<?php

use App\Services\TournamentRuleService;

test('returns true for someone aged 16', function (){
    $service = new TournamentRuleService();

    $result = $service->isElegibleAge('2010-05-10', '2026-11-26');

    expect($result)->toBeTrue();
});

test('returns false for someone aged 15', function (){
    $service = new TournamentRuleService();

    $result=$service->isElegibleAge('2011-05-10', '2026-11-26');
    
        expect($result)->toBeFalse();
});

test ('returns false for someone born in the future', function (){
    $service = new TournamentRuleService();

    $result=$service->isElegibleAge('2027-01-01', '2026-11-26');

    expect($result)->toBeFalse();
});
test('returns false for someone falt 1 day before their 16th birthday', function (){
    $service = new TournamentRuleService();

    $result=$service -> isElegibleAge('2010-11-27', '2026-11-26');

     expect($result)->toBeFalse();
});

test('calculates the prize distribution', function (){
$service = new TournamentRuleService();

$result = $service->calculatePrizeDistribution(50.00, 8);

expect($result['gross_total'])->toBe(400.00);
expect($result['platform_fee'])->toBe(40.00);
expect($result['net_prize_pool'])->toBe(360.00);
expect($result['first_place'])->toBe(252.00);
expect($result['second_place'])->toBe(108.00);
});
test('calculate the ranking', function (){
    $service = new TournamentRuleService();

    $result = $service->calculateUpdateRanking(100, true);
    $result = $service->calculateUpdateRanking(100, false);
    expect($result)->toBe(125);
    expect($result)->toBe(90);
});
