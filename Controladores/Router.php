<?php
/*
 *
 * This file is part of Rastreador3.
 *
 * Rastreador3 is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * Rastreador3 is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Rastreador3; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA
 */

session_start();
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/Elements.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/SolicitudController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/PersonaController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/AccionController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/HomeController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/MovimientoController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/ReporteGraficoController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/ReporteListadoController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/CategoriaController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/EscuelaController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/PreferenciaController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/CentroSaludController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/NotificacionController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/CalleController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/BarrioController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/OtraInstitucionController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/ResponsableController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/AccountController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/MotivoController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/DriveController.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Modelo/Parametria.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/vendor/autoload.php");

use PhpDevCommunity\Route;
use PhpDevCommunity\Router;
use \PhpDevCommunity\Exception\MethodNotAllowed;
use \PhpDevCommunity\Exception\RouteNotFound;


try {
	$con = new Conexion();
	$con->OpenConexion();
	$routes = [];
	$metodo = $_SERVER["REQUEST_METHOD"];
	$url_request = $_SERVER["REQUEST_URI"];
	$parametria = new Parametria(
							     coneccion_base: $con,
							     id_parametria: "ENV_HOST"
							   );
	$host_url = $parametria->get_valor();
	$url = "https://" . $host_url;
	$url_request = str_replace("&", "/", $url_request);

	mysqli_report(MYSQLI_REPORT_ERROR);

	$routes[] = Route::get('home', '/', [HomeController::class, 'inicio']);
	$routes[] = Route::get('home_url', '/home', [HomeController::class, 'inicio']);
	$routes[] = Route::get('home_succes', '/home\?Mensaje={mensaje}', [HomeController::class, 'index']);
	$routes[] = Route::get('home_error', '/home\?MensajeError={mensaje}', [HomeController::class, 'index']);
	$routes[] = Route::get('login', '/login', [HomeController::class, 'login']);
	$routes[] = Route::get('login_error', '/login\?MensajeError={mesanje}', [HomeController::class, 'login']);
	$routes[] = Route::post('login_control', '/login_control', [HomeController::class, 'login_control']);
	$routes[] = Route::get('logout', '/logout', [HomeController::class, 'logout_control']);
	$routes[] = Route::get('password_peticion', '/password_peticion', [HomeController::class, 'password_peticion']);
	$routes[] = Route::get('password_mod', '/modificar_password', [HomeController::class, 'modificar_password']);

	$routes[] = Route::post('preferencia_nueva_solictud', '/preferencia/solicitud_nueva_preferencia', [PreferenciaController::class, 'solicitud_nueva_preferencia_control']);
	$routes[] = Route::post('preferencia_eliminar_control', '/preferencia/solicitud_eliminar_preferencia', [PreferenciaController::class, 'solicitud_eliminar_preferencia_control']);
	$routes[] = Route::post('seleccion_preferencia_control', '/preferencia/seleccion_preferencia_control', [PreferenciaController::class, 'seleccion_preferencia_control']);
	$routes[] = Route::post('preferencia_eliminar_solictud', '/preferencia/eliminar_preferencia_control', [PreferenciaController::class, 'eliminar_preferencia_control']);
	$routes[] = Route::post('eliminar_solictud_preferencia', '/preferencia/eliminar_solicitud_preferencia', [PreferenciaController::class, 'eliminar_solicitud_control']);
	$routes[] = Route::post('preferencia_nueva_control', '/preferencia/nueva_preferencia_control', [PreferenciaController::class, 'nueva_preferencia_control']);

	$routes[] = Route::get('personas_listado', '/personas', [PersonaController::class, 'listado_personas']);
	$routes[] = Route::get('personas_listado_success', '/personas\?Mensaje={mensaje}', [PersonaController::class, 'listado_personas']);
	$routes[] = Route::get('personas_listado_filtrado', '/personas\?Filtro={filtro}/ID_Filtro={id_filtro}', [PersonaController::class, 'listado_personas']);
	$routes[] = Route::post('personas_listado_filtrado_controler', '/personas_filtrar', [PersonaController::class, 'personas_filter']);
	$routes[] = Route::post('buscar_personas', '/buscar_personas', [PersonaController::class, 'buscar_personas_prev']);
	$routes[] = Route::post('buscar_dni_personas', '/buscar_dni_personas', [PersonaController::class, 'buscar_dni_personas']);
	$routes[] = Route::get('persona_ver', '/persona\?ID={ID}', [PersonaController::class, 'datos_persona']);
	$routes[] = Route::get('mod_persona', '/persona/editar\?ID={id}', [PersonaController::class, 'mod_persona']);
	$routes[] = Route::get('mod_persona_success', '/persona/editar\?ID={id}/Mensaje={mensaje}/reporte={report}', [PersonaController::class, 'mod_persona']);
	$routes[] = Route::get('mod_persona_error', '/persona/editar\?ID={id}/MensajeError={mensaje}', [PersonaController::class, 'mod_persona']);
	$routes[] = Route::get('crear_persona', '/persona/nueva', [PersonaController::class, 'crear_persona']);
	$routes[] = Route::get('crear_persona_success', '/persona/nueva\?Mensaje={mensaje}', [PersonaController::class, 'crear_persona']);
	$routes[] = Route::get('crear_persona_error', '/persona/nueva\?MensajeError={mensaje}', [PersonaController::class, 'crear_persona']);
	$routes[] = Route::post('crear_persona_control', '/insertar_persona', [PersonaController::class, 'crear_persona_control']);
	$routes[] = Route::get('personas_eliminar', 'delete_persona\?ID={id}', [PersonaController::class, 'delete_persona']);
	$routes[] = Route::post('listado_personas_filtro_control', '/listado_personas_filtro_control', [PersonaController::class, 'listado_personas_filtro_control']);
	$routes[] = Route::post('persona_mod_control', '/modificar_persona', [PersonaController::class, 'mod_persona_control']);
	$routes[] = Route::get('personas_unificar', '/personas/unificar', [PersonaController::class, 'unif_persona']);
	$routes[] = Route::post('personas_unif_control', 'unificarpersonas', [PersonaController::class, 'unif_persona_control']);

	$routes[] = Route::get('movimientos_listado', '/movimientos', [MovimientoController::class, 'listado_movimiento']);
	$routes[] = Route::post('movimientos_listado_filtro', '/movimientos', [MovimientoController::class, 'listado_movimiento']);
	$routes[] = Route::get('movimientos_listado_filtro', '/movimientos\?Filtro={filtro}/ID_Filtro={id}', [MovimientoController::class, 'listado_movimiento']);
	$routes[] = Route::get('movimientos_listado_succes', '/movimientos\?Mensaje={mensaje}', [MovimientoController::class, 'listado_movimiento']);
	$routes[] = Route::get('movimientos_listado_error', '/movimientos\?MensajeError={mensaje}', [MovimientoController::class, 'listado_movimiento']);
	$routes[] = Route::get('movimiento', '/movimiento\?ID={id}', [MovimientoController::class, 'datos_movimiento']);
	$routes[] = Route::get('mod_movimiento', '/movimiento/editar\?ID={id}', [MovimientoController::class, 'mod_movimiento']);
	$routes[] = Route::get('crear_movimiento', '/movimiento/nuevo', [MovimientoController::class, 'crear_movimiento']);
	$routes[] = Route::get('crear_movimiento_success', '/movimiento/nuevo\?Mensaje={mensaje}', [MovimientoController::class, 'crear_movimiento']);
	$routes[] = Route::get('crear_movimiento_error', '/movimiento/nuevo\?MensajeError={mensaje}', [MovimientoController::class, 'crear_movimiento']);
	$routes[] = Route::post('mod_movimiento_control', '/modificar_movimiento', [MovimientoController::class, 'mod_movimiento_control']);
	$routes[] = Route::post('ins_movimiento_control', '/insert_movimiento', [MovimientoController::class, 'new_movimiento_control']);
	$routes[] = Route::get('del_movimiento', '/delete_movimiento\?ID={id}', [MovimientoController::class, 'del_movimiento_control']);
	$routes[] = Route::post('listado_movimientos_filtro_control', '/listado_movimientos_filtro_control', [MovimientoController::class, 'listado_movimientos_filtro_control']);
	$routes[] = Route::get('filtro_movimientos_grafico', '/filtrografico', [ReporteGraficoController::class, 'filtro_movimientos']);
	$routes[] = Route::post('reporte_movimientos_grafico', '/reportegrafico', [ReporteGraficoController::class, 'reporte']);
	$routes[] = Route::get('filtro_movimientos_listado', '/filtrolistado', [ReporteListadoController::class, 'filtro_movimientos']);
	$routes[] = Route::post('reporte_pdf_grafico', '/generar_pdf_grafico', [ReporteGraficoController::class, 'generar_pdf']);
	$routes[] = Route::post('reporte_movimientos_listado', '/reportelistado', [ReporteListadoController::class, 'reporte']);
	$routes[] = Route::post('buscar_movimientos', '/buscar_movimientos', [MovimientoController::class, 'buscar_movimientos']);
	$routes[] = Route::get('listado_categorias', '/categorias', [CategoriaController::class, 'listado_categorias']);
	$routes[] = Route::get('listado_categorias_filtro', '/categorias\?Filtro={filtro}/ID_Filtro={id}', [CategoriaController::class, 'listado_categorias']);
	$routes[] = Route::get('listado_categorias_success', '/categorias\?Mensaje={mensaje}', [CategoriaController::class, 'listado_categorias']);
	$routes[] = Route::post('buscar_categoria_lista', '/buscar_categoria_lista', [CategoriaController::class, 'buscar_categoria_lista']);
	$routes[] = Route::get('datos_categoria', '/categoria\?ID={id}', [CategoriaController::class, 'datos_categoria']);
	$routes[] = Route::get('mod_categoria', '/categoria/editar\?ID={id}', [CategoriaController::class, 'mod_categoria']);
	$routes[] = Route::get('sol_del_control', 'pedireliminarcategoria\?ID={id}', [CategoriaController::class, 'sol_del_control']);
	$routes[] = Route::get('del_categoria', '/delete_categoria\?ID={id}', [CategoriaController::class, 'del_categoria_control']);
	$routes[] = Route::get('categoria', '/categoria/unificar', [CategoriaController::class, 'unif_categoria']);
	$routes[] = Route::post('sol_md_categoria_control', 'pedirmodificarcategoria', [CategoriaController::class, 'sol_mod_control']);
	$routes[] = Route::get('md_categoria_control', 'modificarcategoria\?ID={id}', [CategoriaController::class, 'mod_categoria_control']);
	$routes[] = Route::get('crear_categoria', '/categoria/nueva', [CategoriaController::class, 'crear_categoria']);
	$routes[] = Route::get('crear_categoria_error', '/categoria/nueva\?MensajeError={mensaje}', [CategoriaController::class, 'crear_categoria']);
	$routes[] = Route::get('crear_categoria_success', '/categoria/nueva\?Mensaje={mensaje}', [CategoriaController::class, 'crear_categoria']);
	$routes[] = Route::post('insertar_categoria', '/insertar_categoria', [CategoriaController::class, 'insertar_categoria_control']);
	$routes[] = Route::get('color_categoria', '/categoria/colorcategoria\?ID={id}/ID_Forma={forma}', [CategoriaController::class, 'color_categoria']);
	$routes[] = Route::post('crear_categoria_control', '/crear_categoria', [CategoriaController::class, 'crear_categoria_control']);
	$routes[] = Route::post('sol_unif_control', 'pedirunificarcategoria', [CategoriaController::class, 'sol_unif_control']);
	$routes[] = Route::get('del_md_peticion_control', 'deletepeticionmodificarcategoria\?ID={id}', [SolicitudController::class, 'del_mod_categoria']);
	$routes[] = Route::post('buscar_categorias_desc', 'buscar_categorias_desc', [CategoriaController::class, 'buscar_categorias_desc']);
	$routes[] = Route::post('buscar_categorias_lista_unif', 'buscar_categorias_lista_unif\?valorBusqueda={valor}/ID={id}', [CategoriaController::class, 'buscar_categorias_lista_unif']);
	$routes[] = Route::post('buscar_categorias_filtrado', 'buscar_categorias_filtrado', [CategoriaController::class, 'buscar_categorias_filtrado']);
	$routes[] = Route::get('motivos_listado', '/motivos', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::post('motivos_listado_filtr', '/motivos', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::get('motivos_listado_filtrado', '/motivos\?Search={ma}/ID_Filtro={id}', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::get('motivos_listado_success', '/motivos\?Mensaje={mensaje}', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::get('motivos_listado_error', '/motivos\?MensajeError={mensaje}', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::post('motivos_listado_detalles', '/motivos/lista_motivos_detalle', [MotivoController::class, 'lista_motivos_detalle']);

	$routes[] = Route::post('buscar_motivos_control', '/buscar_motivos', [MotivoController::class, 'buscar_motivos']);
	$routes[] = Route::get('mod_motivo', '/motivo/editar\?ID={id}', [MotivoController::class, 'mod_motivo']);
	$routes[] = Route::get('new_motivos_error', '/motivo/nuevo\?Mensaje={mensaje}', [MotivoController::class, 'new_motivos']);
	$routes[] = Route::get('new_motivos_success', '/motivo/nuevo\?MensajeError={mensaje}', [MotivoController::class, 'new_motivos']);
	$routes[] = Route::get('new_motivo', '/motivo/nuevo', [MotivoController::class, 'new_motivos']);
	$routes[] = Route::get('sol_new_motivo', '/pedir_new_motivo', [MotivoController::class, 'req_new_motivo_control']);
	$routes[] = Route::get('mod_motivo_succes', '/motivos\?Mensaje={mensaje}', [MotivoController::class, 'listado_motivos']);
	$routes[] = Route::get('mod_motivo_error', '/motivo/editar\?ID={id}/MensajeError={mensaje}', [MotivoController::class, 'mod_motivo']);
	$routes[] = Route::post('new_motivo_control', '/new_motivo_control', [MotivoController::class, 'new_motivo_ctrl']);
	$routes[] = Route::post('buscar_motivos_filtro', '/buscar_motivos_filtro', [MotivoController::class, 'buscar_motivos_filtro']);
	$routes[] = Route::post('sol_mod_motivo', 'pedirmodificarmotivo', [MotivoController::class, 'sol_mod_control']);
	$routes[] = Route::get('mod_motivo_control', 'modificarmotivo\?ID={id}', [MotivoController::class, 'mod_motivo_control']);
	$routes[] = Route::get('del_mod_motivo_control', 'deletepeticionmodificarmotivo\?ID={id}', [SolicitudController::class, 'del_mod_motivo']);
	$routes[] = Route::get('del_motivo_control', 'pedireliminarmotivo\?ID={id}', [MotivoController::class, 'del_motivo_control']);
	$routes[] = Route::get('unif_motivo', '/motivo/unificar', [MotivoController::class, 'unif_motivo']);
	$routes[] = Route::get('unif_motivo_success', '/motivo/unificar\?Mensaje={mensaje}', [MotivoController::class, 'unif_motivo']);
	$routes[] = Route::post('sol_unif_motivo_control', 'pedirunificarmotivos', [MotivoController::class, 'sol_unif_control']);
	$routes[] = Route::post('unif_motivo_control', 'unificarmotivos', [MotivoController::class, 'unif_motivo_control']);
	$routes[] = Route::get('listado_responsables', '/responsables', [ResponsableController::class, 'listado_responsables']);
	$routes[] = Route::get('listado_responsables_s', '/responsables\?Mensaje={ma}', [ResponsableController::class, 'listado_responsables']);
	$routes[] = Route::get('listado_responsables_e', '/responsables\?MensajeError={n}', [ResponsableController::class, 'listado_responsables']);
	$routes[] = Route::post('listado_responsables_filtro', '/responsables', [ResponsableController::class, 'listado_responsables']);
	$routes[] = Route::get('mod_responsable', '/responsable/editar\?ID={id}', [ResponsableController::class, 'mod_responsable']);
	$routes[] = Route::get('mod_responsable_s', '/responsable/editar\?ID={id}/Mensaje={ma}', [ResponsableController::class, 'mod_responsable']);
	$routes[] = Route::get('mod_responsable_e', '/responsable/editar\?ID={id}/MensajeError={ma}', [ResponsableController::class, 'mod_responsable']);
	$routes[] = Route::get('mod_responsable_control', '/modificarresponsable\?ID={id}/Responsable={r}',  [ResponsableController::class, 'mod_responsable_control']);
	$routes[] = Route::get('new_responsable',  '/responsable/nuevo', [ResponsableController::class, 'new_responsable']);
	$routes[] = Route::get('new_responsable_s',  '/responsable/nuevo\?Mensaje={ma}', [ResponsableController::class, 'new_responsable']);
	$routes[] = Route::get('new_responsable_e',  '/responsable/nuevo\?MensajeError={ma}', [ResponsableController::class, 'new_responsable']);
	$routes[] = Route::post('ins_responsable',  '/insertar_responsable', [ResponsableController::class, 'new_responsable_control']);
	$routes[] = Route::get('sol_del_responsable', '/pedireliminarresponsable\?ID={id}', [ResponsableController::class, 'sol_del_control']);
	$routes[] = Route::get('unif_responsable', '/responsable/unificar', [ResponsableController::class, 'unif_responsable']);
	$routes[] = Route::get('bsc_responsable', '/buscar_responsable\?Search={value}/ID_Filtro={id}', [ResponsableController::class, 'buscar_responsable']);
	$routes[] = Route::get('responsables', '/pedirunificarresponsable', [ResponsableController::class, 'index']);
	$routes[] = Route::post('sl_md_responsable',  '/pedirmodificarresponsable', [ResponsableController::class, 'sol_mod_control']);
	$routes[] = Route::post('buscar_responsable', '/buscar_responsable\?valorBusqueda={valor}/idResponsable={id}', [ResponsableController::class, 'buscar_responsable']);
	$routes[] = Route::get('listado_centros_salud', '/centrosdesalud', [CentroSaludController::class, 'listado_centros_salud']);
	$routes[] = Route::get('listado_centros_salud_filtro', '/centrosdesalud\?Filtro={filt}/ID_Filtro={idfilt}', [CentroSaludController::class, 'listado_centros_salud']);
	$routes[] = Route::get('crear_centro_salud', '/centrodesalud/nuevo', [CentroSaludController::class, 'crear_centro_salud']);
	$routes[] = Route::get('crear_centro_salud_success', '/centrodesalud/nuevo\?Mensaje={mensaje}', [CentroSaludController::class, 'crear_centro_salud']);
	$routes[] = Route::get('crear_centro_salud_error', '/centrodesalud/nuevo\?MensajeError={mensaje}', [CentroSaludController::class, 'crear_centro_salud']);
	$routes[] = Route::post('buscar_centos_salud', '/buscar_centros_salud', [CentroSaludController::class, 'buscar_centos_salud']);
	$routes[] = Route::post('centro_salud_lista', '/centro_salud_lista', [CentroSaludController::class, 'centro_salud_lista']);
	$routes[] = Route::get('mod_centro_salud', '/centrosalud/editar\?ID={id}', [CentroSaludController::class, 'mod_centro_salud']);
	$routes[] = Route::get('mod_centro_salud_s', '/centrosalud/editar\?ID={id}', [CentroSaludController::class, 'mod_centro_salud']);
	$routes[] = Route::post('insert_centro_salud', '/insert_centro_salud', [CentroSaludController::class, 'insert_centro_salud']);
	$routes[] = Route::get('sol_del_centro_salud', '/pedireliminarcentrosalud\?ID={id}', [CentroSaludController::class, 'sol_del_responsable']);
	$routes[] = Route::get('unif_centro_salud', '/centrosalud/unificar', [CentroSaludController::class, 'unif_centro_salud']);
	$routes[] = Route::get('delete_centro_salud', '/delete_centro_salud\?ID={id}', [CentroSaludController::class, 'del_centro_control']);
	$routes[] = Route::get('sol_unif_centro_salud_control', '/pedirunificarcentros_salud', [CentroSaludController::class, 'sol_unif_centro_salud_control']);
	$routes[] = Route::get('accounts', '/usuarios', [AccountController::class, 'listado_accounts']);
	$routes[] = Route::post('accounts_filtro', '/usuarios', [AccountController::class, 'listado_accounts']);
	$routes[] = Route::get('mod_account', '/usuario/editar\?account_id={id}', [AccountController::class, 'mod_account']);
	$routes[] = Route::get('mod_account_success', '/usuario/editar\?account_id={id}/Mensaje={mensaje}', [AccountController::class, 'mod_account']);
	$routes[] = Route::get('mod_account_error', '/usuario/editar\?account_id={id}/MensajeError={mensaje}', [AccountController::class, 'mod_account']);
	$routes[] = Route::get('new_account', '/usuario/nuevo', [AccountController::class, 'new_account']);
	$routes[] = Route::post('new_account_control', '/new_account', [AccountController::class, 'new_account_control']);
	$routes[] = Route::get('accounts_user', '/cuenta\?account_id={id}', [AccountController::class, 'dato_account_user']);
	$routes[] = Route::get('accounts_mensaje', '/cuenta\?account_id={id}/Mensaje={mensaje}', [AccountController::class, 'dato_account_user']);
	$routes[] = Route::get('accounts_mensaje_error', '/cuenta\?account_id={id}/MensajeError={mensaje}', [AccountController::class, 'dato_account_user']);
	$routes[] = Route::post('get_mod_account_control', '/modificar_usuario\?id_solcitud={id}', [AccountController::class, 'mod_account_control']);
	$routes[] = Route::post('mod_account_control', '/modificar_usuario', [AccountController::class, 'mod_account_control']);
	$routes[] = Route::get('del_account_control', '/delete_usuario\?ID={id}', [AccountController::class, 'del_account_control']);
	$routes[] = Route::get('listado_barrios', '/barrios', [BarrioController::class, 'listado_barrios']);
	$routes[] = Route::post('listado_barrios_filtro', '/barrios', [BarrioController::class, 'listado_barrios']);
	$routes[] = Route::get('listado_barrios_succes', '/barrios\?Mensaje={mensaje}', [BarrioController::class, 'listado_barrios']);
	$routes[] = Route::get('listado_barrios_error', '/barrios\?MensajeError={mensaje}', [BarrioController::class, 'listado_barrios']);
	$routes[] = Route::get('mod_barrio', '/barrio/editar\?ID={id}', [BarrioController::class, 'mod_barrio']);
	$routes[] = Route::get('mod_barrio_s', '/barrio/editar\?ID={id}/Mensaje={ma}', [BarrioController::class, 'mod_barrio']);
	$routes[] = Route::get('mod_barrio_e', '/barrio/editar\?ID={id}/MensajeError={ma}', [BarrioController::class, 'mod_barrio']);
	$routes[] = Route::post('mod_barrio_control', '/modificar_barrio', [BarrioController::class, 'mod_barrio_control']);
	$routes[] = Route::get('del_barrio_control', '/delete_barrio\?ID={id}', [BarrioController::class, 'del_barrio_control']);
	$routes[] = Route::get('crear_barrio', '/barrio/nuevo', [BarrioController::class, 'crear_barrio']);
	$routes[] = Route::post('new_barrio_control', 	'/buscar_barrio', [BarrioController::class, 'new_barrio_control']);
	$routes[] = Route::get('unif_barrio', '/barrio/unificar', [BarrioController::class, 'unif_barrios']);
	$routes[] = Route::get('unif_barrio_success', '/barrio/unificar\?Mensaje={mensaje}', [BarrioController::class, 'unif_barrios']);
	$routes[] = Route::post('sol_unif_barrio', '/pedir_unificar_barrios', [BarrioController::class, 'sol_unif_barrio']);
	$routes[] = Route::post('unif_barrio_control', '/unificar_barrios', [BarrioController::class, 'unif_barrio_control']);
	$routes[] = Route::get('crear_barrio_error', '/barrio/nuevo\?MensajeError={mensaje}', [BarrioController::class, 'crear_barrio']);
	$routes[] = Route::get('crear_barrio_success', '/barrio/nuevo\?Mensaje={mensaje}', [BarrioController::class, 'crear_barrio']);
	$routes[] = Route::post('new_barrio_control', 	'/insertar_barrio', [BarrioController::class, 'crear_barrio_control']);
	$routes[] = Route::post('buscar_barrio', 	'/buscar_barrio', [BarrioController::class, 'buscar_barrio']);
	$routes[] = Route::get('listado_calles', '/calles', [CalleController::class, 'listado_calles']);
	$routes[] = Route::post('listado_calles_filtro', '/calles', [CalleController::class, 'listado_calles']);
	$routes[] = Route::get('listado_calles_succes', '/calles\?Mensaje={mensaje}', [CalleController::class, 'listado_calles']);
	$routes[] = Route::post('buscar_calle', '/buscar_calle', [CalleController::class, 'buscar_calle']);
	$routes[] = Route::get('mod_calle', '/calle/editar\?ID={id}', [CalleController::class, 'mod_calle']);
	$routes[] = Route::get('mod_calle_s', '/calle/editar\?ID={id}/Mensaje={ma}', [CalleController::class, 'mod_calle']);
	$routes[] = Route::get('mod_calle_e', '/calle/editar\?ID={id}/MensajeError={ma}', [CalleController::class, 'mod_calle']);
	$routes[] = Route::post('mod_calle_control', '/modificar_calle', [CalleController::class, 'mod_calle_control']);
	$routes[] = Route::get('del_calle_control', '/delete_calle\?ID={id}', [CalleController::class, 'del_calle_control']);
	$routes[] = Route::get('new_calle', '/calle/nueva', [CalleController::class, 'new_calle']);
	$routes[] = Route::get('new_calle_succes', '/calle/nueva\?Mensaje={mensaje}', [CalleController::class, 'new_calle']);
	$routes[] = Route::get('new_calle_error', '/calle/nueva\?MensajeError={mensaje}', [CalleController::class, 'new_calle']);
	$routes[] = Route::post('new_calle_control', '/new_calle_control', [CalleController::class, 'new_calle_control']);
	$routes[] = Route::get('georeferencia_calle_control', '/georeferencia_calle_control\?calle={val}/nro={num}', [CalleController::class, 'georeferencia_calle_persona']);
	$routes[] = Route::post('ubicacion_calle_control', '/ubicacion_calle_control', [CalleController::class, 'ubicacion_persona']);
	$routes[] = Route::get('unif_calle', '/calle/unificar', [CalleController::class, 'unif_calle']);
	$routes[] = Route::post('unif_calle_control', '/unificar_direcciones', [CalleController::class, 'unif_calle_control']);
	$routes[] = Route::get('listar_calles', '/listarcalles\?calle={ma}', [CalleController::class, 'listar_calles']);
	$routes[] = Route::get('listar_calles_s', '/listarcalles', [CalleController::class, 'listar_calles']);
	$routes[] = Route::post('buscar_unif_direcciones', '/buscar_unif_direcciones\?valorBusqueda={valor}', [CalleController::class, 'buscar_unif_direcciones']);
	$routes[] = Route::get('listado_escuelas', '/escuelas', [EscuelaController::class, 'listado_escuelas']);
	$routes[] = Route::get('listado_escuelas_s', '/escuelas\?Mensaje={ma}', [EscuelaController::class, 'listado_escuelas']);
	$routes[] = Route::get('listado_escuelas_e', '/escuelas\?MensajeError={ma}', [EscuelaController::class, 'listado_escuelas']);
	$routes[] = Route::get('listado_escuelas_success', '/escuelas\?Mensaje={mensaje}', [EscuelaController::class, 'listado_escuelas']);
	$routes[] = Route::get('escuela_lista', '/lista_escuelas\?q={d}', [EscuelaController::class, 'escuelas_lista']);
	$routes[] = Route::post('escuela_lista_filtro', '/escuelas', [EscuelaController::class, 'listado_escuelas']);
	$routes[] = Route::get('escuelas', '/escuela/editar\?ID={id}', [EscuelaController::class, 'mod_escuela']);
	$routes[] = Route::get('escuelas_s', '/escuela/editar\?ID={id}/Mensaje={ma}', [EscuelaController::class, 'mod_escuela']);
	$routes[] = Route::get('escuelas_e', '/escuela/editar\?ID={id}/MensajeError={ma}', [EscuelaController::class, 'mod_escuela']);
	$routes[] = Route::get('unif_escuelas', '/escuela/unificar', [EscuelaController::class, 'unif_escuelas']);
	$routes[] = Route::post('sol_unif_escuela_control', '/pedir_unificar_escuelas', [EscuelaController::class, 'sol_unif_escuela_control']);
	$routes[] = Route::post('unif_escuela_lista', '/unif_escuela_lista', [EscuelaController::class, 'unif_escuela_lista']);
	$routes[] = Route::post('unif_escuela_control', '/unificar_escuelas', [EscuelaController::class, 'unif_escuela_control']);
	$routes[] = Route::get('delete_escuela_control', '/delete_escuela\?ID={id}', [EscuelaController::class, 'del_escuela_control']);
	$routes[] = Route::get('new_escuela', '/escuela/nueva', [EscuelaController::class, 'new_escuela']);
	$routes[] = Route::get('new_escuela_s', '/escuela/nueva\?Mensaje={ma}', [EscuelaController::class, 'new_escuela']);
	$routes[] = Route::get('new_escuela_e', '/escuela/nueva\?MensajeError={ma}', [EscuelaController::class, 'new_escuela']);
	$routes[] = Route::post('new_escuela_control', '/insertar_escuela', [EscuelaController::class, 'new_escuela_control']);
	$routes[] = Route::post('mod_escuela_control', '/modificar_escuela', [EscuelaController::class, 'mod_escuela_control']);
	$routes[] = Route::get('listado_otras_instituciones', '/otrasinstituciones', [OtraInstitucionController::class, 'listado_otras_instituciones']);
	$routes[] = Route::post('listado_otras_instituciones_filtro', '/otrasinstituciones', [OtraInstitucionController::class, 'listado_otras_instituciones']);
	$routes[] = Route::get('listado_otras_instituciones_filtro_s', '/otrasinstituciones\?Mensaje={ma}', [OtraInstitucionController::class, 'listado_otras_instituciones']);
	$routes[] = Route::get('listado_otras_instituciones_filtro_e', '/otrasinstituciones\?MensajeError={ma}', [OtraInstitucionController::class, 'listado_otras_instituciones']);
	$routes[] = Route::get('new_otra_institucion_success', '/otrainstitucion/nueva\?Mensaje={mensaje}', [OtraInstitucionController::class, 'mod_otra_institucion']);
	$routes[] = Route::get('new_otra_institucion_error', '/otrainstitucion/nueva\?MensajeError={mensaje_error}', [OtraInstitucionController::class, 'mod_otra_institucion']);
	$routes[] = Route::get('mod_otra_institucion', '/otrainstitucion/editar\?ID={id}', [OtraInstitucionController::class, 'mod_otra_institucion']);
	$routes[] = Route::get('mod_otra_institucion_mensaje', '/otrainstitucion/editar\?ID={id}/Mensaje={mensaje}', [OtraInstitucionController::class, 'new_otra_institucion']);
	$routes[] = Route::post('mod_otra_institucion_control', '/modificar_otra_institucion', [OtraInstitucionController::class, 'mod_otra_institucion_control']);
	$routes[] = Route::get('unif_otra_institucion', '/otrainstitucion/unificar', [OtraInstitucionController::class, 'unif_otra_institucion']);
	$routes[] = Route::get('unif_otra_institucion_control', '/unificar_otra_institucion', [OtraInstitucionController::class, 'unif_otra_institucion_control']);
	$routes[] = Route::get('del_otra_institucion_control', '/delete_otra_institucion\?ID={id}', [OtraInstitucionController::class, 'del_otra_institucion_control']);
	$routes[] = Route::get('new_otra_institucion', '/otrainstitucion/nueva', [OtraInstitucionController::class, 'new_otra_institucion']);
	$routes[] = Route::get('new_otra_institucion_success', '/otrainstitucion/nueva\?Mensaje={mensaje}', [OtraInstitucionController::class, 'new_otra_institucion']);
	$routes[] = Route::get('new_otra_institucion_error', '/otrainstitucion/nueva\?MensajeError={mensaje_error}', [OtraInstitucionController::class, 'new_otra_institucion']);
	$routes[] = Route::post('listado_otra_institucion_control', '/listado_otras_instituciones_control\?valorBusqueda={valor}/ID={id}', [OtraInstitucionController::class, 'listado_otras_instituciones_control']);
	$routes[] = Route::get('notificacion', '/notificacion', [NotificacionController::class, 'listado_notificacion']);
	$routes[] = Route::get('listado_notificacion_control', '/lista_notificacion_control\?ID_Filtro={id_filtro}', [NotificacionController::class, 'listado_notificacion_control']);
	$routes[] = Route::get('notificacion_filtro', '/notificacion\?ID_Filtro={id_filtro}', [NotificacionController::class, 'listado_notificacion']);
	$routes[] = Route::get('listado_notificacion_control', '/lista_notificacion_control\?ID_Filtro={id_filtro}', [NotificacionController::class, 'listado_notificacion_control']);
	$routes[] = Route::get('del_notificacion_control', '/deletenotificacion\?ID={id}', [NotificacionController::class, 'delete_notificacion_control']);
	$routes[] = Route::get('notificacion_filtro', '/notificacion\?ID_Filtro={id_filtro}', [NotificacionController::class, 'listado_notificacion']);
	$routes[] = Route::get('solicitud', '/solicitud', [SolicitudController::class, 'listado_solicitud']);
	$routes[] = Route::get('del_new_categoria', '/deletepedirnewcategoria\?ID={id}', [SolicitudController::class, 'del_new_categoria']);
	$routes[] = Route::get('del_sl_del_categoria', '/deletepedirdelcategoria\?ID={id}', [SolicitudController::class, 'del_su_categoria']);
	$routes[] = Route::post('solicitud_filtro', '/solicitud', [SolicitudController::class, 'listado_solicitud']);
	$routes[] = Route::get('del_sl_md_responsable',  '/deletepeticionmodificacion\?ID={id}', [SolicitudController::class, 'delete_modificacion']);
	$routes[] = Route::get('solicitud_filtr', '/solicitud\?filtro={filtro}/ID_Filtro={id_filtro}', [SolicitudController::class, 'listado_solicitud']);
	$routes[] = Route::get('listado_solicitud_control', '/listado_solicitud_control\?filtro={filtro}/ID_Filtro={id_filtro}', [SolicitudController::class, 'listado_solicitud_control']);
	$routes[] = Route::get('auditoria', '/auditoria', [AccionController::class, 'listado_auditoria']);
	$routes[] = Route::get('auditoria_filtr', '/auditoria\?filtro={filtro}/ID_Filtro={id_filtro}', [AccionController::class, 'listado_auditoria']);
	$routes[] = Route::get('listado_auditoria_control', '/listado_auditoria_control\?filtro={filtro}/ID_Filtro={id_filtro}', [AccionController::class, 'listado_auditoria_control']);
	$routes[] = Route::post('new_otra_institucion_control', '/insertar_otra_institucion', [OtraInstitucionController::class, 'new_otra_institucion_control']);
	$routes[] = Route::post('error_session', '/error_session.php', [HomeController::class, 'error_session']);
	$routes[] = Route::get('not_found', '/not_found', [HomeController::class, 'not_found']);
	$routes[] = Route::get('not_allowed', '/not_allowed', [HomeController::class, 'metodo_no_aceptado']);
	$routes[] = Route::post('insertar_excel', '/load_excel', [DriveController::class, 'load_excel']);
	$routes[] = Route::get('excel', '/excel\?ID={id}', [DriveController::class, 'data_excel']);

	$router = new Router($routes, $url);

	$route = $router->matchFromPath(path: $url_request, method: $metodo);

    $handler = $route->getHandler();
    $attributes = $route->getAttributes();
    $controllerName = $handler[0];
    $methodName = $handler[1] ?? null;
    $controller = new $controllerName();

    if (!is_callable($controller)) {
        $controller =  [$controller, $methodName];
    }

    echo $controller(...array_values($attributes));
	exit();

} catch (MethodNotAllowed $exception) {
	header("Location: /not_allowed");

} catch (RouteNotFound $exception) {
	header("Location: /not_found");

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}