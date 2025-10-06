<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan - {{ ucfirst(str_replace('_', ' ', $report->type)) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .report-period {
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }
        .report-info {
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .income-row {
            background-color: #f0fff0;
        }
        .expense-row {
            background-color: #fff0f0;
        }
        .summary-section {
            margin-top: 30px;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .net-profit-positive {
            color: green;
            font-weight: bold;
        }
        .net-profit-negative {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h1>{{ $user->name }}</h1>
            @if($user->businessProfile)
                <p>{{ $user->businessProfile->business_name }}</p>
            @endif
        </div>
        <div class="report-title">
            Laporan {{ ucfirst(str_replace('_', ' ', $report->type)) }}
        </div>
        <div class="report-period">
            Periode: {{ $report->start_date->format('d M Y') }} - {{ $report->end_date->format('d M Y') }}
        </div>
        <div class="report-info">
            Dicetak pada: {{ now()->format('d M Y H:i') }}
        </div>
    </div>

    <div class="summary-section">
        <div class="summary-box">
            <h3>Ringkasan</h3>
            <table>
                <tr>
                    <td>Total Pemasukan</td>
                    <td style="text-align: right;">Rp {{ number_format($report->total_income, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Pengeluaran</td>
                    <td style="text-align: right;">Rp {{ number_format($report->total_expenses, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td><strong>Laba Bersih</strong></td>
                    <td style="text-align: right;">
                        <strong class="{{ $report->net_profit >= 0 ? 'net-profit-positive' : 'net-profit-negative' }}">
                            Rp {{ number_format($report->net_profit, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    @if(isset($report->data['transactions']) && count($report->data['transactions']) > 0)
    <div class="transactions-section">
        <h3>Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report->data['transactions'] as $transaction)
                <tr class="{{ $transaction['type'] === 'income' ? 'income-row' : 'expense-row' }}">
                    <td>{{ date('d M Y', strtotime($transaction['transaction_date'])) }}</td>
                    <td>{{ $transaction['description'] }}</td>
                    <td>{{ $transaction['category']['name'] ?? 'Belum dikategorikan' }}</td>
                    <td>{{ $transaction['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td style="text-align: right;">
                        {{ $transaction['type'] === 'income' ? '+' : '-' }}Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #666;">
        <p>Laporan ini dibuat secara otomatis oleh sistem BukuKu Digital</p>
    </div>
</body>
</html>