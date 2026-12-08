<?php

namespace App\Enums;

enum JenisTransaksi: string
{
    case Masuk = 'MASUK';
    case Keluar = 'KELUAR';
    case Penyesuaian = 'PENYESUAIAN';
}
