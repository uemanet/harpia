<?php
declare(strict_types=1);

namespace Modulos\Academico\Repositories;

use DB;
use Auth;
use Modulos\Academico\Models\Turma;
use Modulos\Core\Repository\BaseRepository;

class TurmaRepository extends BaseRepository
{
    protected $cursoRepository;
    protected $periodoLetivoRepository;

    public function __construct(
        Turma $turma,
        CursoRepository $cursoRepository,
        PeriodoLetivoRepository $periodoLetivoRepository
    ) {
        $this->model = $turma;
        $this->cursoRepository = $cursoRepository;
        $this->periodoLetivoRepository = $periodoLetivoRepository;
    }

    /**
     * Salva as sobrescritas das configurações de avaliação do curso na turma.
     * Configuração vazia remove a sobrescrita, voltando a valer a do curso.
     */
    public function salvarConfiguracoes(Turma $turma, array $data): void
    {
        foreach (Turma::CONFIGURACOES_AVALIACAO as $nome) {
            $valor = $data[$nome] ?? null;

            if ($nome == 'conceitos_aprovacao' && !empty($valor)) {
                $valor = json_encode(array_values($valor), JSON_UNESCAPED_UNICODE);
            }

            if (is_null($valor) || $valor === '' || $valor === []) {
                $turma->configuracoes()->where('cft_nome', '=', $nome)->delete();
                continue;
            }

            $turma->configuracoes()->updateOrCreate(['cft_nome' => $nome], ['cft_valor' => (string)$valor]);
        }
    }

    public function findAllByOfertaCurso($ofertaCursoId)
    {
        $entries = $this->model
            ->where('trm_ofc_id', $ofertaCursoId)
            ->select('trm_id', 'trm_nome');

        $user = Auth::user();
        if (!$user->isAdmin()) {
            $entries = $entries->where('trm_itt_id', $user->pessoa->pes_itt_id);
        }

        return $entries->get();
    }

    public function findAllByOfertaCursoIntegrada($ofertaCursoId)
    {
        $entries = DB::table('int_ambientes_virtuais')
            ->join('int_ambientes_turmas', 'atr_amb_id', '=', 'amb_id')
            ->join('acd_turmas', 'atr_trm_id', '=', 'trm_id')
            ->where('trm_ofc_id', '=', $ofertaCursoId)
            ->get();

        return $entries;
    }

    public function findAllByOfertaCursoNaoIntegrada($ofertaCursoId)
    {
        $entries = $this->model
            ->where('trm_ofc_id', $ofertaCursoId)
            ->where('trm_integrada', '=', 0)
            ->select('trm_id', 'trm_nome')
            ->get();

        return $entries;
    }

    public function buscaTurmasSemInstituicao($ofertaCursoId)
    {
        $entries = $this->model
            ->where('trm_itt_id', null)
            ->where('trm_ofc_id', '=', $ofertaCursoId)
            ->select('trm_id', 'trm_nome')
            ->get();

        return $entries;
    }

    public function paginate($sort = null, $search = null)
    {
        $result = $this->model;

        if (!empty($search)) {
            foreach ($search as $key => $value) {
                switch ($value['type']) {
                    case 'like':
                        $result = $result->where($value['field'], $value['type'], "%{$value['term']}%");
                        break;
                    default:
                        $result = $result->where($value['field'], $value['type'], $value['term']);
                }
            }
        }

        if (!empty($sort)) {
            $result = $result->orderBy($sort['field'], $sort['sort']);
        }

        $user = Auth::user();
        if (!$user->isAdmin()){
            $result = $result->where('trm_itt_id', $user->pessoa->pes_itt_id);
        }

        return $result->paginate(15);
    }


    public function findAllWithVagasDisponiveisByOfertaCurso($ofertaCursoId)
    {
        $entries = $this->model
            ->leftJoin('acd_matriculas', function ($join) {
                $join->on('mat_trm_id', '=', 'trm_id');
            })
            ->select('acd_turmas.*', DB::raw('COUNT(mat_trm_id) as qtd_matriculas'))
            ->where('trm_ofc_id', '=', $ofertaCursoId)
            ->groupBy('trm_id')
            ->get();
        return $entries;
    }

