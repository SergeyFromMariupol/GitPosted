<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/payload/src/publication-plan.php';
$tz=new DateTimeZone('Europe/Moscow');
$now=new DateTimeImmutable('2026-12-07 15:00:00',$tz);
$dates=[];foreach(range(30,35)as$m)$dates[]='07.12.2026  18:'.$m;
$expected=[];foreach(range(30,35)as$m)$expected[]='2026-12-07 18:'.$m.':00';
$count=0;
foreach(["\n", "\r\n", ', ']as$separator){
    $actual=PostedPublicationPlan::dates(implode($separator,array_reverse($dates)),$tz,$tz,$now);
    if($actual!==$expected)throw new RuntimeException('List parsing or sorting failed.');$count++;
}
foreach(['31.02.2027 18:30','07.12.2026 14:59','07.12.2026 18:30','07.12.2026 24:00','garbage']as$invalid){
    try{PostedPublicationPlan::dates($dates[0].', '.$invalid,$tz,$tz,$now);}catch(InvalidArgumentException){$count++;continue;}
    throw new RuntimeException('Invalid list was accepted.');
}
$other=new DateTimeZone('Asia/Vladivostok');
$actual=PostedPublicationPlan::dates('08.12.2026 00:30, 08.12.2026 00:31',$other,$tz,$now);
if($actual!==['2026-12-07 17:30:00','2026-12-07 17:31:00'])throw new RuntimeException('Timezone conversion failed.');$count++;
echo 'PASS '.$count." schedule-list parser cases; no DB or API.\n";
