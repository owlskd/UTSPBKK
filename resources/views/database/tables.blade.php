<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tabel Database</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-card .label {
            color: #666;
            font-size: 0.9em;
        }
        
        .table-list {
            display: grid;
            gap: 20px;
        }
        
        .table-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-name {
            font-size: 1.5em;
            font-weight: bold;
        }
        
        .table-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        
        .status-exists {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        .table-body {
            padding: 20px;
        }
        
        .table-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            color: #666;
            font-size: 0.85em;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            color: #333;
            font-size: 1.2em;
            font-weight: bold;
        }
        
        .columns-list {
            margin-top: 15px;
        }
        
        .columns-title {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .columns {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .column-badge {
            background: #f0f0f0;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85em;
            color: #333;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }
        
        .back-link:hover {
            background: #667eea;
            color: white;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2em;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .table-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Daftar Tabel Database</h1>
            <p>Sistem Manajemen Warung</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="number">{{ count($tables) }}</div>
                <div class="label">Total Tabel</div>
            </div>
            <div class="stat-card">
                <div class="number">{{ count(array_filter($tables, fn($t) => $t['exists'])) }}</div>
                <div class="label">Tabel Tersedia</div>
            </div>
            <div class="stat-card">
                <div class="number">{{ array_sum(array_column($tables, 'row_count')) }}</div>
                <div class="label">Total Data</div>
            </div>
        </div>
        
        <div class="table-list">
            @forelse($tables as $table)
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-name">{{ $table['name'] }}</div>
                        <span class="table-status status-exists">
                            @if($table['exists'])
                                ✓ Tersedia
                            @else
                                ✗ Tidak Ada
                            @endif
                        </span>
                    </div>
                    <div class="table-body">
                        <div class="table-info">
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    @if($table['exists'])
                                        <span style="color: #10b981;">✓ Ada</span>
                                    @else
                                        <span style="color: #ef4444;">✗ Tidak Ada</span>
                                    @endif
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Jumlah Kolom</div>
                                <div class="info-value">{{ count($table['columns']) }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Jumlah Data</div>
                                <div class="info-value">{{ number_format($table['row_count'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                        
                        @if(count($table['columns']) > 0)
                            <div class="columns-list">
                                <div class="columns-title">Kolom:</div>
                                <div class="columns">
                                    @foreach($table['columns'] as $column)
                                        <span class="column-badge">{{ $column }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="table-card">
                    <div class="table-body" style="text-align: center; padding: 40px;">
                        <p style="color: #666; font-size: 1.2em;">Tidak ada tabel yang ditemukan.</p>
                    </div>
                </div>
            @endforelse
        </div>
        
        <div style="text-align: center;">
            <a href="{{ url('/') }}" class="back-link">← Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>






