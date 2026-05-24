<?php

class ClonadorEdicion {
    public static function clonar(int $edicion_origen_id, array $nueva_edicion_data): array {
        $database = new Database();
        $conn = $database->getConnection();
        if (!$conn) {
            throw new RuntimeException('No hay conexión a base de datos.');
        }

        $resumen = [
            'edicion_id' => null,
            'facciones_clonadas' => 0,
            'unidades_clonadas' => 0,
            'armas_clonadas' => 0,
        ];

        try {
            $conn->beginTransaction();

            $edicionModel = new Edicion($conn);
            $faccionModel = new Faccion($conn);
            $destacamentoModel = new Destacamento($conn);
            $estratagemaModel = new Estratagema($conn);
            $unidadModel = new Unidad($conn);
            $perfilModel = new PerfilUnidad($conn);
            $armaModel = new Arma($conn);

            $nueva_edicion_data['version_origen'] = $edicion_origen_id;
            $nuevaEdicionId = $edicionModel->create($nueva_edicion_data);
            $resumen['edicion_id'] = $nuevaEdicionId;

            $faccionesOrigen = $faccionModel->findByEdicion($edicion_origen_id);
            foreach ($faccionesOrigen as $faccionOrigen) {
                $nuevaFaccionData = $faccionOrigen;
                unset($nuevaFaccionData['id']);
                $nuevaFaccionData['edicion_id'] = $nuevaEdicionId;
                $nuevaFaccionData['faccion_origen_id'] = (int) $faccionOrigen['id'];

                $nuevaFaccionId = $faccionModel->create($nuevaFaccionData);
                $resumen['facciones_clonadas']++;

                $destacamentos = $destacamentoModel->findByFaccion((int) $faccionOrigen['id']);
                foreach ($destacamentos as $destacamentoOrigen) {
                    $nuevoDestData = $destacamentoOrigen;
                    unset($nuevoDestData['id']);
                    $nuevoDestData['faccion_id'] = $nuevaFaccionId;
                    $nuevoDestData['destacamento_origen_id'] = (int) $destacamentoOrigen['id'];

                    $nuevoDestId = $destacamentoModel->create($nuevoDestData);

                    $estratagemas = $estratagemaModel->findByDestacamento((int) $destacamentoOrigen['id']);
                    foreach ($estratagemas as $estratagemaOrigen) {
                        $nuevaEstratagemaData = $estratagemaOrigen;
                        unset($nuevaEstratagemaData['id']);
                        $nuevaEstratagemaData['destacamento_id'] = $nuevoDestId;
                        $nuevaEstratagemaData['estratagema_origen_id'] = (int) $estratagemaOrigen['id'];
                        $estratagemaModel->create($nuevaEstratagemaData);
                    }
                }

                $unidades = $unidadModel->findByFaccion((int) $faccionOrigen['id']);
                foreach ($unidades as $unidadOrigen) {
                    $nuevaUnidadData = $unidadOrigen;
                    unset($nuevaUnidadData['id']);
                    $nuevaUnidadData['faccion_id'] = $nuevaFaccionId;
                    $nuevaUnidadData['unidad_origen_id'] = (int) $unidadOrigen['id'];

                    $nuevaUnidadId = $unidadModel->create($nuevaUnidadData);
                    $resumen['unidades_clonadas']++;

                    $perfiles = $perfilModel->findByUnidad((int) $unidadOrigen['id']);
                    foreach ($perfiles as $perfilOrigen) {
                        $nuevoPerfilData = $perfilOrigen;
                        unset($nuevoPerfilData['id']);
                        $nuevoPerfilData['unidad_id'] = $nuevaUnidadId;
                        $perfilModel->create($nuevoPerfilData);
                    }

                    $armas = $armaModel->findByUnidad((int) $unidadOrigen['id']);
                    foreach ($armas as $armaOrigen) {
                        $nuevaArmaData = $armaOrigen;
                        unset($nuevaArmaData['id']);
                        $nuevaArmaData['unidad_id'] = $nuevaUnidadId;
                        $nuevaArmaData['arma_origen_id'] = (int) $armaOrigen['id'];
                        $armaModel->create($nuevaArmaData);
                        $resumen['armas_clonadas']++;
                    }
                }
            }

            $conn->commit();
            return $resumen;
        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $e;
        }
    }
}
