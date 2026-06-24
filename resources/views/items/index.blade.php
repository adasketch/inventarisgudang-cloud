<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris - Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        .main {
            flex: 1;
        }

        .topbar {
            background: #fff;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .topbar h1 small {
            font-size: 13px;
            font-weight: 400;
            color: #64748b;
            margin-left: 8px;
        }

        .btn-primary {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all .2s;
        }

        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79,70,229,.35);
        }

        .content { padding: 32px 40px; }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* ── Filter Bar ── */
        .filter-bar {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 20px 24px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
            min-width: 140px;
        }

        .filter-group label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #64748b;
        }

        .filter-group input,
        .filter-group select {
            padding: 9px 12px;
            font-size: 13px;
            font-family: inherit;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #1e293b;
            outline: none;
            transition: all .15s;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }

        .filter-group .row {
            display: flex;
            gap: 6px;
        }

        .filter-group .row input { width: 0; flex: 1; }

        .filter-actions {
            display: flex;
            gap: 8px;
            padding-bottom: 1px;
        }

        .btn-filter {
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all .2s;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filter-apply {
            background: #4f46e5;
            color: #fff;
        }

        .btn-filter-apply:hover {
            background: #4338ca;
        }

        .btn-filter-reset {
            background: transparent;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
        }

        .btn-filter-reset:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ── Card / Table ── */
        .card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        thead { background: #f8fafc; }

        thead th {
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #64748b;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        thead th a {
            color: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        thead th a:hover { color: #4f46e5; }

        thead th .sort-arrow {
            font-size: 10px;
            opacity: .5;
        }

        tbody tr { transition: background .12s; }
        tbody tr:hover { background: #f8fafc; }

        tbody td {
            padding: 14px 16px;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        .col-id { color: #94a3b8; font-weight: 500; font-size: 12px; }
        .item-name { font-weight: 600; color: #0f172a; }
        .item-desc { color: #64748b; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-stock { background: #ecfdf5; color: #065f46; }
        .badge-low   { background: #fef3c7; color: #92400e; }
        .badge-out   { background: #fef2f2; color: #991b1b; }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .price { font-weight: 600; color: #0f172a; }

        .actions { display: flex; gap: 6px; justify-content: flex-end; }

        .btn-icon {
            padding: 7px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            cursor: pointer;
            transition: all .15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-icon svg { width: 15px; height: 15px; }

        .btn-back { color: #64748b; border: none; }
        .btn-back:hover { background: #f1f5f9; color: #0f172a; }

        .btn-edit { color: #4f46e5; }
        .btn-edit:hover { background: #eef2ff; border-color: #a5b4fc; }

        .btn-delete { color: #ef4444; }
        .btn-delete:hover { background: #fef2f2; border-color: #fca5a5; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state svg { width: 48px; height: 48px; margin-bottom: 16px; opacity: .4; }
        .empty-state p { font-size: 14px; }

        .pagination-wrap {
            display: flex;
            justify-content: center;
            padding: 16px;
            border-top: 1px solid #e2e8f0;
        }

        .pagination-wrap nav { display: flex; gap: 4px; }

        .pagination-wrap a,
        .pagination-wrap span {
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            color: #475569;
            border: 1px solid #e2e8f0;
            transition: all .12s;
        }

        .pagination-wrap a:hover {
            border-color: #a5b4fc;
            color: #4f46e5;
        }

        .pagination-wrap span[aria-current="page"] {
            background: #4f46e5;
            color: #fff;
            border-color: #4f46e5;
        }

        .result-count {
            font-size: 13px;
            color: #64748b;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .result-count strong { color: #1e293b; }
    </style>
</head>
<body>

<div class="main">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:16px">
            <a href="{{ route('home') }}" class="btn-icon btn-back" title="Kembali ke Beranda" style="color:#64748b">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1>Inventaris <small>kelola stok Anda</small></h1>
        </div>
        <a href="{{ route('items.create') }}" class="btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah Barang
        </a>
    </header>

    <div class="content">
        @if (session('success'))
            <div class="alert alert-success">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter Bar --}}
        <form class="filter-bar" method="GET" action="{{ route('items.index') }}">
            <div class="filter-group" style="flex:2;min-width:200px">
                <label for="search">Cari</label>
                <input type="text" name="search" id="search" placeholder="Cari berdasarkan nama atau deskripsi..." value="{{ request('search') }}">
            </div>

            <div class="filter-group">
                <label for="stock">Status Stok</label>
                <select name="stock" id="stock">
                    <option value="">Semua</option>
                    <option value="in"  @selected(request('stock') === 'in')>Tersedia (&gt;10)</option>
                    <option value="low" @selected(request('stock') === 'low')>Hampir Habis (1–10)</option>
                    <option value="out" @selected(request('stock') === 'out')>Habis</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Rentang Harga</label>
                <div class="row">
                    <input type="number" name="price_min" placeholder="Min" value="{{ request('price_min') }}" min="0">
                    <input type="number" name="price_max" placeholder="Maks" value="{{ request('price_max') }}" min="0">
                </div>
            </div>

            <div class="filter-group">
                <label for="sort">Urutkan</label>
                <select name="sort" id="sort">
                    <option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Tanggal</option>
                    <option value="name"       @selected(request('sort') === 'name')>Nama</option>
                    <option value="price"      @selected(request('sort') === 'price')>Harga</option>
                    <option value="quantity"   @selected(request('sort') === 'quantity')>Stok</option>
                </select>
            </div>

            <div class="filter-group" style="min-width:80px">
                <label for="direction">Urutan</label>
                <select name="direction" id="direction">
                    <option value="desc" @selected(request('direction', 'desc') === 'desc')>Turun</option>
                    <option value="asc"  @selected(request('direction') === 'asc')>Naik</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter btn-filter-apply">Terapkan</button>
                <a href="{{ route('items.index') }}" class="btn-filter btn-filter-reset">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="card">
            @if ($items->total() > 0)
                <div class="result-count">
                    Menampilkan <strong>{{ $items->firstItem() }}–{{ $items->lastItem() }}</strong> dari <strong>{{ $items->total() }}</strong> barang
                </div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">ID</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th style="width:130px">Stok</th>
                            <th style="width:110px">Harga</th>
                            <th style="width:90px;text-align:right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td><span class="col-id">#{{ $item->id }}</span></td>
                                <td><span class="item-name">{{ $item->name }}</span></td>
                                <td><span class="item-desc">{{ $item->description ?? '—' }}</span></td>
                                <td>
                                    @php $qty = $item->quantity; @endphp
                                    @if ($qty > 10)
                                        <span class="badge badge-stock">{{ $qty }} tersedia</span>
                                    @elseif ($qty > 0)
                                        <span class="badge badge-low">{{ $qty }} hampir habis</span>
                                    @else
                                        <span class="badge badge-out">habis</span>
                                    @endif
                                </td>
                                <td><span class="price">Rp {{ number_format($item->price, 0, ',', '.') }}</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('items.edit', $item) }}" class="btn-icon btn-edit" title="Edit">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" title="Delete">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        <p>
                                            @if(request()->anyFilled(['search','stock','price_min','price_max']))
                                                Tidak ada barang yang sesuai filter.
                                            @else
                                                Belum ada barang di inventaris.
                                            @endif
                                            <br><a href="{{ route('items.create') }}" style="color:#4f46e5;font-weight:600;text-decoration:none">Tambah barang pertama</a>
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="pagination-wrap">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
