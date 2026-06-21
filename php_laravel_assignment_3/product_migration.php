public function up(): void
{
    Schema::create('products', function (Blueprint $table) {

        $table->id();

        $table->foreignId('category_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('name');

        $table->decimal('price',10,2);

        $table->integer('stock');

        $table->timestamps();
    });
}