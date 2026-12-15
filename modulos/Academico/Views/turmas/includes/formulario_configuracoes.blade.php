@php
    $modosRecuperacao = ['substituir_menor_nota' => 'Substituir Menor Nota', 'substituir_media_final' => 'Substituir Média Final'];
    $conceitosCurso = json_decode($configuracoesCurso['conceitos_aprovacao'] ?? '[]', true) ?: [];
    $padraoCurso = function ($nome) use ($configuracoesCurso) {
        return 'Padrão do curso: ' . ($configuracoesCurso[$nome] ?? '-');
    };
@endphp
<div class="row">
    <div class="col-md-12">
        <h4>Configurações de Avaliação</h4>
        <p class="help-block">Preencha apenas o que for diferente do curso. Campos em branco usam a configuração do curso.</p>
    </div>
</div>
@if(Route::getCurrentRoute()->getName() == 'academico.ofertascursos.turmas.edit')
    <div class="row">
        <div class="col-md-12">
            <div class="callout callout-warning">
                <h4>Atenção</h4>
                <p>Alterar as configurações de avaliação da turma exige que o mapeamento das notas da turma seja refeito manualmente.</p>
            </div>
        </div>
    </div>
@endif
<div class="row">
    <div class="col-md-4 form-group @if ($errors->has('media_min_aprovacao')) has-error @endif">
        {!! Form::label('media_min_aprovacao', 'Média Mínima Para Aprovação', ['class' => 'control-label']) !!}
        <div class="controls">
            {!! Form::number('media_min_aprovacao', old('media_min_aprovacao'), ['class' => 'form-control',
            'min' => '0', 'max' => '10.0', 'step' => '0.1', 'placeholder' => $padraoCurso('media_min_aprovacao')]) !!}
            @if ($errors->has('media_min_aprovacao')) <p class="help-block">{{ $errors->first('media_min_aprovacao') }}</p> @endif
        </div>
    </div>
    <div class="col-md-4 form-group @if ($errors->has('media_min_final')) has-error @endif">
        {!! Form::label('media_min_final', 'Média Mínima para ir à Prova Final', ['class' => 'control-label']) !!}
        <div class="controls">
            {!! Form::number('media_min_final', old('media_min_final'), ['class' => 'form-control',
            'min' => '0', 'max' => '10.0', 'step' => '0.1', 'placeholder' => $padraoCurso('media_min_final')]) !!}
            @if ($errors->has('media_min_final')) <p class="help-block">{{ $errors->first('media_min_final') }}</p> @endif
        </div>
    </div>
    <div class="col-md-4 form-group @if ($errors->has('media_min_aprovacao_final')) has-error @endif">
        {!! Form::label('media_min_aprovacao_final', 'Média Mínima para aprovação na Prova Final', ['class' => 'control-label']) !!}
        <div class="controls">
            {!! Form::number('media_min_aprovacao_final', old('media_min_aprovacao_final'), ['class' => 'form-control',
            'min' => '0', 'max' => '10.0', 'step' => '0.1', 'placeholder' => $padraoCurso('media_min_aprovacao_final')]) !!}
            @if ($errors->has('media_min_aprovacao_final')) <p class="help-block">{{ $errors->first('media_min_aprovacao_final') }}</p> @endif
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 form-group @if ($errors->has('modo_recuperacao')) has-error @endif">
        {!! Form::label('modo_recuperacao', 'Modo de Recuperação', ['class' => 'control-label']) !!}
        <div class="controls">
            {!! Form::select('modo_recuperacao', $modosRecuperacao, old('modo_recuperacao'),
            ['class' => 'form-control', 'placeholder' => 'Padrão do curso: ' . ($modosRecuperacao[$configuracoesCurso['modo_recuperacao'] ?? ''] ?? '-')]) !!}
            @if ($errors->has('modo_recuperacao')) <p class="help-block">{{ $errors->first('modo_recuperacao') }}</p> @endif
        </div>
    </div>
    <div class="col-md-6 form-group @if ($errors->has('conceitos_aprovacao')) has-error @endif">
        {!! Form::label('conceitos_aprovacao', 'Conceitos para Aprovação', ['class' => 'control-label']) !!}
        <div class="controls">
            {!! Form::select('conceitos_aprovacao[]', ['Insuficiente' => 'Insuficiente',
            'Regular' => 'Regular', 'Bom' => 'Bom', 'Muito Bom' => 'Muito Bom', 'Excelente' => 'Excelente'],
            old('conceitos_aprovacao[]'), ['class' => 'form-control', 'multiple' => 'multiple']) !!}
            <p class="help-block">Padrão do curso: {{ implode(', ', $conceitosCurso) ?: '-' }}</p>
            @if ($errors->has('conceitos_aprovacao')) <p class="help-block">{{ $errors->first('conceitos_aprovacao') }}</p> @endif
        </div>
    </div>
</div>
