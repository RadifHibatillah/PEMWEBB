Schema::create('staff', function (Blueprint $table) {
    $table->id();
    $table->char('nip', 3)->unique();
    $table->string('nama', 50);        // ✅ 'name' → 'nama'
    $table->enum('gender', ['L', 'P']);
    $table->text('alamat');
    $table->string('email')->unique();
    $table->string('foto', 50)->nullable(); // ✅ tambah nullable()
    $table->timestamps();
});