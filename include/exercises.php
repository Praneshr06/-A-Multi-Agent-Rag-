<?php
require_once("database.php");

class Exercise {

    private static $tblname = "tblexercise";

    function dbfields() {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    function listofexercise() {
        global $mydb;
        $mydb->setQuery("SELECT * FROM " . self::$tblname);
        return $mydb->loadResultList();
    }

    function find_exercise($id = "", $category = "") {
        global $mydb;
        $mydb->setQuery("SELECT * FROM " . self::$tblname . " 
            WHERE ExerciseID = '{$id}' OR Category = '{$category}'");
        return $mydb->num_rows($mydb->executeQuery());
    }

    function single_exercise($id = "") {
        global $mydb;
        $mydb->setQuery("SELECT * FROM " . self::$tblname . " 
            WHERE ExerciseID = '{$id}' LIMIT 1");
        return $mydb->loadSingleResult();
    }

    function single_exercise_lesson($id = "") {
        global $mydb;
        $mydb->setQuery("SELECT * FROM " . self::$tblname . " 
            WHERE LessonID = '{$id}' LIMIT 1");
        return $mydb->loadSingleResult();
    }

    /*---Instantiation of Object dynamically---*/
    public static function instantiate($record) {
        $object = new self;

        foreach ($record as $attribute => $value) {
            if ($object->has_attribute($attribute)) {
                $object->$attribute = $value;
            }
        }
        return $object;
    }

    /*--Check if an attribute exists--*/
    private function has_attribute($attribute) {
        return property_exists($this, $attribute);
    }

    protected function attributes() {
        global $mydb;
        $attributes = array();
        foreach ($this->dbfields() as $field) {
            if (property_exists($this, $field)) {
                $attributes[$field] = $this->$field;
            }
        }
        return $attributes;
    }

    protected function sanitized_attributes() {
        global $mydb;
        $clean_attributes = array();
        foreach ($this->attributes() as $key => $value) {
            $clean_attributes[$key] = $mydb->escape_value($value);
        }
        return $clean_attributes;
    }

    /*--Create, Update and Delete methods--*/
    public function save() {
        return isset($this->id) ? $this->update($this->id) : $this->create();
    }

	public function create() {
		global $mydb;
		$attributes = $this->sanitized_attributes();
	
		// Generate a new unique ExerciseID
		do {
			$newID = rand(100000, 999999); // Generate a random 6-digit ID
			$checkSQL = "SELECT COUNT(*) AS count FROM " . self::$tblname . " WHERE ExerciseID = '$newID'";
			$mydb->setQuery($checkSQL);
			$result = $mydb->loadSingleResult();
		} while ($result->count > 0); // Keep generating until a unique ID is found
	
		$this->ExerciseID = $newID;
		$attributes['ExerciseID'] = $newID; // Assign the unique ID
	
		// Insert the new exercise
		$sql = "INSERT INTO " . self::$tblname . " (" . join(", ", array_keys($attributes)) . ") VALUES ('" . join("', '", array_values($attributes)) . "')";
		$mydb->setQuery($sql);
	
		if ($mydb->executeQuery()) {
			return true;
		} else {
			return false;
		}
	}
	
	
    public function update($id = 0) {
        global $mydb;
        $attributes = $this->sanitized_attributes();
        $attribute_pairs = array();
        foreach ($attributes as $key => $value) {
            $attribute_pairs[] = "{$key}='{$value}'";
        }
        $sql = "UPDATE " . self::$tblname . " SET ";
        $sql .= join(", ", $attribute_pairs);
        $sql .= " WHERE ExerciseID=" . $id;

        $mydb->setQuery($sql);
        return $mydb->executeQuery();
    }

    public function delete($id = 0) {
        global $mydb;
        $sql = "DELETE FROM " . self::$tblname;
        $sql .= " WHERE ExerciseID=" . $id;
        $sql .= " LIMIT 1 ";

        $mydb->setQuery($sql);
        return $mydb->executeQuery();
    }
}

?>
