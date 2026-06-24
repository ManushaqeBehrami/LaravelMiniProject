<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issue_tracker_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('issue_id')->constrained('issue_tracker_issues')->cascadeOnDelete();
            $table->string('author_name');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issue_tracker_comments');
    }
};
