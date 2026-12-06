<form method="POST" action="{{ $url }}" onsubmit="return confirm('Yakin hapus data ini?')">
  @csrf @method('DELETE')
  <button class="btn btn-red btn-sm">Hapus</button>
</form>