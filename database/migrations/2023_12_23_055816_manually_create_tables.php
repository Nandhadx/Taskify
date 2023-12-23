<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ManuallyCreateTables extends Migration
{
    public function up()
    {
        // Create 'projects' table
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Create 'folders' table with foreign key
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('project_id');
            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
        });
    }

    public function down()
    {
        // Drop 'folders' table
        Schema::dropIfExists('folders');

        // Drop 'projects' table
        Schema::dropIfExists('projects');
    }
}
