<?php
declare(strict_types=1);

/**
 * Pure pass/fail calculation, with no database access.
 *
 * The core total counts each core item only up to its own minimum, which is how
 * the live system arrives at 9 of 10 for a student missing one item while
 * holding far more than 3 elective activities.
 */
function at_summarize(array $activities, array $criteria, array $coreItems): array
{
    $s = ['uni' => ['n' => 0, 'h' => 0], 'grad' => ['n' => 0, 'h' => 0], 'areas' => [], 'core' => []];
    for ($i = 1; $i <= 5; $i++) {
        $s['areas'][$i] = ['n' => 0, 'h' => 0];
    }
    $coreCount = [];
    foreach ($activities as $a) {
        $hours = (int) $a['hours'];
        if ($a['type'] === 'university') {
            $s['uni']['n']++;
            $s['uni']['h'] += $hours;
            $no = (int) $a['core_no'];
            $coreCount[$no] = ($coreCount[$no] ?? 0) + 1;
        } else {
            $s['grad']['n']++;
            $s['grad']['h'] += $hours;
            $s['areas'][(int) $a['area_no']]['n']++;
            $s['areas'][(int) $a['area_no']]['h'] += $hours;
        }
    }

    $coreDone = $coreMin = 0;
    foreach ($coreItems as $item) {
        $n = $coreCount[(int) $item['no']] ?? 0;
        $min = (int) $item['min_activities'];
        $s['core'][] = ['no' => (int) $item['no'], 'name' => $item['name'], 'n' => $n, 'min' => $min];
        $coreDone += min($n, $min);
        $coreMin += $min;
    }
    $areasDone = count(array_filter($s['areas'], fn($a) => $a['n'] >= 1));

    $s['total'] = ['n' => $s['uni']['n'] + $s['grad']['n'], 'h' => $s['uni']['h'] + $s['grad']['h']];
    $s['have'] = [
        'uni_n' => $s['uni']['n'], 'uni_h' => $s['uni']['h'], 'core' => $coreDone,
        'grad_n' => $s['grad']['n'], 'grad_h' => $s['grad']['h'], 'areas' => $areasDone,
        'total_n' => $s['total']['n'], 'total_h' => $s['total']['h'],
    ];
    $s['need'] = [
        'uni_n' => (int) $criteria['uni_min_activities'], 'uni_h' => (int) $criteria['uni_min_hours'],
        'core' => $coreMin,
        'grad_n' => (int) $criteria['grad_min_activities'], 'grad_h' => (int) $criteria['grad_min_hours'],
        'areas' => (int) $criteria['grad_min_areas'],
        'total_n' => (int) $criteria['total_min_activities'], 'total_h' => (int) $criteria['total_min_hours'],
    ];
    $s['left'] = [];
    foreach ($s['need'] as $key => $need) {
        $s['left'][$key] = max(0, $need - $s['have'][$key]);
    }
    $s['passed'] = array_sum($s['left']) === 0;
    return $s;
}
