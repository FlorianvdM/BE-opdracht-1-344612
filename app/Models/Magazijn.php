<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Magazijn extends Model
{
    use HasFactory;

    protected $table = 'Magazijn';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'ProductId',
        'VerpakkingsEenheid',
        'AantalAanwezig',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'ProductId', 'Id');
    }

    // Overzicht Magazijn Jamin: één pagina met producten (bijv. 4 stuks, vanaf record 0)
    public static function getOverzicht(int $limit, int $offset): array
    {
        return DB::select('CALL sp_MagazijnPaginated(?, ?)', [$limit, $offset]);
    }

    // Totaal aantal actieve producten, om het aantal pagina's te berekenen
    public static function telProducten(): int
    {
        $resultaat = DB::select('CALL sp_TelMagazijn()');

        return (int) ($resultaat[0]->Totaal ?? 0);
    }
}
