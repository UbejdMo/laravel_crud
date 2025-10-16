@extends('artetmarciale.layout')
@section('content')
<div class="card">
  <div class="card-header">Faqja e Arteve Marciale</div>
  <div class="card-body">
  
        <div class="card-body">
        <h5 class="card-title">garat_umamp : {{ $artetmarciale->garat_umamp }}</h5>
        <p class="card-text">renditja_umamp : {{ $artetmarciale->renditja_umamp }}</p>
        <p class="card-text">lajmet_umamp : {{ $artetmarciale->lajmet_umamp }}</p>
  </div>
      
    </hr>
  
  </div>
</div>