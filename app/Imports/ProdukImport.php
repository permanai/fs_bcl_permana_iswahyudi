<?php

namespace App\Imports;

use App\Models\produk;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProdukImport implements ToModel, WithHeadingRow
{
    protected $user_id;

    public function __construct($user_id)
    {
        $this->user_id = $user_id;
    }

    public function model(array $row)
    {
        return new Produk([
            'kategori_id'   => $row['kategori_id'],
            'nama_produk'   => $row['nama_produk'],
            'foto' => 'images/' . $row['foto'],
            'harga'         => $row['harga'],
            'deskripsi'     => $row['deskripsi'],
            'user_id'       => $this->user_id,
        ]);
    }
}
