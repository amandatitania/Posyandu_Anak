<h2>Laporan Pemeriksaan Posyandu</h2>
<table border="1" width="100%" cellspacing="0" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Anak</th>
            <th>Tanggal</th>
            <th>Berat</th>
            <th>Tinggi</th>
            <th>Status Gizi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->anak->nama ?? '-' }}</td>
            <td>{{ $row->tanggal }}</td>
            <td>{{ $row->berat }}</td>
            <td>{{ $row->tinggi }}</td>
            <td>{{ $row->status_gizi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
