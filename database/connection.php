<?php

function dbConnection()
{
    $servername = "localhost";
    $username = "usvsgguj43jvd";
    $password = "&^@_@1178+p1";
    $dbname = "dbdkooq8655gab";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

function getOption($key)
{
    $conn = dbConnection();

    $query = "SELECT * FROM options WHERE `key` = ?";
    $row = false; // Default value if query fails or no result is found
    
    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters
        if ($stmt->bind_param("s", $key)) {
            // Execute the statement
            if ($stmt->execute()) {
                // Get the result
                $result = $stmt->get_result();

                // Fetch the single row as an object
                $row = $result->fetch_object();

                // Free the result
                $result->free();
            } else {
                error_log("Statement execution failed: " . $stmt->error);
            }
        } else {
            error_log("Parameter binding failed: " . $stmt->error);
        }

        // Close the statement
        $stmt->close();
    } else {
        error_log("Query preparation failed: " . $conn->error);
    }

    // Close the connection
    $conn->close();

    return $row ? $row->value : false;
}

function getResults($table, $where = [])
{
    $conn = dbConnection();
    $query = "SELECT * FROM $table";
    $params = [];
    $types = '';

    // Dynamically build the WHERE clause
    if (!empty($where)) {
        $query .= " WHERE ";
        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = "$column = ?";
            $params[] = $value;
            // Determine the type of the parameter
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_double($value)) {
                $types .= 'd';
            } elseif (is_string($value)) {
                $types .= 's';
            } else {
                $types .= 'b'; // blob and other types
            }
        }
        $query .= implode(" AND ", $conditions);
    }

    $rows = [];

    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters dynamically
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        // Execute the statement
        if ($stmt->execute()) {
            // Get the result
            $result = $stmt->get_result();

            // Fetch the row and store it as an object
            while ($row = $result->fetch_object()) {
                $rows[] = $row;
            }

            // Free the result
            $result->free();
        } else {
            error_log("Statement execution failed: " . $stmt->error);
        }

        // Close the statement
        $stmt->close();
    } else {
        error_log("Query preparation failed: " . $conn->error);
    }

    // Close the connection
    $conn->close();

    return $rows; // Return the array of objects
}

function getRow($table, $where = [])
{
    $conn = dbConnection();
    $query = "SELECT * FROM $table";
    $params = [];
    $types = '';

    // Dynamically build the WHERE clause
    if (!empty($where)) {
        $query .= " WHERE ";
        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = "$column = ?";
            $params[] = $value;
            // Determine the type of the parameter
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_double($value)) {
                $types .= 'd';
            } elseif (is_string($value)) {
                $types .= 's';
            } else {
                $types .= 'b'; // blob and other types
            }
        }
        $query .= implode(" AND ", $conditions);
    }

    $row = null;

    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters dynamically
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        // Execute the statement
        if ($stmt->execute()) {
            // Get the result
            $result = $stmt->get_result();

            // Fetch the row and store it as an object
            $row = $result->fetch_object();

            // Free the result
            $result->free();
        } else {
            error_log("Statement execution failed: " . $stmt->error);
        }

        // Close the statement
        $stmt->close();
    } else {
        error_log("Query preparation failed: " . $conn->error);
    }

    // Close the connection
    $conn->close();

    return $row; // Return the object
}

function getOptionImage($name)
{
    $option = getOption($name);
    return "http://127.0.0.1:8000/admin/" . $option;
}

function getImage($name)
{
    return "http://127.0.0.1:8000/admin/" . $name;
}

function isOdd($number) {
    // If the remainder when $number is divided by 2 is not zero, it's an odd number
    return $number % 2 !== 0;
}
