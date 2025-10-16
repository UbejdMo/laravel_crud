<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Artimarcial extends Model
{
	public $timestamps = false;
    protected $table = 'crudapp_artetmarcialeteperziera';
    protected $primaryKey = 'id';
    protected $fillable = ['garat_umamp', 'renditja_umamp', 'lajmet_umamp'];
	
}
