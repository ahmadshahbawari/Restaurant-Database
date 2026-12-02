 
<?php
require_once __DIR__ . '/../config/db.php';

function getAllCustomers(): array {
    $conn = getDBConnection();
    $sql  = "select * from customer order by customer_id";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
    $rows = [];
    while ($row = oci_fetch_assoc($stmt)) { $rows[] = $row; }
    oci_free_statement($stmt);
    oci_close($conn);
    return $rows;
}

function getCustomerById(int $id): ?array {
    $conn = getDBConnection();
    $sql  = "select * from customer where customer_id = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':id', $id);
    oci_execute($stmt);
    $row  = oci_fetch_assoc($stmt);
    oci_free_statement($stmt);
    oci_close($conn);
    return $row ?: null;
}

function createCustomer(array $d): bool {
    $conn = getDBConnection();
    $sql  = "insert into customer (customer_id, first_name, last_name, phone, email, address, registration_date)
             values (customer_seq.nextval, :fn, :ln, :ph, :em, :ad, sysdate)";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':fn', $d['first_name']);
    oci_bind_by_name($stmt, ':ln', $d['last_name']);
    oci_bind_by_name($stmt, ':ph', $d['phone']);
    oci_bind_by_name($stmt, ':em', $d['email']);
    oci_bind_by_name($stmt, ':ad', $d['address']);
    $ok = oci_execute($stmt);
    oci_free_statement($stmt);
    oci_close($conn);
    return (bool)$ok;
}

function updateCustomer(int $id, array $d): bool {
    $conn = getDBConnection();
    $sql  = "update customer
             set first_name = :fn,
                 last_name  = :ln,
                 phone      = :ph,
                 email      = :em,
                 address    = :ad
             where customer_id = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':fn', $d['first_name']);
    oci_bind_by_name($stmt, ':ln', $d['last_name']);
    oci_bind_by_name($stmt, ':ph', $d['phone']);
    oci_bind_by_name($stmt, ':em', $d['email']);
    oci_bind_by_name($stmt, ':ad', $d['address']);
    oci_bind_by_name($stmt, ':id', $id);
    $ok = oci_execute($stmt);
    oci_free_statement($stmt);
    oci_close($conn);
    return (bool)$ok;
}

function deleteCustomer(int $id): bool {
    $conn = getDBConnection();
    $sql  = "delete from customer where customer_id = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':id', $id);
    $ok = oci_execute($stmt);
    oci_free_statement($stmt);
    oci_close($conn);
    return (bool)$ok;
}

function searchCustomers(string $q): array {
    $conn = getDBConnection();
    $like = '%' . strtoupper($q) . '%';
    $sql  = "select * from customer
             where upper(first_name) like :q
                or upper(last_name)  like :q
                or upper(email)      like :q
                or phone             like :q
             order by customer_id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':q', $like);
    oci_execute($stmt);
    $rows = [];
    while ($row = oci_fetch_assoc($stmt)) { $rows[] = $row; }
    oci_free_statement($stmt);
    oci_close($conn);
    return $rows;
}
