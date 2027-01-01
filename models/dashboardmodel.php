<?php

class DashboardModel {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Analysis 1: Best-Selling Products
    public function getBestSellingProducts() {

        $sql = "SELECT
                    p.fld_product_num,
                    p.fld_product_name,
                    COALESCE(SUM(d.fld_order_detail_quantity), 0)
                        AS total_quantity_sold
                FROM tbl_products_a228221 p
                LEFT JOIN tbl_orders_details_a228221 d
                    ON d.fld_product_num = p.fld_product_num
                GROUP BY
                    p.fld_product_num,
                    p.fld_product_name
                ORDER BY
                    total_quantity_sold DESC,
                    p.fld_product_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Analysis 2: Staff Performance
    public function getStaffPerformance() {

        $sql = "SELECT
                    s.fld_staff_num,
                    s.fld_staff_name,
                    COUNT(o.fld_order_num) AS total_orders_handled
                FROM tbl_staffs_a228221 s
                LEFT JOIN tbl_orders_a228221 o
                    ON o.fld_staff_num = s.fld_staff_num
                GROUP BY
                    s.fld_staff_num,
                    s.fld_staff_name
                ORDER BY
                    total_orders_handled DESC,
                    s.fld_staff_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>