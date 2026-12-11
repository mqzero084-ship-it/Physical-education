<?php
declare(strict_types=1);

class Student
{
    /** ساخت شرط WHERE بر اساس فیلترها */
    public static function buildWherePublic(array $f, array &$params): string
    {
        return self::buildWhere($f, $params);
    }

    private static function buildWhere(array $f, array &$params): string
    {
        $where = [];
        if (!empty($f['period_id']))  { $where[] = 's.period_id = ?';      $params[] = (int)$f['period_id']; }
        if (!empty($f['grade']))      { $where[] = 's.grade = ?';          $params[] = (int)$f['grade']; }
        if (!empty($f['team_level'])) { $where[] = 'ph.competition_level = ?'; $params[] = $f['team_level']; }
        if (!empty($f['q'])) {
            $like = '%' . $f['q'] . '%';
            $where[] = '(s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, " ", s.last_name) LIKE ? OR s.student_no LIKE ? OR s.national_code LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like);
        }
        return $where ? ' WHERE ' . implode(' AND ', $where) : '';
    }

    /** لیست دانشجویان با فیلتر و صفحه‌بندی */
    public static function list(array $filters, int $page, int $perPage): array
    {
        $params = [];
        $where = self::buildWhere($filters, $params);

        $total = (int)Database::val(
            "SELECT COUNT(*) FROM students s
             LEFT JOIN physical_records ph ON ph.student_id = s.id
             $where", $params
        );

        $offset = max(0, ($page - 1) * $perPage);
        $rows = Database::all(
            "SELECT s.*, p.title AS period_title, p.year AS period_year, p.status AS period_status,
                    ph.height_cm, ph.weight_kg, ph.fitness_level, ph.team_member, ph.team_name,
                    ph.competition_rank, ph.competition_level,
                    ph.swim_score, ph.situp_score, ph.run_score, ph.pullup_score,
                    sp.pe_quota, sp.pe_quota_used, sp.attendance_total, sp.attendance_present,
                    sp.mountain_total, sp.mountain_present, sp.obstacle_total, sp.obstacle_present
             FROM students s
             JOIN periods p ON p.id = s.period_id
             LEFT JOIN physical_records ph ON ph.student_id = s.id
             LEFT JOIN supplement_records sp ON sp.student_id = s.id
             $where
             ORDER BY s.id DESC
             LIMIT $perPage OFFSET $offset", $params
        );

        return [$rows, $total];
    }

    /** یک دانشجو با تمام اطلاعات وابسته */
    public static function findFull(int $id): ?array
    {
        $row = Database::one(
            'SELECT s.*, p.title AS period_title, p.year AS period_year, p.status AS period_status
             FROM students s JOIN periods p ON p.id = s.period_id
             WHERE s.id = ?', [$id]
        );
        if (!$row) { return null; }
        $row['physical']   = Database::one('SELECT * FROM physical_records WHERE student_id = ?', [$id]);
        $row['supplement'] = Database::one('SELECT * FROM supplement_records WHERE student_id = ?', [$id]);
        return $row;
    }

