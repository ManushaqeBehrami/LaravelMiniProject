<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issue_tag', function (Blueprint $table) {
            $table->foreignId('issue_id')->constrained('issue_tracker_issues')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('issue_tracker_tags')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['issue_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issue_tag');
    }
};
