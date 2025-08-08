<?php

class myDB {
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "oop";

    public $res;

    private $conn;

    public function __construct() {
        try {
            $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->database);
            // May Koneksyon ba?
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            // Wala? Error.
        } catch (Exception $e) {
            throw new Exception("Database connection error: " . $e->getMessage());
        }
    }

    public function __destruct() {
        $this->conn->close();
    }

    public function insert($table, $data){
        try {
            if(empty($data)) {
                //If walang datang na punta error
                throw new Exception("No data provided for insertion");
            }
            
            $table_columns = implode(", ", array_keys($data));
            
            $prep = $types = "";
            
            foreach($data as $key => $value){
                $prep .= "? ,";
                $types .= substr(gettype($value),0,1);
            }
            
            $prep = substr($prep, 0, -1);
            
            $sql = "INSERT INTO $table ($table_columns) VALUES ($prep)";
            $stmt = $this->conn->prepare($sql);
            
            if(!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }
            
            $stmt->bind_param($types, ...array_values($data));
            
            if(!$stmt->execute()) {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            $stmt->close();
            return true;
        } catch (Exception $e) {
            throw new Exception("Insert error: " . $e->getMessage());
        }
    }

    public function select($table, $row="*", $where=NULL){
        try {
            if(!is_null($where)) {
                $cond = $types = "";
                
                foreach($where as $key => $value) {
                    $cond .= $key . " = ? AND ";
                    $types .= substr(gettype($value),0,1);
                }
                
                $cond = substr($cond, 0, -5); 
                
                $stmt = $this->conn->prepare("SELECT $row FROM $table WHERE $cond");
                
                $stmt->bind_param($types, ...array_values($where));
                $stmt->execute();
                
                $result = $stmt->get_result();
                $data = $result->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                return $data;
            } else {
                $sql = "SELECT $row FROM $table";
                $result = $this->conn->query($sql);
                
                if($result === false) {
                    throw new Exception($this->conn->error);
                }
                
                $data = $result->fetch_all(MYSQLI_ASSOC);
                return $data;
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function update($table, $data, $where) {
        try {
            $set = $types = $cond = "";
            $params = []; //Declare Variables to be used for the updating.
            
            foreach($data as $key => $value) { // Search through the data array
                $set .= "$key = ?, ";
                $types .= substr(gettype($value),0,1);
                $params[] = $value;
            }
            
            $set = rtrim($set, ', ');
            //Where Clause dawg.
            foreach($where as $key => $value) {
                $cond .= "$key = ? AND ";
                $types .= substr(gettype($value),0,1);
                $params[] = $value;
            }
            
            $cond = substr($cond, 0, -5); // Remove unwanted characters.
            // This is where the magic begins (Updating the SQL data.)
            $stmt = $this->conn->prepare("UPDATE $table SET $set WHERE $cond");
            
            $stmt->bind_param($types, ...$params);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function delete($table, $where) {
        try {
            $cond = $types = ""; //Declare Variables to be used for the deleting.
            $params = [];
            
            foreach($where as $key => $value) { //Search through the array for the key and value dawg.
                $cond .= "$key = ? AND ";
                $types .= substr(gettype($value),0,1);
                $params[] = $value; 
            }
            
            $cond = substr($cond, 0, -5); //Remove any unwanted trailing characters.
            
            $stmt = $this->conn->prepare("DELETE FROM $table WHERE $cond"); //Delete magic dwag.
            
            $stmt->bind_param($types, ...$params);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        } catch (Exception $e) { //Something wong.
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function search($table, $columns = "*", $searchFields = [], $searchTerm = "") {
        try {
            if (empty($searchFields) || empty($searchTerm)) {
                return $this->select($table, $columns);
            }

            $searchTerm = "%" . $searchTerm . "%";
            $whereConditions = [];
            $types = "";
            $params = [];

            foreach ($searchFields as $field) {
                $whereConditions[] = "$field LIKE ?";
                $types .= "s";
                $params[] = $searchTerm;
            }

            $whereClause = implode(" OR ", $whereConditions);
            $sql = "SELECT $columns FROM $table WHERE $whereClause";
            
            $stmt = $this->conn->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }

            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
            
            $stmt->close();
            return $data;
            
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}

?>
