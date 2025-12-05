<?php

include 'connectdb.php';

function getAllCustomers(){
    $conn = Connect();
    $query = 'SELECT * FROM customer';
    $result= $conn->query($query); //Executes query
    $data = [];

    while($row = $result->fetch_assoc()){
        $data[]=$row;
    }
    return $data;
}

function deleteInvoice($id){
    $conn = Connect();
    $query = "DELETE FROM invoice WHERE inv_number='$id'";
    $result= $conn->query($query); //Executes query
    return $result;
}