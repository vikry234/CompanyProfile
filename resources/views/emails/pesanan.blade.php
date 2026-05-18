<h3>Detail Pesanan Baru</h3>
<hr>
<p><strong>Produk:</strong> {{ $data['produk'] ?? 'Tidak memilih produk' }}</p>
<p><strong>Jumlah:</strong> {{ $data['qty'] }}</p>
<p><strong>Tanggal Kirim:</strong> {{ $data['tanggal_kirim'] }}</p>
<p><strong>Nama:</strong> {{ $data['nama'] }}</p>
<p><strong>Perusahaan:</strong> {{ $data['perusahaan'] }}</p>
<p><strong>Email:</strong> {{ $data['mail'] }}</p>
<p><strong>WhatsApp:</strong> {{ $data['whatsapp'] }}</p>
<p><strong>Pesan:</strong> {{ $data['pesan'] }}</p>