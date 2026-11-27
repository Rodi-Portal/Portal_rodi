<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Empleados extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (! $this->session->userdata('id')) {
            redirect('Login/index');
            $this->load->helper('language');

        }
        $this->load->helper('language');
        $this->load->library('usuario_sesion');
        $this->usuario_sesion->checkStatusBD();
        $lang      = $this->session->userdata('lang') ?: 'es';
        $idioma_ci = ($lang === 'en') ? 'english' : 'espanol';

        $this->lang->load('modulos', $idioma_ci);
        $this->lang->load('modulos_description', $idioma_ci);

    }
// esta  funcion  es  para  cargar el modulo de empleados
    public function index()
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']  = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals'] = $this->load->view('modals/mdl_usuario', '', true);

        $data['permisos'] = $this->usuario_model->getPermisos(true);

        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;

        // Obtiene configuraciones
        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;
        // Verifica si el módulo de empleados está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de empleados
            if ($modulo['emp'] == 1) {
                // Carga la vista correspondiente para el módulo de empleados
                $View = $this->load->view('moduloEmpleados/listadoClientes', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloEmpleados/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloEmpleados/descripcion_modulo', $data, true);
        }

        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', $config, true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de empleados
    }

    public function showEmpleados($id)
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']   = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals']  = $this->load->view('modals/mdl_usuario', '', true);
        $data['permisos']   = $this->usuario_model->getPermisos(true, 'emp');
        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus']   = $items;
        $data['cliente_id'] = $id;
        // Obtiene configuraciones
        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;

        // Verifica si el módulo de empleados está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de empleados
            if ($modulo['emp'] == 1) {
                // Carga la vista correspondiente para el módulo de empleados
                $View = $this->load->view('moduloEmpleados/indexEmpleados', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloEmpleados/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloEmpleados/descripcion_modulo', $data, true);
        }

        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', $config, true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de empleados
    }

    public function goEmpleado($employeeId)
    {
        $employeeId = (int) $employeeId;

        $clientId = (int) $this->input->get('id_cliente');
        $kind     = (string) $this->input->get('kind', true); // document|course|exam
        $itemId   = (int) $this->input->get('item_id');
        $state    = (string) $this->input->get('state', true); // expiring|expired

        if ($employeeId <= 0 || $clientId <= 0) {
            show_error('Missing employee_id or id_cliente', 422);
            return;
        }

        // Redirigimos al módulo de empleados que YA tienes (Vue2 embebido)
        // Le pasamos los datos por query para que luego Vue2 pueda “deep-link”
        $qs = http_build_query([
            'employee_id' => $employeeId,
            'kind'        => $kind,
            'item_id'     => $itemId,
            'state'       => $state,
        ]);

        redirect(base_url("admin_clientes/showEmpleados/{$clientId}") . '?' . $qs);
    }

