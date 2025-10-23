  <?php

  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;

  class StatistikTugas extends Model
  {
      use HasFactory;

      protected $fillable = ['user_id', 'total_tugas', 'tugas_selesai', 'tugas_belum', 'updated_at'];

      public $timestamps = false;

      public function user()
      {
          return $this->belongsTo(User::class);
      }
  }
  