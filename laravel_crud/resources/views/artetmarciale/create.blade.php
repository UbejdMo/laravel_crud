@extends('artetmarciale.layout')
@section('content')
<div class="card">
  <div class="card-header">Faqja e shtimit te te dhenave</div>
  <div class="card-body">
      
      <form action="{{ url('artimarcial') }}" method="post">
        {!! csrf_field() !!}
        <label>Garat_umamp</label></br>
        <input type="text" name="garat_umamp" id="garat_umamp" class="form-control"></br>
        <label>Renditja_umamp</label></br>
        <input type="text" name="renditja_umamp" id="renditja_umamp" class="form-control"></br>
        <label>Lajmet_umamp</label></br>
        <input type="text" name="lajmet_umamp" id="lajmet_umamp" class="form-control"></br>
        <input type="submit" value="Ruaj" class="btn btn-success"></br>
    </form>
  
  </div>
</div>
@stop