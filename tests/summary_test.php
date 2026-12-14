<?php
// php tests/summary_test.php
declare(strict_types=1);
require __DIR__ . '/../ActivityTranscript/inc/summary.php';

$failed = 0;
function check(bool $ok, string $what): void
{
    global $failed;
    echo ($ok ? 'ok   ' : 'FAIL ') . $what . "\n";
    $failed += $ok ? 0 : 1;
}

$criteria = ['uni_min_activities' => 10, 'uni_min_hours' => 30, 'grad_min_activities' => 10, 'grad_min_hours' => 30,
    'grad_min_areas' => 5, 'total_min_activities' => 20, 'total_min_hours' => 60];
$core = [];
for ($i = 1; $i <= 8; $i++) {
    $core[] = ['no' => $i, 'name' => "item $i", 'min_activities' => $i === 8 ? 3 : 1];
}
$uni = fn(int $no, int $times = 1) => array_fill(0, $times, ['type' => 'university', 'core_no' => $no, 'area_no' => null, 'hours' => 3]);
$grad = fn(int $area, int $times) => array_fill(0, $times, ['type' => 'graduate', 'core_no' => null, 'area_no' => $area, 'hours' => 3]);
$allGrad = array_merge($grad(1, 2), $grad(2, 2), $grad(3, 2), $grad(4, 2), $grad(5, 2));
$sixCore = array_merge($uni(1), $uni(2), $uni(3), $uni(4), $uni(5), $uni(6));

$r = at_summarize([], $criteria, $core);
check(!$r['passed'] && $r['left']['core'] === 10 && $r['left']['areas'] === 5, 'no activities: everything is left');

$r = at_summarize(array_merge($sixCore, $uni(8, 18), $allGrad), $criteria, $core);
check($r['have']['core'] === 9 && $r['left']['core'] === 1, 'extra electives do not replace a missing core item');
check($r['left']['uni_n'] === 0 && !$r['passed'], 'one missing core item alone fails the student');

$r = at_summarize(array_merge($sixCore, $uni(7), $uni(8, 3), $allGrad), $criteria, $core);
check($r['passed'] && $r['total'] === ['n' => 20, 'h' => 60], 'exactly on every minimum passes');

$r = at_summarize(array_merge($sixCore, $uni(7), $uni(8, 3), $grad(1, 20)), $criteria, $core);
check(!$r['passed'] && $r['left']['areas'] === 4, 'activities in one area only fail');

exit($failed ? 1 : 0);
