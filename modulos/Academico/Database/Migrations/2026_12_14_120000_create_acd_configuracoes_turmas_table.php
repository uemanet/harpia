<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcdConfiguracoesTurmasTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Sobrescritas por turma das configurações de avaliação do curso (acd_configuracoes_cursos)
        Schema::create('acd_configuracoes_turmas', function (Blueprint $table) {
            $table->increments('cft_id');
            $table->integer('cft_trm_id')->unsigned();
            $table->string('cft_nome');
            $table->string('cft_valor');
            $table->timestamps();

            $table->foreign('cft_trm_id')->references('trm_id')->on('acd_turmas')->onDelete('cascade');
            $table->unique(['cft_trm_id', 'cft_nome']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('acd_configuracoes_turmas');
    }
}
