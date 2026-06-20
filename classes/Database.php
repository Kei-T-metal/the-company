<?php
    class Database {
        private $server_name = "localhost";
        private $username = "root";
        private $password = ""; // Mac users may need to change this to "root"
        private $database_name = "the_company";
        protected $conn;

        public function __construct() {
            $this->conn = new mysqli($this->server_name, $this->username, $this->password,
            $this->database_name);

            if ($this->conn->connect_error) {
                die("Unable to connect to the database: " . $this->conn->connect_error);
        }
      }
    }
?>