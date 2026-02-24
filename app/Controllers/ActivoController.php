<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Activo;
use App\Models\Categoria;
use App\Models\Ubicacion;

class ActivoController extends Controller
{
    protected $db;
    protected $isPureUser = false;

    public function __construct()
    {
        $this->db = \App\Core\Database::getInstance()->getConnection();
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->db->prepare("SELECT 1 FROM funcionarios WHERE usuario_id = :uid");
            $stmt->execute(['uid' => $_SESSION['user_id']]);
            $this->isPureUser = !$stmt->fetch();
        }
    }

    public static $menu = [
        'label' => 'Inventario IT',
        'icon'  => 'fas fa-microchip',
        'group' => 'Infraestructura',
        'order' => 5
    ];

    /**
     * Muestra la vista principal de activos
     */
    public function index()
    {
        $this->authorize('activo.index');
        
        $categoriaModel = new Categoria();
        $ubicacionModel = new Ubicacion();
        $catalogoModel = new \App\Models\EspecificacionCatalogo();

        $this->view('activos/index', [
            'title' => 'Gestión de Activos IT',
            'categorias' => $categoriaModel->all(),
            'ubicaciones' => $ubicacionModel->all(),
            'catalogo_specs' => $catalogoModel->all()
        ]);
    }

    /**
     * Vista de configuración de catálogos (Categorías y Ubicaciones)
     */
    public function configuracion()
    {
        $this->authorize('categoria.index');
        
        $catalogoModel = new \App\Models\EspecificacionCatalogo();
        
        $this->view('activos/configuracion', [
            'title' => 'Configuración de Activos',
            'catalogo_specs' => $catalogoModel->all()
        ]);
    }

    /**
     * Lista activos para DataTables
     */
    public function listar()
    {
        $this->authorize('activo.index');
        
        $activoModel = new Activo();

        $start = $this->get('start', 0);
        $length = $this->get('length', 10);
        $search = $_GET['search']['value'] ?? '';
        
        $result = $activoModel->getForDataTable($start, $length, $search);

        $this->json([
            'draw' => intval($this->get('draw', 1)),
            'recordsTotal' => intval($result['total']),
            'recordsFiltered' => intval($result['filtered']),
            'data' => $result['data']
        ]);
    }

    /**
     * Crea un nuevo activo
     */
    public function crear()
    {
        $this->authorize('activo.crear');
        $data = $this->getJsonBody();

        if (empty($data['codigo_inventario']) || empty($data['nombre']) || empty($data['categoria_id'])) {
            $this->json(['success' => false, 'message' => 'Código, Nombre y Categoría son obligatorios'], 400);
        }

        $activoModel = new Activo();
        try {
            // Asegurar que especificaciones sea un string JSON si viene como array
            if (isset($data['especificaciones']) && is_array($data['especificaciones'])) {
                $data['especificaciones'] = json_encode($data['especificaciones']);
            }

            $id = $activoModel->create($data);
            $this->json(['success' => true, 'message' => 'Activo registrado correctamente', 'id' => $id]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza un activo existente
     */
    public function actualizar($id)
    {
        $this->authorize('activo.actualizar');
        $data = $this->getJsonBody();

        if (empty($data['codigo_inventario']) || empty($data['nombre']) || empty($data['categoria_id'])) {
            $this->json(['success' => false, 'message' => 'Código, Nombre y Categoría son obligatorios'], 400);
        }

        $activoModel = new Activo();
        try {
            // Asegurar que especificaciones sea un string JSON si viene como array
            if (isset($data['especificaciones']) && is_array($data['especificaciones'])) {
                $data['especificaciones'] = json_encode($data['especificaciones']);
            }

            $activoModel->update($id, $data);
            $this->json(['success' => true, 'message' => 'Activo actualizado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Elimina un activo
     */
    public function eliminar($id)
    {
        $this->authorize('activo.eliminar');
        $activoModel = new Activo();
        
        try {
            if ($activoModel->delete($id)) {
                $this->json(['success' => true, 'message' => 'Activo eliminado correctamente']);
            } else {
                $this->json(['success' => false, 'message' => 'No se pudo eliminar el activo']);
            }
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'El activo tiene registros relacionados (mantenimientos/asignaciones) y no puede ser eliminado.'], 500);
        }
    }

    /**
     * Gestión de Catálogo de Especificaciones
     */
    public function listarCatalogo()
    {
        $this->authorize('config.index');
        $model = new \App\Models\EspecificacionCatalogo();
        $this->json($model->all());
    }

    public function guardarCampoCatalogo()
    {
        $this->authorize('config.editar');
        $data = $this->getJsonBody();
        $model = new \App\Models\EspecificacionCatalogo();
        
        try {
            if (isset($data['id'])) {
                $id = $data['id'];
                unset($data['id']);
                $model->update($id, $data);
            } else {
                $model->create($data);
            }
            $this->json(['success' => true, 'message' => 'Catálogo actualizado']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function eliminarCampoCatalogo($id)
    {
        $this->authorize('config.eliminar');
        $model = new \App\Models\EspecificacionCatalogo();
        try {
            $model->delete($id);
            $this->json(['success' => true, 'message' => 'Campo eliminado']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtiene la hoja de vida (PDF Mock/JSON)
     */
    public function hojaDeVida($id)
    {
        $this->authorize('activo.index');
        $activoModel = new Activo();
        $data = $activoModel->getFullHistory($id);

        if (!$data) {
            $this->json(['success' => false, 'message' => 'Activo no encontrado'], 404);
        }

        // Agregar historial de asignaciones
        $asignacionModel = new \App\Models\Asignacion();
        $data['asignaciones'] = $asignacionModel->getHistorial($id);

        $this->json(['success' => true, 'data' => $data]);
    }
    /**
     * Muestra la vista de firma para la Hoja de Vida
     */
    public function firmar($id)
    {
        // Acceso público para firmar (similar a asignaciones)
        $activoModel = new Activo();
        
        // Obtener historial completo para mostrar en el acta (reemplaza a find)
        $data = $activoModel->getFullHistory($id);

        if (!$data) {
            die("Activo no encontrado");
        }
        
        $asignacionModel = new \App\Models\Asignacion();
        $data['asignaciones'] = $asignacionModel->getHistorial($id);

        // DEBUG
        // var_dump($data); die();

        $this->view('activos/firmar_hv', [
            'title' => 'Firma Hoja de Vida - ' . $data['codigo_inventario'],
            'activo' => $data,
            'isPureUser' => $this->isPureUser
        ], 'guest');
    }

    /**
     * Guarda la firma de la Hoja de Vida y genera el PDF
     */
    public function guardarFirma($id)
    {
        $data = $this->getJsonBody();
        
        if (!$this->isPureUser) {
            $this->json(['success' => false, 'message' => 'No autorizado: solo personal de TI puede firmar Hoja de Vida'], 403);
            return;
        }
        if (empty($data['firma_hoja_vida']) && empty($data['regenerar'])) {
             $this->json(['success' => false, 'message' => 'Firma requerida'], 400);
             return;
        }

        $activoModel = new Activo();
        
        try {
            if (!empty($data['firma_hoja_vida'])) {
                $activoModel->update($id, ['firma_hoja_vida' => $data['firma_hoja_vida']]);
            }
            
            // Generar PDF
            try {
                $this->generarHojaVidaPDF($id);
                $this->json(['success' => true, 'message' => 'Firma guardada y PDF generado correctamente.']);
            } catch (\Exception $e) {
                // Si falla PDF, al menos se guardó la firma
                $this->json(['success' => true, 'message' => 'Firma guardada, pero error al generar PDF: ' . $e->getMessage()]);
            }

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Genera el PDF de la Hoja de Vida
     */
    private function generarHojaVidaPDF($id)
    {
        $activoModel = new Activo();
        $data = $activoModel->getFullHistory($id);
        $asignacionModel = new \App\Models\Asignacion();
        $data['asignaciones'] = $asignacionModel->getHistorial($id);
        
        // Renderizar vista para PDF (reusaremos firmar_hv pero limpiaremos scripts/botones en una nueva vista 'pdf_hv' mejor)
        // Para agilidad, crearé una vista 'activos/pdf_hv'
        $html = $this->render('activos/pdf_hv', ['activo' => $data]);

        // Configurar Dompdf
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Guardar archivo
        $uploadDir = __DIR__ . '/../../public/uploads/hojas_vida/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'HV_' . $data['codigo_inventario'] . '_' . time() . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        file_put_contents($filePath, $dompdf->output());

        // Actualizar BD
        $publicPath = 'uploads/hojas_vida/' . $fileName;
        $activoModel->update($id, ['hoja_vida_pdf' => $publicPath]);

        return $publicPath;
    }
    /**
     * Importación masiva de activos desde CSV (ETL System)
     */
    public function importar()
    {
        $this->authorize('activo.crear');

        try {
            if (!isset($_FILES['archivo_csv']) || $_FILES['archivo_csv']['error'] !== UPLOAD_ERR_OK) {
                throw new \Exception('No se ha subido ningún archivo válido.');
            }

            $file = $_FILES['archivo_csv']['tmp_name'];
            $handle = fopen($file, "r");
            if ($handle === false) {
                throw new \Exception('No se pudo abrir el archivo CSV.');
            }

            // Leer headers y validar estructura básica
            $headers = fgetcsv($handle, 1000, ",");
            // Limpiar BOM si existe en el primer header
            if (isset($headers[0])) {
                $headers[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $headers[0]);
            }
            
            // Mapeo esperado de columnas (headers del CSV) -> campos BD
            // Formato esperado CSV: codigo, nombre, marca, modelo, serial, categoria, ubicacion, estado, fecha_compra, precio, notas
            $expectedMap = [
                'codigo' => 'codigo_inventario',
                'nombre' => 'nombre',
                'marca' => 'marca',
                'modelo' => 'modelo',
                'serial' => 'serial',
                'categoria' => 'categoria_id', // requiere lookup
                'ubicacion' => 'ubicacion_id', // requiere lookup
                'estado' => 'estado',
                'fecha_compra' => 'fecha_compra',
                'precio' => 'precio',
                'notas' => 'notas'
            ];

            $processed = 0;
            $errors = [];
            $activoModel = new Activo();
            $categoriaModel = new Categoria();
            $ubicacionModel = new Ubicacion();

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row = array_combine($headers, $data);
                if (!$row) continue;
                
                // Limpieza básica de datos
                $row = array_map('trim', $row);
                
                // Validación de requerido
                if (empty($row['codigo']) || empty($row['nombre'])) {
                    $errors[] = "Fila " . ($processed + 2) . ": Código o Nombre faltante.";
                    continue;
                }

                // Verificar duplicado de Código Inventario
                $exists = $activoModel->query("SELECT id FROM activos WHERE codigo_inventario = :cod", ['cod' => $row['codigo']])->fetch();
                if ($exists) {
                    $errors[] = "Fila " . ($processed + 2) . ": Código '{$row['codigo']}' ya existe.";
                    continue;
                }

                try {
                    // ETL: Transformación de Categoría (Lookup o Create)
                    $catId = null;
                    if (!empty($row['categoria'])) {
                        $cat = $categoriaModel->query("SELECT id FROM categorias WHERE nombre = :nom", ['nom' => $row['categoria']])->fetch();
                        if ($cat) {
                            $catId = $cat['id'];
                        } else {
                            // Crear categoría si no existe
                            $categoriaModel->create([
                                'nombre' => $row['categoria'], 
                                'descripcion' => 'Importado automáticamente',
                                'icono' => 'fas fa-box'
                            ]);
                            $catId = $categoriaModel->db->lastInsertId();
                        }
                    }

                    // ETL: Transformación de Ubicación (Lookup o Create)
                    $ubiId = null;
                    if (!empty($row['ubicacion'])) {
                        $ubi = $ubicacionModel->query("SELECT id FROM ubicaciones WHERE nombre = :nom", ['nom' => $row['ubicacion']])->fetch();
                        if ($ubi) {
                            $ubiId = $ubi['id'];
                        } else {
                            // Crear ubicación si no existe
                            $ubicacionModel->create([
                                'nombre' => $row['ubicacion'], 
                                'direccion' => 'Sede Principal'
                            ]);
                            $ubiId = $ubicacionModel->db->lastInsertId();
                        }
                    }

                    // Formatear fecha
                    $fecha = !empty($row['fecha_compra']) ? date('Y-m-d', strtotime(str_replace('/', '-', $row['fecha_compra']))) : null;

                    // Normalizar Estado (Mapping para evitar error Data truncated)
                    // ENUM DB: 'Excelente','Bueno','Regular','Mantenimiento','Dañado','Baja'
                    $estadoRaw = ucfirst(strtolower(trim($row['estado'] ?? 'Bueno')));
                    $estadoValid = 'Bueno'; // Valor por defecto

                    $validos = ['Excelente','Bueno','Regular','Mantenimiento','Dañado','Baja'];
                    
                    if (in_array($estadoRaw, $validos)) {
                        $estadoValid = $estadoRaw;
                    } else {
                        // Mapeos comunes
                        switch ($estadoRaw) {
                            case 'Operativo': $estadoValid = 'Bueno'; break;
                            case 'En mantenimiento': $estadoValid = 'Mantenimiento'; break;
                            case 'Mal': $estadoValid = 'Dañado'; break;
                            case 'Malo': $estadoValid = 'Dañado'; break;
                            default: $estadoValid = 'Bueno'; // Fallback seguro
                        }
                    }

                    // Insertar Activo
                    $activoData = [
                        'codigo_inventario' => $row['codigo'],
                        'nombre' => $row['nombre'],
                        'marca' => $row['marca'] ?? '',
                        'modelo' => $row['modelo'] ?? '',
                        'serial' => $row['serial'] ?? '',
                        'categoria_id' => $catId,
                        'ubicacion_id' => $ubiId,
                        'estado' => $estadoValid,
                        'fecha_compra' => $fecha,
                        'precio' => floatval($row['precio'] ?? 0),
                        'notas' => $row['notas'] ?? ''
                    ];

                    $activoModel->create($activoData);
                    $processed++;

                } catch (\PDOException $e) {
                    // Capturar errores específicos de SQL (como duplicados de UNIQUE keys que no sean id)
                    if ($e->getCode() == '23000') {
                        if (strpos($e->getMessage(), 'serial') !== false) {
                            $errors[] = "Fila " . ($processed + 2) . ": El Serial '{$row['serial']}' ya está registrado en otro activo.";
                        } elseif (strpos($e->getMessage(), 'codigo_inventario') !== false) {
                            $errors[] = "Fila " . ($processed + 2) . ": El Código '{$row['codigo']}' ya existe.";
                        } else {
                            $errors[] = "Fila " . ($processed + 2) . ": Dato duplicado en la base de datos.";
                        }
                    } else {
                        $errors[] = "Fila " . ($processed + 2) . ": Error de base de datos - " . $e->getMessage();
                    }
                } catch (\Exception $e) {
                    $errors[] = "Fila " . ($processed + 2) . ": Error al procesar - " . $e->getMessage();
                }
            }
            fclose($handle);

            $msg = "Proceso finalizado. {$processed} activos importados.";
            if (count($errors) > 0) {
                $msg .= " Hubo " . count($errors) . " errores.";
            }

            $this->json([
                'success' => true,
                'message' => $msg,
                'detalles' => $errors
            ]);

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error crítico: ' . $e->getMessage()], 500);
        }
    }
}
