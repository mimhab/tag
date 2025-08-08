<?php





namespace Mimhab\Tag\Models;
use Illuminate\Database\Eloquent\Model;
class Tag extends Model
{
    //
public $timestamps = false;
    protected $fillable=['name','type','slug'];
}
