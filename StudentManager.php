<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$fullUrl = $protocol . $_SERVER['HTTP_HOST']; // Example: https://example.com/

$dbPath = $_SERVER['DOCUMENT_ROOT'].'/database/students.json';



class StudentManager {

    private $filePath;

    public function __construct($filePath) {
        $this->filePath = $filePath;
        
        // Create file if it doesn't exist
        if (!file_exists($filePath)) {
            file_put_contents($filePath, json_encode([]));
        }
    }

    // Helper: Read data from JSON file
    private function loadData() {
        $jsonContent = file_get_contents($this->filePath);
        return json_decode($jsonContent, true) ?? [];
    }

    // Helper: Save data to JSON file
    private function saveData($data) {
        // Pretty print makes the JSON human-readable
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function getAllStudents() {
        return $this->loadData();
    }

    public function getStudentById($id) {
        $students = $this->loadData();
        foreach ($students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return null;
    }

    public function create($data) {
        $students = $this->loadData();

        // Data Validation
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format.");
        }

        // Generate a Unique ID (using current timestamp for simplicity)
        $newId = time(); 
        
        // Ensure ID is truly unique
        foreach ($students as $student) {
            if ($student['id'] == $newId) {
                $newId++; // Increment slightly to avoid collision
            }
        }

        $newStudent = [
            'id' => $newId,
            'name' => htmlspecialchars($data['name']), // Sanitize input
            'email' => $data['email'],
            'phone' => htmlspecialchars($data['phone']),
            'status' => $data['status']
        ];

        $students[] = $newStudent;
        $this->saveData($students);
    }

    public function update($id, $data) {
        $students = $this->loadData();
        $found = false;

        foreach ($students as &$student) {
            if ($student['id'] == $id) {
                // Validation
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new Exception("Invalid email format.");
                }

                $student['name'] = htmlspecialchars($data['name']);
                $student['email'] = $data['email'];
                $student['phone'] = htmlspecialchars($data['phone']);
                $student['status'] = $data['status'];
                $found = true;
                break;
            }
        }

        if ($found) {
            $this->saveData($students);
        }
    }

    public function delete($id) {
        $students = $this->loadData();
        
        // Filter out the student with the specific ID
        $newStudents = array_filter($students, function ($student) use ($id) {
            return $student['id'] != $id;
        });

        // Re-index array to keep it clean
        $this->saveData(array_values($newStudents));
    }
}
?>