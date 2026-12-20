<h3>Data Laporan Monitoring Program 7 KAIH</h3>

<p>SLB-B Prima Bhakti Mulia</p>

<table border="1" width="100%" cellpadding="5">

<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama Siswa</th>
    <th>Program Selesai</th>
</tr>

@foreach($laporan as $item)

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->nis }}</td>
    <td>{{ $item->nama_siswa }}</td>
    <td>
        {{ $item->total_selesai }}/{{ $totalTarget }}
    </td>
</tr>

@endforeach

</table>