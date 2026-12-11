<?php
/**
 * کنترلر گزارش‌ها — گزارش‌های تحلیلی + خروجی با فیلتر
 */
declare(strict_types=1);

class ReportsController extends Controller
{
    public function index(): void
    {
        $periodId = $this->getInt('period_id');
        $period = $periodId ? Period::find($periodId) : null;

        // خلاصه دوره
        $summary = null;
        if ($period) {
            $summary = Database::one(
                'SELECT COUNT(s.id) AS students,
                        AVG(ph.height_cm) AS avg_height, AVG(ph.weight_kg) AS avg_weight,
                        AVG(ph.swim_score) AS avg_swim, AVG(ph.situp_score) AS avg_situp,
                        AVG(ph.run_score) AS avg_run, AVG(ph.pullup_score) AS avg_pullup,
                        SUM(sp.attendance_present) AS total_present, SUM(sp.attendance_total) AS total_sessions,
                        SUM(sp.mountain_present) AS mountain_present, SUM(sp.mountain_total) AS mountain_total,
                        SUM(sp.obstacle_present) AS obstacle_present, SUM(sp.obstacle_total) AS obstacle_total,
                        SUM(CASE WHEN ph.team_member = "yes" THEN 1 ELSE 0 END) AS team_members
                 FROM students s
                 LEFT JOIN physical_records ph ON ph.student_id = s.id
                 LEFT JOIN supplement_records sp ON sp.student_id = s.id
                 WHERE s.period_id = ?', [$periodId]
            );
        }

        // برترین‌های دوره یا کل سامانه
        $top = Student::topByAverage($periodId ?: null, 10);

        // توزیع سال تحصیلی در دوره/کل
        $byGrade = Database::all(
            'SELECT s.grade, COUNT(*) AS cnt FROM students s'
            . ($periodId ? ' WHERE s.period_id = ' . (int)$periodId : '')
            . ' GROUP BY s.grade ORDER BY s.grade'
        );

        $this->render('reports/index', [
            'periods'   => Period::all(),
            'periodId'  => $periodId,
            'period'    => $period,
            'summary'   => $summary,
            'top'       => $top,
            'byGrade'   => $byGrade,
        ]);
    }

    /** خروجی گزارش دوره (CSV / Excel) */
    public function export(): void
    {
        $format  = $this->get('format', 'csv');
        $periodId = $this->getInt('period_id');
        [$rows]  = Student::list(['period_id' => $periodId], 1, 100000);

        foreach ($rows as &$r) {
            $r['bmi'] = calc_bmi($r['weight_kg'], $r['height_cm']);
            $r['avg'] = eval_average($r);
            $r['name'] = $r['first_name'] . ' ' . $r['last_name'];
        }
        unset($r);

        $filename = 'report-' . ($periodId ? 'period' . $periodId : 'all') . '-' . date('Ymd-His');

        if ($format === 'pdf') {
            $this->renderPlain('students/print', ['rows' => $rows, 'filters' => ['period_id' => $periodId]]);
            exit;
        }

        $headers = ['رتبه', 'نام و نام خانوادگی', 'دوره', 'سال تحصیلی', 'رسته', 'گردان',
                    'BMI', 'آمادگی', 'شنا', 'شکم', 'دو', 'بارفیکس', 'میانگین',
                    'حضور', 'درصد حضور', 'کوهستان', 'موانع'];

        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
            echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";
            echo '<Worksheet ss:Name="Report"><Table>' . "\n<Row>";
            foreach ($headers as $h) { echo '<Cell><Data ss:Type="String">' . e($h) . '</Data></Cell>'; }
            echo "</Row>\n";
            // مرتب‌سازی بر اساس میانگین
            usort($rows, fn($a, $b) => ($b['avg'] ?? -1) <=> ($a['avg'] ?? -1));
            foreach ($rows as $i => $r) {
                $vals = [
                    (string)($i + 1), $r['name'], $r['period_title'], grade_fa($r['grade']), $r['branch'], $r['battalion'],
                    $r['bmi'] !== null ? number_format((float)$r['bmi'], 1, '.', '') : '',
                    fitness_fa($r['fitness_level']),
                    (string)$r['swim_score'], (string)$r['situp_score'], (string)$r['run_score'], (string)$r['pullup_score'],
                    $r['avg'] !== null ? number_format((float)$r['avg'], 2, '.', '') : '',
                    $r['attendance_total'] ? $r['attendance_present'] . '/' . $r['attendance_total'] : '',
                    $r['attendance_total'] ? round($r['attendance_present'] * 100 / max(1, $r['attendance_total'])) . '%' : '',
                    $r['mountain_total'] ? $r['mountain_present'] . '/' . $r['mountain_total'] : '',
                    $r['obstacle_total'] ? $r['obstacle_present'] . '/' . $r['obstacle_total'] : '',
                ];
                echo '<Row>';
                foreach ($vals as $v) { echo '<Cell><Data ss:Type="String">' . e($v) . '</Data></Cell>'; }
                echo "</Row>\n";
            }
            echo '</Table></Worksheet></Workbook>';
            exit;
        }

        // CSV
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $headers);
        usort($rows, fn($a, $b) => ($b['avg'] ?? -1) <=> ($a['avg'] ?? -1));
        foreach ($rows as $i => $r) {
            fputcsv($out, [
                $i + 1, $r['name'], $r['period_title'], grade_fa($r['grade']), $r['branch'], $r['battalion'],
                $r['bmi'] !== null ? number_format((float)$r['bmi'], 1, '.', '') : '',
                fitness_fa($r['fitness_level']),
                $r['swim_score'], $r['situp_score'], $r['run_score'], $r['pullup_score'],
                $r['avg'] !== null ? number_format((float)$r['avg'], 2, '.', '') : '',
                $r['attendance_total'] ? $r['attendance_present'] . '/' . $r['attendance_total'] : '',
                $r['attendance_total'] ? round($r['attendance_present'] * 100 / max(1, $r['attendance_total'])) . '%' : '',
                $r['mountain_total'] ? $r['mountain_present'] . '/' . $r['mountain_total'] : '',
                $r['obstacle_total'] ? $r['obstacle_present'] . '/' . $r['obstacle_total'] : '',
            ]);
        }
        fclose($out);
        exit;
    }
}