    public function getCurso($turmaId)
    {
        $cursoId = DB::table('acd_ofertas_cursos')
            ->select('ofc_crs_id')
            ->join('acd_turmas', 'trm_ofc_id', '=', 'ofc_id')
            ->where('trm_id', '=', $turmaId)
            ->pluck('ofc_crs_id');

        $cursoId = $cursoId->toArray();
        return array_pop($cursoId);
    }

    /**
     * PaginateRequest
     * @param array|null $requestParameters
     * @return mixed
     */
    public function paginateRequestByOferta($ofertaid, array $requestParameters = null)
    {
        $user = Auth::user();

        $query = $this->model;

        if (!$user->isAdmin()){
            $query = $query->where('trm_itt_id', $user->pessoa->pes_itt_id);
        }

        $sort = array();
        if (!empty($requestParameters['field']) and !empty($requestParameters['sort'])) {
            $sort = [
                'field' => $requestParameters['field'],
                'sort' => $requestParameters['sort']
            ];
            return $query->where('trm_ofc_id', '=', $ofertaid)
                ->orderBy($sort['field'], $sort['sort'])
                ->paginate(15);
        }

        return $query->where('trm_ofc_id', '=', $ofertaid)->paginate(15);
    }

    public function findCursoByTurma($turmaId)
    {
        $turma = $this->find($turmaId);

        $curso = $turma->ofertacurso->curso;

        return $curso;
    }

    /**
     * Busca uma turma específica de acordo com o seu Id
     *
     * @param $turmaid
     *
     * @return mixed
     */
    public function listsAllById($turmaid)
    {
        return $this->model->where('trm_id', $turmaid)->pluck('trm_nome', 'trm_id');
    }

    /**
     * @param $turmaid
     *
     * Busca os polos de todos baseados nas informações dos alunos matriculados na turma
     *
     * @return mixed
     */
    public function getTurmaPolosByMatriculas($turmaid)
    {
        return $this->model->select('pol_id', 'pol_nome')
            ->join('acd_matriculas', 'mat_trm_id', '=', 'trm_id')
            ->join('acd_polos', 'mat_pol_id', '=', 'pol_id')
            ->where('trm_id', '=', $turmaid)
            ->groupby('pol_id')
            ->get();
    }

    /**
     * @param Turma $turma
     * @return mixed|string
     */
    public function shortName(Turma $turma)
    {
        $cursoId = $this->getCurso($turma->trm_id);
        $curso = $this->cursoRepository->find($cursoId);
        $periodoLetivo = $this->periodoLetivoRepository->find($turma->trm_per_id);

        $shortName = $curso->crs_sigla . ' ' . $turma->trm_nome . ' ' . $periodoLetivo->per_nome;
        $shortName = str_replace(' ', '_', $shortName);

        return $shortName;
    }

    /**
     * @param Turma $turma
     * @return string
     */
    public function fullName(Turma $turma)
    {
        $cursoId = $this->getCurso($turma->trm_id);
        $curso = $this->cursoRepository->find($cursoId);
        $periodoLetivo = $this->periodoLetivoRepository->find($turma->trm_per_id);

        $fullname = $curso->crs_nome . ' - ' . $turma->trm_nome . ' - ' . $periodoLetivo->per_nome;

        return $fullname;
    }

    public function pendenciasTurma(int $turmaId): bool
    {
        $ofertadisciplina = DB::table('acd_ofertas_disciplinas')
            ->where('ofd_trm_id', $turmaId)->get();

        $matriculas = DB::table('acd_matriculas')
            ->where('mat_trm_id', $turmaId)->get();

        $grupos = DB::table('acd_grupos')
            ->where('grp_trm_id', $turmaId)->get();

        if ($ofertadisciplina->count() || $matriculas->count() || $grupos->count()) {
            return true;
        }

        return false;
    }
}
