<?php
/**
 * کنترلر دانشجویان — لیست/فیلتر/صفحه‌بندی/افزودن/ویرایش/مشاهده/حذف
 * + عملیات گروهی + خروجی CSV / Excel / PDF (با فیلتر)
 */
declare(strict_types=1);

class StudentsController extends Controller
{
    private const PER_PAGE = 10;

    /** جمع‌آوری فیلترها از رشته کوئری */
    private function filters(): array
    {
        return [
            'period_id'  => $this->getInt('period_id'),
            'grade'      => $this->getInt('grade'),
            'team_level' => $this->get('team_level'),
            'q'          => $this->get('q'),
        ];
    }

    /** لیست دانشجویان (زیرمجموعه دوره) */
    public function index(): void
    {
        $filters = $this->filters();
        $page    = max(1, $this->getInt('page', 1));
        [$rows, $total] = Student::list($filters, $page, self::PER_PAGE);
        $pages = (int)ceil($total / self::PER_PAGE);

        $this->render('students/index', [
            'rows'      => $rows,
            'total'     => $total,
            'page'      => $page,
            'pages'     => max(1, $pages),
            'filters'   => $filters,
            'periods'   => Period::all(),
        ]);
    }

    /** فرم افزودن */
    public function add(): void
    {
        $periods = Period::all();
        if (!$periods) {
            flash('warning', 'ابتدا یک دوره (سال ورودی) ایجاد کنید.');
            $this->redirect('periods/index');
        }
        $this->render('students/add', [
            'periods'     => $periods,
            'selectedPeriod' => (int)($this->get('period_id') ?: (Period::active()['id'] ?? 0)),
        ]);
    }

    /** پردازش افزودن */
    public function create(): void
    {
        if (!$this->isPost()) { $this->redirect('students/add'); }
        $this->checkCsrf();

        [$stu, $ph, $sp, $errors] = $this->collectFormData();

        if ($errors) {
            keep_errors($errors);
            $this->rememberOld($_POST);
            $this->redirect('students/add');
        }

        $id = Student::save($stu, $ph, $sp, (int)$stu['period_id']);
        ActivityLog::add('student_create', 'افزودن دانشجو: ' . $stu['first_name'] . ' ' . $stu['last_name']);
        flash('success', 'دانشجوی «' . $stu['first_name'] . ' ' . $stu['last_name'] . '» با موفقیت ثبت شد.');
        $this->redirect('students/view', ['id' => $id]);
    }

    /** فرم ویرایش */
    public function edit(): void
    {
        $id = $this->getInt('id');
        $student = Student::findFull($id);
        if (!$student) { flash('danger', 'دانشجو یافت نشد.'); $this->redirect('students/index'); }

        $this->render('students/edit', [
            's'       => $student,
            'periods' => Period::all(),
        ]);
    }

    /** پردازش ویرایش */
    public function update(): void
    {
        if (!$this->isPost()) { $this->redirect('students/index'); }
        $this->checkCsrf();
        $id = $this->getInt('id');

        $student = Student::findFull($id);
        if (!$student) { flash('danger', 'دانشجو یافت نشد.'); $this->redirect('students/index'); }

        [$stu, $ph, $sp, $errors] = $this->collectFormData();

        if ($errors) {
            keep_errors($errors);
            $this->rememberOld($_POST);
            $this->redirect('students/edit', ['id' => $id]);
        }

        Student::save($stu, $ph, $sp, (int)$stu['period_id'], $id);
        ActivityLog::add('student_update', 'ویرایش دانشجو: ' . $stu['first_name'] . ' ' . $stu['last_name']);
        flash('success', 'اطلاعات دانشجو با موفقیت به‌روزرسانی شد.');
        $this->redirect('students/view', ['id' => $id]);
    }

    /** پرونده کامل دانشجو */
    public function view(): void
    {
        $id = $this->getInt('id');
        $student = Student::findFull($id);
        if (!$student) { flash('danger', 'دانشجو یافت نشد.'); $this->redirect('students/index'); }

        $rank = Student::rankInPeriod($id, (int)$student['period_id']);
        $this->render('students/view', ['s' => $student, 'rank' => $rank]);
    }

    /** حذف */
    public function delete(): void
    {
        if (!$this->isPost()) { $this->redirect('students/index'); }
        $this->checkCsrf();
        $id = $this->getInt('id');
        $student = Student::findFull($id);
        if ($student) {
            Student::delete($id);
            ActivityLog::add('student_delete', 'حذف دانشجو: ' . $student['first_name'] . ' ' . $student['last_name']);
            flash('success', 'دانشجو حذف شد.');
        } else {
            flash('danger', 'دانشجو یافت نشد.');
        }
        $this->redirect('students/index');
    }

