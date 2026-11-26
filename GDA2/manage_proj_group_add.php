<?php
	# Mantis - a php based bugtracking system
	# Copyright (C) 2000 - 2002  Kenzaburo Ito - kenito@300baud.org
	# Copyright (C) 2002 - 2003  Mantis Team   - mantisbt-dev@lists.sourceforge.net
	# This program is distributed under the terms and conditions of the GPL
	# See the README and LICENSE files for details

	# --------------------------------------------------------
	# $Id: manage_proj_ver_add.php,v 1.26 2003/02/18 02:18:01 jfitzell Exp $
	# --------------------------------------------------------
# ED le 09/04/2020 refonte du code
?>
<?php
	require_once( 'core.php' );
	
	//$t_core_path = config_get( 'core_path' );
	
	require_api('group_api.php' );
?>
<?php
	$f_project_id	= gpc_get_int( 'project_id' );
	$f_group	= gpc_get_string( 'group' );

	access_ensure_project_level( config_get( 'manage_project_threshold' ), $f_project_id );

	if ( is_blank( $f_group ) ) {
		trigger_error( ERROR_EMPTY_FIELD, ERROR );
	}

	# We reverse the array so that if the user enters multiple versions
	#  they will likely appear with the last item entered at the top of the list
	#  (i.e. in reverse chronological order).  Unless we find a way to make the
	#  date_order fields different for each one, however, this is fragile, since
	#  the DB may actually pull the rows out in any order
	$t_groups = array_reverse( explode( '|', $f_group ) );
	$t_group_count = count( $t_groups );

	foreach ( $t_groups as $t_group ) {
		if ( is_blank( $t_group ) ) {
			continue;
		}

		$t_group = trim( $t_group );
		if ( group_is_unique( $f_project_id, $t_group ) ) {
			group_add( $f_project_id, $t_group );
		} else if ( 1 == $t_version_count ) {
			# We only error out on duplicates when a single value was
			#  given.  If multiple values were given, we just add the
			#  ones we can.  The others already exist so it isn't really
			#  an error.

			trigger_error( ERROR_GROUP_DUPLICATE, ERROR );
		}
	}

	$t_redirect_url = 'manage_proj_edit_page.php?project_id='  .$f_project_id;
?>
<?php
	layout_page_header( null, $t_redirect_url );

	layout_page_begin( 'manage_overview_page.php' );

	html_operation_successful( $t_redirect_url );

	layout_page_end();
?>


