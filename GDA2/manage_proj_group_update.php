<?php
	# Mantis - a php based bugtracking system
	# Copyright (C) 2000 - 2002  Kenzaburo Ito - kenito@300baud.org
	# Copyright (C) 2002 - 2003  Mantis Team   - mantisbt-dev@lists.sourceforge.net
	# This program is distributed under the terms and conditions of the GPL
	# See the README and LICENSE files for details

	# --------------------------------------------------------
	# $Id: manage_proj_ver_update.php,v 1.27 2003/02/18 02:18:01 jfitzell Exp $
	# --------------------------------------------------------

	require_once( 'core.php' );
	
	#$t_core_path = config_get( 'core_path' );
	
	#require_once( $t_core_path.'group_api.php' );
	require_api('group_api.php');  // ED le 07/04/2020

	$f_project_id	= gpc_get_int( 'project_id' );
	$f_group	= gpc_get_string( 'group' );
	$f_new_group	= gpc_get_string( 'new_group' );
	
	$t_definition = group_get_row ($f_project_id, $f_group );
	
	$f_sequence	= gpc_get_int( 'sequence', $t_definition['sequence'] );
	$f_access_level_r	= gpc_get_int( 'access_level_r' , $t_definition['access_level_r'] );
	$f_access_level_rw	= gpc_get_int( 'access_level_rw' , $t_definition['access_level_rw'] );

	access_ensure_project_level( config_get( 'manage_project_threshold' ), $f_project_id );

	if ( is_blank( $f_new_group ) ) {
		trigger_error( ERROR_EMPTY_FIELD, ERROR );
	}

	$f_group		= trim( $f_group );
	$f_new_group	= trim( $f_new_group );

	group_update( $f_project_id, $f_group, $f_new_group, $f_sequence, $f_access_level_r, $f_access_level_rw  );

	$t_redirect_url = 'manage_proj_edit_page.php?project_id=' . $f_project_id;
	
	layout_page_header( null, $t_redirect_url );

	layout_page_begin( 'manage_overview_page.php' );

	html_operation_successful( $t_redirect_url );

	layout_page_end();
?>


