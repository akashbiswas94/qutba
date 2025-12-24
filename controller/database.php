<?php 
class Database {
    private $host = "localhost";
    private $db_name = "qutba";
    private $username = "root";
    private $password = "";
    private $conn;

    public function connect() {
        $this->conn = new PDO(
            "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
            $this->username,
            $this->password
        );
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Ensure tables exist
        $this->createTables();

        return $this->conn;
    }

    private function createTables() {

    /* ================= EVENTS TABLE ================= */
    $this->conn->exec("
        CREATE TABLE IF NOT EXISTS events (
            sl INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            event_date DATE,
            event_time TIME,
            location VARCHAR(255),
            banner_image VARCHAR(255),
            created_by VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    /* ================= USERS TABLE ================= */
    $this->conn->exec("
        CREATE TABLE IF NOT EXISTS qutba_user (
            qut_id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150),
            email VARCHAR(150),
            contact VARCHAR(50),
            password VARCHAR(255),
            user_type TINYINT DEFAULT 2,
            status TINYINT DEFAULT 1,
            profile_picture VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    /* ================= GALLERY TABLE ================= */
    $this->conn->exec("
        CREATE TABLE IF NOT EXISTS gallery (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_id INT NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_gallery_event
                FOREIGN KEY (event_id)
                REFERENCES events(sl)
                ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");

    /* ================= FAQ TABLE ================= */
    $this->conn->exec("
        CREATE TABLE IF NOT EXISTS faqs (
            sl INT AUTO_INCREMENT PRIMARY KEY,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            status TINYINT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    /* ================= EVENT REGISTRATION ================= */
    $this->conn->exec("
        CREATE TABLE IF NOT EXISTS event_registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_id INT NOT NULL,
            user_id INT NOT NULL,
            attendees INT DEFAULT 1,
            registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

            CONSTRAINT fk_event
                FOREIGN KEY (event_id)
                REFERENCES events(sl)
                ON DELETE CASCADE,

            CONSTRAINT fk_user
                FOREIGN KEY (user_id)
                REFERENCES qutba_user(qut_id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");
}

}
?>