// estta  Funcion es para  cargar  el modulo   de Pre  empleados
    public function preEmpleados()
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']  = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals'] = $this->load->view('modals/mdl_usuario', '', true);

        $data['permisos']   = $this->usuario_model->getPermisos(false, 'pre');
        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;

        // Obtiene configuraciones
        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;

        // Verifica si el módulo de pre-empleo está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de pre-empleo
            if ($modulo['pre'] == 1) {
                // Carga la vista correspondiente para el módulo de pre-empleo
                $View = $this->load->view('moduloPreEmpleados/procesos', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloPreEmpleados/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloPreEmpleados/descripcion_modulo', $data, true);
        }

        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', [], true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de pre-empleo
    }

    public function exEmpleados()
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']  = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals'] = $this->load->view('modals/mdl_usuario', '', true);

        $data['permisos']   = $this->usuario_model->getPermisos(true, 'former');
        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;

        // Obtiene configuraciones
        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;

        // Verifica si el módulo de exempleados está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de exempleados
            if ($modulo['former'] == 1) {
                // Carga la vista correspondiente para el módulo de exempleados
                $View = $this->load->view('moduloExEmpleados/listadoClientes', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloExEmpleados/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloExEmpleados/descripcion_modulo', $data, true);
        }

        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', [], true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de exempleados
    }

    public function showExEmpleados($id)
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']   = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals']  = $this->load->view('modals/mdl_usuario', '', true);
        $data['permisos']   = $this->usuario_model->getPermisos(true, 'former');
        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;

        // Obtiene configuraciones
        $config             = $this->funciones_model->getConfiguraciones();
        $data['version']    = $config->version_sistema;
        $data['cliente_id'] = $id;
        // Verifica si el módulo de exempleados está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de exempleados
            if ($modulo['former'] == 1) {
                // Carga la vista correspondiente para el módulo de exempleados
                $View = $this->load->view('moduloExEmpleados/indexExEmpleados', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloExEmpleados/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloExEmpleados/descripcion_modulo', $data, true);
        }

        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', [], true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de exempleados
    }
    public function comunicacion_central($modulo = null)
    {
        $submodulos = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $items      = [];

        if (! empty($submodulos)) {
            foreach ($submodulos as $row) {
                $items[] = (int) $row->id_submodulo;
            }
        }

        $data['submenus']  = $items;
        $modales['modals'] = $this->load->view('modals/mdl_usuario', '', true);

        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;

        $data['permisos'] = $this->usuario_model->getPermisos(true, 'com');

        $clientes_ids         = [];
        $clientes_disponibles = [];
        $clientes_indexados   = [];

        if (! empty($data['permisos'])) {
            foreach ($data['permisos'] as $p) {
                $idCliente     = isset($p['id_cliente']) ? (int) $p['id_cliente'] : 0;
                $nombreCliente = isset($p['nombreCliente']) ? trim($p['nombreCliente']) : '';

                if ($idCliente > 0) {
                    $clientes_ids[] = $idCliente;

                    if (! isset($clientes_indexados[$idCliente])) {
                        $clientes_indexados[$idCliente] = true;

                        $clientes_disponibles[] = [
                            'id'     => $idCliente,
                            'nombre' => $nombreCliente !== '' ? $nombreCliente : ('Cliente ' . $idCliente),
                        ];
                    }
                }
            }
        }

        $data['cliente_id']           = array_values(array_unique($clientes_ids));
        $data['clientes_disponibles'] = $clientes_disponibles;

        // Cargar archivo de idioma
        $lang       = $this->session->userdata('lang') ?: 'es';
        $langFolder = ($lang === 'en') ? 'english' : 'espanol';
        $this->lang->load('comunicacion', $langFolder);

        // Obtener módulos activos del portal
        $modulosPortal = $this->cat_portales_model->getModulos();

        $data['com_habilitado'] = ! empty($modulosPortal)
        && isset($modulosPortal['com'])
        && (int) $modulosPortal['com'] === 1;

        $data['com360_habilitado'] = ! empty($modulosPortal)
        && isset($modulosPortal['com360'])
        && (int) $modulosPortal['com360'] === 1;

        // Si no viene módulo, dejar interna por default
        $modulo = ($modulo === '360') ? '360' : 'interna';

        $data['modulo_actual'] = $modulo;

        $View = $this->load->view('moduloComunicacion/comunicacion_central', $data, true);

        echo $this->load->view('adminpanel/header', $data, true);
        echo $this->load->view('adminpanel/scripts', $modales, true);
        echo $View;
        echo $this->load->view('adminpanel/footer', $config, true);
    }
    public function comunicacion()
    {
        // Obtiene los submenús y otros datos necesarios
        $data['submenus']  = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals'] = $this->load->view('modals/mdl_usuario', '', true);
        $data['permisos']  = $this->usuario_model->getPermisos(true, 'com');

        $data['submodulos']       = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $data['columnas_fijas']   = ['Sucursal', 'Empleados', 'Usuarios con acceso', 'Acciones'];
        $data['columnas_ocultas'] = ['id_cliente', 'creacion', 'correo', 'max', 'usuarios', 'empleados_activos', 'nombreCliente', 'empleados_inactivos', 'icono', 'url', 'pre_empleados'];

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;
        $idUsuario        = $this->session->userdata('id');
        $idCliente        = $this->session->userdata('idCliente');
        $idPortal         = $this->session->userdata('idPortal');

        // Obtener configuración guardada del usuario
        $configColumnas = $this->comunicacion_model->getColumnasConfiguracion($idUsuario, $idCliente, $idPortal);

        // Columnas seleccionadas por el usuario (puede ser null si no tiene)
        $data['columnas_usuario'] = $configColumnas['seleccionadas'];

        // Columnas disponibles: como ya vienen en permisos, los asignamos para que la vista los use
        $data['columnas_disponibles'] = array_keys($data['permisos'][0] ?? []);
        // Obtiene configuraciones
        $config          = $this->funciones_model->getConfiguraciones();
        $data['version'] = $config->version_sistema;
        // Verifica si el módulo de empleados está habilitado
        $res = $this->cat_portales_model->getModulos();

        if (! empty($res)) {
                            // Accede directamente a la fila
            $modulo = $res; // getModulos devuelve solo una fila como array

            // Verifica el valor de empleados
            if ($modulo['com'] == 1) {
                // Carga la vista correspondiente para el módulo de empleados
                $View = $this->load->view('moduloComunicacion/listadoClientes', $data, true);
            } else {
                // Si el módulo no está habilitado, carga una vista de descripción
                $View = $this->load->view('moduloComunicacion/descripcion_modulo', $data, true);
            }
        } else {
            // Si no hay módulos, carga una vista de error o una descripción
            $View = $this->load->view('moduloComunicacion/descripcion_modulo', $data, true);
        }
        /*
         echo'<pre>';
        echo print_r($data);
        echo'</pre>'; */
        // Cargar las vistas en variables
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', $config, true);

        // Mostrar las vistas
        echo $headerView;
        echo $scriptsView; // Mostrar scripts si es necesario
        echo $View;        // Mostrar el contenido del módulo de empleados
    }

    public function showComunicacion($id = null)
    {
        // Revisión: ¿vienen IDs por POST?
        $post_ids = $this->input->post('ids');

        if (! empty($post_ids)) {
            // Si vienen por POST
            if (is_array($post_ids)) {
                $cliente_ids = $post_ids;
            } else {
                $cliente_ids = explode(',', $post_ids);
            }
        } elseif (! empty($id)) {
            // Si vienen por parámetro en la URL
            if (strpos($id, ',') !== false) {
                $cliente_ids = explode(',', $id);
            } else {
                $cliente_ids = [$id];
            }
        } else {
            // Si no se recibió nada, manejar como error o array vacío
            $cliente_ids = [];
        }

        // Datos base
        $data['submenus']   = $this->rol_model->getMenu($this->session->userdata('idrol'));
        $modales['modals']  = $this->load->view('modals/mdl_usuario', '', true);
        $data['permisos']   = $this->usuario_model->getPermisos(true);
        $data['submodulos'] = $this->rol_model->getMenu($this->session->userdata('idrol'));

        foreach ($data['submodulos'] as $row) {
            $items[] = $row->id_submodulo;
        }
        $data['submenus'] = $items;

        // Configuración general
        $config             = $this->funciones_model->getConfiguraciones();
        $data['version']    = $config->version_sistema;
        $data['cliente_id'] = $cliente_ids;

        // Verificación del módulo
        $res = $this->cat_portales_model->getModulos();
        if (! empty($res)) {
            if ($res['com'] == 1) {
                $View = $this->load->view('moduloComunicacion/indexComunicacion', $data, true);
            } else {
                $View = $this->load->view('moduloComunicacion/descripcion_modulo', $data, true);
            }
        } else {
            $View = $this->load->view('moduloComunicacion/descripcion_modulo', $data, true);
        }

        // Vistas generales
        $headerView  = $this->load->view('adminpanel/header', $data, true);
        $scriptsView = $this->load->view('adminpanel/scripts', $modales, true);
        $footerView  = $this->load->view('adminpanel/footer', [], true);

        echo $headerView;
        echo $scriptsView;
        echo $View;
    }

    /*Consultas  para  obtener Datos Pre Empleo Interni */
    public function getPreEmpleados($id)
    {
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: no-store');

        $id = (int) $id;

        if ($id <= 0) {
            return $this->output->set_status_header(400)
                ->set_output(json_encode([
                    'ok' => false,
                    'error' => 'ID invalido',
                ]));
        }

        $tipo = (int) $this->session->userdata('tipo');
        $idUsuario = (int) $this->session->userdata('id');
        $idPortal = (int) $this->session->userdata('idPortal');

        $clientesPermitidos = [];
        $permitirSinSucursal = false;

        if (
            $idUsuario <= 0
            || $idPortal <= 0
            || ! in_array($tipo, [1, 2], true)
        ) {
            return $this->output->set_status_header(403)
                ->set_output(json_encode([
                    'ok' => false,
                    'error' => 'Acceso no autorizado',
                ]));
        }

        try {
            if ($tipo === 1) {
                $this->load->model('rol_model');

                $clientesPermitidos =
                    $this->rol_model->getIdsClientesAutorizados(
                        $idUsuario,
                        $idPortal
                    );

                // Conservar comportamiento de preempleo sin sucursal.
                $permitirSinSucursal = true;

            } elseif ($tipo === 2) {
                $idCliente = (int) $this->session->userdata('idcliente');

                if ($idCliente <= 0) {
                    return $this->output->set_status_header(403)
                        ->set_output(json_encode([
                            'ok' => false,
                            'error' => 'Acceso no autorizado',
                        ]));
                }

                $clientesPermitidos = [$idCliente];
            }

            $data = $this->empleados_model->findFullPre(
                $id,
                $idPortal,
                $clientesPermitidos,
                $permitirSinSucursal
            );

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Error al consultar informacion protegida de empleado.'
            );

            return $this->output->set_status_header(500)
                ->set_output(json_encode([
                    'ok' => false,
                    'error' => 'No fue posible consultar la informacion',
                ]));
        }

        if (! $data) {
            return $this->output->set_status_header(404)
                ->set_output(json_encode([
                    'ok' => false,
                    'error' => 'No encontrado',
                ]));
        }

        return $this->output->set_output(json_encode([
            'ok'   => true,
            'id'   => $id,
            'data' => $data,
        ]));
    }

}
