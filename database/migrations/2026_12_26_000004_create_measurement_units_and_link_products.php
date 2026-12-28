<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->changeProductSchema(function () {
            Schema::create('measurement_units', function (Blueprint $table) {
                $table->id();
                $name = $table->string('name', 50)->unique();
                $abbreviation = $table->string('abbreviation', 15)->unique();
                if (DB::getDriverName() === 'sqlite') {
                    $name->collation('NOCASE');
                    $abbreviation->collation('NOCASE');
                }
                $table->timestamps();
            });

            foreach (['Piece' => 'pc', 'Box' => 'box', 'Kilogram' => 'kg', 'Liter' => 'L', 'Cup' => 'cup'] as $name => $abbreviation) {
                DB::table('measurement_units')->insert([
                    'name' => $name, 'abbreviation' => $abbreviation, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('unit_id')->nullable();
            });

            // Existing inventory was counted per item. No quantities or prices are converted.
            $piece = DB::table('measurement_units')->where('abbreviation', 'pc')->value('id');
            DB::table('products')->update(['unit_id' => $piece]);
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('unit_id')->nullable(false)->change();
                $table->foreign('unit_id')->references('id')->on('measurement_units')->restrictOnDelete();
            });
        });
    }

    public function down(): void
    {
        $this->changeProductSchema(function () {
            Schema::table('products', function (Blueprint $table) {
                $table->dropConstrainedForeignId('unit_id');
            });
            Schema::drop('measurement_units');
        });
    }

    private function changeProductSchema(Closure $change): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $change();

            return;
        }

        // SQLite rebuilds products on ALTER. Keep its stock and transaction children intact.
        Schema::withoutForeignKeyConstraints(function () use ($change) {
            DB::transaction(function () use ($change) {
                $change();
                if (DB::table('pragma_foreign_key_check')->exists()) {
                    throw new RuntimeException('Unit migration would leave broken references.');
                }
            });
        });
    }
};
