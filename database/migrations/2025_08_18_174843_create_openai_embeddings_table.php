<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS vector');

        Schema::create('openai_embeddings', function (Blueprint $table) {
            $table->id();
            $table->morphs('embeddable');
            $table->string('embedding_model');
            $table->uuid('content_hash');
            $table->vector('vector', 1536);
            $table->timestamps();

            $table->index(['content_hash']);
            $table->unique(['embeddable_type', 'embeddable_id']);
        });

        DB::statement("CREATE INDEX openai_embeddings_vector_idx ON openai_embeddings USING hnsw (vector vector_cosine_ops)");
    }

    public function down(): void
    {
        Schema::dropIfExists('openai_embeddings');
    }
};
