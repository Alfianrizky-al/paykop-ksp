<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Slip Gaji</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color:#1f2937;
        }

        .container{
            padding:20px;
        }

        .header{
            text-align:center;
            border-bottom:2px solid #2563eb;
            padding-bottom:15px;
            margin-bottom:25px;
        }

        .title{
            font-size:22px;
            font-weight:bold;
            color:#2563eb;
        }

        .subtitle{
            font-size:12px;
            color:#6b7280;
        }

        .card{
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:15px;
            margin-bottom:20px;
        }

        .table{
            width:100%;
            border-collapse:collapse;
        }

        .table td{
            padding:8px 0;
        }

        .line{
            border-bottom:1px dashed #d1d5db;
        }

        .total{
            font-size:18px;
            font-weight:bold;
            color:#059669;
        }

        .text-right{
            text-align:right;
        }

        .footer{
            margin-top:50px;
        }

    </style>

</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="title">
            SLIP GAJI PEGAWAI
        </div>

        <div class="subtitle">
            Sistem Payroll Koperasi
        </div>

    </div>

    <!-- DATA -->
    <div class="card">

        <table class="table">

            <tr>
                <td width="180">Nama Pegawai</td>
                <td>: {{ $gaji->pegawai->nama ?? '-' }}</td>
            </tr>

            <tr>
                <td>NIK</td>
                <td>: {{ $gaji->pegawai->nik ?? '-' }}</td>
            </tr>

            <tr>
                <td>Periode</td>
                <td>: {{ $gaji->periode_bulan }}</td>
            </tr>

        </table>

    </div>

    <!-- RINCIAN -->
    <div class="card">

        <table class="table">

            <tr class="line">
                <td>Gaji Pokok</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->gaji_pokok,0,',','.') }}
                </td>
            </tr>

            <tr class="line">
                <td>Tunjangan Kinerja</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->tunjangan_kinerja,0,',','.') }}
                </td>
            </tr>

            <tr class="line">
                <td>Tabita</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->tabita,0,',','.') }}
                </td>
            </tr>

            <tr class="line">
                <td>Piutang</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->piutang,0,',','.') }}
                </td>
            </tr>

            <tr class="line">
                <td>Makan</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->makan,0,',','.') }}
                </td>
            </tr>

            <tr class="line">
                <td>Lain-lain</td>
                <td class="text-right">
                    Rp {{ number_format($gaji->lain_lain,0,',','.') }}
                </td>
            </tr>

            <tr>
                <td class="total">
                    Gaji Bersih
                </td>

                <td class="text-right total">
                    Rp {{ number_format($gaji->gaji_bersih,0,',','.') }}
                </td>
            </tr>

        </table>

    </div>

    <!-- TTD -->
    <div class="footer">

        <table width="100%">

            <tr>

                <td width="50%"></td>

                <td align="center">

                    
                    {{ now()->format('d-m-Y') }}

                    <br><br><br><br>

                    ___________________

                </td>

            </tr>

        </table>

    </div>

</div>

</body>
</html>