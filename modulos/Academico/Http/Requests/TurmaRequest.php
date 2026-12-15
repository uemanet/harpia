<?php

namespace Modulos\Academico\Http\Requests;

use Modulos\Core\Http\Request\BaseRequest;

class TurmaRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        switch ($this->method()) {
            case 'POST':
            {
                return [
                    'trm_ofc_id' => 'required',
                    'trm_per_id' => 'required',
                    'trm_nome' => 'required|min:3|max:45',
                    'trm_qtd_vagas' => 'integer|required|min:1|max:9999',
                    'trm_integrada' => 'integer|required',
                    'trm_tipo_integracao' => 'required|in:v1,v2'
                ] + $this->regrasConfiguracoes();

            }
            case 'PATCH':
            case 'PUT':
            {
                return [
                    'trm_ofc_id' => 'required',
                    'trm_per_id' => 'required',
                    'trm_nome' => 'required|min:3|max:45',
                    'trm_qtd_vagas' => 'integer|required|min:1|max:9999',
                ] + $this->regrasConfiguracoes();
            }
            default: return [];
        }
    }

    /**
     * Configurações de avaliação da turma: todas opcionais, vazias usam a do curso
     *
     * @return array
     */
    private function regrasConfiguracoes()
    {
        return [
            'media_min_aprovacao' => 'nullable|numeric|min:0|max:10',
            'media_min_final' => 'nullable|numeric|min:0|max:10',
            'media_min_aprovacao_final' => 'nullable|numeric|min:0|max:10',
            'modo_recuperacao' => 'nullable|in:substituir_menor_nota,substituir_media_final',
            'conceitos_aprovacao' => 'nullable|array',
            'conceitos_aprovacao.*' => 'in:Insuficiente,Regular,Bom,Muito Bom,Excelente'
        ];
    }
}