    /** عملیات گروهی روی دانشجویان انتخاب‌شده */
    public function bulk(): void
    {
        if (!$this->isPost()) { $this->redirect('students/index'); }
        $this->checkCsrf();

        $ids = array_map('intval', (array)($_POST['ids'] ?? []));
        $ids = array_values(array_filter($ids));
        $action = $this->post('bulk_action');

        if (!$ids) { flash('warning', 'هیچ دانشجویی انتخاب نشده است.'); $this->back(); }

        $count = 0;
        switch ($action) {
            case 'present':   // ثبت حضور +۱ جلسه تربیت بدنی
                foreach ($ids as $id) {
                    Database::q(
                        'UPDATE supplement_records SET attendance_total = attendance_total + 1, attendance_present = attendance_present + 1 WHERE student_id = ?',
                        [$id]
                    );
                    $count++;
                }
                ActivityLog::add('bulk_present', "ثبت گروهی حضور برای {$count} دانشجو");
                flash('success', "حضور برای {$count} دانشجو ثبت شد.");
                break;

            case 'absent':    // ثبت غیبت +۱ جلسه
                foreach ($ids as $id) {
                    Database::q(
                        'UPDATE supplement_records SET attendance_total = attendance_total + 1 WHERE student_id = ?',
                        [$id]
                    );
                    $count++;
                }
                ActivityLog::add('bulk_absent', "ثبت گروهی غیبت برای {$count} دانشجو");
                flash('success', "غیبت برای {$count} دانشجو ثبت شد.");
                break;

            case 'use_quota': // مصرف یک مرخصی ورزشی
                foreach ($ids as $id) {
                    Database::q(
                        'UPDATE supplement_records SET pe_quota_used = LEAST(pe_quota_used + 1, pe_quota) WHERE student_id = ?',
                        [$id]
                    );
                    $count++;
                }
                ActivityLog::add('bulk_quota', "مصرف گروهی مرخصی ورزشی برای {$count} دانشجو");
                flash('success', "یک مرخصی ورزشی برای {$count} دانشجو کسر شد.");
                break;

            case 'delete':
                foreach ($ids as $id) { Student::delete($id); $count++; }
                ActivityLog::add('bulk_delete', "حذف گروهی {$count} دانشجو");
                flash('success', "{$count} دانشجو حذف شد.");
                break;

            default:
                flash('warning', 'عملیات نامعتبر است.');
        }
        $this->redirect('students/index', array_filter($this->filters()));
    }

    /** خروجی CSV / Excel / PDF بر اساس فیلترها */
    public function export(): void
    {
        $format  = $this->get('format', 'csv');
        $filters = $this->filters();
        [$rows]  = Student::list($filters, 1, 100000);

        foreach ($rows as &$r) {
            $r['bmi']  = calc_bmi($r['weight_kg'], $r['height_cm']);
            $r['avg']  = eval_average($r);
            $r['name'] = $r['first_name'] . ' ' . $r['last_name'];
        }
        unset($r);

        $filename = 'students-' . date('Ymd-His');
        switch ($format) {
            case 'excel':
                $this->exportExcel($rows, $filename);
                break;
            case 'pdf':
                $this->renderPlain('students/print', ['rows' => $rows, 'filters' => $filters]);
                break;
            default:
                $this->exportCsv($rows, $filename);
        }
        exit;
    }

