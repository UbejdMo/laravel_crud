<?php
 namespace App\Http\Controllers;
 use Illuminate\Http\Request;
 use App\Models\Artimarcial;
 
class ArtimarcialController extends Controller
{
    public function index()
    {
        $artetmarciale = Artimarcial::all();
        return view ('artetmarciale.index')->with('artetmarciale', $artetmarciale);
    }
 
    
    public function create()
    {
        return view('artetmarciale.create');
    }
 
   
    public function store(Request $request)
    {
        $input = $request->all();
        Artimarcial::create($input);
        return redirect('artimarcial')->with('flash_message', 'Te dhenat per artin marcial u shtuan!');  
    }
 
    
    public function show($id)
    {
        $artimarcial = Artimarcial::find($id);
        return view('artetmarciale.show')->with('artetmarciale', $artimarcial);
    }
 
    
    public function edit($id)
    {
        $artimarcial = Artimarcial::find($id);
        return view('artetmarciale.edit')->with('artetmarciale', $artimarcial);
    }
 
  
    public function update(Request $request, $id)
    {
        $artimarcial = Artimarcial::find($id);
        $input = $request->all();
        $artimarcial->update($input);
        return redirect('artimarcial')->with('flash_message', 'Te dhenat per artin marcial u perditsuan!');  
    }
 
   
    public function destroy($id)
    {
        Artimarcial::destroy($id);
        return redirect('artimarcial')->with('flash_message', 'Te dhenat per artin marcial u fshine!');  
    }
}