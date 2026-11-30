<?php

namespace PlantillaAW\View;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageHelper {

    public static function procesarYGuardar($fileArray, $prefijo = 'img_', $ancho = 512, $alto = 512) {
        if (!isset($fileArray['tmp_name']) || !isset($fileArray['error']) || $fileArray['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Validar tamaño máximo (3 MB) y tipo MIME real
        if (!isset($fileArray['size']) || $fileArray['size'] > 3 * 1024 * 1024) {
            return null;
        }

        $info = @getimagesize($fileArray['tmp_name']);
        if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $dirDestino = dirname(__DIR__, 2) . '/media/img/';
        if (!is_dir($dirDestino)) {
            mkdir($dirDestino, 0755, true);
        }

        // Intervention Image v3
        if (extension_loaded('gd')) {
            try {
                $nombreArchivo = $prefijo . uniqid('', true) . '.jpg';
                $rutaFinal = $dirDestino . $nombreArchivo;

                $manager = new ImageManager(new Driver());
                $image = $manager->read($fileArray['tmp_name']);
                $image->cover(intval($ancho), intval($alto))
                      ->toJpeg(85)
                      ->save($rutaFinal);

                return $nombreArchivo;
            } catch (\Throwable $e) {
                // Si falla el procesamiento, usar respaldo directo
            }
        }

        $extensiones = [
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/jpeg' => 'jpg'
        ];
        $extension = $extensiones[$info['mime']] ?? 'jpg';
        $nombreArchivo = $prefijo . uniqid('', true) . '.' . $extension;
        $rutaFinal = $dirDestino . $nombreArchivo;

        if (move_uploaded_file($fileArray['tmp_name'], $rutaFinal)) {
            return $nombreArchivo;
        }

        return null;
    }

    /**
     * Elimina un archivo subido previamente si no es una imagen por defecto.
     */
    public static function eliminarArchivo(?string $nombreArchivo): void {
        if (empty($nombreArchivo)) {
            return;
        }
        $porDefecto = ['defaultPoster.png', 'genericUser.png'];
        $limpio = basename($nombreArchivo);
        if (in_array($limpio, $porDefecto, true)) {
            return;
        }
        $ruta = dirname(__DIR__, 2) . '/media/img/' . $limpio;
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }
}