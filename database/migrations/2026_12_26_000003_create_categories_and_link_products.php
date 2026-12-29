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
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $name = $table->string('name', 100)->unique();
                if (DB::getDriverName() === 'sqlite') {
                    $name->collation('NOCASE');
                }
                $table->string('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });

            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable();
            });

            foreach (DB::table('products')->distinct()->pluck('category_name') as $original) {
                $name = trim($original);
                $id = DB::table('categories')->where('name', $name)->value('id')
                    ?? DB::table('categories')->insertGetId([
                        'name' => $name, 'created_at' => now(), 'updated_at' => now(),
                    ]);
                DB::table('products')->where('category_name', $original)->update(['category_id' => $id]);
            }

            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable(false)->change();
                $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete();
                $table->dropColumn('category_name');
            });
        });
    }

    public function down(): void
    {
        $this->changeProductSchema(function () {
            Schema::table('products', function (Blueprint $table) {
                $table->string('category_name')->nullable();
            });
            foreach (DB::table('categories')->pluck('name', 'id') as $id => $name) {
                DB::table('products')->where('category_id', $id)->update(['category_name' => $name]);
            }
            Schema::table('products', function (Blueprint $table) {
                $table->string('category_name')->nullable(false)->change();
                $table->dropConstrainedForeignId('category_id');
            });
            Schema::drop('categories');
        });
    }

    private function changeProductSchema(Closure $change): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $change();

            return;
        }

        // SQLite rebuilds products on ALTER. Prevent cascading deletes during the rebuild.
        Schema::withoutForeignKeyConstraints(function () use ($change) {
            DB::transaction(function () use ($change) {
                $change();
                if (DB::table('pragma_foreign_key_check')->exists()) {
                    throw new RuntimeException('Category migration would leave broken references.');
                }
            });
        });
    }
};
