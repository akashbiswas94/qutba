<?php
include_once('database.php');

class TaskController{
    private $db;

    // FIXED constructor
    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function addEvent($title, $description, $date, $time, $location, $imageFile){
        if (!isset($imageFile) || $imageFile['error'] != 0) {
            return "Please upload a valid event banner.";
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($imageFile['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            return "Only JPG, PNG, or WEBP files are allowed.";
        }

        // create event_images folder if not exists
        $uploadDir = __DIR__ . '/../public/resources/event_images/'.$title.'/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = "event_" . time() . "." . $ext;
        $filePath = $uploadDir . $filename;

        if (!move_uploaded_file($imageFile['tmp_name'], $filePath)) {
            return "Failed to upload image.";
        }

        $query = "INSERT INTO events (title, description, event_date, event_time, location, banner_image, created_by) 
                  VALUES (:title, :description, :event_date, :event_time, :location, :banner_image, :created_by)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":event_date", $date);
        $stmt->bindParam(":event_time", $time);
        $stmt->bindParam(":location", $location);
        $stmt->bindParam(":banner_image", $filename);
        $stmt->bindParam(":created_by", $_SESSION['user_name']);
        if ($stmt->execute()) {
            return true;
        } else {
            return "Something went wrong! Could not save event.";
        }
    }

    public function getAllEvents() {
        $sql = "SELECT * FROM events ORDER BY event_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

