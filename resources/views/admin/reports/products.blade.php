<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>


body{
  font-family:DejaVu Sans,sans-serif;
  font-size:12px;
  color:#333
}

h1{
  text-align:center;
  color:#5c8260;
  margin-bottom:0
}

p.sub{
  text-align:center;
  margin-top:4px;
  color:#777
}

table{
  width:100%;
  border-collapse:collapse;
  margin-top:16px
}

th{
  background:#7a9e7e;
  color:#fff;
  padding:6px;
  text-align:left
}

td{
  border-bottom:1px solid #ddd;
  padding:6px;
  vertical-align:middle
}


img{
  width:60px
}
</style>
</head>
<body>

<h1>Laporan Produk Geblinks</h1>
<p class="sub">Dicetak: {{ $date }} | Total: {{ $items->count() }} produk</p>

<table>
  <tr>
    <th width="6%">No</th>
    <th width="16%">Gambar</th>
    <th>Nama Produk</th>
    <th width="18%">Kategori</th>
    <th width="18%">Harga</th>
  </tr>

  @foreach($items as $i => $row)
  @php
    $photo = null;
    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $file = public_path("images/products/{$row->slug}.$ext");
        if (file_exists($file)) { $photo = $file; break; }
    }
  @endphp
  <tr>
    <td>{{ $i + 1 }}</td>
    <td>
      @if($photo)
        <img src="{{ $photo }}">
      @else
        -
      @endif
    </td>
    <td>{{ $row->name }}</td>
    <td>{{ $row->category }}</td>
    <td>{{ $row->price_formatted }}</td>
  </tr>
  @endforeach
</table>

</body>
</html>