<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RiwayatExport implements FromCollection, WithHeadings, WithEvents
{
    protected $search;
    protected $from;
    protected $to;

    public function __construct($search = null, $from = null, $to = null)
    {
        $this->search = $search;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $query = Peminjaman::with(['user', 'alat'])
            ->whereIn('status', ['dikembalikan', 'ditolak']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($q2) {
                    $q2->where('name', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('alat', function ($q2) {
                    $q2->where('nama_alat', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->from) {
            $query->where('created_at', '>=', $this->from . ' 00:00:00');
        }

        if ($this->to) {
            $query->where('created_at', '<=', $this->to . ' 23:59:59');
        }

        return $query->get()->map(function ($p) {
            return [
                'Nama' => $p->user->name,
                'Status Peminjam' => $p->user->status,
                'Kelas' => $p->user->kelas ?? '-',
                'Nisn' => $p->user->nisn ?? '-',
                'Nip' => $p->user->nip ?? '-',
                'Alat' => $p->alat->nama_alat,
                'Jumlah' => $p->jumlah,

                'Tanggal Pinjam' => $p->tanggal_pinjam
                    ? $p->tanggal_pinjam->format('d-m-Y H:i')
                    : '-',

                'Tanggal Kembali' => $p->tanggal_kembali
                    ? $p->tanggal_kembali->format('d-m-Y H:i')
                    : '-',

                'Status Barang' => ucfirst($p->status),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Status Peminjam',
            'Kelas',
            'Nisn',
            'Nip',
            'Alat',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status Barang',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

                $sheet = $event->sheet;
                $rowCount = $sheet->getHighestRow();

                $petugas = auth()->user()->name ?? '-';
                $tanggal = now()->translatedFormat('d F Y');

                // mulai 3 baris setelah tabel
                $startRow = $rowCount + 3;

                // lokasi + tanggal
                $sheet->setCellValue('H' . $startRow, 'Bandung, ' . $tanggal);

                // jabatan
                $sheet->setCellValue('H' . ($startRow + 1), 'Penanggung Jawab');

                // nama (kasih jarak tanda tangan)
                $sheet->setCellValue('H' . ($startRow + 4), $petugas);

                // rata kanan biar kayak laporan
                $sheet->getStyle('H' . $startRow . ':H' . ($startRow + 4))
                    ->getAlignment()
                    ->setHorizontal('right');
            },
        ];
    }
}
