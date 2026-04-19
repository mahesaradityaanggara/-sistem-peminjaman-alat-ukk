<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PeminjamanExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return Peminjaman::with(['user','alat'])->get()->map(function ($p) {
            return [
                'Nama' => $p->user->name,
                'Status Peminjam' => $p->user->status,
                'Alat' => $p->alat->nama_alat,
                'Kelas' => $p->user->kelas ?? '-',
                'Nisn' => $p->user->nisn ?? '-',
                'Nip' => $p->user->nip ?? '-',
                'Jumlah' => $p->jumlah,

                'Tanggal Pinjam' => $p->tanggal_pinjam
                    ? $p->tanggal_pinjam->format('d-m-Y H:i')
                    : '-',

                'Tanggal Kembali' => $p->tanggal_kembali
                    ? $p->tanggal_kembali->format('d-m-Y H:i')
                    : '-',

                'Status Barang' => $this->formatStatus($p->status),
            ];
        });
    }

    private function formatStatus($status)
    {
        return match ($status) {
            'pending' => 'Pending',
            'disetujui' => 'Dipinjam',
            'ditolak' => 'Ditolak',
            'dikembalikan' => 'Dikembalikan',
            default => $status
        };
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Status Peminjam',
            'Alat',
            'Kelas',
            'Nisn',
            'Nip',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status Barang',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function($event) {

                $sheet = $event->sheet;
                $rowCount = $sheet->getHighestRow();

                $petugas = auth()->user()->name ?? '-';
                $tanggal = now()->translatedFormat('d F Y');
                $kota = 'Bandung'; // 🔥 ubah di sini kalau perlu

                $startRow = $rowCount + 3;

                // lokasi + tanggal
                $sheet->setCellValue('H' . $startRow, $kota . ', ' . $tanggal);

                // jabatan
                $sheet->setCellValue('H' . ($startRow + 1), 'Penanggung Jawab');

                // nama
                $sheet->setCellValue('H' . ($startRow + 4), $petugas);

                // rata kanan
                $sheet->getStyle('H' . $startRow . ':H' . ($startRow + 4))
                    ->getAlignment()
                    ->setHorizontal('right');
            },
        ];
    }
}
