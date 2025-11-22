<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('author_id');
            $table->foreign('author_id')->references('id')->on('users');
            $table->unsignedBigInteger('topic_id');
            $table->foreign('topic_id')->references('id')->on('topics');
            $table->string('title');
            $table->text('content');
            $table->text('lead');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('posts', function (Blueprint $table) {
        //     $table->dropForeign(['author_id']);
        //     $table->dropColumn('author_id');
        //     $table->dropForeign(['topic_id']);
        //      $table->dropColumn('topic_id');
        // });
        Schema::dropIfExists('posts');
    }
};
