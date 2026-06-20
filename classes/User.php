<?php

require_once 'Database.php';

class User extends Database
{
    // This class contains the logic of the application.

    public function store($request)
    {

        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $password = $request['password'];

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, username, password) VALUES ('$first_name', '$last_name', '$username', '$password_hash')";

        if ($this->conn->query($sql)) {
            header("Location: ../views"); // go to index.php in views folder
            exit; // exit used to stop the execution
        } else {
            die("Error creating user: " . $this->conn->error);
        }
    }

    /**
     * The username and the password is coming from the form
     * in the login page
     * 
     * login(request) -> login(john, john12345)
     */
    public function login($request)
    {
        $username = $request['username']; #john
        $password = $request['password']; #john12345

        /**
         * Get ALL THE DETAILS of the user with the username called "john"
         */
        $sql = "SELECT * FROM users WHERE username = '$username'";

        /**
         *  Execute/Run the SQL query
         */
        $result = $this->conn->query($sql);

        /**
         *  $result['id' => 1, 'username' => 'john', 'password' => 'john12345', 'create_at' => ....]
         */

        if ($result->num_rows == 1) { // check if the username exists or if there is data in $result array
            // Check if the password is correct
            /**
             * Get/fetch all the data
             */
            $user = $result->fetch_assoc();
            /**
             * 
             * $user['id' => 1, 'first_name' => 'John', 'last_name => Smith', 'username' => 'john', 'password' => 'john12345', 'create_at' => ....]
             * 
             */

            #                       FROM DATA,   DATABASE DATA
            #                       john12345, $user['john12345']
            if (password_verify($password, $user['password'])) {
                // Create a session variables
                session_start(); # start or initialize session before we can use the $_SESSION special variable
                $_SESSION['id'] = $user['id']; #id:1 (john)
                #  full_name           =        John                            Smith
                $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                header("Location: ../views/dashboard.php");
                exit;
            } else {
                die("Password is incorrect.");
            }
        } else {
            die("Username not fonud.");
        }
    }

    /**
     * Logout function
     */
    public function logout()
    {
        session_start();
        session_unset(); #id, username, fullname, etc
        session_destroy(); # totally delete or destroy these data, including the current session

        header('location: ../views'); # redirect the user to the login page
        exit;
    }

    /**
     * Get all the lists of users from the user table
     */
    public function getAllUsers()
    {
        $sql = "SELECT id, first_name, last_name, username, photo FROM users";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die('Error retrieving all users: ' . $this->conn->error);
        }
    }

    /**
     *  Get the details of the specific user
     */
    public function getUser()
    {
        # session_start();
        $id = $_SESSION['id'];

        $sql = "SELECT first_name, last_name, username, photo FROM users WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die('Error retirieviing the user: ' . $this->conn->error);
        }
    }
    /**
     * This function is responsible for updating user data
     */
    public function update($request, $files)
    {
        session_start();
        $id             = $_SESSION['id'];
        $first_name     = $request['first_name'];
        $last_name      = $request['last_name'];
        $username       = $request['username'];

        $photo          = $files['photo']['name']; // the name of file
        $tmp_photo      = $files['photo']['tmp_name']; // the temporary location where image is temporarily stored

        # sql query string here
        $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";

        # if block here to execute the query string
        if ($this->conn->query($sql)) {
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = "$first_name $last_name";

            # if there is an uploaded photo, save it to the db and save the file to images folder
            if ($photo) {
                $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
                $destination = "../assets/images/$photo";

                // save the image name db
                if ($this->conn->query($sql)) {
                    // save the file to images folder
                    if (move_uploaded_file($tmp_photo, $destination)) {
                        header('location: ../views/dashboard.php');
                        exit;
                    } else {
                        die('Error moving the photo.');
                    }
                } else {
                    die('Error uploading photo: ' . $this->conn->error);
                }
            }
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error updating the user: ' . $this->conn->error);
        }
    }

    /**
     *  Method/function responsible for removing/deleting user from the database
     */
    public function delete()
    {
        session_start();                            # Start the session so we can access variables
        $id = $_SESSION['id'];                       # Get the id of the current logged-in user from the session variables
        $sql = "DELETE FROM users WHERE id=$id";    # Define the SQL query string

        if ($this->conn->query($sql)) {              # Use the $conn object, and the query() method to execute the query string
            $this->logout();                                    # Removed users session details and redirect to login/create account page
        } else {
            die('Error deleting your account: ' . $this->conn->error);  # Show error message when deleting the account is not possible
        }
    }
}
