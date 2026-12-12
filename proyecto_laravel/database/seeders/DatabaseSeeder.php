<?php

namespace Database\Seeders;

use App\Models\Autor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $datos = [
            ['Gabriel García Márquez', 'Colombiana', [['Cien años de soledad', 1967], ['El amor en los tiempos del cólera', 1985]]],
            ['Isabel Allende', 'Chilena', [['La casa de los espíritus', 1982], ['Paula', 1994], ['El viento conoce mi nombre', 2023]]],
            ['Carlos Ruiz Zafón', 'Española', [['La sombra del viento', 2001], ['El juego del ángel', 2008]]],
        ];

        foreach ($datos as [$nombre, $nacionalidad, $libros]) {
            $autor = Autor::create(['nombre' => $nombre, 'nacionalidad' => $nacionalidad]);
            foreach ($libros as [$titulo, $anio]) {
                $autor->libros()->create(['titulo' => $titulo, 'anio' => $anio]);
            }
        }
    }
}
