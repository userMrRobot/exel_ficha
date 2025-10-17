<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->index()->constrained('types');
            $table->string('title');
            $table->date('created_at_project');
            $table->date('finish_at_project');

            $table->date('contract_signing')->nullable();
            $table->boolean('is_chain')->nullable();
            $table->boolean('has_outsource')->nullable();
            $table->boolean('has_investors')->nullable();
            $table->boolean('is_finished')->nullable();
            $table->integer('count_workers')->nullable();
            $table->integer('count_services')->nullable();
            $table->integer('payment_first_step')->nullable();
            $table->integer('payment_second_step')->nullable();
            $table->integer('payment_third_step')->nullable();
            $table->integer('payment_fourth_step')->nullable();

            $table->text('comment')->nullable();
            $table->decimal('effection_value',20,13)->nullable();

            $table->timestamps();

        });
    }




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