    /** ذخیره (ایجاد/ویرایش) به صورت تراکنشی در سه جدول */
    public static function save(array $stu, array $ph, array $sp, int $periodId, int $studentId = 0): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            if ($studentId > 0) {
                Database::q(
                    'UPDATE students SET period_id = ?, grade = ?, first_name = ?, last_name = ?, badge = ?,
                     unit = ?, battalion = ?, branch = ?, student_no = ?, personnel_no = ?, birth_place = ?,
                     residence = ?, national_code = ?, father_name = ? WHERE id = ?',
                    [
                        $periodId, $stu['grade'], $stu['first_name'], $stu['last_name'], $stu['badge'],
                        $stu['unit'], $stu['battalion'], $stu['branch'], $stu['student_no'], $stu['personnel_no'],
                        $stu['birth_place'], $stu['residence'], $stu['national_code'], $stu['father_name'], $studentId
                    ]
                );
                $id = $studentId;
            } else {
                Database::q(
                    'INSERT INTO students (period_id, grade, first_name, last_name, badge, unit, battalion, branch,
                     student_no, personnel_no, birth_place, residence, national_code, father_name)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $periodId, $stu['grade'], $stu['first_name'], $stu['last_name'], $stu['badge'],
                        $stu['unit'], $stu['battalion'], $stu['branch'], $stu['student_no'], $stu['personnel_no'],
                        $stu['birth_place'], $stu['residence'], $stu['national_code'], $stu['father_name']
                    ]
                );
                $id = (int)$pdo->lastInsertId();
            }

            // اطلاعات ثانویه
            Database::q(
                'INSERT INTO physical_records (student_id, height_cm, weight_kg, fitness_level, team_member,
                 team_name, competition_rank, competition_level, swim_score, situp_score, run_score, pullup_score)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE height_cm = VALUES(height_cm), weight_kg = VALUES(weight_kg),
                 fitness_level = VALUES(fitness_level), team_member = VALUES(team_member),
                 team_name = VALUES(team_name), competition_rank = VALUES(competition_rank),
                 competition_level = VALUES(competition_level), swim_score = VALUES(swim_score),
                 situp_score = VALUES(situp_score), run_score = VALUES(run_score), pullup_score = VALUES(pullup_score)',
                [
                    $id, $ph['height_cm'], $ph['weight_kg'], $ph['fitness_level'], $ph['team_member'],
                    $ph['team_name'], $ph['competition_rank'], $ph['competition_level'],
                    $ph['swim_score'], $ph['situp_score'], $ph['run_score'], $ph['pullup_score']
                ]
            );

            // اطلاعات تکمیلی
            Database::q(
                'INSERT INTO supplement_records (student_id, pe_quota, pe_quota_used, attendance_total,
                 attendance_present, mountain_total, mountain_present, obstacle_total, obstacle_present)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE pe_quota = VALUES(pe_quota), pe_quota_used = VALUES(pe_quota_used),
                 attendance_total = VALUES(attendance_total), attendance_present = VALUES(attendance_present),
                 mountain_total = VALUES(mountain_total), mountain_present = VALUES(mountain_present),
                 obstacle_total = VALUES(obstacle_total), obstacle_present = VALUES(obstacle_present)',
                [
                    $id, $sp['pe_quota'], $sp['pe_quota_used'], $sp['attendance_total'], $sp['attendance_present'],
                    $sp['mountain_total'], $sp['mountain_present'], $sp['obstacle_total'], $sp['obstacle_present']
                ]
            );

            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            Database::q('DELETE FROM supplement_records WHERE student_id = ?', [$id]);
            Database::q('DELETE FROM physical_records WHERE student_id = ?', [$id]);
            Database::q('DELETE FROM students WHERE id = ?', [$id]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function latest(int $n = 5): array
    {
        return Database::all(
            'SELECT s.*, p.title AS period_title FROM students s
             JOIN periods p ON p.id = s.period_id
             ORDER BY s.created_at DESC, s.id DESC LIMIT ' . max(1, min(20, $n))
        );
    }

    /** آمار کلی داشبورد */
    public static function stats(): array
    {
        $one = fn(string $sql) => Database::one($sql);
        return [
            'total' => (int)Database::val('SELECT COUNT(*) FROM students'),
            'periods' => (int)Database::val("SELECT COUNT(*) FROM periods WHERE status = 'active'"),
            'avg_bmi' => $one('SELECT AVG(ph.weight_kg / POWER(ph.height_cm / 100, 2)) AS v
                               FROM physical_records ph
                               WHERE ph.weight_kg > 0 AND ph.height_cm > 0'),
            'avg_eval' => $one('SELECT AVG(x.s) AS v FROM (
                                   SELECT (COALESCE(swim_score,0)+COALESCE(situp_score,0)+COALESCE(run_score,0)+COALESCE(pullup_score,0))
                                   / (CASE WHEN swim_score IS NULL THEN 0 ELSE 1 END + CASE WHEN situp_score IS NULL THEN 0 ELSE 1 END
                                      + CASE WHEN run_score IS NULL THEN 0 ELSE 1 END + CASE WHEN pullup_score IS NULL THEN 0 ELSE 1 END) AS s
                                   FROM physical_records
                                   WHERE swim_score IS NOT NULL OR situp_score IS NOT NULL OR run_score IS NOT NULL OR pullup_score IS NOT NULL
                                ) x'),
            'attendance' => $one('SELECT SUM(attendance_present) AS p, SUM(attendance_total) AS t FROM supplement_records'),
            'by_period' => Database::all(
                'SELECT p.id, p.title, p.year, p.status, COUNT(s.id) AS cnt
                 FROM periods p LEFT JOIN students s ON s.period_id = p.id
                 GROUP BY p.id ORDER BY p.year'
            ),
            'by_grade' => Database::all(
                'SELECT s.grade, COUNT(*) AS cnt FROM students s GROUP BY s.grade ORDER BY s.grade'
            ),
        ];
    }

    /** رتبه‌بندی داخل دوره (کلی و جزئی) برای یک دانشجو */
    public static function rankInPeriod(int $studentId, int $periodId): array
    {
        $rows = Database::all(
            'SELECT s.id, ph.swim_score, ph.situp_score, ph.run_score, ph.pullup_score
             FROM students s LEFT JOIN physical_records ph ON ph.student_id = s.id
             WHERE s.period_id = ?', [$periodId]
        );
        $result = ['overall' => null, 'total' => count($rows), 'items' => []];
        if (!$rows) { return $result; }

        // میانگین هر دانشجو
        $avgs = [];
        foreach ($rows as $r) {
            $avgs[$r['id']] = eval_average($r);
        }
        $withAvg = array_filter($avgs, fn($v) => $v !== null);
        arsort($withAvg);
        $rank = 0; $prev = null; $pos = 0;
        foreach ($withAvg as $sid => $avg) {
            $pos++;
            if ($prev === null || $avg < $prev) { $rank = $pos; $prev = $avg; }
            if ($sid === $studentId) { $result['overall'] = $rank; }
        }
        $result['overall'] = $result['overall'] ?? null;
        $result['ranked_count'] = count($withAvg);

        // رتبه جزئی هر آیتم
        foreach (['swim_score', 'situp_score', 'run_score', 'pullup_score'] as $key) {
            $items = [];
            foreach ($rows as $r) {
                if ($r[$key] !== null && $r[$key] !== '') { $items[$r['id']] = (float)$r[$key]; }
            }
            arsort($items);
            $rank = 0; $prev = null; $pos = 0; $mine = null;
            foreach ($items as $sid => $v) {
                $pos++;
                if ($prev === null || $v < $prev) { $rank = $pos; $prev = $v; }
                if ($sid === $studentId) { $mine = $rank; break; }
            }
            $result['items'][$key] = ['rank' => $mine, 'count' => count($items)];
        }
        return $result;
    }

    /** برترین دانشجویان یک دوره بر اساس میانگین نمرات */
    public static function topByAverage(?int $periodId = null, int $n = 5): array
    {
        $where = $periodId ? ' WHERE s.period_id = ' . (int)$periodId : '';
        $rows = Database::all(
            "SELECT s.id, s.first_name, s.last_name, s.grade, s.student_no, p.title AS period_title,
                    ph.swim_score, ph.situp_score, ph.run_score, ph.pullup_score
             FROM students s
             JOIN periods p ON p.id = s.period_id
             LEFT JOIN physical_records ph ON ph.student_id = s.id
             $where"
        );
        $list = [];
        foreach ($rows as $r) {
            $avg = eval_average($r);
            if ($avg !== null) { $list[] = ['row' => $r, 'avg' => $avg]; }
        }
        usort($list, fn($a, $b) => $b['avg'] <=> $a['avg']);
        return array_slice($list, 0, $n);
    }
}