    /* ---------- خروجی CSV (UTF-8 با BOM برای سازگاری اکسل) ---------- */
    private function exportCsv(array $rows, string $filename): void
    {
        $headers = ['ردیف', 'دوره', 'سال', 'نام و نام خانوادگی', 'سال تحصیلی', 'نشان', 'یگان', 'گردان', 'رسته',
                    'شماره دانشجویی', 'شماره پرسنلی', 'محل تولد', 'محل سکونت', 'کد ملی', 'نام پدر',
                    'قد (سانتی‌متر)', 'وزن (کیلوگرم)', 'BMI', 'وضعیت BMI', 'آمادگی جسمانی',
                    'عضو تیم', 'نام تیم', 'سطح مسابقات', 'رتبه مسابقات',
                    'نمره شنا', 'نمره شکم', 'نمره دو', 'نمره بارفیکس', 'میانگین نمرات',
                    'سهمیه مرخصی', 'مرخصی مصرفی', 'کل جلسات', 'حضور', 'درصد حضور',
                    'تمرین کوهستان', 'موانع نظامی'];

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM

        fputcsv($out, $headers);
        $i = 0;
        foreach ($rows as $r) {
            $i++;
            $bmi = $r['bmi'];
            fputcsv($out, [
                $i, $r['period_title'], $r['period_year'], $r['name'], grade_fa($r['grade']), $r['badge'], $r['unit'],
                $r['battalion'], $r['branch'], $r['student_no'], $r['personnel_no'], $r['birth_place'],
                $r['residence'], $r['national_code'], $r['father_name'],
                $r['height_cm'], $r['weight_kg'], $bmi !== null ? number_format((float)$bmi, 1, '.', '') : '',
                $bmi !== null ? bmi_label((float)$bmi) : '', fitness_fa($r['fitness_level']),
                yesno_fa($r['team_member']), $r['team_name'] ?? '', comp_level_fa($r['competition_level'] ?? ''),
                $r['competition_rank'] ?? '',
                $r['swim_score'], $r['situp_score'], $r['run_score'], $r['pullup_score'],
                $r['avg'] !== null ? number_format((float)$r['avg'], 2, '.', '') : '',
                $r['pe_quota'], $r['pe_quota_used'], $r['attendance_total'], $r['attendance_present'],
                $r['attendance_total'] > 0 ? round($r['attendance_present'] * 100 / $r['attendance_total']) . '%' : '',
                ($r['mountain_total'] ? $r['mountain_present'] . '/' . $r['mountain_total'] : ''),
                ($r['obstacle_total'] ? $r['obstacle_present'] . '/' . $r['obstacle_total'] : ''),
            ]);
        }
        fclose($out);
    }

    /* ---------- خروجی اکسل (SpreadsheetML — بدون کتابخانه خارجی) ---------- */
    private function exportExcel(array $rows, string $filename): void
    {
        $headers = ['ردیف', 'دوره', 'نام و نام خانوادگی', 'سال تحصیلی', 'نشان', 'یگان', 'گردان', 'رسته',
                    'شماره دانشجویی', 'شماره پرسنلی', 'کد ملی', 'نام پدر',
                    'قد', 'وزن', 'BMI', 'آمادگی جسمانی', 'عضو تیم', 'نام تیم', 'سطح مسابقات', 'رتبه مسابقات',
                    'شنا', 'شکم', 'دو', 'بارفیکس', 'میانگین',
                    'سهمیه مرخصی', 'مصرف مرخصی', 'کل جلسات', 'حضور', 'کوهستان', 'موانع'];

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
           . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";
        echo '<Worksheet ss:Name="Students"><Table>' . "\n";
        echo '<Row>';
        foreach ($headers as $h) { echo '<Cell><Data ss:Type="String">' . e($h) . '</Data></Cell>'; }
        echo '</Row>' . "\n";

        $i = 0;
        foreach ($rows as $r) {
            $i++;
            $bmi = $r['bmi'];
            $vals = [
                (string)$i, $r['period_title'], $r['name'], grade_fa($r['grade']), $r['badge'], $r['unit'],
                $r['battalion'], $r['branch'], $r['student_no'], $r['personnel_no'], $r['national_code'],
                $r['father_name'], (string)$r['height_cm'], (string)$r['weight_kg'],
                $bmi !== null ? number_format((float)$bmi, 1, '.', '') : '',
                fitness_fa($r['fitness_level']), yesno_fa($r['team_member']), $r['team_name'] ?? '',
                comp_level_fa($r['competition_level'] ?? ''), (string)($r['competition_rank'] ?? ''),
                (string)$r['swim_score'], (string)$r['situp_score'], (string)$r['run_score'], (string)$r['pullup_score'],
                $r['avg'] !== null ? number_format((float)$r['avg'], 2, '.', '') : '',
                (string)$r['pe_quota'], (string)$r['pe_quota_used'], (string)$r['attendance_total'],
                (string)$r['attendance_present'],
                $r['mountain_total'] ? $r['mountain_present'] . '/' . $r['mountain_total'] : '',
                $r['obstacle_total'] ? $r['obstacle_present'] . '/' . $r['obstacle_total'] : '',
            ];
            echo '<Row>';
            foreach ($vals as $v) { echo '<Cell><Data ss:Type="String">' . e($v) . '</Data></Cell>'; }
            echo '</Row>' . "\n";
        }
        echo '</Table></Worksheet></Workbook>';
    }

