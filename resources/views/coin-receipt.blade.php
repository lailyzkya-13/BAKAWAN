<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Bukti Pembayaran BAKAWAN</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #354c40;
            padding: 12px;
        }

        .receipt {
            border: 1px solid #e4bdcd;
            padding: 24px;
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #e4bdcd;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #315943;
        }

        .subtitle {
            font-size: 12px;
            color: #846675;
        }

        .success {
            background: #e3f2e7;
            color: #315943;
            text-align: center;
            padding: 12px;
            margin: 20px 0;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 9px 0;
            border-bottom: 1px solid #eeeeee;
            word-wrap: break-word;
        }

        .value {
            text-align: right;
            font-weight: bold;
        }

        .total {
            background: #fceaf0;
            padding: 16px;
            margin-top: 20px;
            text-align: center;
        }

        .amount {
            font-size: 25px;
            font-weight: bold;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 9px;
            color: #777777;
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <div class="brand">BAKAWAN</div>

        <div class="subtitle">
            Belajar Asyik Kenali Alam dan Warisan Banua
        </div>

        <h2>MISI SATWA BANUA</h2>

        <div>BUKTI PEMBAYARAN</div>
    </div>

    <div class="success">
        PEMBAYARAN BERHASIL - SIMULASI
    </div>

    <table>
        <tr>
            <td>ID Transaksi</td>
            <td class="value">
                {{ $transaction->order_id }}
            </td>
        </tr>

        <tr>
            <td>Nama Pemain</td>
            <td class="value">
                {{ $siswa->nama_lengkap }}
            </td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td class="value">
                {{ $siswa->kelas }}
            </td>
        </tr>

        <tr>
            <td>Tanggal Pembayaran</td>
            <td class="value">
                {{ $transaction->paid_at
                    ?->timezone('Asia/Makassar')
                    ->format('d/m/Y H:i') }} WITA
            </td>
        </tr>

        <tr>
            <td>Metode Pembayaran</td>
            <td class="value">
                {{ strtoupper($transaction->payment_type ?? '-') }}
            </td>
        </tr>

        <tr>
            <td>Jumlah Koin</td>
            <td class="value">
                {{ $transaction->coins }} Koin
            </td>
        </tr>

        <tr>
            <td>Bonus Koin</td>
            <td class="value">
                {{ $transaction->bonus_coins }} Koin
            </td>
        </tr>

        <tr>
            <td>Saldo Sebelumnya</td>
            <td class="value">
                {{ $transaction->balance_before }} Koin
            </td>
        </tr>

        <tr>
            <td>Saldo Setelah Pembelian</td>
            <td class="value">
                {{ $transaction->balance_after }} Koin
            </td>
        </tr>
    </table>

    <div class="total">
        TOTAL PEMBAYARAN

        <div class="amount">
            Rp{{ number_format(
                $transaction->amount,
                0,
                ',',
                '.'
            ) }}
        </div>
    </div>

    <div class="footer">
        Terima kasih telah mendukung pengembangan BAKAWAN.

        <p>
            Dokumen ini merupakan bukti transaksi Sandbox.
            Tidak ada uang asli yang digunakan.
        </p>

        <p>
            BAKAWAN - Misi Satwa Banua
        </p>
    </div>

</div>

</body>
</html>