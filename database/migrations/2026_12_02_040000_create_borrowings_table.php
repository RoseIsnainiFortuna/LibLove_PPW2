<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('borrowings')) {
            $indexes = collect(Schema::getIndexes('borrowings'))
                ->pluck('name')
                ->all();
            $foreignKeys = collect(Schema::getForeignKeys('borrowings'))
                ->pluck('name')
                ->all();

            Schema::table('borrowings', function (Blueprint $table) use ($indexes, $foreignKeys) {
                if (! in_array('borrowings_book_id_returned_at_index', $indexes, true)) {
                    $table->index(['book_id', 'returned_at']);
                }

                if (! in_array('borrowings_user_id_returned_at_index', $indexes, true)) {
                    $table->index(['user_id', 'returned_at']);
                }

                if (! in_array('borrowings_book_id_foreign', $foreignKeys, true)) {
                    $table->foreign('book_id')->references('id')->on('books')->cascadeOnDelete();
                }

                if (! in_array('borrowings_user_id_foreign', $foreignKeys, true)) {
                    $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                }
            });

            return;
        }

        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('borrowed_at');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();

            $table->index(['book_id', 'returned_at']);
            $table->index(['user_id', 'returned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
