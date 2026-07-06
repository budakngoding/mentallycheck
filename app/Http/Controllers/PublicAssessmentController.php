<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Manajer;
use Illuminate\Http\Request;

class PublicAssessmentController extends Controller
{
    public function index()
    {
        // return view('public.content.konten');
        return view('public.index');
    }

    public function employeeForm()
    {
        $questions = config('assessment.employee_questions', []);

        return view('public.form.karyawan', compact('questions'));
    }

    public function storeEmployee(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'age' => 'required|integer|min:15|max:100',
            'education' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'masa_kerja' => 'nullable|string|max:255',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $rules['q' . $i] = 'required|integer|min:1|max:5';
        }

        $data = $request->validate($rules);

        $emotionalScore = $data['q1'] + $data['q2'] + $data['q3'] + $data['q4'];

        $depersonalizationScore = $data['q5'] + $data['q6'] + $data['q7'] + $data['q8'];

        $personalAchievementScore = $data['q9'] + $data['q10'] + $data['q11'] + $data['q12'];

        $totalScore = $emotionalScore + $depersonalizationScore + $personalAchievementScore;

        if ($totalScore <= 24) {
            $category = 'Rendah';
            $interpretation = 'Burnout belum tampak signifikan.';
        } elseif ($totalScore <= 40) {
            $category = 'Sedang';
            $interpretation = 'Ada gejala burnout dan perlu perhatian.';
        } else {
            $category = 'Tinggi';
            $interpretation = 'Indikasi burnout serius dan perlu intervensi.';
        }

        $assessment = Karyawan::create(
            array_merge($data, [
                'emotional_score' => $emotionalScore,
                'depersonalization_score' => $depersonalizationScore,
                'personal_achievement_score' => $personalAchievementScore,
                'total_score' => $totalScore,
                'category' => $category,
                'interpretation' => $interpretation,
                'submitted_at' => now(),
            ]),
        );

        return redirect()
            ->route('assessment.success')
            ->with([
                'assessment_type' => 'karyawan',
                'assessment_id' => $assessment->id,
            ]);
    }

    public function managerForm()
    {
        $questions = config('assessment.manager_questions');

        return view('public.form.manajer', compact('questions'));
    }

    public function storeManager(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'age' => 'required|integer|min:15|max:100',
            'education' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $rules['q' . $i] = 'required|integer|in:0,1';
        }

        $data = $request->validate($rules);

        $totalScore = 0;

        for ($i = 1; $i <= 20; $i++) {
            $totalScore += $data['q' . $i];
        }

        $percentage = ($totalScore / 20) * 100;

        if ($totalScore >= 16) {
            $category = 'Sesuai';
            $interpretation = 'Kebijakan dan program perusahaan sudah sesuai dalam mendukung pencegahan burnout.';
        } else {
            $category = 'Tidak Sesuai';
            $interpretation = 'Kebijakan dan program perusahaan belum cukup mendukung pencegahan burnout.';
        }

        $assessment = Manajer::create(
            array_merge($data, [
                'total_score' => $totalScore,
                'percentage' => $percentage,
                'category' => $category,
                'interpretation' => $interpretation,
                'submitted_at' => now(),
            ]),
        );

        return redirect()
            ->route('assessment.success')
            ->with([
                'assessment_type' => 'manajer',
                'assessment_id' => $assessment->id,
            ]);
    }

    public function success()
    {
        $assessmentType = session('assessment_type');
        $assessmentId   = session('assessment_id');

        $assessment = null;

        if ($assessmentType === 'karyawan' && $assessmentId) {
            $assessment = Karyawan::find($assessmentId);
        }

        if ($assessmentType === 'manajer' && $assessmentId) {
            $assessment = Manajer::find($assessmentId);
        }

        return view('pages.public.success', compact('assessmentType', 'assessment'));
    }
}
