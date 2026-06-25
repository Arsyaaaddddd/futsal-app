public function lapangan()
{
    return $this->belongsTo(Lapangan::class);
}

public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class);
}

public function pembayaran()
{
    return $this->hasOne(Pembayaran::class);
}