<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manajer;
use App\Exports\ManajerExport;
use App\Exports\ManajerSingleExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ManagerAssessmentController extends Controller
{
    /**
     * Menampilkan daftar hasil assessment manajer.
     */
    public function index(Request $request)
    {
        $query = Manajer::query();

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

        return view('admin.manager.index', compact('assessments'));
    }

    /**
     * Menampilkan detail hasil assessment manajer.
     */
    public function show($id)
    {
        $assessment = Manajer::findOrFail($id);
        $questions = config('assessment.manager_questions');

        return view('admin.manager.show', compact('assessment', 'questions'));
    }

    /**
     * Menampilkan form edit assessment manajer.
     */
    public function edit($id)
    {
        $assessment = Manajer::findOrFail($id);
        $questions = config('assessment.manager_questions');

        return view('admin.manager.edit', compact('assessment', 'questions'));
    }

    /**
     * Menyimpan perubahan data assessment manajer.
     */
    public function update(Request $request, $id)
    {
        $assessment = Manajer::findOrFail($id);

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

        $data = $request->validate($rules, [
            'name.required' => 'Nama wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'age.required' => 'Usia wajib diisi.',
            'education.required' => 'Pendidikan akhir wajib diisi.',
        ]);

        $totalScore = 0;

        for ($i = 1; $i <= 20; $i++) {
            $totalScore += (int) $data['q' . $i];
        }

        $percentage = ($totalScore / 20) * 100;

        if ($totalScore >= 16) {
            $category = 'Sesuai';
            $interpretation = 'Kebijakan dan program perusahaan sudah sesuai dalam mendukung pencegahan burnout.';
        } else {
            $category = 'Tidak Sesuai';
            $interpretation = 'Kebijakan dan program perusahaan belum cukup mendukung pencegahan burnout.';
        }

        $assessment->update(
            array_merge($data, [
                'total_score' => $totalScore,
                'percentage' => $percentage,
                'category' => $category,
                'interpretation' => $interpretation,
            ]),
        );

        return redirect()->route('admin.manager.show', $assessment->id)->with('success', 'Data assessment manajer berhasil diperbarui.');
    }

    /**
     * Menghapus data assessment manajer.
     */
    public function destroy($id)
    {
        $assessment = Manajer::findOrFail($id);
        $assessment->delete();

        return redirect()->route('admin.manager.index')->with('success', 'Data assessment manajer berhasil dihapus.');
    }

    /**
     * Unduh data assessment manajer berdasarkan ID.
     */
    public function downloadById($id)
    {
        $assessment = Manajer::findOrFail($id);

        $fileName = 'assessment-manajer-' . $assessment->id . '-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(new ManajerSingleExport($assessment), $fileName);
    }

    /**
     * Unduh seluruh data assessment manajer.
     */
    public function downloadAll()
    {
        $fileName = 'semua-assessment-manajer-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(new ManajerExport(), $fileName);
    }
}
