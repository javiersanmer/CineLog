<?php

namespace PlantillaAW\View;

use Intervention\Image\ImageManager;

class ImageHelper {

    /**
     * Valida, redimensiona y guarda un avatar cuadrado (300x300) o un póster (400x600) en media/img/.
     *
     * @param array $fileArray Elemento de $_FILES['avatar'] o $_FILES['poster']
     * @param string $prefijo 'avatar_' o 'poster_'
     * @param int $ancho Ancho objetivo en píxeles
     * @param int $alto Alto objetivo en píxeles
     * @return string|null Nombre del archivo guardado o null si falla
     */
    public static function procesarYGuardar($fileArray, $prefijo = 'img_', $ancho = 400, $alto = 600) {
        if (!isset($fileArray['tmp_name']) || $fileArray['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Validar tamaño máximo (3 MB) y tipo MIME real
        if ($fileArray['size'] > 3 * 1024 * 1024) {
            return null;
        }

        $info = @getimagesize($fileArray['tmp_name']);
        if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $nombreArchivo = $prefijo . uniqid() . '.jpg';
        $dirDestino = dirname(__DIR__, 2) . '/media/img/';
        if (!is_dir($dirDestino)) {
            mkdir($dirDestino, 0755, true);
        }
        $rutaFinal = $dirDestino . $nombreArchivo;

        if (method_exists(ImageManager::class, 'gd')) {
            $manager = ImageManager::gd();
            $image = $manager->read($fileArray['tmp_name']);
            $image->cover($ancho, $alto);
            $image->toJpeg(85)->save($rutaFinal);
        } else {
            $manager = new ImageManager(['driver' => 'gd']);
            $image = $manager->make($fileArray['tmp_name']);
            $image->fit($ancho, $alto);
            $image->save($rutaFinal, 85, 'jpg');
        }

        return $nombreArchivo;
    }
}