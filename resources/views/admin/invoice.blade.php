<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Resmi #{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }} - POSEIDON</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fdfdfd;
            color: #111;
            padding: 40px 20px;
            line-height: 1.5;
        }
        .invoice-container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 50px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
        }
        
        /* BRAND LOGO HEADER LUXURY POSEIDON */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #000000;
            padding-bottom: 25px;
            margin-bottom: 35px;
        }
        .logo-section {
            display: flex;
            flex-direction: column;
        }
        /* Desain Logo Tulisan Poseidon Sesuai Request Gess */
        .brand-logo {
            background: #000000;
            color: #ffffff;
            padding: 8px 18px;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 4px;
            text-transform: uppercase;
            display: inline-block;
            border-radius: 2px;
            margin-bottom: 5px;
        }
        .brand-subtitle {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #666;
            font-weight: 600;
            padding-left: 2px;
        }
        .invoice-title-box {
            text-align: right;
        }
        .invoice-title-box h2 {
            font-size: 26px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #000;
        }
        .invoice-number {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            font-weight: bold;
            color: #444;
            margin-top: 5px;
        }

        /* METADATA INFORMASI NOTA */
        .info-section {
            display: grid;
            grid-cols: 1;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .info-box h3 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #777;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
        }
        .info-box p {
            font-size: 13px;
            color: #333;
            margin-bottom: 3px;
        }
        .info-box p strong {
            color: #000;
        }

        /* TABEL DAFTAR BARANG/ITEM BELANJA */
        .items-table {
            w-full: 100%;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 35px;
        }
        .items-table th {
            background: #f9fafb;
            color: #000;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 15px;
            border-bottom: 2px solid #111;
            text-align: left;
        }
        .items-table td {
            padding: 15px;
            font-size: 13px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        .items-table td strong {
            color: #000;
            font-size: 14px;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }

        /* RINGKASAN TOTAL PEMBAYARAN */
        .summary-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 5px;
        }
        .summary-box {
            width: 320px;
            background: #fafafa;
            border: 1px solid #eaeaea;
            padding: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #555;
            margin-bottom: 8px;
        }
        .summary-row.total {
            border-top: 1px dashed #ccc;
            margin-top: 12px;
            padding-top: 12px;
            font-size: 16px;
            font-weight: 800;
            color: #000;
        }

        /* CATATAN KAKI / FOOTER */
        .footer-note {
            margin-top: 60px;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .footer-note p {
            font-size: 12px;
            color: #888;
        }
        .badge-lunas {
            display: inline-block;
            background: #e6f4ea;
            color: #137333;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 4px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* TOMBOL CETAK OTOMATIS HILANG SAAT DI-PRINT */
        .no-print-zone {
            max-width: 850px;
            margin: 0 auto 15px;
            text-align: right;
        }
        .btn-print {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-print:hover {
            background: #222;
        }

        /* CSS KHUSUS WAKTU CETAK KERTAS */
        @media print {
            body {
                padding: 0;
                background: white;
            }
            .invoice-container {
                border: none;
                padding: 0;
            }
            .no-print-zone {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-zone">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="invoice-container">
        
        <div class="header">
            <div class="logo-section">
                <div class="brand-logo">Poseidon</div>
                <div class="brand-subtitle">Reprisal Apparel Co.</div>
            </div>
            
            <div class="invoice-title-box">
                <h2>Invoice</h2>
                <div class="invoice-number">ID ##{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</div>
                @if($transaksi->status_pembayaran == 'selesai')
                    <span class="badge-lunas">✓ Verified Lunas</span>
                @endif
            </div>
        </div>

        <div class="info-section">
            <div class="info-box">
                <h3>Diterbitkan Oleh:</h3>
                <p><strong>POSEIDON REPRISAL Store</strong></p>
                <p>Divisi Manajemen Gudang Utama</p>
                <p>Indonesia</p>
            </div>
            
            <div class="info-box">
                <h3>Ditujukan Kepada:</h3>
                <p><strong>{{ $transaksi->user->name ?? 'Pelanggan Setia' }}</strong></p>
                <p>Email: {{ $transaksi->user->email ?? '-' }}</p>
                <p>No. HP: {{ $transaksi->user->no_hp ?? '-' }}</p>
                <p>Tanggal Order: {{ $transaksi->created_at->format('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Deskripsi Produk Item</th>
                    <th class="text-center" style="width: 10%;">Qty</th>
                    <th class="text-right" style="width: 20%;">Harga Satuan</th>
                    <th class="text-right" style="width: 20%;">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->detail as $d)
                <tr>
                    <td>
                        <strong>{{ $d->produk->nama ?? 'Produk Poseidon' }}</strong><br>
                        <span style="color: #666; font-size: 11px;">Kategori: {{ $d->produk->kategori ?? '-' }}</span>
                    </td>
                    <td class="text-center">{{ $d->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($d->produk->harga ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right" style="font-weight: 600;">
                        Rp {{ number_format(($d->produk->harga ?? 0) * $d->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-container">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal Produk:</span>
                    <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman:</span>
                    <span style="color: #137333; font-weight: bold;">Rp 0 (Gratis Ongkir)</span>
                </div>
                <div class="summary-row total">
                    <span>Total Pembayaran:</span>
                    <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="footer-note">
            <p>Terima kasih banyak telah berbelanja di <strong>POSEIDON REPRISAL</strong> gess!</p>
            <p style="margin-top: 5px; font-size: 11px;">Ini adalah dokumen invoice sah yang diterbitkan otomatis oleh sistem e-commerce Poseidon.</p>
        </div>

    </div>
</body>
</html>