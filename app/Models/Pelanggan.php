class Pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'no_hp',
        'alamat'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}