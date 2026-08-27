    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->increments('id_peminjaman');
                $table->string('no_pinjam')->unique();
                $table->unsignedInteger('id_anggota');
                $table->string('nama_anggota');
                $table->unsignedInteger('id_buku');
                $table->string('judul_buku');
                $table->integer('jumlah');
                $table->date('tanggal_pinjam');
                $table->date('tenggat');
                $table->string('status_pinjam');
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('peminjaman');
        }
    };
