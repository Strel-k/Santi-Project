<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "db.php";

try {
    $mydb = new myDB();
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

if(isset($_POST['add_student'])){
    unset($_POST['add_student']);
    // Remove empty id field if present
    if(isset($_POST['id']) && empty($_POST['id'])) {
        unset($_POST['id']);
    }
    
    try {
    
        $data = array();
        foreach($_POST as $key => $value) {
            $data[$key] = $value;
        }
        
        $mydb->insert('tbl_students', $data);
        echo json_encode(['status' => 'success', 'message' => 'Student added successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

if(isset($_POST['get_student'])) {
    try {
        $datas = $mydb->select('tbl_students');
        echo json_encode($datas);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

if(isset($_POST['search_student'])) {
    try {
        $searchTerm = isset($_POST['search_term']) ? trim($_POST['search_term']) : '';
        
        // Ano ang Search fields.
        $searchFields = ['full_name', 'email', 'course_year_section'];
        
        $datas = $mydb->search('tbl_students', '*', $searchFields, $searchTerm);
        echo json_encode($datas);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
// Get ID of the student either to edit or delete.
if(isset($_POST['get_single_student'])) {
    try {
        $id = $_POST['id']; // Get the student ID na naretrieve from index.php
        $datas = $mydb->select('tbl_students', '*', ['id' => $id]); //Finding ID student.
        echo json_encode($datas[0] ?? null);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

if(isset($_POST['update_student'])){
    try {
        $id = $_POST['id']; // Get the student ID na naretrieve from index.php
        unset($_POST['update_student']);
        unset($_POST['id']);
        
        // Create data array manually
        $data = array();
        foreach($_POST as $key => $value) {
            $data[$key] = $value;
        }
        
        $result = $mydb->update('tbl_students', $data, ['id' => $id]); // Update Magic haha.
        if($result) {
            echo json_encode(['status' => 'success', 'message' => 'Student updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update student']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

if(isset($_POST['delete_student'])){ //Check if ID is sent to delete the student.
    try {
        $id = $_POST['id'];
        $result = $mydb->delete('tbl_students', ['id' => $id]); //Patawag si Delete method.
        if($result) {
            echo json_encode(['status' => 'success', 'message' => 'Student deleted successfully']); // Nothing Wong.
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete student']); // Something Wong.
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]); //Something Very Wong.
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'No valid action specified']);
?>