<?php

namespace App\Exports;

use App\Models\Manajer;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ManajerExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Manajer::latest()
            ->get()
            ->map(function ($item) {
                return [
                    'Nama' => $item->name,
                    'Jenis Kelamin' => $item->gender,
                    'Usia' => $item->age,
                    'Pendidikan' => $item->education,
                    'Unit Kerja' => $item->department,
                    'Jabatan' => $item->position,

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
                    'Q13' => $item->q13,
                    'Q14' => $item->q14,
                    'Q15' => $item->q15,
                    'Q16' => $item->q16,
                    'Q17' => $item->q17,
                    'Q18' => $item->q18,
                    'Q19' => $item->q19,
                    'Q20' => $item->q20,

                    'Total Skor' => $item->total_score,
                    'Persentase' => $item->percentage . '%',
                    'Kategori' => $item->category,
                    'Interpretasi' => $item->interpretation,
                    'Tanggal Submit' => optional($item->submitted_at)->format('d-m-Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return ['Nama', 'Jenis Kelamin', 'Usia', 'Pendidikan', 'Unit Kerja', 'Jabatan', 'Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6', 'Q7', 'Q8', 'Q9', 'Q10', 'Q11', 'Q12', 'Q13', 'Q14', 'Q15', 'Q16', 'Q17', 'Q18', 'Q19', 'Q20', 'Total Skor', 'Persentase', 'Kategori', 'Interpretasi', 'Tanggal Submit'];
    }
}
