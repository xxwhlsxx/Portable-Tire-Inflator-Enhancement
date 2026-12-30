
<?php

class StaffModel {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Read all staff
    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a228221
                ORDER BY fld_staff_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read staff by ID
    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a228221
                WHERE TRIM(fld_staff_num) = TRIM(:staff_num)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', trim($id), PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Find staff by username for login
    public function findByUsername($staffNum) {
        $sql = "SELECT * FROM tbl_staffs_a228221
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $staffNum, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new staff
    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a228221
                (
                    fld_staff_num,
                    fld_staff_name,
                    fld_staff_phone,
                    fld_staff_email,
                    fld_staff_password,
                    fld_staff_role
                )
                VALUES
                (
                    :staff_num,
                    :staff_name,
                    :staff_phone,
                    :staff_email,
                    :staff_password,
                    :staff_role
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);
        $stmt->bindValue(':staff_password', md5($data['staff_password']));
        $stmt->bindValue(':staff_role', $data['staff_role']);

        return $stmt->execute();
    }

    // Update staff
    public function update($data) {

        $sql = "UPDATE tbl_staffs_a228221
                SET
                    fld_staff_num = :staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email,
                    fld_staff_role = :staff_role";

        // Update password only when a new password is entered
        if (!empty($data['staff_password'])) {
            $sql .= ", fld_staff_password = :staff_password";
        }

        $sql .= " WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);
        $stmt->bindValue(':staff_role', $data['staff_role']);
        $stmt->bindValue(':original_staff_num', $data['original_staff_num']);

        if (!empty($data['staff_password'])) {
            $stmt->bindValue(
                ':staff_password',
                md5($data['staff_password'])
            );
        }

        return $stmt->execute();
    }

    // Delete staff
    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a228221
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);

        return $stmt->execute();
    }

}

?>
