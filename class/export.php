<?php
/* Copyright (C) 2015   Jean-François Ferry     <jfefe@aternatik.fr>
 * Copyright (C) 2019 Pixelada S. Coop. And. <info(at)pixelada(dot)org>)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * \file    htdocs/sociasmercao/class/export.php
 * \ingroup sociasmercao
 * \brief   export session data to csv.
 */
$status = session_status();
session_start();
header('Content-Type: text/csv; charset=utf-8');  
header('Content-Disposition: attachment; filename=data.csv');


$object = $_SESSION["object"];
$csv_header = array();
$csv_header[] = $status;
$csv_header[] = session_status();
foreach($object->fields as $key =>$val)
{
    $csv_header[] = $key;
}

$output = fopen("php://output", "w");  
fputcsv($output,$csv_header);  
   
fclose($output);  



