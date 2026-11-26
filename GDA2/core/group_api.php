<?php
	# Mantis - a php based bugtracking system
	# Copyright (C) 2000 - 2002  Kenzaburo Ito - kenito@300baud.org
	# Copyright (C) 2002 - 2003  Mantis Team   - mantisbt-dev@lists.sourceforge.net
	# This program is distributed under the terms and conditions of the GPL
	# See the README and LICENSE files for details

	# --------------------------------------------------------
	# $Id: group_api.php,v 1.7 2003/02/09 00:51:00 jfitzell Exp $
	# --------------------------------------------------------

	###########################################################################
	# Group API
	###########################################################################

	#===================================
	# Boolean queries and ensures
	#===================================
	
	# -------------------- 
	# Check whether the group exists
	# Returns true if the group exists, false otherwise
	function group_exists( $p_project_id, $p_group ) {
		$c_project_id	= db_prepare_int( $p_project_id );
		$c_group		= db_prepare_string( $p_group );

		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
		
		$query = "
			SELECT COUNT(*)
			FROM $t_project_group_table 
			WHERE project_id='$c_project_id' AND
			group_name='$c_group'
			";
	
		$result = db_query( $query );		 
		$group_count =  db_result( $result );
			
		if ( 0 < $group_count ) {
			return True;
		} else {
			return False;
		}
	}
	
	# -------------------- ED le 07/04/2020
	# Check si au moins 1 groupe est présent pour le project_id
	# Returns true si au moins 1 groupe pour le project_id sinon false
	function exist_group_project($p_project_id) {
		$c_project_id	= db_prepare_int( $p_project_id );
		
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
		
		$query = "
			SELECT COUNT(*)
			FROM $t_project_group_table 
			WHERE project_id='$c_project_id'";
	
		$result = db_query( $query );		 
		$group_count =  db_result( $result );
			
		if ( 0 < $group_count ) {
			return True;
		} else {
			return False;
		}
	}
	
	# --------------------
	# Check whether the group name is unique
	# Returns true if the name is unique, false otherwise
	function group_is_unique( $p_project_id, $p_group ) {
		return ! group_exists( $p_project_id, $p_group );
	}

	# --------------------
	# Check whether the group exists in the project
	# Trigger an error if it does not
	function group_ensure_exists( $p_project_id, $p_group ) {
		if ( !(group_exists( $p_project_id, $p_group )) ) {
			trigger_error( ERROR_GROUP_NOT_FOUND, ERROR );
		}
	}

	# --------------------
	# Check whether the group is unique within a project
	# Trigger an error if it is not
	function group_ensure_unique( $p_project_id, $p_group ) {
		if ( ! group_is_unique( $p_project_id, $p_group ) ) {
			trigger_error( ERROR_GROUP_DUPLICATE, ERROR );
		}
	}

	#===================================
	# Creation / Deletion / Updating
	#===================================

	# --------------------
	# Add a group to the project
	function group_add( $p_project_id, $p_group ) {
		$c_project_id	= db_prepare_int( $p_project_id );
		$c_group		= db_prepare_string( $p_group );
		
		group_ensure_unique( $p_project_id, $p_group );

		$t_project_group_table = db_get_table( 'mantis_project_group_table' );

		$query = "INSERT INTO $t_project_group_table 
					( project_id, group_name )
				  VALUES
					( '$c_project_id', '$c_group' )";
		db_query( $query );

		# db_query() errors on failure so:
		return true;
	}

	# --------------------
	# Update the definition of a group
	function group_update( $p_project_id, $p_group, $p_new_group , $p_sequence = 0, $p_access_level_r, $p_access_level_rw ) {
		$c_project_id	= db_prepare_int( $p_project_id );
		$c_group	= db_prepare_string( $p_group );
		$c_new_group	= db_prepare_string( $p_new_group );
		$c_sequence	= db_prepare_string( $p_sequence );
		$c_access_level_r	= db_prepare_string( $p_access_level_r );
		$c_access_level_rw	= db_prepare_string( $p_access_level_rw );
		
		group_ensure_exists( $p_project_id, $p_group );

		# check for duplicates
		if ( strtolower( $p_group ) != strtolower( $p_new_group ) &&
			 ! group_is_unique( $p_project_id, $p_new_group ) ) {
			trigger_error( ERROR_group_DUPLICATE, ERROR );
		}

		$t_project_group_table	= db_get_table( 'mantis_project_group_table' );
		$t_custom_field_project_table		= db_get_table( 'mantis_custom_field_project_table' );

		$query = "
			UPDATE $t_project_group_table 
			SET group_name='$c_new_group', 
			sequence='$c_sequence',
			access_level_r='$c_access_level_r',
			access_level_rw='$c_access_level_rw'
			WHERE group_name='$c_group'
			AND project_id='$c_project_id'";
			
		db_query( $query );


		# db_query() errors on failure so:
		return true;
	}

	# --------------------
	# Remove a group from the project
	function group_remove( $p_project_id, $p_group, $p_new_group='' ) {
		$c_project_id	= db_prepare_int( $p_project_id );
		$c_group	= db_prepare_string( $p_group );
		$c_new_group	= db_prepare_string( $p_new_group );

		group_ensure_exists( $p_project_id, $p_group );

		$t_project_group_table	= db_get_table( 'mantis_project_group_table' );
		$t_custom_field_project_table	= db_get_table( 'mantis_custom_field_project_table' );

		$t_group_id=group_get_id( $p_project_id, $p_group );
		
		$query = "UPDATE $t_custom_field_project_table
				  SET group_id=0
				  WHERE group_id=$t_group_id
					AND project_id='$c_project_id'";
		db_query( $query );

		$query = "DELETE
				  FROM $t_project_group_table 
				  WHERE project_id='$c_project_id'
				    AND group_name='$c_group'";
		db_query( $query );

		# db_query() errors on failure so:
		return true;
	}

	# --------------------
	# Remove all groups associated with a project
	function group_remove_all( $p_project_id ) {
		$c_project_id = db_prepare_int( $p_project_id );

		$t_project_group_table	= db_get_table( 'mantis_project_group_table' );
		$t_custom_field_project_table		= db_get_table( 'mantis_custom_field_project_table' );

		$query = "DELETE
				  FROM $t_project_group_table
	  			  WHERE project_id='$c_project_id'";

		db_query( $query );

		$query = "UPDATE $t_custom_field_project_table	
				  SET group_id=0
				  WHERE project_id='$c_project_id'";
		db_query( $query );

		# db_query() errors on failure so:
		return true;
	}

	#===================================
	# Data Access
	#===================================

	# --------------------
	# Return all groups for the specified project
	function group_get_all_rows( $p_project_id  ) {
		$c_project_id = db_prepare_int( $p_project_id );
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );		

		$query = "SELECT *
				  FROM $t_project_group_table 
				  WHERE project_id='$c_project_id'
				  ORDER BY sequence ASC";
		$result = db_query( $query );

		$count = db_num_rows( $result );

		$rows = array();

		for ( $i = 0 ; $i < $count ; $i++ ) {
			$row = db_fetch_array( $result );

			$rows[] = $row;
		}

		return $rows;
	}
	
	# --------------------
	# Return all groups for the specified project
	function group_get_row( $p_project_id , $p_group_name ) {
		$c_project_id = db_prepare_int( $p_project_id );
		$c_group_name = db_prepare_string( $p_group_name );
		
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
		
		group_is_unique( $p_project_id, $p_group_name );
		
		$query = "SELECT *
				  FROM $t_project_group_table 
				  WHERE project_id='$c_project_id'
				  AND group_name='$c_group_name'";

		$result = db_query( $query );
		
		$row=db_fetch_array($result);
		
		return $row;
	}
	
	# --------------------
	# Return group_id for the specified project and the specified group_name
	function group_get_id( $p_project_id, $p_group_name ) {
		return(group_get_field( $p_project_id, $p_group_name, 'id' )); 
	}
	
	# -------------------- ED le 07/04/2020
	# Return les ids group_id for the specified project

	function group_get_linked_ids( $p_project_id ) {
		$GroupIds = array();
		$c_project_id = db_prepare_int( $p_project_id );				
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
		
		$query = "SELECT id
				  FROM $t_project_group_table 
				  WHERE project_id='$c_project_id'";

		$result = db_query( $query );
		$count = db_num_rows( $result );
		
		for ( $i = 0 ; $i < $count ; $i++ ) {
			$row = db_fetch_array( $result );

			$GroupIds[] = (int)$row['id'];
		}
		

		$GroupIds = array_unique( $GroupIds );							
		return $GroupIds;
	}
	
	# -------------------- ED le 07/04/2020
	# Return l'enregistrement complet du group_id
	function get_definition_one_group_id( $p_group_id)
	{
		$c_group_id = db_prepare_int( $p_group_id );		
		
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
		
		group_is_unique( $p_project_id, $p_group_name );
		
		$query = "SELECT *
				  FROM $t_project_group_table 
				  WHERE id='$c_group_id'";

		$result = db_query( $query );
		
		$rowDefinitionGroup=db_fetch_array($result);
		
		return $rowDefinitionGroup;		
		
	}
	
	# --------------------
	# Return group_sequence for the specified project and the specified group_name
	function group_get_sequence( $p_project_id, $p_group_name ) {			
		return(group_get_field( $p_project_id, $p_group_name, 'sequence' )); 
	}
	
	# --------------------
	# Return group_sequence for the specified project and the specified group_name
	function group_get_field( $p_project_id, $p_group_name, $p_field_name ) {
		$c_project_id = db_prepare_int( $p_project_id );
		$c_group_name = db_prepare_string( $p_group_name );
		
		$t_project_group_table = db_get_table( 'mantis_project_group_table' );
	
		$query = "SELECT ".$p_field_name."
			  FROM $t_project_group_table 
			  WHERE project_id='$c_project_id'
			  AND group_name='$c_group_name'";
		
		$result = db_query( $query );
	
		$row = db_fetch_array($result );
			
		return($row[$p_field_name]); 
	
	}
	
	# --------------------
	# Return true if the user can read the value of the field for the given bug,
	#  false otherwise.
	function group_has_read_access( $p_project_id, $p_group_name, $p_user_id = null ) {
		group_ensure_exists( $p_project_id, $p_group_name );

		if ( null === $p_user_id ) {
			$p_user_id = auth_get_current_user_id();
		}

		$t_access_level_r = group_get_field( $p_project_id, $p_group_name, 'access_level_r' );


		if ( user_get_access_level( $p_user_id, $p_project_id ) >= $t_access_level_r ) {
			return true;
		} else {
			return false;
		}
	}
	
	# --------------------
	# Return true if the user can modify the value of the field for the given project,
	#  false otherwise.
	function group_has_write_access_to_project( $p_project_id, $p_group_name, $p_user_id = null  ) {
		group_ensure_exists( $p_project_id, $p_group_name );

		if ( null === $p_user_id ) {
			$p_user_id = auth_get_current_user_id();
		}

		$t_access_level_rw = group_get_field( $p_project_id, $p_group_name, 'access_level_rw' );

		if ( user_get_access_level( $p_user_id, $p_project_id ) >= $t_access_level_rw ) {
			return true;
		} else {
			return false;
		}
	}

	# --------------------
	# Return true if the user can modify the value of the field for the given bug,
	#  false otherwise.
	function group_has_write_access( $p_project_id, $p_group_name, $p_user_id = null ) {
		return ( group_has_write_access_to_project( $p_project_id, $p_group_name, $p_user_id ) );
	}
?>