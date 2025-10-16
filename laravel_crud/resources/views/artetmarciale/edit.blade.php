@extends('artetmarciale.layout')
@section('content')
<div class="card">
  <div class="card-header">Faqja e Modifikimit</div>
  <div class="card-body">
      
      <form action="{{ url('artimarcial/' .$artetmarciale->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$artetmarciale->id}}" id="id" />
        <label>Garat_umamp</label></br>
        <input type="text" name="garat_umamp" id="garat_umamp" value="{{$artetmarciale->garat_umamp}}" class="form-control"></br>
        <label>Renditja_umamp</label></br>
        <input type="text" name="renditja_umamp" id="renditja_umamp" value="{{$artetmarciale->renditja_umamp}}" class="form-control"></br>
        <label>Lajmet_umamp</label></br>
        <input type="text" name="lajmet_umamp" id="lajmet_umamp" value="{{$artetmarciale->lajmet_umamp}}" class="form-control"></br>
        <input type="submit" value="Perditso" class="btn btn-success"></br>
    </form>

  </div>
</div>
@stop