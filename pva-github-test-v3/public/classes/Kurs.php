<?php
class Kurs {
    private $db;
    public function __construct($db){
        $this->db = $db;
        $this->db->set_charset("utf8mb4");
    }
     /**
     * Lista kurseva po filterima. Filtri su opciono: language, level, q (pretraga po naslovu/opisu)
     * @param array $filter
     * @return array
     */

    public function all(array $filter = []) : array {
        $where = ["1=1"];
        $params = [];
        $types  = "";

        if (!empty($filter['language'])) {
            $where[] = "language = ?";
            $params[] = $filter['language'];
            $types   .= "s";
        }
        if (!empty($filter['level'])) {
            $where[] = "level = ?";
            $params[] = $filter['level'];
            $types   .= "s";
        }
        if (!empty($filter['q'])) {
            $where[] = "(title LIKE ? OR description LIKE ?)";
            $like = "%{$filter['q']}%";
            $params[] = $like;
            $params[] = $like;
            $types   .= "ss";
        }

        $sql = "SELECT id, title, language, level, price, description, created_at 
                FROM courses
                WHERE " . implode(" AND ", $where) . "
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        if ($params) { $stmt->bind_param($types, ...$params); }
        $stmt->execute();
        $res = $stmt->get_result();

        $out = [];
        while ($row = $res->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['price'] = (float)$row['price'];
            $out[] = $row;
        }
        return $out;
    }

    public function find(int $id) : ?array {
        $stmt = $this->db->prepare("SELECT id,title,language,level,price,description,created_at FROM courses WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        if (!$r) return null;
        $r['id'] = (int)$r['id'];
        $r['price'] = (float)$r['price'];
        return $r;
    }

    public function create(array $data) : int {
        $stmt = $this->db->prepare("INSERT INTO courses (title,language,level,price,description) VALUES (?,?,?,?,?)");
        $price = (float)($data['price'] ?? 0);
        $stmt->bind_param(
            "sssds",
            $data['title'],
            $data['language'],
            $data['level'],
            $price,
            $data['description']
        );
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function update(int $id, array $data) : bool {
        $stmt = $this->db->prepare("UPDATE courses SET title=?, language=?, level=?, price=?, description=? WHERE id=?");
        $price = (float)($data['price'] ?? 0);
        $stmt->bind_param(
            "sssdsi",
            $data['title'],
            $data['language'],
            $data['level'],
            $price,
            $data['description'],
            $id
        );
        return $stmt->execute();
    }

    public function delete(int $id) : bool {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
