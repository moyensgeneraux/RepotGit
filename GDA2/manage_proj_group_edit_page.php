<?php
	# Mantis - a php based bugtracking system
	# Copyright (C) 2000 - 2002  Kenzaburo Ito - kenito@300baud.org
	# Copyright (C) 2002 - 2003  Mantis Team   - mantisbt-dev@lists.sourceforge.net
	# This program is distributed under the terms and conditions of the GPL
	# See the README and LICENSE files for details

	# --------------------------------------------------------
	# $Id: manage_proj_ver_edit_page.php,v 1.24 2003/02/18 02:18:01 jfitzell Exp $
	# --------------------------------------------------------
	
	require_once( 'core.php' );
	#$t_core_path = config_get( 'core_path' );
	#require_api( $t_core_path.'group_api.php' );
	require_api( 'group_api.php') ; 

	$f_project_id	= gpc_get_int( 'project_id' );
	$f_group	= gpc_get_string( 'group' );
	
	$t_definition = group_get_row ($f_project_id, $f_group );
	
	$f_sequence	= gpc_get_int( 'sequence', $t_definition['sequence'] );
	$f_access_level_r	= gpc_get_int( 'access_level_r' , $t_definition['access_level_r'] );
	$f_access_level_rw	= gpc_get_int( 'access_level_rw' , $t_definition['access_level_rw'] );
	
	access_ensure_project_level( config_get( 'manage_project_threshold' ), $f_project_id );
?>


<?php 
require_js( 'manage_proj_edit_page.js' );

layout_page_header( project_get_field( $f_project_id, 'name' ) );

layout_page_begin( 'manage_overview_page.php' );
print_manage_menu( 'manage_proj_group_edit_page.php' ) ?>

<br />
<div class="col-md-12 col-xs-12">
	<div class="space-10"></div>
	<div align="center">
	<form method="post" action="manage_proj_group_update.php">
	<input type="hidden" name="project_id" value="<?php echo string_attribute( $f_project_id ) ?>" />
	<input type="hidden" name="group" value="<?php echo string_attribute( $f_group ) ?>" />
	<input type="hidden" name="sequence" value="<?php echo string_attribute( $f_sequence ) ?>" />
	<table class="table table-bordered table-condensed table-striped">
	<tr>
		<td class="category">
			<?php echo lang_get( 'edit_project_group_title' ) ?>
		</td>
	</tr>
	<tr <?php helper_alternate_class() ?>>
		<td class="category">
			<?php echo lang_get( 'group' ) ?>
		</td>
		<td>
			<input type="text" name="new_group" size="32" maxlength="64" value="<?php echo string_attribute( $f_group ) ?>" />
		</td>
	</tr>
	<tr <?php echo helper_alternate_class() ?>>
		<td class="category">
			<?php echo lang_get( 'custom_field_access_level_r' ) ?>
		</td>
		<td>
			<select name="access_level_r">
				<?php print_enum_string_option_list( 'access_levels', $f_access_level_r ) ?>
			</select>
		</td>
	</tr>
	<tr <?php echo helper_alternate_class() ?>>
		<td class="category">
			<?php echo lang_get( 'custom_field_access_level_rw' ) ?>
		</td>
		<td>
			<select name="access_level_rw">
				<?php print_enum_string_option_list( 'access_levels', $f_access_level_rw ) ?>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			&nbsp;
		</td>
		<td>
			<input type="submit" class="btn btn-sm btn-primary btn-white btn-round" value="<?php echo lang_get( 'update_group_button' ) ?>" />
		</td>
	</tr>
	</table>
	</form>
	</div>
</div>
<div class="border-center">
	<form method="post" action="manage_proj_ver_delete.php">
	<input type="hidden" name="project_id" value="<?php echo string_attribute( $f_project_id ) ?>" />
	<input type="hidden" name="version" value="<?php echo string_attribute( $f_version ) ?>" />
	<input type="submit" class="btn btn-sm btn-primary btn-white btn-round" value="<?php echo lang_get( 'delete_version_button' ) ?>" />
	</form>
</div>	
	