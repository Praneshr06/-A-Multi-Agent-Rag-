<?php
require_once ("../../../include/initialize.php");
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
	case 'add' :
	doInsert();
	break;
	
	case 'edit' :
	doEdit();
	break;
	
	case 'delete' :
	doDelete();
	break;

	case 'regenerate' :
	doRegenerate();
	break;

	case 'delete_material' :
	doDeleteMaterial();
	break;
}

function doInsert(){ 
	if(isset($_POST['save'])){ 
		$name = $_POST['ClassName'];
		$description = isset($_POST['Description']) ? $_POST['Description'] : '';
		$createdBy = $_SESSION['USERID'];

		$classId = Classroom::create($name, $description, $createdBy);
		
		if ($classId) {
			$classObj = Classroom::single($classId);
			$classCode = $classObj ? $classObj->ClassCode : '';

			global $mydb;
			$mydb->setQuery("SELECT StudentID FROM tblstudent");
			$students = $mydb->loadResultList();
			foreach ($students as $student) {
				create_notification(
					'classroom',
					'New Classroom Created',
					'A new classroom has been created: ' . $name,
					'index.php?q=classroom-join&code=' . $classCode,
					'classroom',
					$classId,
					(int) $student->StudentID,
					$classId
				);
			}

			message("Classroom has been created successfully.", "success");
			redirect("route.php");
		} else {
			message("Failed to create classroom.", "error");
			redirect("route.php?view=add");
		}
	}  
}

function doEdit(){ 
	if(isset($_POST['save'])){  
		$id = $_POST['ClassID'];
		$name = $_POST['ClassName'];
		$description = isset($_POST['Description']) ? $_POST['Description'] : '';
		$status = isset($_POST['Status']) ? $_POST['Status'] : 'Active';

		global $mydb;
		$name = $mydb->escape_value(trim($name));
		$description = $mydb->escape_value(trim($description));
		$status = $mydb->escape_value(trim($status));
		$id = (int) $id;

		$mydb->setQuery("UPDATE tblclassroom SET ClassName = '{$name}', Description = '{$description}', Status = '{$status}' WHERE ClassID = '{$id}'");
		
		if ($mydb->executeQuery()) {
			message("Classroom has been updated successfully.", "success");
			redirect("route.php");
		} else {
			message("Failed to update classroom.", "error");
			redirect("route.php?view=edit&id=".$id);
		}
	}
}

function doDelete(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		Classroom::delete($id);
		message("Classroom has been removed!","info");
		redirect('route.php');
	} else {
		message("Invalid classroom ID.","error");
		redirect('route.php');
	}
}

function doRegenerate(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		$newCode = Classroom::regenerate_code($id);
		message("New classroom code generated: " . $newCode,"success");
		redirect('route.php');
	} else {
		message("Invalid classroom ID.","error");
		redirect('route.php');
	}
}

function doDeleteMaterial(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;
	
	if ($id > 0 && $classId > 0) {
		global $mydb;
		$mydb->setQuery("DELETE FROM tblclasswork WHERE ClassworkID = '{$id}' AND ClassID = '{$classId}' LIMIT 1");
		if ($mydb->executeQuery()) {
			message("Material has been removed!","success");
			redirect('materials.php?id=' . $classId);
		} else {
			message("Failed to remove material.","error");
			redirect('materials.php?id=' . $classId);
		}
	} else {
		message("Invalid material ID.","error");
		redirect('route.php');
	}
}
?>
