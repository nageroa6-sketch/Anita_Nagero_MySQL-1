namespace App\Models;
use illuminate\Database\Eloquent\Model;


class Canzone extends Model {
    protected $fillable = ['titolo', 'artista', 'anno'];
};