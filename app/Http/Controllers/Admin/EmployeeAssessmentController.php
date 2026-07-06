<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Exports\KaryawanExport;
use App\Exports\KaryawanSingleExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeAssessmentController extends Controller
{
    /**
     * Menampilkan daftar hasil assessment karyawan.
     */
    public function index(Request $request)
    {
        $query = Karyawan::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('department', 'like', '%' . $request->search . '%')
                  ->orWhere('position', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $assessments = $query->latest()->paginate(10)->withQueryString();

        return view('admin.employee.index', compact('assessments'));
    }

    /**
     * Menampilkan detail hasil assessment karyawan.
     */
    public function show($id)
    {
        $assessment = Karyawan::findOrFail($id);
        $questions = config('assessment.employee_questions');

        return view('admin.employee.show', compact('assessment', 'questions'));
    }

    /**
     * Menampilkan form edit assessment karyawan.
     */
    public function edit($id)
    {
        $assessment = Karyawan::findOrFail($id);
        $questions = config('assessment.employee_questions');

        return view('admin.employee.edit', compact('assessment', 'questions'));
    }

    /**
     * Menyimpan perubahan data assessment karyawan.
     */
    public function update(Request $request, $id)
    {
        $assessment = Karyawan::findOrFail($id);

        $rules = [
            'name'        => 'required|string|max:255',
            'gender'      => 'required|in:L,P',
            'age'         => 'required|integer|min:15|max:100',
            'education'   => 'required|string|max:255',
            'department'  => 'nullable|string|max:255',
            'position'    => 'nullable|string|max:255',
            'work_period' => 'nullable|string|max:100',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $rules['q' . $i] = 'required|integer|min:1|max:5';
        }

        $data = $request->validate($rules, [
            'name.required'      => 'Nama wajib diisi.',
            'gender.required'    => 'Jenis kelamin wajib dipilih.',
            'age.required'       => 'Usia wajib diisi.',
            'education.required' => 'Pendidikan akhir wajib diisi.',
        ]);

        $emotionalScore =
            $data['q1'] + $data['q2'] + $data['q3'] + $data['q4'];

        $depersonalizationScore =
            $data['q5'] + $data['q6'] + $data['q7'] + $data['q8'];

        $personalAchievementScore =
            $data['q9'] + $data['q10'] + $data['q11'] + $data['q12'];

        $totalScore =
            $emotionalScore +
            $depersonalizationScore +
            $personalAchievementScore;

        if ($totalScore >= 12 && $totalScore <= 24) {
            $category = 'Rendah';
            $interpretation = 'Burnout belum tampak signifikan.';
        } elseif ($totalScore >= 25 && $totalScore <= 40) {
            $category = 'Sedang';
            $interpretation = 'Ada gejala burnout dan perlu perhatian.';
        } else {
            $category = 'Tinggi';
            $interpretation = 'Indikasi burnout serius dan perlu intervensi.';
        }

        $assessment->update(array_merge($data, [
            'emotional_score'             => $emotionalScore,
            'depersonalization_score'     => $depersonalizationScore,
            'personal_achievement_score'  => $personalAchievementScore,
            'total_score'                 => $totalScore,
            'category'                    => $category,
            'interpretation'              => $interpretation,
        ]));

        return redirect()
            ->route('admin.employee.show', $assessment->id)
            ->with('success', 'Data assessment karyawan berhasil diperbarui.');
    }

    /**
     * Menghapus data assessment karyawan.
     */
    public function destroy($id)
    {
        $assessment = Karyawan::findOrFail($id);
        $assessment->delete();

        return redirect()
            ->route('admin.employee.index')
            ->with('success', 'Data assessment karyawan berhasil dihapus.');
    }

    /**
     * Unduh data assessment karyawan berdasarkan ID.
     */
    public function downloadById($id)
    {
        $assessment = Karyawan::findOrFail($id);

        $fileName = 'assessment-karyawan-' . $assessment->id . '-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(new KaryawanSingleExport($assessment), $fileName);
    }

    /**
     * Unduh seluruh data assessment karyawan.
     */
    public function downloadAll()
    {
        $fileName = 'semua-assessment-karyawan-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(new KaryawanExport, $fileName);
    }
}