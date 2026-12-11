<?php
/**
 * کنترلر محاسبات — BMI، BMR، درصد چربی، وزن ایده‌آل، میانگین ارزشیابی
 */
declare(strict_types=1);

class CalculatorController extends Controller
{
    public function index(): void
    {
        $result = null;
        if ($this->isPost()) {
            $this->checkCsrf();
            $height = (float)en_digits($this->post('height_cm'));
            $weight = (float)en_digits($this->post('weight_kg'));
            $age    = (int)en_digits($this->post('age'));
            $gender = $this->post('gender') === 'female' ? 'female' : 'male';
            $swim   = $this->post('swim_score')   !== '' ? (float)en_digits($this->post('swim_score'))   : null;
            $situp  = $this->post('situp_score')  !== '' ? (float)en_digits($this->post('situp_score'))  : null;
            $run    = $this->post('run_score')    !== '' ? (float)en_digits($this->post('run_score'))    : null;
            $pullup = $this->post('pullup_score') !== '' ? (float)en_digits($this->post('pullup_score')) : null;

            $errors = [];
            if ($height < 100 || $height > 230) { $errors['height_cm'] = 'قد باید بین ۱۰۰ تا ۲۳۰ سانتی‌متر باشد.'; }
            if ($weight < 30 || $weight > 200)  { $errors['weight_kg'] = 'وزن باید بین ۳۰ تا ۲۰۰ کیلوگرم باشد.'; }
            if ($age < 16 || $age > 70)         { $errors['age'] = 'سن باید بین ۱۶ تا ۷۰ سال باشد.'; }

            if (!$errors) {
                $bmi = calc_bmi($weight, $height);
                // BMR — فرمول میفلین-سنت‌جور
                $bmr = ($gender === 'male' ? 10 * $weight + 6.25 * $height - 5 * $age + 5
                                           : 10 * $weight + 6.25 * $height - 5 * $age - 161);
                // درصد چربی — فرمول BMI-based (Deurenberg)
                $fat = 1.2 * $bmi + 0.23 * $age - ($gender === 'male' ? 16.2 : 5.4);
                // وزن ایده‌آل (BMI = 22)
                $ideal = 22 * pow($height / 100, 2);
                // میانگین ارزشیابی
                $avg = eval_average([
                    'swim_score' => $swim, 'situp_score' => $situp,
                    'run_score' => $run, 'pullup_score' => $pullup,
                ]);

                $result = [
                    'bmi'    => $bmi,
                    'bmi_lbl'=> bmi_label((float)$bmi),
                    'bmr'    => round($bmr),
                    'fat'    => round(max(2, $fat), 1),
                    'ideal'  => round($ideal, 1),
                    'avg'    => $avg,
                    'avg_lbl'=> $avg === null ? null : ($avg >= 17 ? 'عالی' : ($avg >= 14 ? 'خوب' : ($avg >= 10 ? 'متوسط' : 'ضعیف'))),
                ];
            } else {
                keep_errors($errors);
                $this->rememberOld($_POST);
            }
        }

        $this->render('calculator/index', ['result' => $result]);
    }
}
