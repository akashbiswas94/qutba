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

    public function deleteEvent($id){
            $id = (int) $_GET['event_id'];
            $sql = "DELETE FROM events WHERE sl = :id";
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([':id' => $id])) {
                $sql = "DELETE FROM gallery WHERE event_id = :id";
                $stmt = $this->db->prepare($sql);
                if ($stmt->execute([':id' => $id])){
                return true;
                }
                else{
                  return "Something went wrong! Could not delete event pictures.";  
                }
                
            } else {
                return "Something went wrong! Could not delete event.";
            }
    }

    public function getAllEvents() {
        $sql = "SELECT * FROM events ORDER BY event_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getEventsById($id) {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE sl = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllMembers(){
        $sql = "SELECT * FROM qutba_user ORDER BY user_type ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateMember($id, $name, $email, $contact, $status, $userType)
    {
        $sql = "UPDATE qutba_user 
                SET full_name = :name,
                    email = :email,
                    contact = :contact,
                    status = :status,
                    user_type = :user_type
                WHERE qut_id = :qut_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'      => $name,
            ':email'     => $email,
            ':contact'   => $contact,
            ':status'    => $status,
            ':user_type' => $userType,
            ':qut_id'        => $id
        ]);
    }
        /* ================= GET ALL FAQs ================= */
    public function getAllFaqs() {
        $stmt = $this->db->prepare(
            "SELECT * FROM faqs WHERE status = 1 ORDER BY sl DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================= ADD FAQ ================= */
    public function addFaq($question, $answer) {
        $stmt = $this->db->prepare(
            "INSERT INTO faqs (question, answer,status) VALUES (:q, :a, :s)"
        );
        return $stmt->execute([
            ':q' => $question,
            ':a' => $answer,
            ':s' => 1
        ]);
    }

    public function getGalleryByEvent($event_id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM gallery WHERE event_id = :event_id ORDER BY uploaded_at DESC"
        );

        $stmt->execute([
            ':event_id' => $event_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function uploadGalleryImage($data, $files)
    {
        if (empty($data['event_id']) || empty($files['name'][0])) {
            return false;
        }

        $uploadDir = __DIR__ . '/../public/uploads/gallery/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($files['name'] as $key => $name) {

            if ($files['error'][$key] !== 0) {
                continue;
            }

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                continue;
            }

            $imageName = time() . '_' . uniqid() . '.' . $ext;
            $targetPath = $uploadDir . $imageName;

            if (move_uploaded_file($files['tmp_name'][$key], $targetPath)) {

                $stmt = $this->db->prepare(
                    "INSERT INTO gallery (event_id, image_path)
                    VALUES (:event_id, :image)"
                );

                $stmt->execute([
                    ':event_id' => $data['event_id'],
                    ':image'    => $imageName
                ]);
            }
        }

        return true;
    }
    public function getMyRegisteredEvents($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT 
                e.sl,
                e.title,
                e.description,
                e.event_date,
                e.event_time,
                e.location,
                e.banner_image,
                r.attendees,
                r.registered_at
            FROM event_registrations r
            JOIN events e ON e.sl = r.event_id
            WHERE r.user_id = :uid
            ORDER BY e.event_date ASC"
        );

        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}



