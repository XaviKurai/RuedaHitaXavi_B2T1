<?php
namespace App\Data;
use App\Models\Biblioteca;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\DVD;
use App\Models\Usuari;

// Crea dades d'exemple reproduïbles per provar les pàgines de la biblioteca.
class DataGenerator
{
    public static function crear(): Biblioteca
    {
        $b = new Biblioteca('Biblioteca Digital');
        // Incloem els tres tipus requerits perquè els llistats i filtres tinguin dades.
        $materials = [
            new Llibre(1, 'El nom de la rosa', 'Umberto Eco', 1980, 512),
            new Llibre(2, '1984', 'George Orwell', 1949, 328),
            new Llibre(3, 'La plaça del Diamant', 'Mercè Rodoreda', 1962, 240),
            new Llibre(4, 'Dune', 'Frank Herbert', 1965, 688),
            new Revista(5, 'National Geographic', 'Diversos autors', 2025, 12),
            new Revista(6, 'Muy Interesante', 'Diversos autors', 2025, 8),
            new Revista(7, 'Science', 'AAAS', 2025, 4),
            new DVD(8, 'Interstellar', 'Christopher Nolan', 2014, 169),
            new DVD(9, 'Blade Runner 2049', 'Denis Villeneuve', 2017, 164),
            new DVD(10, 'Cinema Paradiso', 'Giuseppe Tornatore', 1988, 155)
        ];
        foreach ($materials as $material) $b->afegirMaterial($material);
        $usuaris = [new Usuari(1, 'Anna Puig', 'anna@mail.com'), new Usuari(2, 'Marc Soler', 'marc@mail.com'), new Usuari(3, 'Laia Vila', 'laia@mail.com'), new Usuari(4, 'Pau Roca', 'pau@mail.com')];
        foreach ($usuaris as $usuari) $b->afegirUsuari($usuari);
        // Aquest préstec antic serveix per mostrar un retard i calcular-ne la multa.
        $b->prestarMaterial(1, 1, (new \DateTime())->modify('-20 days'));
        $b->prestarMaterial(8, 2);
        // La reserva inicial permet comprovar el llistat de reserves.
        $b->reservarMaterial(4, 3);
        return $b;
    }
}
