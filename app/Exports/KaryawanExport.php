<?php

namespace App\Exports;

use App\Models\Karyawan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KaryawanExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Karyawan::latest()
            ->get()
            ->map(function ($item) {
                return [
                    'Nama' => $item->name,
                    'Jenis Kelamin' => $item->gender,
                    'Usia' => $item->age,
                    'Pendidikan' => $item->education,
                    'Unit Kerja' => $item->department,
                    'Jabatan' => $item->position,
                    'Masa Kerja' => $item->work_period,

                    'Q1' => $item->q1,
                    'Q2' => $item->q2,
                    'Q3' => $item->q3,
                    'Q4' => $item->q4,
                    'Q5' => $item->q5,
                    'Q6' => $item->q6,
                    'Q7' => $item->q7,
                    'Q8' => $item->q8,
                    'Q9' => $item->q9,
                    'Q10' => $item->q10,
                    'Q11' => $item->q11,
                    'Q12' => $item->q12,

                    'Skor Kelelahan Emosional' => $item->emotional_score,
                    'Skor Depersonalisasi' => $item->depersonalization_score,
                    'Skor Prestasi Diri' => $item->personal_achievement_score,
                    'Total Skor' => $item->total_score,
                    'Kategori' => $item->category,
                    'Interpretasi' => $item->interpretation,
                    'Tanggal Submit' => optional($item->submitted_at)->format('d-m-Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return ['Nama', 'Jenis Kelamin', 'Usia', 'Pendidikan', 'Unit Kerja', 'Jabatan', 'Masa Kerja', 'Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6', 'Q7', 'Q8', 'Q9', 'Q10', 'Q11', 'Q12', 'Skor Kelelahan Emosional', 'Skor Depersonalisasi', 'Skor Prestasi Diri', 'Total Skor', 'Kategori', 'Interpretasi', 'Tanggal Submit'];
    }
}