    /* ---------- دریافت و اعتبارسنجی داده فرم (سه بخش) ---------- */
    private function collectFormData(): array
    {
        $stu = [
            'period_id'     => $this->postInt('period_id'),
            'grade'         => $this->postInt('grade', 1),
            'first_name'    => $this->post('first_name'),
            'last_name'     => $this->post('last_name'),
            'badge'         => $this->post('badge'),
            'unit'          => $this->post('unit'),
            'battalion'     => $this->post('battalion'),
            'branch'        => $this->post('branch'),
            'student_no'    => en_digits($this->post('student_no')),
            'personnel_no'  => en_digits($this->post('personnel_no')),
            'birth_place'   => $this->post('birth_place'),
            'residence'     => $this->post('residence'),
            'national_code' => en_digits($this->post('national_code')),
            'father_name'   => $this->post('father_name'),
        ];
        $ph = [
            'height_cm'        => $this->post('height_cm') !== '' ? (float)en_digits($this->post('height_cm')) : null,
            'weight_kg'        => $this->post('weight_kg') !== '' ? (float)en_digits($this->post('weight_kg')) : null,
            'fitness_level'    => $this->post('fitness_level') ?: null,
            'team_member'      => $this->post('team_member') === 'yes' ? 'yes' : 'no',
            'team_name'        => $this->post('team_name') ?: null,
            'competition_level' => $this->post('competition_level') ?: null,
            'competition_rank'  => $this->post('competition_rank') !== '' ? (int)en_digits($this->post('competition_rank')) : null,
            'swim_score'       => $this->post('swim_score') !== '' ? (float)en_digits($this->post('swim_score')) : null,
            'situp_score'      => $this->post('situp_score') !== '' ? (float)en_digits($this->post('situp_score')) : null,
            'run_score'        => $this->post('run_score') !== '' ? (float)en_digits($this->post('run_score')) : null,
            'pullup_score'     => $this->post('pullup_score') !== '' ? (float)en_digits($this->post('pullup_score')) : null,
        ];
        $sp = [
            'pe_quota'           => $this->postInt('pe_quota'),
            'pe_quota_used'      => $this->postInt('pe_quota_used'),
            'attendance_total'   => $this->postInt('attendance_total'),
            'attendance_present' => $this->postInt('attendance_present'),
            'mountain_total'     => $this->postInt('mountain_total'),
            'mountain_present'   => $this->postInt('mountain_present'),
            'obstacle_total'     => $this->postInt('obstacle_total'),
            'obstacle_present'   => $this->postInt('obstacle_present'),
        ];

        $errors = [];
        if ($stu['period_id'] <= 0 || !Period::find($stu['period_id'])) { $errors['period_id'] = 'دوره معتبر را انتخاب کنید.'; }
        if ($stu['grade'] < 1 || $stu['grade'] > 4)  { $errors['grade'] = 'سال تحصیلی باید بین ۱ تا ۴ باشد.'; }
        if ($stu['first_name'] === '') { $errors['first_name'] = 'نام را وارد کنید.'; }
        if ($stu['last_name'] === '')  { $errors['last_name'] = 'نام خانوادگی را وارد کنید.'; }
        if ($stu['national_code'] !== '' && !preg_match('/^\d{10}$/', $stu['national_code'])) {
            $errors['national_code'] = 'کد ملی باید ۱۰ رقم باشد.';
        }
        if ($ph['team_member'] === 'yes' && $ph['team_name'] === '') {
            $errors['team_name'] = 'نام تیم ورزشی را وارد کنید.';
        }
        if ($ph['competition_rank'] !== null && ($ph['competition_rank'] < 1 || $ph['competition_rank'] > 999)) {
            $errors['competition_rank'] = 'رتبه مسابقات نامعتبر است.';
        }
        foreach (['swim_score', 'situp_score', 'run_score', 'pullup_score'] as $k) {
            if ($ph[$k] !== null && ($ph[$k] < 0 || $ph[$k] > 20)) {
                $errors[$k] = 'نمره باید بین ۰ تا ۲۰ باشد.';
            }
        }
        if ($sp['attendance_present'] > $sp['attendance_total'] && $sp['attendance_total'] > 0) {
            $errors['attendance_present'] = 'حضور نمی‌تواند از کل جلسات بیشتر باشد.';
        }
        if ($sp['attendance_total'] === 0) { $sp['attendance_present'] = 0; }
        if ($sp['mountain_present'] > $sp['mountain_total'] && $sp['mountain_total'] > 0) {
            $errors['mountain_present'] = 'حضور کوهستان نمی‌تواند از کل بیشتر باشد.';
        }
        if ($sp['mountain_total'] === 0) { $sp['mountain_present'] = 0; }
        if ($sp['obstacle_present'] > $sp['obstacle_total'] && $sp['obstacle_total'] > 0) {
            $errors['obstacle_present'] = 'حضور موانع نمی‌تواند از کل بیشتر باشد.';
        }
        if ($sp['obstacle_total'] === 0) { $sp['obstacle_present'] = 0; }
        if ($sp['pe_quota_used'] > $sp['pe_quota']) { $sp['pe_quota_used'] = $sp['pe_quota']; }

        return [$stu, $ph, $sp, $errors];
    }
}
