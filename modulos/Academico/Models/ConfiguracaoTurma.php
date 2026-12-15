<?php

namespace Modulos\Academico\Models;

use Modulos\Core\Model\BaseModel;

class ConfiguracaoTurma extends BaseModel
{
    protected $table = 'acd_configuracoes_turmas';

    protected $primaryKey = 'cft_id';

    protected $fillable = [
        'cft_trm_id',
        'cft_nome',
        'cft_valor'
    ];

    public function turma()
    {
        return $this->belongsTo('Modulos\Academico\Models\Turma', 'cft_trm_id', 'trm_id');
    }
}
