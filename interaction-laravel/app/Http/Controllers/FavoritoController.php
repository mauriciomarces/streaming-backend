<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorito;
use App\Services\CatalogService;

class FavoritoController extends Controller
{
    protected $catalog;

    public function __construct(CatalogService $catalog)
    {
        $this->catalog = $catalog;
    }

    // ── OBTENER POR PERFIL ───────────────────────────────────────────────────
    public function getByProfile($id_perfil)
    {
        $ids = [$id_perfil, (int)$id_perfil, (string)$id_perfil];
        $favoritos = Favorito::whereIn('id_perfil', $ids)->get();

        // Mapeo dinámico y resiliente en caso de cambio de ObjectIDs en MongoDB
        try {
            $catalogo = $this->catalog->listarContenido();
            if (!empty($catalogo)) {
                $mapa = [];
                foreach ($catalogo as $item) {
                    if (isset($item['titulo']) && isset($item['_id'])) {
                        $mapa[$item['titulo']] = (string)$item['_id'];
                    }
                }
                
                foreach ($favoritos as $fav) {
                    if (isset($mapa[$fav->titulo]) && (string)$fav->id_contenido !== $mapa[$fav->titulo]) {
                        $fav->id_contenido = $mapa[$fav->titulo];
                        $fav->save();
                    }
                }
            }
        } catch (\Exception $e) {
            // Silenciar fallas para mantener independencia de microservicios
        }

        return response()->json($favoritos);
    }

    // ── GUARDAR EN FAVORITOS ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'id_perfil'    => 'required',
            'id_contenido' => 'required|string',
        ]);

        $id_perfil = $request->id_perfil;
        $id_contenido = $request->id_contenido;
        $ids = [$id_perfil, (int)$id_perfil, (string)$id_perfil];

        // Intentar ver si ya existe para no duplicar
        $existente = Favorito::whereIn('id_perfil', $ids)
            ->where('id_contenido', $id_contenido)
            ->first();

        if ($existente) {
            return response()->json($existente, 200);
        }

        // Obtener detalles del catálogo para caché redundante
        $titulo = $request->titulo;
        $tipo = $request->tipo;
        $poster_color = $request->poster_color;
        $poster_inicial = $request->poster_inicial;
        $calificacion = $request->calificacion;
        $imagen_url = $request->imagen_url;
        $trailer_url = $request->trailer_url;

        // Intentar enriquecer desde el catálogo si es necesario
        try {
            $contenido = $this->catalog->getContenido($id_contenido);
            if ($contenido) {
                $titulo = $titulo ?? ($contenido['titulo'] ?? null);
                $tipo = $tipo ?? ($contenido['tipo_contenido'] ?? null);
                $poster_color = $poster_color ?? ($contenido['poster_color'] ?? null);
                $poster_inicial = $poster_inicial ?? ($contenido['poster_inicial'] ?? null);
                $calificacion = $calificacion ?? ($contenido['calificacion'] ?? null);
                $imagen_url = $imagen_url ?? ($contenido['imagen_url'] ?? null);
                $trailer_url = $trailer_url ?? ($contenido['trailer_url'] ?? null);
            }
        } catch (\Exception $e) {
            // Silenciar
        }

        $favorito = Favorito::create([
            'id_perfil'      => $id_perfil,
            'id_contenido'   => $id_contenido,
            'titulo'         => $titulo ?? 'Título Desconocido',
            'tipo'           => $tipo ?? 'pelicula',
            'poster_color'   => $poster_color ?? '#1a1a2e',
            'poster_inicial' => $poster_inicial ?? '??',
            'calificacion'   => $calificacion ?? '8.0',
            'imagen_url'     => $imagen_url ?? '',
            'trailer_url'    => $trailer_url ?? '',
        ]);

        return response()->json($favorito, 201);
    }

    // ── ELIMINAR DE FAVORITOS ───────────────────────────────────────────────
    public function destroy($id_perfil, $id_contenido)
    {
        $ids = [$id_perfil, (int)$id_perfil, (string)$id_perfil];
        
        $favorito = Favorito::whereIn('id_perfil', $ids)
            ->where('id_contenido', $id_contenido)
            ->first();

        if (!$favorito) {
            return response()->json(['error' => 'No encontrado en favoritos'], 404);
        }

        $favorito->delete();

        return response()->json(['ok' => true, 'mensaje' => 'Eliminado de favoritos correctamente']);
    }
}
