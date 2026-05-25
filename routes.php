<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'vehiculos';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['vehiculos'] = 'vehiculos/index';
$route['vehiculos/nuevo'] = 'vehiculos/nuevo';
$route['vehiculos/guardar'] = 'vehiculos/guardar';
$route['vehiculos/ver/(:num)'] = 'vehiculos/ver/$1';
$route['vehiculos/editar/(:num)'] = 'vehiculos/editar/$1';
$route['vehiculos/actualizar/(:num)'] = 'vehiculos/actualizar/$1';
$route['vehiculos/borrar/(:num)'] = 'vehiculos/borrar/$1';
