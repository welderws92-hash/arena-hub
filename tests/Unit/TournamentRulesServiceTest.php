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