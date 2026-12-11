<?php
/**
 * کنترلر داشبورد — آمار کلی سامانه بر اساس دیتابیس
 */
declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        $stats = Student::stats();

        // توزیع سطح آمادگی جسمانی
        $stats['fitness_dist'] = Database::all(
            "SELECT fitness_level, COUNT(*) AS cnt FROM physical_records
             WHERE fitness_level IS NOT NULL GROUP BY fitness_level"
        );

        // توزیع عضویت تیمی
        $stats['team_dist'] = Database::all(
            "SELECT team_member, COUNT(*) AS cnt FROM physical_records GROUP BY team_member"
        );
        $teamYes = 0;
        foreach ($stats['team_dist'] as $t) {
            if ($t['team_member'] === 'yes') { $teamYes = (int)$t['cnt']; }
        }
        $stats['team_yes'] = $teamYes;

        $this->render('dashboard/index', [
            'stats'    => $stats,
            'latest'   => Student::latest(6),
            'topList'  => Student::topByAverage(null, 5),
            'logs'     => ActivityLog::latest(6),
        ]);
    }
}
