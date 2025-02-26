<?php
/* 
 * Copyright (C) 2023 Joaquín Cuéllar <joa(dot)cuellar(at)riseup(dot)net>
 *
 * This file is part of SociasMercao
 *
 * SociasMercao is free software; you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as 
 * published by the Free Software Foundation; either version 3 of the 
 * License, or (at your option) any later version.
 *
 * SociasMercao is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with SociasMercao. If not, see <http://www.gnu.org/licenses/>.
 */

/**
 *   	\file       htdocs/sociasmercao/help.php
 *		\ingroup    sociasmercao
 *		\brief      in Dolibarr help pages for module
 */

// Load Dolibarr environment
$res=0;
// Try main.inc.php into web root known defined into CONTEXT_DOCUMENT_ROOT (not always defined)
if (! $res && ! empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) $res=@include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
// Try main.inc.php into web root detected using web root calculated from SCRIPT_FILENAME
$tmp=empty($_SERVER['SCRIPT_FILENAME'])?'':$_SERVER['SCRIPT_FILENAME'];$tmp2=realpath(__FILE__); $i=strlen($tmp)-1; $j=strlen($tmp2)-1;
while($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i]==$tmp2[$j]) { $i--; $j--; }
if (! $res && $i > 0 && file_exists(substr($tmp, 0, ($i+1))."/main.inc.php")) $res=@include substr($tmp, 0, ($i+1))."/main.inc.php";
if (! $res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i+1)))."/main.inc.php")) $res=@include dirname(substr($tmp, 0, ($i+1)))."/main.inc.php";
// Try main.inc.php using relative path
if (! $res && file_exists("../main.inc.php")) $res=@include "../main.inc.php";
if (! $res && file_exists("../../main.inc.php")) $res=@include "../../main.inc.php";
if (! $res && file_exists("../../../main.inc.php")) $res=@include "../../../main.inc.php";
if (! $res) die("Include of main fails");

require_once DOL_DOCUMENT_ROOT.'/core/class/html.formcompany.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/date.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/company.lib.php';

// Secure user access
if (! $user->rights->sociasmercao->read) accessforbidden();


/*
 * View
 */

llxHeader("",$langs->trans("SociasMercaoHelp"));

print '<div class="help-intro">';
print '<h2>' .$langs->trans("main_help_header1"). '</h2>';
print '<p> ' .$langs->trans("main_help_paragraph1"). '</p>';

print '<div class="help-container">';

// Lista de problemas y soluciones
$helpItems = [
    "No puedo acceder al módulo" => "Verifica que tu usuario tenga los permisos adecuados en Dolibarr. Si el problema persiste, contacta con el administrador.",
    "No puedo ver mis compras" => "Asegúrate de que tu usuario tenga los permisos correctos en Dolibarr. También puedes intentar cerrar sesión y volver a entrar.",
    "No se guardan mis cambios" => "Verifica que tu sesión no haya caducado y que tienes permisos de escritura en los módulos adecuados.",
    "No se guardan mi pagos" => "Verifica que tu sesión no haya caducado y que tienes permisos de escritura en los módulos adecuados.",
];

foreach ($helpItems as $title => $solution) {
    print '<div class="help-item" onclick="toggleSolution(this)">'; 
    print '  <div class="help-header">'; 
    print '    <span class="arrow">▶</span>';
    print '    <span class="help-title-text">'.$title.'</span>';
    print '  </div>';
    print '  <div class="help-line"></div>'; // Línea separadora
    print '  <div class="solution-content">'; 
    print '    <p><strong>Posible solución:</strong> '.$solution.'</p>';
    print '  </div>';
    print '</div>';
}

print '</div>'; // Cierre de help-container
print '</div>'; // Cierre de help-intro

print '<script type="text/javascript" src="'.DOL_URL_ROOT.'/sociasmercao/js/sociasmercao.js.php"></script>';

llxFooter();



 /*
    better using external url!
    feedback email contact also.
 */
 
 print '</div>';
 
 // End of page
 llxFooter();