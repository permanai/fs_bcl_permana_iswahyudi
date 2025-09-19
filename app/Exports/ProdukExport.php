<?php

namespace App\Exports;

use App\Models\produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProdukExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return produk::with('kategoris')->get()->map(function ($item) {
            $foto = $item->foto;
            $foto = str_replace('images/', '', $foto);

            return [
                'kategori_id'   => $item->kategori_id,
                'nama_produk'   => $item->nama_produk,
                'foto'          => $foto,
                'harga'         => $item->harga,
                'deskripsi'     => $item->deskripsi,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'kategori_id',
            'nama_produk',
            'foto',
            'harga',
            'deskripsi',
        ];
    }
}
