@extends('artetmarciale.layout')
@section('content')

<head>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<header>
    
    <img src="{{ asset('css/UFC.png') }}" alt="">
    <div class="sticker-container">
    <img src="{{ asset('css/khabib.jpg') }}" class="first sticker" alt="">
    <img src="{{ asset('css/nate.jpg') }}" class="second sticker" alt="">
    <img src="{{ asset('css/khamzat.png') }}" class="third sticker" alt="">
    </div>
</header>
    <div class="container">
        @if(session('flash_message'))
        <div id="flash-message" class="alert alert-success">
        {{session('flash_message')}}
    </div>
    @endif
        <div class="row custom">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2>Uebaplikacioni per Menaxhimin e Arteve Marciale te Perziera (UMAMP)</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ url('/artimarcial/create') }}" class="btn btn-success btn-sm" title="Shto Art Marcial te ri">
                            <i class="fa fa-plus" aria-hidden="true"></i> Shto te dhenat e Artit Marcial 
                        </a>
                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Garat_umamp</th>
                                        <th>Renditja_umamp</th>
                                        <th>Lajmet_umamp</th>
                                        <th>Veprimet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($artetmarciale as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->garat_umamp }}</td>
                                        <td>{{ $item->renditja_umamp }}</td>
                                        <td>{{ $item->lajmet_umamp }}</td>
                                        <td>
                                            
                                            <a href="{{ url('/artimarcial/' . $item->id . '/edit') }}" title="Modifiko te dhenat e artit marcial"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Modifiko</button></a>
                                            <form method="POST" action="{{ url('/artimarcial' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="fshij te dhenat e artit marcial" onclick="return confirm(&quot;Konfirmoni fshierjen?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Fshij</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                <script>
                    document.addEvelentListener('DOMContentLoaded', function(){
                        const flashMessage = document.querySelector('#flash-message');
                        if(flashMessage){
                            setTimeout(function(){
                                flashMessage.style.transition = 'opacity 1s ease';
                                flashMessage.style.opacity = '0';

                                setTimeout(() => {
                                    flashMessage.remove();
                                }, 1000);
                            }, 6000);
                        }
                    });
                </script>
@endsection